
@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Appointment'])

@section('content')

@php
    $phone = $site_data->tel_no ?? '(02) 8065 4661';
    $phoneHref = $phone
        ? 'tel:' . preg_replace('/[^0-9+]/', '', $phone)
        : '#';

    $hours = $site_data->open_hours ?? 'Monday – Sunday: 9:30 AM – 6:30 PM';

    $initialStylist = old('stylist', optional($stafs->first())->id);

    $initialStylistName = optional(
        $stafs->firstWhere('id', $initialStylist)
    )->name ?? '—';

    // Restore the appropriate wizard step after validation errors.
    if ($errors->hasAny(['categories', 'sub_categories', 'stylist'])) {
        $initialStep = 1;
    } elseif ($errors->hasAny([
        'booking_date',
        'booking_time',
        'booking_time_to'
    ])) {
        $initialStep = 2;
    } else {
        $initialStep = 1;
    }
@endphp

<div class="booking-page">
    @include('front-end.banner.section', ['page' => 'appointment', 'anchor' => 'page_top'])

    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <section class="booking-hero">
        <div class="booking-container">

            <span class="booking-eyebrow">
                {{ optional($staticContents['appointment']['hero'] ?? null)->eyebrow ?? 'RB HAIR & BEAUTY LOUNGE' }}
            </span>

            <h1>{{ optional($staticContents['appointment']['hero'] ?? null)->title ?? 'Book Your Appointment' }}</h1>

            <p class="booking-hero-description">
                {{ optional($staticContents['appointment']['hero'] ?? null)->subtitle ?? 'A little time for yourself. Choose your treatment and let us take care of the rest.' }}
            </p>

            <div class="booking-contact-info">

                <span>
                    <span class="material-symbols-outlined">schedule</span>
                    {{ $hours }}
                </span>

                @if($phone)
                    <a href="{{ $phoneHref }}">
                        <span class="material-symbols-outlined">call</span>
                        {{ $phone }}
                    </a>
                @endif

            </div>

        </div>
    </section>


    <!-- =====================================================
         BOOKING CONTENT
    ====================================================== -->

    <section class="booking-main">

        <div class="booking-container">

            <!-- SUCCESS MESSAGE -->

            
@if(session()->has('message'))
    <div class="booking-alert booking-success">
        <span class="material-symbols-outlined">
            check_circle
        </span>

        <div>
            <strong>Appointment Request Received!</strong>

            <p>
                Thank you for choosing RB Hair &amp; Beauty Lounge.
                Your appointment request has been received successfully.
                Our team will contact you shortly to confirm your booking.
            </p>

            <small>
                We look forward to welcoming you!
            </small>
        </div>
    </div>
