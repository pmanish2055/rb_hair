@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Contact'])
@section('content')
@php
  $phone = $siteSettings->tel_no ?? '';
  $phoneHref = $phone ? 'tel:' . preg_replace('/[^0-9+]/', '', $phone) : '#';
  $address = $siteSettings->address ?? 'Shop 3/46 Morts Road, Mortdale NSW 2223';
  $email = $siteSettings->email ?? '';
  $hours = $siteSettings->open_hours ?? 'Monday – Sunday, 9:30 AM – 6:30 PM';
@endphp
<div class="flex flex-col w-full">
  <section class="w-full py-14 lg:py-16 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Visit Our Salon</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[52px] leading-[1.12] text-primary font-semibold mb-3">Contact &amp; Location</h1>
      <p class="text-[18px] text-on-surface-variant">{{ $address }} @if($hours) • {{ $hours }} @endif</p>
    </div>
  </section>

  @include('front-end.banner.section', ['placement' => 'contact_page'])

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20">
    @if(session()->has('message'))
      <div class="mb-6 p-4 rounded-lg bg-surface-container border border-primary/10 text-primary font-medium flex items-center gap-2">
        <span class="material-symbols-outlined text-primary-container">check_circle</span>
        <span>{{ session()->get('message') }}</span>
      </div>
    @endif
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
      <div class="lg:col-span-7 bg-surface-container-lowest p-8 lg:p-10 rounded-2xl border border-surface-container-highest shadow-sm">
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">Get in Touch</span>
        <h2 class="font-headline-md text-[30px] text-primary font-semibold mb-6">Send Us a Message</h2>
        <form class="space-y-5" method="post" action="{{ route('contact-us.mail') }}">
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
          <div>
            @captcha
            <div class="mt-2"><input type="text" id="captcha" name="captcha" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" placeholder="Enter Captcha"></div>
            <span class="text-red-600 text-sm">{{ $errors->first('captcha') }}</span>
          </div>
          <button class="bg-primary text-on-primary hover:bg-primary-container px-8 py-4 text-[13px] uppercase tracking-wider font-semibold transition-colors rounded-lg shadow-sm" type="submit">Send Message</button>
        </form>
      </div>

      <div class="lg:col-span-5 space-y-6">
        <div class="bg-surface-container-lowest p-8 rounded-2xl border border-surface-container-highest shadow-sm space-y-6">
          <div>
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">Address</span>
            <p class="text-[16px] font-semibold text-on-surface">{{ $address }}</p>
            <p class="text-[15px] text-on-surface-variant mt-1">Mortdale, Sydney NSW</p>
          </div>
          <div>
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">Call or Email</span>
            @if($phone)<p class="text-[16px] text-on-surface"><a class="hover:text-primary font-semibold" href="{{ $phoneHref }}">{{ $phone }}</a></p>@endif
            @if($email)<p class="text-[16px] text-on-surface"><a class="hover:text-primary" href="mailto:{{ $email }}">{{ $email }}</a></p>@endif
            @if(!empty($siteSettings->email_2))<p class="text-[16px] text-on-surface"><a class="hover:text-primary" href="mailto:{{ $siteSettings->email_2 }}">{{ $siteSettings->email_2 }}</a></p>@endif
          </div>
          <div>
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">Opening Hours</span>
            <p class="text-[16px] text-on-surface">{{ $hours }}</p>
          </div>
          <div class="pt-2">
            <a class="inline-flex items-center gap-2 bg-surface-container-high text-primary hover:bg-primary-container hover:text-on-primary px-5 py-3 rounded-lg font-semibold text-[13px] uppercase tracking-wider transition-colors" href="https://maps.google.com/?q={{ urlencode($address) }}" target="_blank" rel="noopener noreferrer">
              <span class="material-symbols-outlined text-[18px]">explore</span> Open in Maps
            </a>
          </div>
        </div>
        <div class="w-full h-72 bg-cover bg-center rounded-2xl overflow-hidden border border-surface-container-highest shadow-sm bg-surface-container">
          <iframe width="100%" height="100%" style="min-height:288px;border:0;" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=151.0770%2C-33.9742%2C151.0870%2C-33.9642&amp;layer=mapnik&amp;marker=-33.9692186%2C151.0820734"></iframe>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
