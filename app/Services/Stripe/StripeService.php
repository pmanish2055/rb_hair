<?php

namespace App\Services\Stripe;

use App\Models\Model\SuperAdmin\Reservation\Reservation;
use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StripeService
{
    /**
     * Currencies that Stripe treats as zero-decimal.
     */
    protected const ZERO_DECIMAL_CURRENCIES = [
        'bif', 'clp', 'djf', 'gnf', 'jpy', 'kmf', 'krw', 'mga', 'pyg',
        'rwf', 'ugx', 'vnd', 'vuv', 'xaf', 'xof', 'xpf',
    ];

    /**
     * Currencies that Stripe treats as three-decimal.
     */
    protected const THREE_DECIMAL_CURRENCIES = ['bhd', 'jod', 'kwd', 'omr', 'tnd'];

    protected ?SiteSetting $settings;

    public function __construct(?SiteSetting $settings = null)
    {
        $this->settings = $settings ?: SiteSetting::find(1);
    }

    public function settings(): ?SiteSetting
    {
        return $this->settings;
    }

    public function enabled(): bool
    {
        return $this->settings && (string) $this->settings->stripe_enabled === 'yes';
    }

    public function publishableKey(): string
    {
        return trim((string) optional($this->settings)->stripe_publishable_key);
    }

    public function secretKey(): string
    {
        try {
            return trim((string) optional($this->settings)->stripe_secret_key);
        } catch (\Throwable $e) {
            // Stored value is not a valid encrypted payload (e.g. set
            // directly in the database); fall back to the raw value.
            $raw = $this->settings ? ($this->settings->getRawOriginal('stripe_secret_key') ?? '') : '';

            return trim((string) $raw);
        }
    }

    public function webhookSecret(): string
    {
        try {
            return trim((string) optional($this->settings)->stripe_webhook_secret);
        } catch (\Throwable $e) {
            $raw = $this->settings ? ($this->settings->getRawOriginal('stripe_webhook_secret') ?? '') : '';

            return trim((string) $raw);
        }
    }

    public function currency(): string
    {
        $currency = strtolower(trim((string) optional($this->settings)->stripe_currency));

        return $currency !== '' ? $currency : 'aud';
    }

    public function depositAmount(): float
    {
        return round((float) optional($this->settings)->stripe_deposit_amount, 2);
    }

    public function description(): string
    {
        $description = trim((string) optional($this->settings)->stripe_description);

        return $description !== '' ? $description : 'Appointment deposit';
    }

    public function amountInMinorUnits(?float $amount = null): int
    {
        $amount = $amount === null ? $this->depositAmount() : $amount;
        $currency = $this->currency();

        if (in_array($currency, self::ZERO_DECIMAL_CURRENCIES, true)) {
            return (int) round($amount);
        }

        if (in_array($currency, self::THREE_DECIMAL_CURRENCIES, true)) {
            return (int) round($amount * 1000);
        }

        return (int) round($amount * 100);
    }

    public function toMajorUnits(int $amount, ?string $currency = null): float
    {
        $currency = strtolower($currency ?: $this->currency());

        if (in_array($currency, self::ZERO_DECIMAL_CURRENCIES, true)) {
            return (float) $amount;
        }

        if (in_array($currency, self::THREE_DECIMAL_CURRENCIES, true)) {
            return round($amount / 1000, 3);
        }

        return round($amount / 100, 2);
    }

    public function mode(): string
    {
        $mode = strtolower(trim((string) optional($this->settings)->stripe_mode));

        return $mode === 'live' ? 'live' : 'test';
    }

    /**
     * Extract the mode ("test"/"live") encoded in a Stripe key, if any.
     * Accepts publishable (pk_), secret (sk_) and restricted (rk_) keys.
     */
    public static function keyMode(?string $key): ?string
    {
        if (is_string($key) && preg_match('/^(?:pk|sk|rk)_(test|live)_/', trim($key), $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Human-readable configuration problems (never includes key material).
     *
     * @return array<int, string>
     */
    public function configurationProblems(): array
    {
        $problems = [];

        if ($this->publishableKey() === '') {
            $problems[] = 'Publishable key is not set.';
        } elseif (($keyMode = self::keyMode($this->publishableKey())) === null) {
            $problems[] = 'Publishable key does not look like a Stripe publishable key (it should start with pk_test_ or pk_live_).';
        } elseif ($keyMode !== $this->mode()) {
            $problems[] = 'Publishable key is for ' . $keyMode . ' mode but Stripe Mode is "' . $this->mode() . '". Use matching keys.';
        }

        if ($this->secretKey() === '') {
            $problems[] = 'Secret key is not set.';
        } elseif (($keyMode = self::keyMode($this->secretKey())) === null) {
            $problems[] = 'Secret key does not look like a Stripe secret key (it should start with sk_test_ or sk_live_).';
        } elseif ($keyMode !== $this->mode()) {
            $problems[] = 'Secret key is for ' . $keyMode . ' mode but Stripe Mode is "' . $this->mode() . '". Use matching keys.';
        }

        if ($this->amountInMinorUnits() < 50) {
            $problems[] = 'Deposit amount is too low or not set — ' . strtoupper($this->currency()) . ' '
                . $this->toMajorUnits(50, $this->currency()) . ' minimum is required by Stripe.';
        }

        return $problems;
    }

    /**
     * Verify a secret key against the real Stripe API (lightweight balance
     * lookup; creates no charges). Uses the given key or the saved one.
     *
     * @return array{ok: bool, message: string}
     */
    public function testConnection(?string $secret = null): array
    {
        $secret = $secret !== null && trim($secret) !== '' ? trim($secret) : $this->secretKey();
        if ($secret === '') {
            return ['ok' => false, 'message' => 'Enter a Stripe secret key first, then test the connection.'];
        }

        $keyMode = self::keyMode($secret);
        if ($keyMode === null) {
            return ['ok' => false, 'message' => 'That does not look like a Stripe secret key — it should start with sk_test_ or sk_live_.'];
        }

        if ($keyMode !== $this->mode()) {
            return ['ok' => false, 'message' => 'This is a ' . $keyMode . ' secret key but Stripe Mode is "' . $this->mode() . '". Switch the mode or paste the matching key.'];
        }

        try {
            $response = Http::withToken($secret)
                ->acceptJson()
                ->timeout(15)
                ->get('https://api.stripe.com/v1/balance');
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Could not reach Stripe. Check the server internet connection and try again.'];
        }

        if ($response->successful()) {
            $liveMode = data_get($response->json(), 'livemode');

            return [
                'ok' => true,
                'message' => 'Connected to Stripe successfully'
                    . ($liveMode === true ? ' (live mode)' : ($liveMode === false ? ' (test mode)' : '')) . '.',
            ];
        }

        if ($response->status() === 401) {
            return ['ok' => false, 'message' => 'Stripe rejected the secret key. Check that it is complete and belongs to the selected mode.'];
        }

        return ['ok' => false, 'message' => (string) data_get($response->json(), 'error.message', 'Stripe rejected the secret key (HTTP ' . $response->status() . ').')];
    }

    public function configured(): bool
    {
        return $this->enabled()
            && $this->configurationProblems() === [];
    }

    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function createPaymentIntent(array $params, ?string $idempotencyKey = null): array
    {
        $headers = [];
        if ($idempotencyKey) {
            $headers['Idempotency-Key'] = $idempotencyKey;
        }

        return $this->request('post', 'payment_intents', $params, $headers);
    }

    /**
     * @return array<string, mixed>
     */
    public function retrievePaymentIntent(string $intentId): array
    {
        return $this->request('get', 'payment_intents/' . rawurlencode($intentId));
    }

    /**
     * Mark a reservation paid from a verified Stripe PaymentIntent.
     *
     * @param array<string, mixed> $intent
     */
    public function settleReservation(Reservation $reservation, array $intent): bool
    {
        if (($intent['status'] ?? null) !== 'succeeded') {
            return false;
        }

        if ((string) data_get($intent, 'metadata.reservation_id') !== (string) $reservation->id) {
            return false;
        }

        $currency = strtolower((string) ($intent['currency'] ?? $this->currency()));
        $minorAmount = (int) ($intent['amount_received'] ?? $intent['amount'] ?? 0);
        if ($minorAmount <= 0) {
            return false;
        }
        $paymentMethod = (string) (data_get($intent, 'payment_method_types.0') ?? 'card');

        $wasPaid = ($reservation->payment_status ?? null) === 'paid';

        $reservation->payment_status = 'paid';
        $reservation->payment_intent_id = (string) ($intent['id'] ?? $reservation->payment_intent_id);
        $reservation->payment_amount = $this->toMajorUnits($minorAmount, $currency);
        $reservation->payment_currency = strtoupper($currency);
        $reservation->payment_method = $paymentMethod;
        $reservation->paid_at = $reservation->paid_at ?: now();
        $reservation->save();

        if (!$wasPaid) {
            $this->notifyPaymentReceived($reservation);
        }

        return true;
    }

    /**
     * Best-effort payment confirmation email. Never fails settlement:
     * a mail problem is logged and the payment stays recorded.
     */
    protected function notifyPaymentReceived(Reservation $reservation): void
    {
        if (empty($reservation->email)) {
            return;
        }

        try {
            app(\App\Services\Email\EmailService::class)->send('payment_notification', $reservation->email, [
                'customer_name' => $reservation->name,
                'name' => $reservation->name,
                'email' => $reservation->email,
                'amount' => number_format((float) $reservation->payment_amount, 2),
                'currency' => $reservation->payment_currency,
                'payment_reference' => $reservation->payment_intent_id,
                'invoice_number' => 'Booking #' . $reservation->id,
                'booking_date' => $reservation->booking_date,
                'booking_time' => $reservation->booking_time,
            ], [
                'subject' => 'Payment received — Booking #' . $reservation->id,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Payment notification email failed for reservation ' . $reservation->id . ': ' . $e->getMessage());
        }
    }

    /**
     * Verify the Stripe-Signature header against the configured webhook secret.
     */
    public function verifyWebhookSignature(string $payload, string $signatureHeader, int $tolerance = 300): bool
    {
        $secret = $this->webhookSecret();
        if ($secret === '' || $signatureHeader === '') {
            return false;
        }

        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $signatureHeader) as $part) {
            $pair = explode('=', trim($part), 2);
            if (count($pair) !== 2) {
                continue;
            }

            [$key, $value] = $pair;
            if ($key === 't') {
                $timestamp = (int) $value;
            } elseif ($key === 'v1' && $value !== '') {
                $signatures[] = $value;
            }
        }

        if (!$timestamp || empty($signatures)) {
            return false;
        }

        if ($tolerance > 0 && abs(time() - $timestamp) > $tolerance) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<string, mixed> $params
     * @param array<string, string> $headers
     * @return array<string, mixed>
     */
    protected function request(string $method, string $path, array $params = [], array $headers = []): array
    {
        $secret = $this->secretKey();
        if ($secret === '') {
            throw new StripeException('Stripe secret key is not configured.');
        }

        $url = 'https://api.stripe.com/v1/' . $path;

        try {
            $request = Http::withToken($secret)
                ->acceptJson()
                ->timeout(25)
                ->withHeaders($headers);

            $response = $method === 'get'
                ? $request->get($url, $params)
                : $request->asForm()->post($url, $params);
        } catch (\Throwable $e) {
            throw new StripeException('Could not connect to Stripe. Please try again.', 0, $e);
        }

        if ($response->failed()) {
            $message = (string) data_get($response->json(), 'error.message', 'Stripe request failed.');

            throw new StripeException($message, $response->status());
        }

        $payload = $response->json();

        return is_array($payload) ? $payload : [];
    }
}