@endif


            <!-- ERROR MESSAGE -->

            @if(session()->has('error'))
                <div class="booking-alert booking-error">
                    {{ session()->get('error') }}
                </div>
            @endif


            <!-- EXISTING BOOKING SEARCH -->

            <div class="existing-booking">

                <span>Already have an appointment?</span>

                <button
                    type="button"
                    id="toggleBookingSearch"
                >
                    Find my booking
                    <span class="material-symbols-outlined">
                        keyboard_arrow_down
                    </span>
                </button>

            </div>

            <div id="old-booking-wrap" class="booking-search-box hidden">

                <form
                    action="{{ route('book-id.search') }}"
                    method="post"
                    class="booking-search-form"
                >

                    {!! csrf_field() !!}

                    <div class="booking-field">
                        <label for="phone_no">
                            Booking Phone Number
                        </label>

                        <input
                            type="text"
                            id="phone_no"
                            name="phone_no"
                            placeholder="Enter your booking phone number"
                        >
                    </div>

                    <button type="submit" class="booking-btn">
                        Search Booking
                    </button>

                </form>

            </div>


            <!-- =================================================
                 BOOKING FORM
            ================================================== -->

            <form
                method="POST"
                action="{{ route('book-appointment.mail') }}"
                id="reserve"
                novalidate
            >

                {!! csrf_field() !!}

                <input type="hidden" name="booking_type" value="new">

                <input
                    type="hidden"
                    id="stylist"
                    name="stylist"
                    value="{{ $initialStylist }}"
                >

                <input
                    type="hidden"
                    id="stylist_id"
                    value="{{ $initialStylist }}"
                >


                <div class="booking-layout">

                    <!-- =========================================
                         LEFT: BOOKING WIZARD
                    ========================================== -->

                    <div class="booking-wizard-column">


                        <!-- WIZARD PROGRESS -->

                        <div class="wizard-progress">

                            <div class="wizard-progress-item active" data-progress="1">

                                <div class="wizard-step-circle">
                                    <span>01</span>
                                    <span class="material-symbols-outlined">
                                        check
                                    </span>
                                </div>

                                <div class="wizard-progress-text">
                                    <strong>Services</strong>
                                    <small>Choose your treatment</small>
                                </div>

                            </div>


                            <div class="wizard-progress-line"></div>


                            <div class="wizard-progress-item" data-progress="2">

                                <div class="wizard-step-circle">
                                    <span>02</span>
                                    <span class="material-symbols-outlined">
                                        check
                                    </span>
                                </div>

                                <div class="wizard-progress-text">
                                    <strong>Schedule</strong>
                                    <small>Date &amp; time</small>
                                </div>

                            </div>


                            <div class="wizard-progress-line"></div>


                            <div class="wizard-progress-item" data-progress="3">

                                <div class="wizard-step-circle">
                                    <span>03</span>
                                    <span class="material-symbols-outlined">
                                        check
                                    </span>
                                </div>

                                <div class="wizard-progress-text">
                                    <strong>Details</strong>
                                    <small>Your information</small>
                                </div>

                            </div>

                        </div>


                        <!-- =====================================
                             STEP 1: SERVICES & STYLIST
                        ====================================== -->

                        <div class="wizard-panel" data-step-panel="1">

                            <div class="booking-card">

                                <div class="step-heading">

                                    <span class="step-label">
                                        STEP 01
                                    </span>

                                    <h2>Let's Start With Your Style</h2>

                                    <p>
                                        Select the treatments you'd love
                                        and choose your preferred stylist.
                                    </p>

                                </div>


                                <!-- SERVICES -->

                                <div class="booking-section-heading">

                                    <h3>Select Your Services</h3>

                                    <span class="required-label">
                                        Required *
                                    </span>

                                </div>

                                <div class="service-instructions">

                                    <p>
                                        <strong>01.</strong>
                                        Choose a main service category.
                                    </p>

                                    <p>
                                        <strong>02.</strong>
                                        Select the specific treatment
                                        under that category.
                                    </p>

                                </div>

                                <p
                                    id="service-help"
                                    class="service-help"
                                >
                                    Please select at least one main
                                    category and one specific treatment.
                                </p>


                                <div class="services-selection">

                                    {!! \App\Helpers\TreeHelper::mainAgainCat(
                                        $name = 'categories[]',
                                        $subname = 'sub_categories[]',
                                        $table = 'service_categories',
                                        $base_id = 0,
                                        $terms = null,
                                        $order_by = 'order',
                                        $order = 'asc',
                                    ) !!}

                                </div>

                                <span
                                    class="field-error"
                                    data-field="categories"
                                >
                                    {{ $errors->first('categories') }}
                                </span>

                                <span
                                    class="field-error"
                                    data-field="sub_categories"
                                >
                                    {{ $errors->first('sub_categories') }}
                                </span>
                             
                                                       
                                <!-- STEP 1 BUTTON -->

                                <div class="wizard-actions wizard-actions-end">

                                    <button
                                        type="button"
                                        class="booking-btn"
                                        onclick="goToStep(2)"
                                    >
                                        Continue to Schedule

                                        <span class="material-symbols-outlined">
                                            arrow_forward
                                        </span>
                                    </button>

                                </div>

                            </div>

                        </div>


                        <!-- =====================================
                             STEP 2: DATE & TIME
                        ====================================== -->

                        <div
                            class="wizard-panel hidden"
                            data-step-panel="2"
                        >

                            <div class="booking-card">

                                <div class="step-heading">

                                    <span class="step-label">
                                        STEP 02
                                    </span>

                                    <h2>When Would You Like to Visit?</h2>

                                    <p>
                                        Choose a convenient date and
                                        available appointment time.
                                    </p>

                                </div>


                                <!-- DATE -->

                                <div class="booking-section-heading">

                                    <h3>Select Appointment Date</h3>

                                    <span class="required-label">
                                        Required *
                                    </span>

                                </div>

                                <div class="date-selection">

                                    <label for="d_today">
                                        Preferred Date
                                    </label>

                                    <div class="date-input-wrapper">

                                        <span class="material-symbols-outlined">
                                            calendar_month
                                        </span>

                                        <input
                                            id="d_today"
                                            type="date"
                                            min="{{ date('Y-m-d') }}"
                                            name="booking_date"
                                            value="{{ old('booking_date') }}"
                                            onclick="try{this.showPicker()}catch(e){}"
                                            onchange="getTime(this.value)"
                                        >

                                    </div>

                                    <span
                                        class="field-error"
                                        data-field="booking_date"
                                    >
                                        {{ $errors->first('booking_date') }}
                                    </span>

                                </div>


                                <div class="booking-divider"></div>


                                <!-- TIME -->

                                <div class="booking-section-heading">

                                    <h3>Choose Available Time</h3>

                                    <span class="required-label">
                                        Required *
                                    </span>

                                </div>

                                <p class="section-description">
                                    Select your preferred starting time.
                                </p>


                                <div id="date-fixed" style="display:none;">

                                    <div
                                        class="time-slots"
                                        id="date-fixed-button"
                                    >

                                        @foreach(($appointment_time ?? []) as $time)

                                            @php
                                                $tval = $time->time ?? $time->title ?? '';
                                            @endphp

                                            @if($tval)

                                                <button
                                                    type="button"
                                                    class="time-pill"
                                                    data-time="{{ $tval }}"
                                                    onclick="selectTimeSlot(this)"
                                                >
                                                    {{ $tval }}
                                                </button>

                                            @endif

                                        @endforeach

                                    </div>

                                </div>


                                <div
                                    id="date-message"
                                    class="date-message"
                                >
                                    <span class="material-symbols-outlined">
                                        info
                                    </span>

                                    Please select an appointment date
                                    to view available times.
                                </div>


                                <!-- START AND END TIME -->

                                <div class="time-summary-grid">

                                    <div class="booking-field">

                                        <label for="result">
                                            Starting Time
                                        </label>

                                        <input
                                            type="text"
                                            id="result"
                                            name="booking_time"
                                            readonly
                                            value="{{ old('booking_time') }}"
                                            placeholder="Select a time"
                                        >

                                        <span
                                            class="field-error"
                                            data-field="booking_time"
                                        >
                                            {{ $errors->first('booking_time') }}
                                        </span>

                                    </div>


                                    <div class="booking-field">

                                        <label for="booking_time_to">
                                            Ending Time
                                        </label>

                                        <input
                                            type="text"
                                            id="booking_time_to"
                                            name="booking_time_to"
                                            readonly
                                            value="{{ old('booking_time_to') }}"
                                            placeholder="Auto calculated"
                                        >

                                        <span
                                            class="field-error"
                                            data-field="booking_time_to"
                                        >
                                            {{ $errors->first('booking_time_to') }}
                                        </span>

                                    </div>

                                </div>

                                <p class="time-note">
                                    <span class="material-symbols-outlined">
                                        schedule
                                    </span>

                                    Your appointment duration and ending
                                    time are calculated according to
                                    your selected services.
                                </p>


                                <!-- STEP 2 BUTTONS -->

                                <div class="wizard-actions">

                                    <button
                                        type="button"
                                        class="booking-back-btn"
                                        onclick="goToStep(1)"
                                    >
                                        <span class="material-symbols-outlined">
                                            arrow_back
                                        </span>

                                        Back
                                    </button>


                                    <button
                                        type="button"
                                        class="booking-btn"
                                        onclick="goToStep(3)"
                                    >
                                        Continue to Details

                                        <span class="material-symbols-outlined">
                                            arrow_forward
                                        </span>
                                    </button>

                                </div>

                            </div>

                        </div>


                        <!-- =====================================
                             STEP 3: CUSTOMER DETAILS
                        ====================================== -->

                        <div
                            class="wizard-panel hidden"
                            data-step-panel="3"
                        >

                            <div class="booking-card">

                                <div class="step-heading">

                                    <span class="step-label">
                                        STEP 03
                                    </span>

                                    <h2>Almost There!</h2>

                                    <p>
                                        Please provide your details
                                        so we can confirm your appointment.
                                    </p>

                                </div>


                                <!-- PERSONAL DETAILS -->

                                <div class="booking-section-heading">

                                    <h3>Your Contact Information</h3>

                                    <span class="required-label">
                                        Required *
                                    </span>

                                </div>


                                <div class="details-grid">

                                    <!-- NAME -->

                                    <div class="booking-field">

                                        <label for="name">
                                            Full Name
                                            <span>*</span>
                                        </label>

                                        <input
                                            id="name"
                                            name="name"
                                            value="{{ old('name') }}"
                                            placeholder="Enter your full name"
                                            type="text"
                                        >

                                        <span
                                            class="field-error"
                                            data-field="name"
                                        >
                                            {{ $errors->first('name') }}
                                        </span>

                                    </div>


                                    <!-- PHONE -->

                                    <div class="booking-field">

                                        <label for="number">
                                            Mobile Number
                                            <span>*</span>
                                        </label>

                                        <input
                                            id="number"
                                            name="number"
                                            value="{{ old('number') }}"
                                            placeholder="0400 000 000"
                                            type="text"
                                        >

                                        <span
                                            class="field-error"
                                            data-field="number"
                                        >
                                            {{ $errors->first('number') }}
                                        </span>

                                    </div>


                                    <!-- EMAIL -->

                                    <div class="booking-field">

                                        <label for="email">
                                            Email Address
                                            <span>*</span>
                                        </label>

                                        <input
                                            id="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            placeholder="you@example.com"
                                            type="email"
                                        >

                                        <span
                                            class="field-error"
                                            data-field="email"
                                        >
                                            {{ $errors->first('email') }}
                                        </span>

                                    </div>


                                    <!-- ADDRESS -->

                                    <div class="booking-field">

                                        <label for="address">
                                            Address
                                            <span>*</span>
                                        </label>

                                        <input
                                            id="address"
                                            name="address"
                                            value="{{ old('address') }}"
                                            placeholder="Your suburb or city"
                                            type="text"
                                        >

                                        <span
                                            class="field-error"
                                            data-field="address"
                                        >
                                            {{ $errors->first('address') }}
                                        </span>

                                    </div>

                                </div>


                                <!-- SPECIAL REQUEST -->

                                <div class="booking-field special-request">

                                    <label for="body_message">
                                        Special Requests
                                        <small>(Optional)</small>
                                    </label>

                                    <textarea
                                        id="body_message"
                                        name="body_message"
                                        rows="4"
                                        placeholder="Share your hair goals, inspiration, preferences or anything we should know..."
                                    >{{ old('body_message') }}</textarea>

                                </div>


                                <div class="booking-divider"></div>


                                <!-- CAPTCHA -->

                                <div class="booking-section-heading">

                                    <h3>Security Verification</h3>

                                </div>

                                <div class="captcha-wrapper">

                                    <label for="captcha">
                                        Verification Code
                                        <span>*</span>
                                    </label>

                                    @include('front-end.partials.captcha')

                                    <input
                                        type="text"
                                        id="captcha"
                                        name="captcha"
                                        placeholder="Enter the verification code"
                                        autocomplete="off"
                                    >

                                    <span class="field-error">
                                        {{ $errors->first('captcha') }}
                                    </span>

                                </div>


                                <!-- STEP 3 BUTTONS -->

                                <div class="wizard-actions">

                                    <button
                                        type="button"
                                        class="booking-back-btn"
                                        onclick="goToStep(2)"
                                    >
                                        <span class="material-symbols-outlined">
                                            arrow_back
                                        </span>

                                        Back
                                    </button>


                                    <button
                                        type="submit"
                                        class="booking-btn submit-booking-btn"
                                        id="submitBooking"
                                    >

                                        <span class="material-symbols-outlined">
                                            check_circle
                                        </span>

                                        Request Appointment

                                    </button>

                                </div>

                                <p class="final-note">
                                    By submitting your request, you agree
                                    to be contacted by RB Hair &amp; Beauty Lounge
                                    regarding your appointment.
                                </p>

                            </div>

                        </div>


                    </div>


                    <!-- =========================================
                         RIGHT: BOOKING SUMMARY
                    ========================================== -->

                    <aside class="booking-summary-column">

                        <div class="booking-summary-card">

                            <div class="summary-header">

                                <span class="summary-eyebrow">
                                    YOUR BOOKING
                                </span>

                                <h3>Appointment Summary</h3>

                                <p>
                                    Your appointment details at a glance.
                                </p>

                            </div>


                            <div class="summary-body">

                                <!-- SERVICE -->

                                <div class="summary-item summary-service-item">

                                    <div class="summary-icon">
                                        <span class="material-symbols-outlined">
                                            content_cut
                                        </span>
                                    </div>

                                    <div class="summary-content">

                                        <span>Selected Services</span>

                                        <strong id="sumServices">
                                            Not selected yet
                                        </strong>

                                    </div>

                                </div>


                                


                                <!-- DATE -->

                                <div class="summary-item">

                                    <div class="summary-icon">
                                        <span class="material-symbols-outlined">
                                            calendar_month
                                        </span>
                                    </div>

                                    <div class="summary-content">

                                        <span>Appointment Date</span>

                                        <strong id="sumDate">
                                            {{ old('booking_date') ?: 'Not selected' }}
                                        </strong>

                                    </div>

                                </div>


                                <!-- TIME -->

                                <div class="summary-item">

                                    <div class="summary-icon">
                                        <span class="material-symbols-outlined">
                                            schedule
                                        </span>
                                    </div>

                                    <div class="summary-content">

                                        <span>Starting Time</span>

                                        <strong id="sumTime">
                                            {{ old('booking_time') ?: 'Not selected' }}
                                        </strong>

                                    </div>

                                </div>


                                <!-- END TIME -->

                                <div class="summary-item">

                                    <div class="summary-icon">
                                        <span class="material-symbols-outlined">
                                            event_available
                                        </span>
                                    </div>

                                    <div class="summary-content">

                                        <span>Ending Time</span>

                                        <strong id="sumEnd">
                                            {{ old('booking_time_to') ?: 'To be confirmed' }}
                                        </strong>

                                    </div>

                                </div>


                                @if(!empty($paymentEnabled))

                                    <div class="summary-deposit">

                                        <span>Booking Deposit</span>

                                        <strong>
                                            {{ $paymentCurrency }}
                                            {{ number_format($paymentDeposit, 2) }}
                                        </strong>

                                    </div>

                                @endif

                            </div>


                            <!-- SUMMARY FOOTER -->

                            <div class="summary-footer">

                                @if(!empty($paymentEnabled))

                                    <div class="summary-benefit">
                                        <span class="material-symbols-outlined">
                                            lock
                                        </span>

                                        Secure payment powered by Stripe
                                    </div>

                                @else

                                    <div class="summary-benefit">
                                        <span class="material-symbols-outlined">
                                            check_circle
                                        </span>

                                        No upfront payment required
                                    </div>

                                @endif


                                <div class="summary-benefit">
                                    <span class="material-symbols-outlined">
                                        verified_user
                                    </span>

                                    Free changes up to 24 hours before
                                </div>

                            </div>


                            <!-- CONTACT -->

                            <div class="summary-contact">

                                <strong>Need assistance?</strong>

                                @if(!empty($site_data->tel_no))

                                    <a href="{{ $phoneHref }}">
                                        <span class="material-symbols-outlined">
                                            call
                                        </span>

                                        {{ $site_data->tel_no }}
                                    </a>

                                @endif

                                @if(!empty($site_data->email))

                                    <a href="mailto:{{ $site_data->email }}">
                                        <span class="material-symbols-outlined">
                                            mail
                                        </span>

                                        {{ $site_data->email }}
                                    </a>

                                @endif

                            </div>

                        </div>

                    </aside>


                </div>

            </form>

        </div>

    </section>

