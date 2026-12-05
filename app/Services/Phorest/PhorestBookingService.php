<?php

namespace App\Services\Phorest;

use Illuminate\Support\Facades\Log;

class PhorestBookingService
{
    protected $client;

    public function __construct(PhorestClient $client = null)
    {
        $this->client = $client ?: new PhorestClient();
    }

    public function enabled()
    {
        return $this->client->enabled();
    }

    public function testConnection()
    {
        if (!$this->client->enabled()) {
            return ['ok' => false, 'message' => 'Phorest is not configured. Add Business ID, Branch ID, Username and Password.'];
        }
        $res = $this->client->get("business/{$this->client->businessId()}/branch");
        if ($res['ok']) {
            return ['ok' => true, 'message' => 'Connected to Phorest successfully.', 'data' => $res['body']];
        }
        return ['ok' => false, 'message' => 'Phorest connection failed (HTTP ' . $res['status'] . ').', 'data' => $res['body']];
    }

    public function findOrCreateClient(array $data)
    {
        $biz = $this->client->businessId();
        $email = trim($data['email'] ?? '');
        $phone = trim($data['number'] ?? $data['phone'] ?? '');
        $name = trim($data['name'] ?? '');
        $firstName = $name;
        $lastName = '';
        if (strpos($name, ' ') !== false) {
            $parts = preg_split('/\s+/', $name, 2);
            $firstName = $parts[0];
            $lastName = $parts[1] ?? '';
        }

        // Try find by email then phone
        if ($email !== '') {
            $found = $this->client->get("business/{$biz}/client", ['email' => $email, 'size' => 1]);
            $client = $this->extractFirstClient($found);
            if ($client) return ['ok' => true, 'client' => $client, 'created' => false];
        }
        if ($phone !== '') {
            $found = $this->client->get("business/{$biz}/client", ['phone' => $phone, 'size' => 1]);
            $client = $this->extractFirstClient($found);
            if ($client) return ['ok' => true, 'client' => $client, 'created' => false];
        }

        $payload = array_filter([
            'firstName' => $firstName ?: 'Website',
            'lastName' => $lastName ?: 'Booking',
            'email' => $email ?: null,
            'mobile' => $phone ?: null,
            'phone' => $phone ?: null,
            'notes' => 'Created from website booking form',
        ], function ($v) { return $v !== null && $v !== ''; });

        $created = $this->client->post("business/{$biz}/client", $payload);
        if ($created['ok']) {
            return ['ok' => true, 'client' => $created['body'], 'created' => true];
        }

        return ['ok' => false, 'message' => 'Unable to create/find Phorest client', 'data' => $created['body'], 'status' => $created['status']];
    }

    protected function extractFirstClient($response)
    {
        if (!$response['ok']) return null;
        $body = $response['body'];
        if (isset($body['_embedded']['clients'][0])) return $body['_embedded']['clients'][0];
        if (isset($body['clients'][0])) return $body['clients'][0];
        if (isset($body['clientId'])) return $body;
        return null;
    }

    /**
     * Attempt to create a Phorest booking.
     * $payload expects: client info + booking_date + booking_time + booking_time_to + optional phorest_service_id/phorest_staff_id.
     */
    public function createBooking(array $data)
    {
        if (!$this->enabled()) {
            return ['ok' => false, 'skipped' => true, 'message' => 'Phorest not enabled/configured.'];
        }

        $clientResult = $this->findOrCreateClient($data);
        if (empty($clientResult['ok'])) {
            return $clientResult;
        }
        $client = $clientResult['client'];
        $clientId = $client['clientId'] ?? null;
        if (!$clientId) {
            return ['ok' => false, 'message' => 'Phorest client ID missing.', 'data' => $client];
        }

        $biz = $this->client->businessId();
        $branch = $this->client->branchId();
        $serviceId = $data['phorest_service_id'] ?? null;
        $staffId = $data['phorest_staff_id'] ?? null;
        $startTime = $this->formatDateTime($data['booking_date'] ?? null, $data['booking_time'] ?? null);
        $endTime = $this->formatDateTime($data['booking_date'] ?? null, $data['booking_time_to'] ?? null);

        // If we don't have service/staff mapping, record client sync but skip booking creation.
        if (!$serviceId || !$staffId || !$startTime) {
            Log::info('Phorest client synced but booking not created (missing mapping/time).', [
                'clientId' => $clientId, 'serviceId' => $serviceId, 'staffId' => $staffId, 'startTime' => $startTime
            ]);
            return [
                'ok' => true,
                'partial' => true,
                'message' => 'Client synced to Phorest. Booking was not auto-created because Phorest service/staff mapping is missing.',
                'client_id' => $clientId,
            ];
        }

        $bookingPayload = [
            'clientId' => $clientId,
            'appointments' => [[
                'clientId' => $clientId,
                'serviceId' => $serviceId,
                'staffId' => $staffId,
                'startTime' => $startTime,
                'endTime' => $endTime,
            ]],
            'note' => $data['content'] ?? $data['body_message'] ?? 'Website booking',
        ];

        $res = $this->client->post("business/{$biz}/branch/{$branch}/booking", $bookingPayload);
        if ($res['ok']) {
            return ['ok' => true, 'message' => 'Booking created in Phorest.', 'client_id' => $clientId, 'data' => $res['body']];
        }

        return ['ok' => false, 'message' => 'Phorest booking creation failed.', 'client_id' => $clientId, 'status' => $res['status'], 'data' => $res['body']];
    }

    protected function formatDateTime($date, $time)
    {
        if (empty($date) || empty($time)) return null;
        try {
            $dt = \Carbon\Carbon::parse(trim($date) . ' ' . trim($time));
            // Phorest expects ISO-8601; keep local wall time string.
            return $dt->format('Y-m-d\TH:i:s.000\Z');
        } catch (\Exception $e) {
            return null;
        }
    }
}
