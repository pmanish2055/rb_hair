<?php

namespace App\Services\Email;

use App\Models\Model\SuperAdmin\Email\EmailAccount;
use App\Models\Model\SuperAdmin\Email\EmailLog;
use App\Models\Model\SuperAdmin\Email\EmailServiceRoute;
use App\Models\Model\SuperAdmin\Email\EmailTemplate;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class EmailService
{
    /**
     * Resolve which account should send a service email:
     * routed account (if active) -> default account -> first active
     * account -> null (.env fallback).
     */
    public function resolveAccount($serviceKey)
    {
        if (!$this->tablesReady()) {
            return null;
        }

        try {
            $route = EmailServiceRoute::where('service_key', $serviceKey)->first();
            if ($route && $route->email_account_id) {
                $routed = EmailAccount::find($route->email_account_id);
                if ($routed && $routed->status === 'active') {
                    return $routed;
                }
            }

            $default = EmailAccount::where('is_default', 1)->where('status', 'active')->first();
            if ($default) {
                return $default;
            }

            return EmailAccount::where('status', 'active')->orderBy('id')->first();
        } catch (\Throwable $e) {
            Log::warning('Email account resolution failed: ' . $e->getMessage());

            return null;
        }
    }

    public function mailerFor($account)
    {
        if (!$account) {
            return Mail::mailer();
        }

        $name = 'account_' . $account->id;
        $encryption = ($account->encryption === 'ssl') ? 'ssl' : 'tls';

        Config::set("mail.mailers.{$name}", [
            'transport' => 'smtp',
            'host' => $account->smtp_host,
            'port' => (int) $account->smtp_port,
            'encryption' => $encryption,
            'username' => $account->smtp_username,
            'password' => $account->smtp_password,
            'timeout' => 20,
        ]);

        if (app('mail.manager') && method_exists(app('mail.manager'), 'forgetMailers')) {
            app('mail.manager')->forgetMailers();
        }

        return Mail::mailer($name);
    }

    /**
     * Send an email for a named service.
     *
     * Options: subject, legacy_view, reply_to ([email, name]), cc, bcc,
     * attachments ([['path'=>, 'as'=>, 'mime'=>]] or UploadedFile), from.
     *
     * @throws \Throwable when the underlying mailer fails to send.
     */
    public function send($serviceKey, $to, array $data = [], array $options = [])
    {
        $recipients = $this->normalizeValidRecipients($to);
        $account = array_key_exists('account', $options) ? $options['account'] : $this->resolveAccount($serviceKey);
        $template = $this->enabledTemplate($serviceKey);

        $log = $this->createLog($serviceKey, $account, implode(', ', $recipients));

        if (empty($recipients)) {
            $this->updateLog($log, 'skipped', $options['subject'] ?? $this->defaultSubject($serviceKey), null, 'No valid recipient email address.');
            return $log;
        }

        try {
            $mailer = $this->mailerFor($account);
            $from = $options['from'] ?? $this->fromFor($account);

            if ($template) {
                $subject = $this->renderPlaceholders($template->subject, $data);
                if ($subject === '') {
                    $subject = $options['subject'] ?? $this->defaultSubject($serviceKey);
                }
                $body = $this->renderPlaceholders($template->body, $data);
                $html = (strpos($body, '<') === false) ? nl2br(e($body)) : $body;

                $mailer->html($html, function ($message) use ($from, $recipients, $options, $subject) {
                    $this->applyMessage($message, $from, $recipients, $options, $subject);
                });

                $this->updateLog($log, 'sent', $subject, $html);
                return $log;
            }

            $legacyView = $options['legacy_view']
                ?? data_get(config('email_services.services'), $serviceKey . '.legacy_view');

            if (!$legacyView) {
                $this->updateLog($log, 'skipped', $options['subject'] ?? $this->defaultSubject($serviceKey), null, 'No enabled template or legacy view configured for this service.');
                return $log;
            }

            $subject = $options['subject'] ?? $this->defaultSubject($serviceKey);

            $mailer->send($legacyView, $data, function ($message) use ($from, $recipients, $options, $subject) {
                $this->applyMessage($message, $from, $recipients, $options, $subject);
            });

            $renderedBody = null;
            try {
                $renderedBody = view($legacyView, $data)->render();
            } catch (\Throwable $e) {
                $renderedBody = null;
            }

            $this->updateLog($log, 'sent', $subject, $renderedBody);
            return $log;
        } catch (\Throwable $e) {
            $this->updateLog($log, 'failed', $options['subject'] ?? $this->defaultSubject($serviceKey), null, $e->getMessage());
            throw $e;
        }
    }

    /**
     * Send a test email through an account's own SMTP configuration.
     *
     * @throws \Throwable when sending fails.
     */
    public function testAccount(EmailAccount $account, $recipient = null)
    {
        $recipient = $recipient ?: $account->email_address;
        $subject = 'SMTP Test Email - RB Hair & Beauty Lounge';
        $body = '<p>This is a test email sent from the Email Settings in your admin panel.</p>'
            . '<p>SMTP configuration is working correctly for <strong>' . e($account->email_address) . '</strong>.</p>';

        $log = $this->createLog('test', $account, $recipient);

        try {
            $this->mailerFor($account)->html($body, function ($message) use ($account, $recipient, $subject) {
                $message->from($account->email_address, $account->sender_name ?: $account->email_address)
                    ->to($recipient)
                    ->subject($subject);
            });

            $this->updateLog($log, 'sent', $subject, $body);
            return $log;
        } catch (\Throwable $e) {
            $this->updateLog($log, 'failed', $subject, $body, $e->getMessage());
            throw $e;
        }
    }

    public function retryLog(EmailLog $log)
    {
        $log->attempts = (int) $log->attempts + 1;

        if (empty($log->rendered_body)) {
            $log->status = 'failed';
            $log->error_message = 'No stored email body available to retry.';
            $this->saveLog($log);
            return false;
        }

        $account = null;
        if ($log->email_account_id) {
            $candidate = EmailAccount::find($log->email_account_id);
            if ($candidate && $candidate->status === 'active') {
                $account = $candidate;
            }
        }
        if (!$account) {
            $account = $this->resolveAccount($log->service_key);
        }

        $recipients = $this->normalizeValidRecipients($log->recipient);
        if (empty($recipients)) {
            $log->status = 'failed';
            $log->error_message = 'No valid recipient email address.';
            $this->saveLog($log);
            return false;
        }
        $subject = $log->rendered_subject ?: $log->subject ?: 'RB Hair & Beauty Lounge';
        $from = $this->fromFor($account);

        try {
            $this->mailerFor($account)->html($log->rendered_body, function ($message) use ($from, $recipients, $subject) {
                $message->from($from[0], $from[1] ?? null)
                    ->to($recipients)
                    ->subject($subject);
            });

            $log->email_account_id = $account ? $account->id : null;
            $log->status = 'sent';
            $log->error_message = null;
            $log->sent_at = now();
            $this->saveLog($log);

            return true;
        } catch (\Throwable $e) {
            $log->status = 'failed';
            $log->error_message = $e->getMessage();
            $this->saveLog($log);

            return false;
        }
    }

    public function renderPlaceholders($text, array $data)
    {
        $text = (string) $text;

        return preg_replace_callback('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', function ($matches) use ($data) {
            $key = $matches[1];
            if (!array_key_exists($key, $data)) {
                return '';
            }
            $value = $data[$key];

            return is_scalar($value) ? (string) $value : '';
        }, $text);
    }

    protected function applyMessage($message, $from, array $recipients, array $options, $subject)
    {
        $message->from($from[0], $from[1] ?? null);
        $message->to($recipients);

        if (!empty($options['cc'])) {
            $cc = $this->normalizeValidRecipients($options['cc']);
            if (!empty($cc)) {
                $message->cc($cc);
            }
        }
        if (!empty($options['bcc'])) {
            $bcc = $this->normalizeValidRecipients($options['bcc']);
            if (!empty($bcc)) {
                $message->bcc($bcc);
            }
        }
        if (!empty($options['reply_to'])) {
            $replyTo = $options['reply_to'];
            $message->replyTo($replyTo[0], $replyTo[1] ?? null);
        }

        $message->subject($subject);

        foreach ($this->normalizeAttachments($options['attachments'] ?? []) as $attachment) {
            $message->attach($attachment['path'], [
                'as' => $attachment['as'],
                'mime' => $attachment['mime'],
            ]);
        }
    }

    protected function normalizeAttachments($attachments)
    {
        $normalized = [];

        foreach ((array) $attachments as $attachment) {
            if ($attachment instanceof UploadedFile) {
                $normalized[] = [
                    'path' => $attachment->getRealPath(),
                    'as' => $attachment->getClientOriginalName(),
                    'mime' => $attachment->getMimeType(),
                ];
            } elseif (is_array($attachment) && !empty($attachment['path'])) {
                $normalized[] = [
                    'path' => $attachment['path'],
                    'as' => $attachment['as'] ?? basename($attachment['path']),
                    'mime' => $attachment['mime'] ?? null,
                ];
            } elseif (is_string($attachment) && $attachment !== '') {
                $normalized[] = ['path' => $attachment, 'as' => basename($attachment), 'mime' => null];
            }
        }

        return $normalized;
    }

    /**
     * Where salon-bound notifications (new booking, contact message,
     * career application) should go: the routed/default email
     * account, else the Site Settings email (+ secondary as CC).
     */
    public function adminRecipient($serviceKey)
    {
        $account = $this->resolveAccount($serviceKey);
        if ($account && !empty($account->email_address)) {
            return ['to' => $account->email_address, 'cc' => null];
        }

        $site = null;
        try {
            if (Schema::hasTable('site_settings')) {
                $site = \App\Models\Model\SuperAdmin\SiteSetting\SiteSetting::find(1);
            }
        } catch (\Throwable $e) {
            $site = null;
        }

        if ($site) {
            $to = trim((string) ($site->email ?? ''));
            $cc = trim((string) ($site->email_2 ?? ''));
            if ($to !== '' && filter_var($to, FILTER_VALIDATE_EMAIL) !== false) {
                return ['to' => $to, 'cc' => ($cc !== '' && $cc !== $to && filter_var($cc, FILTER_VALIDATE_EMAIL) !== false) ? [$cc] : null];
            }
        }

        return ['to' => $this->fromFor(null)[0], 'cc' => null];
    }

    protected function normalizeValidRecipients($to)
    {
        return array_values(array_filter($this->normalizeRecipients($to), function ($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
        }));
    }

    protected function normalizeRecipients($to)
    {
        if (is_array($to)) {
            $list = [];
            foreach ($to as $item) {
                if (is_array($item)) {
                    $list = array_merge($list, $this->normalizeRecipients($item));
                } elseif (is_string($item) && trim($item) !== '') {
                    // Support comma-separated lists.
                    foreach (explode(',', $item) as $email) {
                        $email = trim($email);
                        if ($email !== '') {
                            $list[] = $email;
                        }
                    }
                }
            }
            return $list;
        }

        return array_values(array_filter(array_map('trim', explode(',', (string) $to))));
    }

    protected function fromFor($account)
    {
        if ($account) {
            return [$account->email_address, $account->sender_name ?: $account->email_address];
        }

        try {
            if (Schema::hasTable('site_settings')) {
                $site = \App\Models\Model\SuperAdmin\SiteSetting\SiteSetting::find(1);
                if ($site && !empty($site->email)) {
                    return [$site->email, $site->title ?: 'RB Hair & Beauty Lounge'];
                }
            }
        } catch (\Throwable $e) {
            // Fall through to mail config below.
        }

        return [
            config('mail.from.address', 'info@rbhairlounge.com.au'),
            config('mail.from.name', 'RB Hair & Beauty Lounge'),
        ];
    }

    protected function defaultSubject($serviceKey)
    {
        return data_get(config('email_services.services'), $serviceKey . '.default_subject')
            ?: 'RB Hair & Beauty Lounge';
    }

    protected function enabledTemplate($serviceKey)
    {
        if (!$this->tablesReady()) {
            return null;
        }

        try {
            return EmailTemplate::where('service_key', $serviceKey)->where('is_enabled', 1)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function createLog($serviceKey, $account, $recipient)
    {
        if (!$this->tablesReady()) {
            return null;
        }

        try {
            return EmailLog::create([
                'service_key' => $serviceKey,
                'email_account_id' => $account ? $account->id : null,
                'recipient' => $recipient,
                'status' => 'pending',
                'attempts' => 1,
            ]);
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function updateLog($log, $status, $subject, $renderedBody, $error = null)
    {
        if (!$log) {
            return;
        }

        try {
            $log->status = $status;
            $log->subject = $subject;
            $log->rendered_subject = $subject;
            if ($renderedBody !== null) {
                $log->rendered_body = $renderedBody;
            }
            $log->error_message = $error ? mb_substr($error, 0, 1000) : null;
            if ($status === 'sent') {
                $log->sent_at = now();
            }
            $this->saveLog($log);
        } catch (\Throwable $e) {
            // Logging must never break the actual send flow.
        }
    }

    protected function saveLog($log)
    {
        try {
            $log->save();
        } catch (\Throwable $e) {
            // Ignore logging failures.
        }
    }

    protected function tablesReady()
    {
        try {
            return Schema::hasTable('email_accounts')
                && Schema::hasTable('email_service_routes')
                && Schema::hasTable('email_templates')
                && Schema::hasTable('email_logs');
        } catch (\Throwable $e) {
            return false;
        }
    }
}