</div>

@endsection


@section('page-specific-scripts')

<style>

/* =========================================================
   BOOKING THEME
========================================================= */

.booking-page {
    --booking-primary: #145c39;
    --booking-primary-dark: #10482d;
    --booking-primary-light: #eaf4ed;
    --booking-accent: #c5a66a;
    --booking-ivory: #faf9f5;
    --booking-white: #ffffff;
    --booking-text: #292d29;
    --booking-muted: #777e77;
    --booking-border: #e4e8e2;
    --booking-danger: #dc4545;

    width: 100%;
    background: var(--booking-ivory);
    color: var(--booking-text);
    font-family: 'Poppins', sans-serif;
}

.booking-page * {
    box-sizing: border-box;
}

.booking-page .hidden {
    display: none !important;
}

.booking-container {
    max-width: 1280px;
    width: 100%;
    padding-left: 24px;
    padding-right: 24px;
    margin: 0 auto;
}


/* =========================================================
   HERO
========================================================= */

.booking-hero {
    padding: 65px 0 55px;
    background: #f3f5ef;
    border-bottom: 1px solid var(--booking-border);
}

.booking-eyebrow {
    display: block;
    color: var(--booking-primary);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 3px;
    margin-bottom: 15px;
}

.booking-hero h1 {
    font-family: 'El Messiri', sans-serif;
    color: var(--booking-primary);
    font-size: clamp(36px, 5vw, 55px);
    font-weight: 600;
    line-height: 1.15;
    margin: 0 0 12px;
}

.booking-hero-description {
    color: var(--booking-muted);
    font-size: 14px;
    margin: 0;
    line-height: 1.8;
}

.booking-contact-info {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 15px 28px;
    margin-top: 25px;
}

.booking-contact-info span,
.booking-contact-info a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #5e685f;
    font-size: 13px;
}

.booking-contact-info .material-symbols-outlined {
    font-size: 19px;
    color: var(--booking-primary);
}

.booking-contact-info a {
    color: var(--booking-primary);
    text-decoration: none;
    font-weight: 600;
}


/* =========================================================
   MAIN
========================================================= */

.booking-main {
    padding: 55px 0 90px;
}

.booking-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 360px;
    gap: 35px;
    align-items: start;
}

.booking-wizard-column {
    min-width: 0;
}


/* =========================================================
   EXISTING BOOKING SEARCH
========================================================= */

