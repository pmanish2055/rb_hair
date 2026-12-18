<?php

namespace App\Http\Controllers\FrontEnd\Payment;

use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Reservation\Reservation;
use App\Services\Stripe\StripeException;
use App\Services\Stripe\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StripePaymentController extends Controller
{
    public function show($reservation, $token)
    {
        $booking = $this->findBooking($reservation, $token);
        $stripe = new StripeService();

        return view('front-end.payment.appointment', [
            'booking' => $booking,
            'stripeConfigured' => $stripe->configured(),
            'publishableKey' => $stripe->publishableKey(),
            'depositAmount' => $stripe->depositAmount(),
            'paymentCurrency' => strtoupper($stripe->currency()),
            'paymentDescription' => $stripe->description(),
            'intentUrl' => route('appointment.payment.intent', ['reservation' => $booking->id, 'token' => $booking->payment_token], false),
            'confirmUrl' => route('appointment.payment.confirm', ['reservation' => $booking->id, 'token' => $booking->payment_token], false),
        ]);
    }

    public function intent(Request $request, $reservation, $token)
    {
        $booking = $this->findBooking($reservation, $token);
        $stripe = new StripeService();

        if (!$stripe->configured()) {
            return response()->json([
                'message' => 'Online card payment is not available right now. Please pay at the salon or call us.',
            ], 422);
        }

        $amount = $stripe->amountInMinorUnits();
        $currency = $stripe->currency();

        if ($booking->payment_status === 'paid') {
            return response()->json(['paid' => true]);
        }

        // Reuse an existing intent when it still matches the current deposit.
        if (!empty($booking->payment_intent_id)) {
            try {
                $existing = $stripe->retrievePaymentIntent($booking->payment_intent_id);

                if (($existing['status'] ?? null) === 'succeeded'
                    && (string) data_get($existing, 'metadata.reservation_id') === (string) $booking->id) {
                    $stripe->settleReservation($booking, $existing);

                    return response()->json(['paid' => true]);
                }

                $canReuse = in_array($existing['status'] ?? '', [
                    'requires_payment_method',
                    'requires_confirmation',
                    'requires_action',
                ], true)
                    && (int) ($existing['amount'] ?? 0) === $amount
                    && strtolower((string) ($existing['currency'] ?? '')) === $currency
                    && (string) data_get($existing, 'metadata.reservation_id') === (string) $booking->id
                    && !empty($existing['client_secret']);

                if ($canReuse) {
                    return response()->json([
                        'client_secret' => $existing['client_secret'],
                        'publishable_key' => $stripe->publishableKey(),
                        'amount' => $stripe->toMajorUnits($amount, $currency),
                        'currency' => strtoupper($currency),
                        'description' => $stripe->description(),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('Could not reuse Stripe PaymentIntent for reservation ' . $booking->id . ': ' . $e->getMessage());
            }
        }

        try {
            // Stable idempotency key: repeat clicks/retries for the same
            // booking+amount replay the same intent instead of charging twice.
            // A canceled intent replayed under the same key is replaced once.
            $idempotencyKey = 'reservation-' . $booking->id . '-' . $amount . '-' . $currency;
            $intent = $stripe->createPaymentIntent([
                'amount' => $amount,
                'currency' => $currency,
                'automatic_payment_methods[enabled]' => 'true',
                'description' => $stripe->description(),
                'receipt_email' => $booking->email,
                'metadata[reservation_id]' => $booking->id,
                'metadata[customer_name]' => $booking->name,
                'metadata[customer_email]' => $booking->email,
            ], $idempotencyKey);

            if (($intent['status'] ?? null) === 'canceled') {
                $intent = $stripe->createPaymentIntent([
                    'amount' => $amount,
                    'currency' => $currency,
                    'automatic_payment_methods[enabled]' => 'true',
                    'description' => $stripe->description(),
                    'receipt_email' => $booking->email,
                    'metadata[reservation_id]' => $booking->id,
                    'metadata[customer_name]' => $booking->name,
                    'metadata[customer_email]' => $booking->email,
                ], $idempotencyKey . '-' . ($intent['id'] ?? 'retry'));
            }
        } catch (StripeException $e) {
            Log::error('Stripe PaymentIntent creation failed for reservation ' . $booking->id . ': ' . $e->getMessage());

            return response()->json([
                'message' => 'We could not start the card payment right now. Please try again or pay at the salon.',
            ], 422);
        }

        $booking->payment_intent_id = $intent['id'] ?? null;
        $booking->payment_status = 'unpaid';
        $booking->payment_amount = $stripe->depositAmount();
        $booking->payment_currency = strtoupper($currency);
        $booking->save();

        return response()->json([
            'client_secret' => $intent['client_secret'] ?? null,
            'publishable_key' => $stripe->publishableKey(),
            'amount' => $stripe->toMajorUnits($amount, $currency),
            'currency' => strtoupper($currency),
            'description' => $stripe->description(),
        ]);
    }

    public function confirm(Request $request, $reservation, $token)
    {
        $validated = $request->validate([
            'payment_intent_id' => 'required|string|max:255',
        ]);

        $booking = $this->findBooking($reservation, $token);
        $stripe = new StripeService();

        if (!$stripe->configured()) {
            return response()->json([
                'message' => 'Online card payment is not available right now.',
            ], 422);
        }

        try {
            $intent = $stripe->retrievePaymentIntent($validated['payment_intent_id']);
        } catch (StripeException $e) {
            Log::error('Stripe payment verification failed for reservation ' . $booking->id . ': ' . $e->getMessage());

            return response()->json(['message' => 'We could not verify this payment. Please contact the salon.'], 422);
        }

        if ((string) data_get($intent, 'metadata.reservation_id') !== (string) $booking->id) {
            return response()->json(['message' => 'This payment does not belong to this booking.'], 422);
        }

        if (($intent['status'] ?? null) !== 'succeeded') {
            return response()->json([
                'message' => 'Payment has not completed yet.',
                'status' => $intent['status'] ?? 'unknown',
            ], 422);
        }

        if ($booking->payment_status !== 'paid') {
            if (!$stripe->settleReservation($booking, $intent)) {
                return response()->json(['message' => 'This payment could not be verified for this booking. Please contact the salon.'], 422);
            }
            $booking->refresh();
        }

        return response()->json([
            'paid' => true,
            'amount' => $booking->payment_amount,
            'currency' => $booking->payment_currency,
        ]);
    }

    public function webhook(Request $request)
    {
        $stripe = new StripeService();
        $payload = $request->getContent();

        if (!$stripe->verifyWebhookSignature($payload, (string) $request->header('Stripe-Signature'))) {
            return response('Invalid Stripe signature.', 400);
        }

        $event = json_decode($payload, true);
        if (!is_array($event)) {
            return response('Invalid payload.', 400);
        }

        $type = (string) ($event['type'] ?? '');
        $intent = $event['data']['object'] ?? [];

        if (!is_array($intent) || !in_array($type, [
            'payment_intent.succeeded',
            'payment_intent.payment_failed',
            'payment_intent.canceled',
        ], true)) {
            return response('ok', 200);
        }

        $reservationId = data_get($intent, 'metadata.reservation_id');
        if (!$reservationId) {
            return response('ok', 200);
        }

        $booking = Reservation::find($reservationId);
        if (!$booking) {
            return response('ok', 200);
        }

        if ($type === 'payment_intent.succeeded') {
            $stripe->settleReservation($booking, $intent);
        } elseif ($type === 'payment_intent.payment_failed') {
            $intentId = (string) ($intent['id'] ?? '');

            if ($booking->payment_status !== 'paid'
                && $intentId !== ''
                && (string) $booking->payment_intent_id === $intentId) {
                $booking->payment_status = 'failed';
                $booking->save();
            }
        } elseif ($type === 'payment_intent.canceled') {
            $intentId = (string) ($intent['id'] ?? '');

            if ($booking->payment_status !== 'paid'
                && $intentId !== ''
                && (string) $booking->payment_intent_id === $intentId) {
                $booking->payment_status = 'unpaid';
                $booking->payment_intent_id = null;
                $booking->save();
            }
        }

        return response('ok', 200);
    }

    protected function findBooking($reservation, $token): Reservation
    {
        $booking = Reservation::findOrFail($reservation);
        $storedToken = (string) ($booking->payment_token ?? '');

        if ($storedToken === '' || !hash_equals($storedToken, (string) $token)) {
            abort(404);
        }

        return $booking;
    }
}
