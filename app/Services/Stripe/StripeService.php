<?php

namespace App\Services\Stripe;

use App\Models\Model\SuperAdmin\Reservation\Reservation;
use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;
use Illuminate\Support\Facades\Http;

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
        return trim((string) optional($this->settings)->stripe_secret_key);
    }

    public function webhookSecret(): string
    {
        return trim((string) optional($this->settings)->stripe_webhook_secret);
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

    public function configured(): bool
    {
        return $this->enabled()
            && $this->publishableKey() !== ''
            && $this->secretKey() !== ''
            && $this->amountInMinorUnits() >= 50;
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
        $paymentMethod = (string) (data_get($intent, 'payment_method_types.0') ?? 'card');

        $reservation->payment_status = 'paid';
        $reservation->payment_intent_id = (string) ($intent['id'] ?? $reservation->payment_intent_id);
        $reservation->payment_amount = $this->toMajorUnits($minorAmount, $currency);
        $reservation->payment_currency = strtoupper($currency);
        $reservation->payment_method = $paymentMethod;
        $reservation->paid_at = $reservation->paid_at ?: now();
        $reservation->save();

        return true;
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