.existing-booking {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
    margin-bottom: 15px;
    font-size: 13px;
    color: var(--booking-muted);
}

.existing-booking button {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    border: none;
    background: none;
    color: var(--booking-primary);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.existing-booking button .material-symbols-outlined {
    font-size: 18px;
}

.booking-search-box {
    background: #fff;
    border: 1px solid var(--booking-border);
    border-radius: 14px;
    padding: 20px;
    margin-bottom: 25px;
}

.booking-search-form {
    display: flex;
    align-items: end;
    gap: 15px;
}

.booking-search-form .booking-field {
    flex: 1;
}


/* =========================================================
   ALERTS
========================================================= */

.booking-alert {
    padding: 15px 18px;
    border-radius: 10px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
}

.booking-success {
    background: #eaf5ed;
    border: 1px solid #cce5d2;
    color: var(--booking-primary);
}

.booking-error {
    background: #fff0f0;
    border: 1px solid #f3caca;
    color: #a62d2d;
}


/* =========================================================
   WIZARD PROGRESS
========================================================= */

.wizard-progress {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 25px;
    background: #fff;
    border: 1px solid var(--booking-border);
    border-radius: 15px;
    margin-bottom: 25px;
}

.wizard-progress-item {
    display: flex;
    align-items: center;
    gap: 11px;
    flex-shrink: 0;
}

.wizard-step-circle {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 1px solid #d7ded7;
    color: #858d85;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
    background: #fff;
    flex-shrink: 0;
}

.wizard-step-circle .material-symbols-outlined {
    display: none;
    font-size: 20px;
}

.wizard-progress-item.active .wizard-step-circle,
.wizard-progress-item.completed .wizard-step-circle {
    background: var(--booking-primary);
    border-color: var(--booking-primary);
    color: #fff;
}

.wizard-progress-item.completed .wizard-step-circle > span:first-child {
    display: none;
}

.wizard-progress-item.completed .wizard-step-circle .material-symbols-outlined {
    display: block;
}

.wizard-progress-text strong {
    display: block;
    color: #747c74;
    font-size: 12px;
    font-weight: 600;
}

.wizard-progress-text small {
    display: block;
    color: #a0a69f;
    font-size: 10px;
    margin-top: 3px;
}

.wizard-progress-item.active .wizard-progress-text strong,
.wizard-progress-item.completed .wizard-progress-text strong {
    color: var(--booking-primary);
}

.wizard-progress-line {
    height: 1px;
    background: #e1e5df;
    flex: 1;
    min-width: 15px;
    margin: 0 15px;
}


/* =========================================================
   BOOKING CARD
========================================================= */

.booking-card {
    background: #fff;
    border: 1px solid var(--booking-border);
    border-radius: 17px;
    padding: 32px;
    box-shadow: 0 5px 25px rgba(24, 50, 32, 0.025);
}

.step-heading {
    margin-bottom: 30px;
}

.step-label {
    color: var(--booking-accent);
    font-size: 11px;
    letter-spacing: 2.5px;
    font-weight: 700;
}

.step-heading h2 {
    color: var(--booking-primary);
    font-family: 'El Messiri', sans-serif;
    font-size: 30px;
    font-weight: 600;
    line-height: 1.3;
    margin: 9px 0 7px;
}

.step-heading p {
    color: var(--booking-muted);
    font-size: 13px;
    line-height: 1.7;
    margin: 0;
}

.booking-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 13px;
}

.booking-section-heading h3 {
    font-size: 16px;
    font-weight: 600;
    color: var(--booking-text);
    margin: 0;
}

.required-label {
    font-size: 11px;
    color: var(--booking-danger);
    font-weight: 500;
}

.section-description {
    font-size: 12px;
    color: var(--booking-muted);
    margin: 0 0 16px;
    line-height: 1.7;
}

.booking-divider {
    height: 1px;
    background: var(--booking-border);
    margin: 28px 0;
}


/* =========================================================
   SERVICE TREE
========================================================= */

.service-instructions {
    padding: 12px 15px;
    background: #f5f8f4;
    border-radius: 9px;
    margin-bottom: 12px;
}

.service-instructions p {
    font-size: 12px;
    color: #657067;
    margin: 4px 0;
    line-height: 1.6;
}

.service-instructions strong {
    color: var(--booking-primary);
    margin-right: 5px;
}

.service-help {
    font-size: 12px;
    color: #788278;
    margin: 12px 0;
}

.services-selection {
    max-height: 430px;
    overflow-y: auto;
    padding: 14px;
    background: linear-gradient(145deg, #f8faf7, #f2f6f1);
    border: 1px solid #e3ebe2;
    border-radius: 16px;
    scrollbar-width: thin;
    scrollbar-color: #b7c8b7 transparent;
}

.services-selection::-webkit-scrollbar {
    width: 8px;
}

.services-selection::-webkit-scrollbar-thumb {
    border: 2px solid #f5f8f4;
    border-radius: 999px;
    background: #b7c8b7;
}

.services-selection::-webkit-scrollbar-thumb:hover {
    background: #8fa88f;
}

.services-selection ul {
    list-style: none !important;
    margin: 0 !important;
    padding: 0 !important;
}

.services-selection > ul {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    align-items: start;
}

.services-selection > ul > li {
    position: relative;
    min-width: 0;
    margin: 0 !important;
    padding: 15px;
    background: #fff;
    border: 1px solid #e2eae1;
    border-radius: 14px;
    list-style: none !important;
    box-shadow: 0 3px 12px rgba(34, 62, 39, 0.035);
    transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
}

.services-selection > ul > li:hover {
    border-color: #bfcebf;
    box-shadow: 0 8px 20px rgba(34, 62, 39, 0.08);
    transform: translateY(-1px);
}

.services-selection > ul > li:has(> .mainSer:checked) {
    border-color: #7da184;
    background: linear-gradient(145deg, #fff, #f5faf5);
    box-shadow: 0 0 0 2px rgba(20, 92, 57, 0.08);
}

.services-selection input[type="checkbox"] {
    appearance: none;
    display: inline-grid;
    place-content: center;
    width: 20px;
    height: 20px;
    min-width: 20px;
    border: 1.5px solid #b8c5b8;
    border-radius: 6px;
    background: #fff;
    vertical-align: middle;
    margin: 0 10px 0 0;
    cursor: pointer;
    transition: background-color 160ms ease, border-color 160ms ease, box-shadow 160ms ease;
}

.services-selection input[type="checkbox"]::before {
    content: "";
    width: 5px;
    height: 10px;
    border: solid #fff;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg) scale(0);
    transition: transform 140ms ease;
}

.services-selection input[type="checkbox"]:checked {
    border-color: var(--booking-primary);
    background: var(--booking-primary);
}

.services-selection input[type="checkbox"]:checked::before {
    transform: rotate(45deg) scale(1);
}

.services-selection input[type="checkbox"]:focus-visible {
    outline: 3px solid rgba(20, 92, 57, 0.2);
    outline-offset: 2px;
}

.services-selection input.mainSer[type="checkbox"] {
    position: absolute;
    width: 1px;
    height: 1px;
    margin: -1px;
    padding: 0;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    clip-path: inset(50%);
    white-space: nowrap;
    border: 0;
    outline: none;
}

.services-selection input.mainSer:focus-visible + label {
    outline: 3px solid rgba(20, 92, 57, 0.2);
    outline-offset: 4px;
    border-radius: 6px;
}

.services-selection label {
    font-size: 13px;
    font-weight: 600;
    color: #303a31;
    cursor: pointer;
    margin: 0;
    vertical-align: middle;
    line-height: 1.5;
}

.services-selection > ul > li > label {
    display: inline-flex;
    width: 100%;
    min-height: 24px;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    font-size: 14px;
    font-weight: 650;
}

.services-selection > ul > li > label::after {
    content: "+";
    display: grid;
    width: 24px;
    height: 24px;
    min-width: 24px;
    place-items: center;
    border-radius: 50%;
    background: #f1f6f1;
    color: #536b57;
    font-size: 17px;
    font-weight: 500;
    transition: background-color 160ms ease, color 160ms ease;
}

.services-selection .mainSer:checked + label::after {
    content: "✓";
    background: #e6f1e7;
    color: var(--booking-primary);
    font-size: 13px;
    font-weight: 700;
}

.services-selection .multi-collapse {
    display: none;
    visibility: visible !important;
    margin-top: 13px;
    padding: 12px 12px 4px;
    border: 1px solid #e7eee6;
    background: #f8faf7;
    border-radius: 12px;
}

.services-selection .multi-collapse.show {
    display: block;
    visibility: visible !important;
}

.services-selection .multi-collapse ul {
    margin: 0 !important;
    padding: 0 !important;
}

.services-selection .multi-collapse ul li {
    display: flex !important;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #e6ede5;
    list-style: none !important;
    margin: 0 !important;
}

.services-selection .multi-collapse ul li:last-child {
    border-bottom: none;
}

.services-selection .multi-collapse label {
    font-weight: 400;
    font-size: 12px;
    color: #566056;
    line-height: 1.6;
}

.services-selection .mainSer:checked + label,
.services-selection .subSer:checked + label {
    color: var(--booking-primary);
    font-weight: 600;
}

.services-selection .service-sub-hint {
    display: block;
    font-size: 11px;
    color: #788278;
    margin: 0 0 8px;
    font-weight: 500;
}


/* =========================================================
   STYLIST
========================================================= */

.stylist-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.stylist-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    border: 1px solid var(--booking-border);
    border-radius: 11px;
    cursor: pointer;
    transition: all .2s ease;
    background: #fff;
}

.stylist-card:hover {
    border-color: var(--booking-primary);
    background: #f8faf7;
}

.stylist-card.selected {
    border: 1.5px solid var(--booking-primary);
    background: #f0f6f0;
}

.stylist-card input {
    width: 16px;
    height: 16px;
    accent-color: var(--booking-primary);
    cursor: pointer;
    flex-shrink: 0;
}

.stylist-info strong {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: var(--booking-text);
}

.stylist-info span {
    display: block;
    font-size: 11px;
    color: var(--booking-muted);
    margin-top: 4px;
}

.stylist-check {
    display: none;
}


/* =========================================================
   DATE SELECTION
========================================================= */

.date-selection {
    margin-top: 15px;
}

.date-selection > label,
.booking-field label,
.captcha-wrapper > label {
    display: block;
    font-size: 12px;
    color: #414a41;
    font-weight: 600;
    margin-bottom: 9px;
}

.date-input-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #fafbf8;
    border: 1px solid var(--booking-border);
    border-radius: 9px;
    padding: 0 14px;
    max-width: 360px;
}

