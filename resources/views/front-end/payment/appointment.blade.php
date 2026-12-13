@extends('layouts.front-end.stitch', ['pagetitle' => 'Secure Your Booking'])
@section('content')
@php
  $isPaid = ($booking->payment_status ?? 'unpaid') === 'paid';
  $phone = $site_data->tel_no ?? '(02) 8065 4661';
  $phoneHref = 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
  $serviceLabel = $booking->sub_categories ?: ($booking->categories ?: 'Salon service');
  $bookingDate = $booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('D, d M Y') : '—';
  $amountLabel = $paymentCurrency . ' ' . number_format((float) $depositAmount, 2);
@endphp

<section class="no-reveal w-full py-12 lg:py-20" style="background:linear-gradient(180deg,#F7F4EC 0%,#FBF8F1 100%);">
  <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8">
    <div class="text-center mb-10 lg:mb-12">
      <span class="inline-flex items-center gap-3 text-[10px] sm:text-[11px] uppercase tracking-[0.24em] font-semibold" style="color:#145C39;font-family:'Poppins',sans-serif;">
        <span aria-hidden="true" class="h-px w-7" style="background-color:#D6C5A5;"></span>
        Secure Your Booking
        <span aria-hidden="true" class="h-px w-7" style="background-color:#D6C5A5;"></span>
      </span>
      <h1 class="mt-4 mb-3" style="color:#145C39;">{{ $isPaid ? 'Payment Received' : ($stripeConfigured ? 'Complete Your Deposit' : 'Booking Received') }}</h1>
      <p class="text-center text-[14.5px] sm:text-[15.5px] leading-[1.8] max-w-xl mx-auto" style="color:#655D53;">
        @if($isPaid)
          Thank you — your deposit has been received and your booking is secured.
        @elseif($stripeConfigured)
          Your appointment request is saved. Pay the deposit below to secure your time with us.
        @else
          Your appointment request has been saved. Online card payment is not available right now.
        @endif
      </p>
    </div>

    @if(session()->has('message'))
      <div class="mb-8 rounded-xl border px-5 py-4 text-[13.5px] text-left" style="background:#ffffff;border-color:#D6C5A5;color:#145C39;">
        {{ session()->get('message') }}
      </div>
    @endif

    @if($isPaid)
      <div class="mx-auto max-w-2xl rounded-[24px] bg-white p-7 sm:p-10 text-center shadow-[0_20px_55px_rgba(20,92,57,0.12)]" style="border:1px solid #EAE2D2;">
        <span class="inline-flex h-16 w-16 items-center justify-center rounded-full" style="background:#EAF7EF;color:#0F9948;">
          <span class="material-symbols-outlined text-[36px]" style="font-variation-settings:'FILL' 1;" aria-hidden="true">check_circle</span>
        </span>
        <h2 class="mt-5 mb-2" style="color:#145C39;">You're all set</h2>
        <p class="text-center text-[14px] leading-[1.8] mb-6" style="color:#655D53;">
          A deposit of <strong>{{ $booking->payment_currency ?: $paymentCurrency }} {{ number_format((float) ($booking->payment_amount ?? $depositAmount), 2) }}</strong> has been paid for booking #{{ $booking->id }}.
        </p>
        <div class="rounded-xl p-5 text-left text-[13.5px] space-y-2.5" style="background:#F7F4EC;color:#292D29;">
          <div class="flex justify-between gap-4"><span style="color:#655D53;">Service</span><span class="font-semibold text-right">{{ $serviceLabel }}</span></div>
          <div class="flex justify-between gap-4"><span style="color:#655D53;">Date</span><span class="font-semibold text-right">{{ $bookingDate }}</span></div>
          <div class="flex justify-between gap-4"><span style="color:#655D53;">Time</span><span class="font-semibold text-right">{{ $booking->booking_time }}{{ $booking->booking_time_to ? ' – ' . $booking->booking_time_to : '' }}</span></div>
          @if($booking->paid_at)
            <div class="flex justify-between gap-4"><span style="color:#655D53;">Paid</span><span class="font-semibold text-right">{{ \Carbon\Carbon::parse($booking->paid_at)->format('d M Y, g:i A') }}</span></div>
          @endif
        </div>
        <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
          <a href="{{ route('home.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F9948] px-7 py-3.5 min-h-[48px] text-[11px] uppercase tracking-[0.16em] font-semibold text-white">
            Back to Home
            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="{{ $phoneHref }}" class="inline-flex items-center gap-2 text-[12px] uppercase tracking-[0.12em] font-semibold" style="color:#145C39;">
            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">call</span>
            {{ $phone }}
          </a>
        </div>
      </div>
    @elseif(!$stripeConfigured)
      <div class="mx-auto max-w-2xl rounded-[24px] bg-white p-7 sm:p-10 text-center shadow-[0_20px_55px_rgba(20,92,57,0.10)]" style="border:1px solid #EAE2D2;">
        <span class="inline-flex h-14 w-14 items-center justify-center rounded-full" style="background:#FFF8E1;color:#8A6D00;">
          <span class="material-symbols-outlined text-[30px]" aria-hidden="true">info</span>
        </span>
        <h2 class="mt-5 mb-3" style="color:#145C39;">Online payment is unavailable</h2>
        <p class="text-center text-[14px] leading-[1.8] mb-6" style="color:#655D53;">
          Your appointment request is saved. Please pay the deposit at the salon or call us to complete it.
        </p>
        <a href="{{ $phoneHref }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#0F9948] px-7 py-3.5 min-h-[48px] text-[11px] uppercase tracking-[0.16em] font-semibold text-white">
          <span class="material-symbols-outlined text-[17px]" aria-hidden="true">call</span>
          Call {{ $phone }}
        </a>
      </div>
    @else
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        <div class="lg:col-span-5 rounded-[22px] bg-white p-6 sm:p-8 shadow-[0_16px_45px_rgba(20,92,57,0.09)]" style="border:1px solid #EAE2D2;">
          <span class="text-[10px] uppercase tracking-[0.2em] font-semibold" style="color:#0F9948;font-family:'Poppins',sans-serif;">Booking Summary</span>
          <h2 class="mt-2 mb-5" style="color:#145C39;">#{{ $booking->id }}</h2>
          <div class="space-y-3.5 text-[13.5px]" style="color:#292D29;">
            <div class="flex justify-between gap-4"><span style="color:#655D53;">Name</span><span class="font-semibold text-right">{{ $booking->name }}</span></div>
            <div class="flex justify-between gap-4"><span style="color:#655D53;">Service</span><span class="font-semibold text-right">{{ \Illuminate\Support\Str::limit($serviceLabel, 70) }}</span></div>
            <div class="flex justify-between gap-4"><span style="color:#655D53;">Date</span><span class="font-semibold text-right">{{ $bookingDate }}</span></div>
            <div class="flex justify-between gap-4"><span style="color:#655D53;">Time</span><span class="font-semibold text-right">{{ $booking->booking_time }}{{ $booking->booking_time_to ? ' – ' . $booking->booking_time_to : '' }}</span></div>
          </div>
          <div class="mt-6 pt-5 flex items-center justify-between gap-4" style="border-top:1px solid #F1EBDF;">
            <span class="text-[12px] uppercase tracking-[0.12em] font-semibold" style="color:#145C39;font-family:'Poppins',sans-serif;">Deposit due</span>
            <span class="font-headline-sm text-[24px]" style="color:#0F9948;">{{ $amountLabel }}</span>
          </div>
          <p class="mt-4 text-left text-[12px] leading-relaxed" style="color:#655D53;">
            {{ $paymentDescription }}. The remaining balance is paid at the salon.
          </p>
        </div>

        <div class="lg:col-span-7 rounded-[22px] bg-white p-6 sm:p-8 shadow-[0_16px_45px_rgba(20,92,57,0.09)]" style="border:1px solid #EAE2D2;">
          <div class="flex items-center gap-2 mb-1">
            <span class="material-symbols-outlined text-[20px]" style="color:#0F9948;" aria-hidden="true">lock</span>
            <h2 style="color:#145C39;">Pay by Card</h2>
          </div>
          <p class="text-left text-[12.5px] leading-relaxed mb-6" style="color:#655D53;">
            Payments are processed securely by Stripe. Your card details never touch our server.
          </p>

          <form id="stripe-payment-form" novalidate>
            <span class="block text-[12px] font-semibold mb-2" style="color:#292D29;font-family:'Poppins',sans-serif;">Card Details</span>
            <div id="stripe-card-element" class="rounded-xl px-4 py-4" style="background:#FBF8F1;border:1px solid #D6C5A5;"></div>
            <div id="stripe-card-errors" class="hidden mt-3 rounded-lg px-4 py-3 text-[12.5px]" style="background:#FEF2F2;border:1px solid #FECACA;color:#B91C1C;" role="alert"></div>

            <button type="submit" id="stripe-pay-button" class="mt-6 w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#0F9948] px-7 py-4 min-h-[52px] text-[12px] uppercase tracking-[0.16em] font-semibold text-white shadow-[0_12px_28px_rgba(15,153,72,0.24)] transition-all duration-300 hover:-translate-y-px disabled:opacity-60 disabled:hover:translate-y-0">
              <span id="stripe-pay-label">Pay {{ $amountLabel }}</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </button>

            <p class="mt-4 text-center text-[11px] leading-relaxed" style="color:#655D53;">
              By paying you agree to our booking and cancellation policy. Deposits are non-refundable within 24 hours of your appointment.
            </p>
          </form>

          <div class="mt-5 pt-5 text-center" style="border-top:1px solid #F1EBDF;">
            <a href="{{ route('home.index') }}" class="text-[11px] uppercase tracking-[0.12em] font-semibold" style="color:#145C39;">Pay at the salon instead</a>
          </div>
        </div>
      </div>
    @endif
  </div>
