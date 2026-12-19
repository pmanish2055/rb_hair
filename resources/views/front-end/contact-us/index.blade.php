@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Contact'])
@section('content')
@php
  $phone = $siteSettings->tel_no ?? '';
  $phoneHref = $phone ? 'tel:' . preg_replace('/[^0-9+]/', '', $phone) : '#';
  $address = $siteSettings->address ?? 'Shop 3/46 Morts Road, Mortdale NSW 2223';
  $email = $siteSettings->email ?? '';
  $hours = $siteSettings->open_hours ?? 'Monday – Sunday, 9:30 AM – 6:30 PM';
  $scContactHero = $staticContents['contact']['hero'] ?? null;
  $scContactForm = $staticContents['contact']['form'] ?? null;
  $scContactInfo = $staticContents['contact']['info'] ?? null;
@endphp
<div class="flex flex-col w-full">
  @include('front-end.banner.section', ['page' => 'contact', 'anchor' => 'page_top'])
  <section class="relative w-full py-12 lg:py-16 border-b border-surface-container-highest overflow-hidden {{ $scContactHero->imageUrl() ? '' : 'bg-surface-container-low' }}">
    @if($scContactHero->imageUrl())
      <img src="{{ $scContactHero->imageUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
      <div class="absolute inset-0" style="background-color:rgba(251,248,241,{{ (optional($scContactHero)->settings['bg_opacity'] ?? 35) / 100 }});" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3" style="font-family:'Poppins',sans-serif;">{{ $scContactHero->eyebrow ?? 'RB Hair & Beauty Lounge' }}</span>
      <h1 class="font-headline-xl text-[40px] sm:text-[48px] lg:text-[56px] leading-[1.1] text-primary font-semibold" style="font-family:'El Messiri',sans-serif;">{{ $scContactHero->title ?? 'Contact Us' }}</h1>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20">
    @if(session()->has('message'))
      <div class="mb-6 p-4 rounded-lg bg-surface-container border border-primary/10 text-primary font-medium flex items-center gap-2">
        <span class="material-symbols-outlined text-primary-container">check_circle</span>
        <span>{{ session()->get('message') }}</span>
      </div>
    @endif
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
      <div class="lg:col-span-7 bg-surface-container-lowest p-8 lg:p-10 rounded-2xl border border-surface-container-highest shadow-sm">
      <p class="rb-eyebrow">{{ $scContactForm->eyebrow ?? 'Get in Touch' }}</p>
        <h2 class="font-headline-md text-[30px] text-primary font-semibold mb-6">{{ $scContactForm->title ?? 'Send Us a Message' }}</h2>
        <form id="contact-form" class="space-y-5" method="post" action="{{ route('contact-us.mail') }}">
          {!! csrf_field() !!}
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="fullName">Full Name *</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="fullName" name="name" value="{{ old('name') }}" placeholder="Your name" required type="text">
              <span class="text-red-600 text-sm">{{ $errors->first('name') }}</span>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="phone">Phone Number</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="phone" name="phone" value="{{ old('phone') }}" placeholder="0400 000 000" type="text">
              <span class="text-red-600 text-sm">{{ $errors->first('phone') }}</span>
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="email">Email Address *</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required type="email">
              <span class="text-red-600 text-sm">{{ $errors->first('email') }}</span>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2">What Are You Asking About?</label>
              <select class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" name="subject">
                <option value="Hair Colour & Foils" {{ old('subject') == 'Hair Colour & Foils' ? 'selected' : '' }}>Hair Colour &amp; Foils</option>
                <option value="Keratin Smoothing" {{ old('subject') == 'Keratin Smoothing' ? 'selected' : '' }}>Keratin Smoothing</option>
                <option value="Haircut & Styling" {{ old('subject') == 'Haircut & Styling' ? 'selected' : '' }}>Haircut &amp; Styling</option>
                <option value="Facials & Threading" {{ old('subject') == 'Facials & Threading' ? 'selected' : '' }}>Facials &amp; Threading</option>
                <option value="General Question" {{ old('subject') == 'General Question' ? 'selected' : '' }}>General Question</option>
              </select>
            </div>
          </div>
          <div>
            <label class="block text-[13px] font-semibold text-on-surface mb-2" for="message">Message *</label>
            <textarea class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="message" name="message" placeholder="How can we help you?" rows="5" required>{{ old('message') }}</textarea>
            <span class="text-red-600 text-sm">{{ $errors->first('message') }}</span>
          </div>
          <button id="contact-submit-btn" class="bg-primary text-on-primary hover:bg-primary-container px-8 py-4 text-[13px] uppercase tracking-wider font-semibold transition-colors rounded-lg shadow-sm disabled:opacity-70" type="submit"><span data-btn-label>Send Message</span></button>
        </form>
        <script>
        (function () {
          var form = document.getElementById('contact-form');
          if (!form) return;
          var btn = document.getElementById('contact-submit-btn');
          var label = btn ? btn.querySelector('[data-btn-label]') : null;

          form.addEventListener('submit', function (event) {
            if (form.dataset.submitting === '1') {
              event.preventDefault();
              return;
            }
            event.preventDefault();
            form.dataset.submitting = '1';
            if (btn) {
              btn.disabled = true;
              btn.style.pointerEvents = 'none';
            }
            if (label) label.textContent = 'Sending...';

            var tokenInput = form.querySelector('input[name="_token"]');
            fetch('/csrf-token', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
              .then(function (response) { return response.json().catch(function () { return {}; }); })
              .then(function (data) {
                if (tokenInput && data && data.token) tokenInput.value = data.token;
              })
              .catch(function () { /* fall back to the token rendered in the page */ })
              .then(function () { form.submit(); });
          });
        })();
        </script>
      </div>

      <div class="lg:col-span-5 space-y-6">
        <div class="bg-surface-container-lowest p-8 rounded-2xl border border-surface-container-highest shadow-sm space-y-6">
          <div>
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">{{ $scContactInfo->eyebrow ?? 'Address' }}</span>
            <p class="text-[16px] font-semibold text-on-surface">{{ $address }}</p>
            <p class="text-[15px] text-on-surface-variant mt-1">Mortdale, Sydney NSW</p>
          </div>
          <div>
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">{{ $scContactInfo->title ?? 'Call or Email' }}</span>
            @if($phone)<p class="text-[16px] text-on-surface"><a class="hover:text-primary font-semibold" href="{{ $phoneHref }}">{{ $phone }}</a></p>@endif
            @if($email)<p class="text-[16px] text-on-surface"><a class="hover:text-primary" href="mailto:{{ $email }}">{{ $email }}</a></p>@endif
            @if(!empty($siteSettings->email_2))<p class="text-[16px] text-on-surface"><a class="hover:text-primary" href="mailto:{{ $siteSettings->email_2 }}">{{ $siteSettings->email_2 }}</a></p>@endif
          </div>
          <div>
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">{{ $scContactInfo->subtitle ?? 'Opening Hours' }}</span>
            <p class="text-[16px] text-on-surface">{{ $hours }}</p>
          </div>
          <div class="pt-2">
            <a class="inline-flex items-center gap-2 bg-surface-container-high text-primary hover:bg-primary-container hover:text-on-primary px-5 py-3 rounded-lg font-semibold text-[13px] uppercase tracking-wider transition-colors" href="https://maps.google.com/?q={{ urlencode($address) }}" target="_blank" rel="noopener noreferrer">
              <span class="material-symbols-outlined text-[18px]">explore</span> Open in Maps
            </a>
          </div>
        </div>
        <div class="relative w-full h-72 rounded-2xl overflow-hidden border border-surface-container-highest shadow-sm bg-surface-container">
          <img alt="Map showing RB Hair &amp; Beauty Lounge near Mortdale station" class="absolute inset-0 w-full h-full object-cover" src="{{ asset('uploads/Site/mortdale-map.jpg') }}" loading="lazy">
          <div class="absolute inset-0 pointer-events-none" style="background:linear-gradient(180deg, rgba(20,40,29,0.0) 45%, rgba(20,40,29,0.22) 100%);"></div>
          <a class="absolute inset-0 group" href="https://maps.google.com/?q={{ urlencode($address) }}" target="_blank" rel="noopener noreferrer" aria-label="Open RB Hair &amp; Beauty Lounge location in Google Maps">
            <span class="absolute" style="left:69%; top:48%; transform:translate(-50%,-100%);">
              <span class="flex flex-col items-center">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#0F9948] text-white ring-4 ring-white/80 shadow-lg transition-transform duration-300 group-hover:-translate-y-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </span>
                <span class="mt-2 whitespace-nowrap rounded-full bg-white/95 px-3 py-1 text-[9px] uppercase tracking-[0.12em] font-semibold text-[#145C39] shadow-sm">RB Hair &amp; Beauty Lounge</span>
              </span>
            </span>
            <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-md bg-white/95 px-3 py-2 text-[10px] uppercase tracking-[0.12em] font-semibold text-[#145C39] shadow-sm group-hover:bg-[#145C39] group-hover:text-white transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>
              Open Map
            </span>
            <span class="absolute bottom-1.5 left-3 text-[9px] text-[#292D29]/70">© OpenStreetMap contributors</span>
          </a>
        </div>
      </div>
    </div>
  </section>
  @include('front-end.banner.section', ['page' => 'contact', 'anchor' => 'after_content'])
  @include('front-end.banner.section', ['page' => 'contact', 'anchor' => 'page_bottom'])
</div>
@endsection