.date-input-wrapper .material-symbols-outlined {
    color: var(--booking-primary);
    font-size: 20px;
}

.date-input-wrapper input {
    width: 100%;
    padding: 14px 0;
    background: transparent;
    outline: none;
    border: none;
    font-size: 13px;
    color: var(--booking-text);
    cursor: pointer;
}


/* =========================================================
   TIME SLOTS
========================================================= */

.time-slots {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 15px 0;
}

.time-pill {
    border: 1px solid var(--booking-border);
    background: #fff;
    color: #5c675c;
    border-radius: 8px;
    padding: 10px 15px;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: all .2s ease;
}

.time-pill:hover {
    border-color: var(--booking-primary);
    color: var(--booking-primary);
}

.time-pill.selected {
    border: 1.5px solid var(--booking-primary);
    background: var(--booking-primary-light);
    color: var(--booking-primary);
    font-weight: 600;
}

.time-pill.is-booked,
.time-pill:disabled {
    opacity: .45;
    cursor: not-allowed;
    text-decoration: line-through;
    background: #f3f4f6;
}

.time-pill.is-booked:hover {
    border-color: var(--booking-border);
    color: #5c675c;
}

.date-message {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 13px;
    border-radius: 9px;
    background: #f5f8f4;
    color: #69766a;
    font-size: 12px;
    margin: 12px 0;
}

.date-message .material-symbols-outlined {
    color: var(--booking-primary);
    font-size: 18px;
}

.time-summary-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.booking-field {
    min-width: 0;
}

.booking-field input,
.booking-field textarea,
.captcha-wrapper input {
    width: 100%;
    padding: 13px 14px;
    background: #fafbf8;
    border: 1px solid var(--booking-border);
    border-radius: 8px;
    outline: none;
    color: var(--booking-text);
    font-size: 13px;
    font-family: inherit;
    transition: border-color .2s;
}

.booking-field input:focus,
.booking-field textarea:focus,
.captcha-wrapper input:focus {
    border-color: var(--booking-primary);
    background: #fff;
}

.booking-field input::placeholder,
.booking-field textarea::placeholder,
.captcha-wrapper input::placeholder {
    color: #a0a69e;
}

.booking-field input[readonly] {
    background: #f3f6f1;
    color: var(--booking-primary);
    font-weight: 600;
}

.time-note {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    line-height: 1.6;
    color: var(--booking-muted);
    margin-top: 13px;
}

.time-note .material-symbols-outlined {
    font-size: 17px;
    color: var(--booking-primary);
}


/* =========================================================
   CUSTOMER DETAILS
========================================================= */

.details-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.booking-field label span,
.captcha-wrapper label span {
    color: var(--booking-danger);
}

.booking-field label small {
    font-size: 10px;
    color: #909890;
    font-weight: 400;
}

.special-request {
    margin-top: 22px;
}

.booking-field textarea {
    resize: vertical;
    min-height: 100px;
    line-height: 1.7;
}

.captcha-wrapper {
    margin-top: 10px;
}

.captcha-wrapper > input {
    margin-top: 15px;
}

.captcha-wrapper img {
    max-width: 100%;
    height: auto;
}


/* =========================================================
   ERRORS
========================================================= */

.field-error {
    display: block;
    color: var(--booking-danger);
    font-size: 11px;
    margin-top: 6px;
    line-height: 1.5;
}

.booking-field.has-error input,
.booking-field.has-error textarea {
    border-color: var(--booking-danger);
}


/* =========================================================
   WIZARD BUTTONS
========================================================= */

.wizard-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 35px;
    padding-top: 24px;
    border-top: 1px solid var(--booking-border);
}

.wizard-actions-end {
    justify-content: flex-end;
}

.booking-btn,
.booking-back-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 14px 21px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s ease;
    min-height: 48px;
}

.booking-btn {
    background: var(--booking-primary);
    border: 1px solid var(--booking-primary);
    color: #fff;
}

.booking-btn:hover {
    background: var(--booking-primary-dark);
    border-color: var(--booking-primary-dark);
}

.booking-btn .material-symbols-outlined,
.booking-back-btn .material-symbols-outlined {
    font-size: 18px;
}

.booking-btn:disabled {
    opacity: .65;
    cursor: not-allowed;
}

.booking-back-btn {
    background: #fff;
    color: #687368;
    border: 1px solid var(--booking-border);
}

.booking-back-btn:hover {
    border-color: var(--booking-primary);
    color: var(--booking-primary);
}

.final-note {
    font-size: 10px;
    color: #929a92;
    text-align: center;
    margin-top: 15px;
    line-height: 1.7;
}