</section>
@endsection

@section('page-specific-scripts')
@if(!$isPaid && $stripeConfigured)
<script src="https://js.stripe.com/v3/"></script>
<script>
(function () {
  var publishableKey = @json($publishableKey);
  var intentUrl = @json($intentUrl);
  var confirmUrl = @json($confirmUrl);
  var csrfToken = @json(csrf_token());
  var customerName = @json($booking->name);
  var customerEmail = @json($booking->email);

  var form = document.getElementById('stripe-payment-form');
  var payButton = document.getElementById('stripe-pay-button');
  var payLabel = document.getElementById('stripe-pay-label');
  var errorBox = document.getElementById('stripe-card-errors');
  var originalLabel = payLabel ? payLabel.textContent : 'Pay deposit';
  var card = null;

  function showError(message) {
    if (!errorBox) return;
    if (!message) {
      errorBox.classList.add('hidden');
      errorBox.textContent = '';
      return;
    }
    errorBox.textContent = message;
    errorBox.classList.remove('hidden');
  }

  function setBusy(busy) {
    if (payButton) payButton.disabled = busy;
    if (payLabel) payLabel.textContent = busy ? 'Processing…' : originalLabel;
  }

  if (!form || !window.Stripe) {
    showError('Secure payments could not load. Please refresh the page or pay at the salon.');
    if (payButton) payButton.disabled = true;
    return;
  }

  var stripe = window.Stripe(publishableKey);
  var elements = stripe.elements();
  card = elements.create('card', {
    hidePostalCode: false,
    style: {
      base: {
        fontFamily: "'Poppins', sans-serif",
        fontSize: '15px',
        color: '#292D29',
        '::placeholder': { color: '#8A8175' }
      },
      invalid: { color: '#B91C1C', iconColor: '#B91C1C' }
    }
  });
  card.mount('#stripe-card-element');
  card.on('change', function (event) {
    showError(event.error ? event.error.message : '');
  });

  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    showError('');
    setBusy(true);

    try {
      var intentResponse = await fetch(intentUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        }
      });
      var intentData = await intentResponse.json().catch(function () { return {}; });

      if (!intentResponse.ok) {
        throw new Error(intentData.message || 'Could not start the card payment. Please try again.');
      }

      if (intentData.paid) {
        window.location.reload();
        return;
      }

      if (!intentData.client_secret) {
        throw new Error('Stripe did not return a payment reference. Please try again.');
      }

      var result = await stripe.confirmCardPayment(intentData.client_secret, {
        payment_method: {
          card: card,
          billing_details: {
            name: customerName,
            email: customerEmail
          }
        }
      });

      if (result.error) {
        throw new Error(result.error.message || 'Your card could not be charged.');
      }

      if (!result.paymentIntent || result.paymentIntent.status !== 'succeeded') {
        throw new Error('Payment was not completed. Please try again.');
      }

      var confirmResponse = await fetch(confirmUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ payment_intent_id: result.paymentIntent.id })
      });
      var confirmData = await confirmResponse.json().catch(function () { return {}; });

      if (!confirmResponse.ok) {
        throw new Error(confirmData.message || 'Your payment succeeded but we could not update the booking. Please call the salon.');
      }

      window.location.reload();
    } catch (error) {
      showError(error.message || 'Something went wrong. Please try again.');
      setBusy(false);
    }
  });
})();
</script>
@endif
@endsection