/* =========================================================
   RIGHT SUMMARY
========================================================= */

.booking-summary-column {
    position: relative;
}

.booking-summary-card {
    background: #fff;
    border: 1px solid var(--booking-border);
    border-radius: 16px;
    overflow: hidden;
    position: sticky;
    top: 100px;
    box-shadow: 0 5px 25px rgba(24, 50, 32, 0.035);
}

.summary-header {
    padding: 25px 24px 22px;
    background: #f3f6f0;
    border-bottom: 1px solid var(--booking-border);
}

.summary-eyebrow {
    color: var(--booking-accent);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.summary-header h3 {
    font-family: 'El Messiri', sans-serif;
    font-size: 25px;
    color: var(--booking-primary);
    margin: 7px 0;
    font-weight: 600;
}

.summary-header p {
    font-size: 11px;
    color: var(--booking-muted);
    margin: 0;
}

.summary-body {
    padding: 20px 23px;
}

.summary-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #eff1ed;
}

.summary-item:last-of-type {
    border-bottom: none;
}

.summary-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: #f0f5ef;
    color: var(--booking-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.summary-icon .material-symbols-outlined {
    font-size: 18px;
}

.summary-content {
    min-width: 0;
    flex: 1;
}

.summary-content > span {
    display: block;
    color: #899188;
    font-size: 10px;
    margin-bottom: 4px;
}

.summary-content strong {
    display: block;
    color: #394239;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.summary-deposit {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    align-items: center;
    border-top: 1px solid var(--booking-border);
    margin-top: 15px;
    padding-top: 17px;
    font-size: 12px;
    color: #707970;
}

.summary-deposit strong {
    color: var(--booking-primary);
    font-size: 14px;
}

.summary-footer {
    padding: 17px 23px;
    background: #fafbf8;
    border-top: 1px solid var(--booking-border);
    border-bottom: 1px solid var(--booking-border);
}

.summary-benefit {
    display: flex;
    align-items: center;
    gap: 9px;
    font-size: 10px;
    color: #697369;
    margin: 7px 0;
}

.summary-benefit .material-symbols-outlined {
    color: var(--booking-primary);
    font-size: 17px;
}

.summary-contact {
    padding: 20px 23px;
}

.summary-contact > strong {
    display: block;
    font-size: 12px;
    color: #384338;
    margin-bottom: 12px;
}

.summary-contact a {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--booking-primary);
    text-decoration: none;
    font-size: 11px;
    margin-top: 9px;
    overflow-wrap: anywhere;
}

.summary-contact .material-symbols-outlined {
    font-size: 17px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media(max-width: 1100px) {

    .booking-layout {
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 22px;
    }

    .booking-card {
        padding: 25px;
    }

    .wizard-progress {
        padding: 17px;
    }

    .wizard-progress-text small {
        display: none;
    }

}

@media(max-width: 850px) {

    .booking-layout {
        grid-template-columns: 1fr;
    }

    .booking-summary-column {
        grid-row: 1;
    }

    .booking-summary-card {
        position: static;
    }

    .booking-summary-card .summary-body {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 20px;
    }

    .summary-service-item {
        grid-column: 1 / -1;
    }

}

@media(max-width: 600px) {

    .booking-container {
        padding-left: 16px;
        padding-right: 16px;
    }

    .booking-hero {
        padding: 42px 0 35px;
    }

    .booking-main {
        padding: 30px 0 55px;
    }

    .booking-hero h1 {
        font-size: 38px;
    }

    .booking-hero-description {
        font-size: 12px;
    }

    .services-selection {
        padding: 10px;
    }

    .services-selection > ul {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .booking-contact-info {
        gap: 10px;
        flex-direction: column;
        align-items: flex-start;
    }

    .wizard-progress {
        padding: 14px 10px;
        gap: 5px;
    }

    .wizard-progress-item {
        flex-direction: column;
        gap: 6px;
        text-align: center;
    }

    .wizard-progress-text strong {
        font-size: 10px;
    }

    .wizard-progress-line {
        margin: 0 3px;
        min-width: 10px;
        align-self: center;
        margin-bottom: 18px;
    }

    .wizard-step-circle {
        width: 34px;
        height: 34px;
    }

    .booking-card {
        padding: 21px 16px;
    }

    .step-heading h2 {
        font-size: 26px;
    }

    .step-heading p {
        font-size: 12px;
    }

    .stylist-grid {
        grid-template-columns: 1fr;
    }

    .details-grid,
    .time-summary-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .booking-search-form {
        flex-direction: column;
        align-items: stretch;
    }

    .booking-search-form .booking-btn {
        width: 100%;
    }

    .wizard-actions {
        gap: 8px;
    }

    .booking-btn,
    .booking-back-btn {
        padding: 12px 13px;
        font-size: 10px;
        min-height: 45px;
    }

    .booking-summary-card .summary-body {
        grid-template-columns: 1fr;
    }

    .summary-service-item {
        grid-column: auto;
    }

    .summary-header {
        padding: 20px;
    }

    .summary-body {
        padding: 15px 20px;
    }

}

</style>


<script>

/* =========================================================
   1. WIZARD NAVIGATION
========================================================= */

let currentBookingStep = {{ $initialStep }};

function showBookingStep(step, scroll = true) {

    if (step < 1 || step > 3) {
        return;
    }

    currentBookingStep = step;

    document.querySelectorAll('[data-step-panel]').forEach(function(panel) {

        const panelStep = parseInt(panel.dataset.stepPanel);

        panel.classList.toggle('hidden', panelStep !== step);

    });


    document.querySelectorAll('[data-progress]').forEach(function(item) {

        const progressStep = parseInt(item.dataset.progress);

        item.classList.remove('active', 'completed');

        if (progressStep === step) {
            item.classList.add('active');
        }

        if (progressStep < step) {
            item.classList.add('completed');
        }

    });


    if (scroll) {

        const wizard = document.querySelector('.wizard-progress');

        if (wizard) {

            const offset = wizard.getBoundingClientRect().top
                + window.pageYOffset - 110;

            window.scrollTo({
                top: offset,
                behavior: 'smooth'
            });

        }

    }

}


function goToStep(step) {

    clearClientErrors();

    if (step > currentBookingStep) {

        if (!validateCurrentStep()) {
            return;
        }

    }

    showBookingStep(step);

}


/* =========================================================
   2. STEP VALIDATION
========================================================= */

function setFieldError(field, message) {

    const error = document.querySelector(
        '.field-error[data-field="' + field + '"]'
    );

    if (error) {
        error.textContent = message;
    }

    const element = document.getElementsByName(field)[0];

    if (element) {

        const wrapper = element.closest('.booking-field');

        if (wrapper) {
            wrapper.classList.add('has-error');
        }

    }

}


function clearClientErrors() {

    document.querySelectorAll('.field-error[data-field]').forEach(function(error) {

        if (error.dataset.serverError !== 'true') {
            error.textContent = '';
        }

    });

    document.querySelectorAll('.booking-field.has-error').forEach(function(field) {

        field.classList.remove('has-error');

    });

}


function validateCurrentStep() {

    let valid = true;


    // STEP 1: SERVICES AND STYLIST

    if (currentBookingStep === 1) {

        const categories = document.querySelectorAll(
            'input[name="categories[]"]:checked'
        );

        const subCategories = document.querySelectorAll(
            'input[name="sub_categories[]"]:checked'
        );

        const stylist = document.getElementById('stylist');

        if (categories.length === 0) {

            setFieldError(
                'categories',
                'Please select at least one main service category.'
            );

            valid = false;

        }

        if (subCategories.length === 0) {

            setFieldError(
                'sub_categories',
                'Please select at least one specific treatment.'
            );

            valid = false;

        }

        if (!stylist || !stylist.value) {

            setFieldError(
                'stylist',
                'Please select your preferred stylist.'
            );

            valid = false;

        }

    }


    // STEP 2: DATE AND TIME

    if (currentBookingStep === 2) {

        const date = document.getElementById('d_today');
        const time = document.getElementById('result');
        const endTime = document.getElementById('booking_time_to');

        if (!date.value) {

            setFieldError(
                'booking_date',
                'Please choose your appointment date.'
            );

            valid = false;

        }

        if (!time.value) {

            setFieldError(
                'booking_time',
                'Please select an available starting time.'
            );

            valid = false;

        }

        if (!endTime.value) {

            setFieldError(
                'booking_time_to',
                'Please wait for your appointment ending time to be calculated.'
            );

            valid = false;

        }

    }


    // STEP 3: CUSTOMER DETAILS

    if (currentBookingStep === 3) {

        const requiredFields = {

            name: 'Please enter your full name.',

            number: 'Please enter your mobile number.',

            email: 'Please enter your email address.',

            address: 'Please enter your address.',

            captcha: 'Please enter the verification code.'

        };


        Object.keys(requiredFields).forEach(function(field) {

            const element = document.getElementsByName(field)[0];

            if (!element || !element.value.trim()) {

                setFieldError(field, requiredFields[field]);

                valid = false;

            }

        });


        const email = document.getElementById('email');

        if (
            email.value &&
            !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)
        ) {

            setFieldError(
                'email',
                'Please enter a valid email address.'
            );

            valid = false;

        }


        const number = document.getElementById('number');

        if (
            number.value &&
            !/^[0-9\s+\-()]{8,20}$/.test(number.value)
        ) {

            setFieldError(
                'number',
                'Please enter a valid mobile number.'
            );

            valid = false;

        }

    }


    if (!valid) {

        const firstError = document.querySelector(
            '[data-step-panel="' + currentBookingStep + '"] .field-error:not(:empty)'
        );

        if (firstError) {

            firstError.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        }

    }

    return valid;

}


/* =========================================================
   3. EXISTING BOOKING SEARCH
========================================================= */

document.getElementById('toggleBookingSearch')
    .addEventListener('click', function() {

        const box = document.getElementById('old-booking-wrap');

        box.classList.toggle('hidden');

    });


/* =========================================================
   4. STYLIST SELECTION
========================================================= */

function pickStylist(input) {

    document.querySelectorAll('.stylist-card').forEach(function(card) {

        card.classList.remove('selected');

    });


    const card = input.closest('.stylist-card');

    if (card) {

        card.classList.add('selected');

        const name = card.querySelector('.stylist-info strong');

        document.getElementById('sumStylist').textContent =
            name ? name.textContent.trim() : '—';

    }


    document.getElementById('stylist').value = input.value;

    document.getElementById('stylist_id').value = input.value;

    syncBookingSummary();

}


/* =========================================================
   5. DATE SELECTION
========================================================= */

let bookedSlotsRequest = 0;

function refreshBookedSlots(date) {
    if (!date) return;

    const stylistEl = document.querySelector('input[name="stylist"]:checked, select[name="stylist"]');
    const stylistId = stylistEl ? stylistEl.value : '';

    let duration = 0;
    const endEl = document.getElementById('booking_time_to');
    const startEl = document.getElementById('result');
    if (endEl && endEl.value && startEl && startEl.value) {
        const diffMin = Math.round((Date.parse('2000-01-01 ' + endEl.value) - Date.parse('2000-01-01 ' + startEl.value)) / 60000);
        if (diffMin > 0) duration = diffMin;
    }

    const requestNumber = ++bookedSlotsRequest;
    const params = new URLSearchParams();
    params.append('date', date);
    if (stylistId) params.append('stylist_id', stylistId);
    if (duration) params.append('duration', duration);

    var csrfInput = document.querySelector('input[name="_token"]');
    fetch('{{ route("get-time") }}', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'},
        body: new URLSearchParams({date: date, stylist_id: stylistId, duration: duration, _token: csrfInput ? csrfInput.value : ''})
    }).then(function (response) {
        return response.json();
    }).then(function (data) {
        if (requestNumber !== bookedSlotsRequest) return;
        const booked = (data && data.booked) ? data.booked : [];
        document.querySelectorAll('.time-pill').forEach(function (button) {
            const isBooked = booked.indexOf(button.dataset.time) !== -1;
            button.disabled = isBooked;
            button.classList.toggle('is-booked', isBooked);
            button.title = isBooked ? 'Already booked' : '';
            if (isBooked && button.classList.contains('selected')) {
                button.classList.remove('selected');
                document.getElementById('result').value = '';
                document.getElementById('booking_time_to').value = '';
                document.getElementById('sumTime').textContent = 'Not selected';
                document.getElementById('sumEnd').textContent = 'To be confirmed';
            }
        });
    }).catch(function () {});
}

function getTime(date) {

    const dateBox = document.getElementById('date-fixed');

    const dateMessage = document.getElementById('date-message');

    if (date) {

        dateBox.style.display = 'block';

        dateMessage.style.display = 'none';

        document.getElementById('sumDate').textContent = date;

        // A new date requires a new time selection.
        document.getElementById('result').value = '';

        document.getElementById('booking_time_to').value = '';

        document.getElementById('sumTime').textContent = 'Not selected';

        document.getElementById('sumEnd').textContent = 'To be confirmed';

        document.querySelectorAll('.time-pill').forEach(function(button) {

            button.classList.remove('selected');

        });

        refreshBookedSlots(date);

    } else {

        dateBox.style.display = 'none';

        dateMessage.style.display = 'flex';

        document.getElementById('sumDate').textContent = 'Not selected';

    }

}


/* =========================================================
   6. TIME SLOT SELECTION
========================================================= */

function selectTimeSlot(button) {

    document.querySelectorAll('.time-pill').forEach(function(pill) {

        pill.classList.remove('selected');

    });


    button.classList.add('selected');


    const time = button.dataset.time;

    document.getElementById('result').value = time;

    document.getElementById('booking_time_to').value = '';

    document.getElementById('sumTime').textContent = time;

    document.getElementById('sumEnd').textContent = 'Calculating...';

    computeEndTime();

}


/* =========================================================
   7. CALCULATE APPOINTMENT END TIME
========================================================= */

let endTimeRequest = 0;

function computeEndTime() {

    const time = document.getElementById('result').value;

    const ids = [];

    document.querySelectorAll(
        'input[name="sub_categories[]"]:checked'
    ).forEach(function(checkbox) {

        ids.push(checkbox.value);

    });


    if (!time || ids.length === 0) {

        document.getElementById('booking_time_to').value = '';

        document.getElementById('sumEnd').textContent = 'To be confirmed';

        return;

    }


    const requestNumber = ++endTimeRequest;

    const params = new URLSearchParams();

    params.append('time', time);

    ids.forEach(function(id) {

        params.append('service_id[]', id);

    });


    fetch(
        '{{ route("appointment.getTimeTo") }}?' + params.toString(),
        {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        }
    )

    .then(function(response) {

        if (!response.ok) {
            throw new Error('Unable to calculate appointment time.');
        }

        return response.json();

    })

    .then(function(end) {

        // Ignore an outdated response if another request was made.
        if (requestNumber !== endTimeRequest) {
            return;
        }

        if (end) {

            document.getElementById('booking_time_to').value = end;

            document.getElementById('sumEnd').textContent = end;

        }

    })

    .catch(function(error) {

        console.error('Appointment time calculation:', error);

        if (requestNumber === endTimeRequest) {

            document.getElementById('booking_time_to').value = '';

            document.getElementById('sumEnd').textContent = 'To be confirmed';

        }

    });

}


/* =========================================================
   8. SERVICE CATEGORY COLLAPSES
========================================================= */

function syncServiceCollapses() {

    document.querySelectorAll(
        '.services-selection .mainSer'
    ).forEach(function(checkbox) {

        let panel = null;

        const target = checkbox.getAttribute('href')
            || checkbox.getAttribute('data-bs-target');


        if (target) {

            try {

                panel = document.querySelector(target);

            } catch (error) {

                panel = null;

            }

        }


        if (!panel) {

            const li = checkbox.closest('li');

            panel = li
                ? li.querySelector('.multi-collapse')
                : null;

        }


        if (!panel) {
            return;
        }


        if (checkbox.checked) {

            panel.classList.add('show');

            panel.style.display = 'block';

            if (!panel.querySelector('.service-sub-hint')) {

                const hint = document.createElement('span');

                hint.className = 'service-sub-hint';

                hint.textContent = 'Select your specific treatment:';

                panel.insertBefore(hint, panel.firstChild);

            }

        } else {

            panel.classList.remove('show');

            panel.style.display = 'none';

        }

    });

}


/* =========================================================
   9. AUTO SELECT MAIN CATEGORY
========================================================= */

function handleMainServiceChange(target) {

    if (
        !target ||
        !target.classList ||
        !target.classList.contains('mainSer')
    ) {
        return;
    }


    if (!target.checked) {

        const li = target.closest('li');

        if (li) {

            li.querySelectorAll('input.subSer').forEach(function(checkbox) {

                checkbox.checked = false;

            });

        }

    }


    syncServiceCollapses();

    syncServiceHint();

    syncBookingSummary();

    computeEndTime();

}


/* =========================================================
   10. SERVICE SELECTION HELP
========================================================= */

function syncServiceHint() {

    const categories = document.querySelectorAll(
        'input[name="categories[]"]:checked'
    ).length;

    const subCategories = document.querySelectorAll(
        'input[name="sub_categories[]"]:checked'
    ).length;


    const help = document.getElementById('service-help');

    if (!help) {
        return;
    }


    if (categories > 0 && subCategories === 0) {

        help.textContent =
            'Main category selected. Now choose a specific treatment.';

        help.style.color = '#dc4545';

    } else if (categories > 0 && subCategories > 0) {

        help.textContent =
            'Great! Your selected treatments are ready.';

        help.style.color = '#145c39';

    } else {

        help.textContent =
            'Please select at least one main category and one specific treatment.';

        help.style.color = '#788278';

    }

}


/* =========================================================
   11. ADD SUBCATEGORY HINTS
========================================================= */

function addSubHints() {

    document.querySelectorAll(
        '.services-selection .multi-collapse'
    ).forEach(function(panel) {

        if (!panel.querySelector('.service-sub-hint')) {

            const hint = document.createElement('span');

            hint.className = 'service-sub-hint';

            hint.textContent = 'Select your specific treatment:';

            panel.insertBefore(hint, panel.firstChild);

        }

    });

}


/* =========================================================
   12. UPDATE APPOINTMENT SUMMARY
========================================================= */

function syncBookingSummary() {

    const selectedServices = [];

    document.querySelectorAll(
        'input[name="sub_categories[]"]:checked'
    ).forEach(function(checkbox) {

        const li = checkbox.closest('li');

        const label = li
            ? li.querySelector('label')
            : null;

        if (label) {

            const name = label.textContent.trim();

            if (name) {
                selectedServices.push(name);
            }

        }

    });


    const serviceSummary = document.getElementById('sumServices');

    if (selectedServices.length > 0) {

        serviceSummary.textContent = selectedServices.join(', ');

    } else {

        serviceSummary.textContent = 'Not selected yet';

    }


    const date = document.getElementById('d_today').value;

    document.getElementById('sumDate').textContent =
        date || 'Not selected';


    const time = document.getElementById('result').value;

    document.getElementById('sumTime').textContent =
        time || 'Not selected';


    const endTime = document.getElementById('booking_time_to').value;

    document.getElementById('sumEnd').textContent =
        endTime || 'To be confirmed';

}


/* =========================================================
   13. SERVICE CHANGE EVENTS
========================================================= */

document.addEventListener('change', function(event) {

    const target = event.target;

    if (!target) {
        return;
    }


    // Specific service selected.
    if (target.name === 'sub_categories[]') {

        if (target.checked) {

            const panel = target.closest('.multi-collapse');

            if (panel) {

                const li = panel.closest('li');

                const main = li
                    ? li.querySelector('input.mainSer')
                    : null;

                if (main && !main.checked) {

                    main.checked = true;

                }

            }

        }


        syncServiceCollapses();

        syncServiceHint();

        syncBookingSummary();

        computeEndTime();

    }


    // Main category selected.
    if (
        target.classList &&
        target.classList.contains('mainSer')
    ) {

        handleMainServiceChange(target);

    }

});


/* =========================================================
   14. RESTORE OLD INPUTS
========================================================= */

document.addEventListener('DOMContentLoaded', function() {

    addSubHints();

    syncServiceCollapses();

    syncServiceHint();

    syncBookingSummary();


    // Restore selected stylist.
    const selectedStylist = document.querySelector(
        'input[name="stylist_pick"]:checked'
    );

    if (selectedStylist) {

        pickStylist(selectedStylist);

    }


    // Restore date.
    const date = document.getElementById('d_today');

    if (date && date.value) {

        document.getElementById('date-fixed').style.display = 'block';

        document.getElementById('date-message').style.display = 'none';

    }


    // Restore previously selected time.
    const oldTime = document.getElementById('result').value;

    if (oldTime) {

        const matchingPill = Array.from(
            document.querySelectorAll('.time-pill')
        ).find(function(button) {

            return button.dataset.time === oldTime;

        });

        if (matchingPill) {

            matchingPill.classList.add('selected');

        }

    }


    // Restore time calculation when old input values exist.
    if (
        document.getElementById('result').value &&
        document.querySelectorAll(
            'input[name="sub_categories[]"]:checked'
        ).length > 0
    ) {

        if (!document.getElementById('booking_time_to').value) {

            computeEndTime();

        }

    }


    // Display the appropriate wizard step.
    showBookingStep({{ $initialStep }}, false);


    // Mark server validation errors so client-side clearing
    // does not accidentally erase them.
    document.querySelectorAll('.field-error[data-field]').forEach(function(error) {

        if (error.textContent.trim()) {

            error.dataset.serverError = 'true';

        }

    });

});


/* =========================================================
   15. FINAL FORM SUBMISSION
========================================================= */

document.getElementById('reserve').addEventListener('submit', function(event) {

    clearClientErrors();


    // Validate all three steps before submitting.
    const originalStep = currentBookingStep;

    for (let step = 1; step <= 3; step++) {

        showBookingStep(step, false);

        if (!validateCurrentStep()) {

            event.preventDefault();

            showBookingStep(step);

            return false;

        }

    }


    // Return to the final step before submitting.
    showBookingStep(3, false);


    const submitButton = document.getElementById('submitBooking');

    if (submitButton) {

        submitButton.disabled = true;

        submitButton.innerHTML =
            '<span class="material-symbols-outlined">hourglass_top</span> Submitting...';

    }

});


// Initial setup.
syncServiceCollapses();

syncServiceHint();

</script>
    @include('front-end.banner.section', ['page' => 'appointment', 'anchor' => 'page_bottom'])

@endsection
