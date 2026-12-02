@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Contact'])
@section('content')
<div class="flex flex-col w-full">
  <section class="relative w-full pt-8 pb-14 px-5 lg:px-margin overflow-hidden">
    <div class="absolute -top-32 right-1/4 w-96 h-96 bg-primary-container/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-20 -left-20 w-80 h-80 bg-secondary-container/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 mb-6 text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
        <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
        <span class="text-outline-variant">/</span>
        <span class="text-primary font-semibold">Contact Us</span>
      </nav>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-end">
        <div class="lg:col-span-8">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm uppercase tracking-widest mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-secondary-container animate-pulse"></span> Mortdale Sanctuary &amp; Appointment Concierge
          </div>
          <h1 class="font-headline-xl-mobile lg:text-headline-xl text-primary font-semibold tracking-tight text-balance">Begin Your Journey to Radiant Artistry in Mortdale</h1>
          <p class="mt-4 font-body-lg text-body-lg text-on-surface-variant max-w-2xl leading-relaxed">Whether scheduling a bespoke colour session, a smoothing treatment, or seeking expert advice, our dedicated team is here to assist you.</p>
        </div>
        <div class="lg:col-span-4 flex flex-col justify-end lg:items-end">
          <div class="p-4 bg-surface-container rounded-xl w-full max-w-sm shadow-sm">
            <div class="flex items-center justify-between mb-2"><span class="font-label-sm text-label-sm uppercase text-secondary font-semibold tracking-widest">Direct Salon Line</span><span class="inline-flex items-center px-2 py-0.5 rounded-full bg-primary-container text-on-primary font-label-sm text-[10px]">LIVE</span></div>
            @if(!empty($siteSettings->tel_no))<a class="font-headline-sm text-headline-sm text-primary font-medium hover:text-primary-container transition-colors block" href="tel:{{ preg_replace('/[^0-9+]/','',$siteSettings->tel_no) }}">{{ $siteSettings->tel_no }}</a>@endif
            @if(!empty($siteSettings->address))<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $siteSettings->address }}</p>@endif
          </div>
        </div>
      </div>
      <div class="mt-10 pt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="flex items-center gap-3 p-3.5 bg-surface-container-low rounded-lg shadow-sm"><span class="material-symbols-outlined text-primary text-2xl shrink-0">calendar_month</span><div><div class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wide">Open 7 Days</div><div class="font-body-sm text-body-sm text-on-surface-variant">9:30 AM – 6:30 PM</div></div></div>
        <div class="flex items-center gap-3 p-3.5 bg-surface-container-low rounded-lg shadow-sm"><span class="material-symbols-outlined text-primary text-2xl shrink-0">directions_subway</span><div><div class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wide">Mortdale Station</div><div class="font-body-sm text-body-sm text-on-surface-variant">Nearby</div></div></div>
        <div class="flex items-center gap-3 p-3.5 bg-surface-container-low rounded-lg shadow-sm"><span class="material-symbols-outlined text-primary text-2xl shrink-0">local_parking</span><div><div class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wide">Parking</div><div class="font-body-sm text-body-sm text-on-surface-variant">Nearby parking available</div></div></div>
        <div class="flex items-center gap-3 p-3.5 bg-surface-container-low rounded-lg shadow-sm"><span class="material-symbols-outlined text-primary text-2xl shrink-0">sms</span><div><div class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wide">Quick Response</div><div class="font-body-sm text-body-sm text-on-surface-variant">We’ll get back to you</div></div></div>
      </div>
    </div>
  </section>

  @include('front-end.banner.section', ['placement' => 'contact_page'])

  <section class="w-full py-12 px-5 lg:px-margin bg-surface-container-low">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div><span class="font-label-sm text-label-sm uppercase text-secondary font-semibold tracking-widest block mb-2">Lounge Communication Channels</span><h2 class="font-headline-lg-mobile lg:text-headline-lg text-primary font-semibold">Concierge Contact Portals</h2></div>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-md">Connect directly with our team for tailored bookings and enquiries.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
        <div class="group bg-surface rounded-xl p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-all duration-300">
          <div>
            <div class="flex items-center justify-between mb-6"><div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-primary"><span class="material-symbols-outlined text-2xl">call</span></div></div>
            <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Direct Telephone</h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-6">For same-day bookings or immediate schedule adjustments, call our salon direct line.</p>
            @if(!empty($siteSettings->tel_no))<div class="bg-surface-container rounded-lg p-3.5 mb-6"><div class="font-label-sm text-label-sm uppercase text-secondary font-semibold">Salon Desk</div><div class="font-headline-sm text-headline-sm text-primary font-medium tracking-tight mt-0.5">{{ $siteSettings->tel_no }}</div></div>@endif
          </div>
          @if(!empty($siteSettings->tel_no))<a class="w-full inline-flex items-center justify-center gap-2 bg-primary-container text-on-primary hover:bg-primary py-3 px-4 rounded font-label-lg text-label-lg uppercase tracking-wider font-semibold transition-colors shadow-sm" href="tel:{{ preg_replace('/[^0-9+]/','',$siteSettings->tel_no) }}"><span class="material-symbols-outlined text-lg">phone_in_talk</span> Call Salon</a>@endif
        </div>
        <div class="group bg-surface rounded-xl p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-all duration-300">
          <div>
            <div class="flex items-center justify-between mb-6"><div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-primary"><span class="material-symbols-outlined text-2xl">mail</span></div></div>
            <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Digital Enquiry</h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-6">Send detailed questions or inspiration photos directly to our team.</p>
            @if(!empty($siteSettings->email))<div class="bg-surface-container rounded-lg p-3.5 mb-6"><div class="font-label-sm text-label-sm uppercase text-secondary font-semibold">Email</div><div class="font-body-md text-body-md text-primary font-semibold truncate mt-0.5">{{ $siteSettings->email }}</div>@if(!empty($siteSettings->email_2))<div class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $siteSettings->email_2 }}</div>@endif</div>@endif
          </div>
          @if(!empty($siteSettings->email))<a class="w-full inline-flex items-center justify-center gap-2 bg-surface-container-high text-primary hover:bg-primary-container hover:text-on-primary py-3 px-4 rounded font-label-lg text-label-lg uppercase tracking-wider font-semibold transition-colors" href="mailto:{{ $siteSettings->email }}"><span class="material-symbols-outlined text-lg">send</span> Email Us</a>@endif
        </div>
        <div class="group bg-surface rounded-xl p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition-all duration-300">
          <div>
            <div class="flex items-center justify-between mb-6"><div class="w-12 h-12 rounded-lg bg-surface-container-high flex items-center justify-center text-primary"><span class="material-symbols-outlined text-2xl">location_on</span></div></div>
            <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Sanctuary Address</h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-6">Visit our Mortdale lounge for a serene, premium salon experience.</p>
            @if(!empty($siteSettings->address))<div class="bg-surface-container rounded-lg p-3.5 mb-6"><div class="font-label-sm text-label-sm uppercase text-secondary font-semibold">Address</div><div class="font-body-md text-body-md text-primary font-semibold mt-0.5">{{ $siteSettings->address }}</div></div>@endif
          </div>
          <a class="w-full inline-flex items-center justify-center gap-2 bg-surface-container-high text-primary hover:bg-primary-container hover:text-on-primary py-3 px-4 rounded font-label-lg text-label-lg uppercase tracking-wider font-semibold transition-colors" href="https://maps.google.com/?q={{ urlencode($siteSettings->address ?? 'Shop 3/46 Morts Road Mortdale NSW 2223') }}" rel="noopener noreferrer" target="_blank"><span class="material-symbols-outlined text-lg">explore</span> Open in Maps</a>
        </div>
      </div>
    </div>
  </section>

  <section class="w-full py-16 px-5 lg:px-margin">
    <div class="max-w-7xl mx-auto">
      @if(session()->has('message'))
        <div class="mb-6 p-4 rounded-lg bg-surface-container text-primary font-body-md flex items-center gap-2"><span class="material-symbols-outlined text-primary-container">check_circle</span><span>{{ session()->get('message') }}</span></div>
      @endif
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl">
        <div class="lg:col-span-7 bg-surface-container-lowest p-8 md:p-10 rounded-xl shadow-md">
          <div class="mb-8">
            <span class="font-label-sm text-label-sm uppercase text-secondary font-semibold tracking-widest block mb-2">Custom Consultation Dispatch</span>
            <h2 class="font-headline-lg-mobile lg:text-headline-lg text-primary font-semibold">Send an Enquiry or Consultation Request</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-2">Share your desired goals or questions. Our team will respond promptly.</p>
          </div>
          <form class="space-y-6" method="post" action="{{ route('contact-us.mail') }}">
            {!! csrf_field() !!}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block font-label-sm text-label-sm uppercase text-on-surface font-semibold tracking-wider mb-2" for="fullName">Full Name <span class="text-error">*</span></label>
                <input class="w-full bg-surface-container-low px-4 py-3 rounded-lg text-body-md font-body-md text-on-surface placeholder:text-outline-variant focus:bg-surface focus:outline-none focus:ring-2 focus:ring-primary-container transition-all" id="fullName" name="name" value="{{ old('name') }}" placeholder="Your name" required type="text"/>
                <span class="text-red-600 text-sm">{{ $errors->first('name') }}</span>
              </div>
              <div>
                <label class="block font-label-sm text-label-sm uppercase text-on-surface font-semibold tracking-wider mb-2" for="phone">Phone / Mobile</label>
                <input class="w-full bg-surface-container-low px-4 py-3 rounded-lg text-body-md font-body-md text-on-surface placeholder:text-outline-variant focus:bg-surface focus:outline-none focus:ring-2 focus:ring-primary-container transition-all" id="phone" name="phone" value="{{ old('phone') }}" placeholder="0400 000 000" type="text"/>
                <span class="text-red-600 text-sm">{{ $errors->first('phone') }}</span>
              </div>
            </div>
            <div>
              <label class="block font-label-sm text-label-sm uppercase text-on-surface font-semibold tracking-wider mb-2" for="email">Email Address <span class="text-error">*</span></label>
              <input class="w-full bg-surface-container-low px-4 py-3 rounded-lg text-body-md font-body-md text-on-surface placeholder:text-outline-variant focus:bg-surface focus:outline-none focus:ring-2 focus:ring-primary-container transition-all" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required type="email"/>
              <span class="text-red-600 text-sm">{{ $errors->first('email') }}</span>
            </div>
            <div>
              <label class="block font-label-sm text-label-sm uppercase text-on-surface font-semibold tracking-wider mb-2" for="hairHistory">Message / Consultation Notes <span class="text-error">*</span></label>
              <textarea class="w-full bg-surface-container-low px-4 py-3 rounded-lg text-body-md font-body-md text-on-surface placeholder:text-outline-variant focus:bg-surface focus:outline-none focus:ring-2 focus:ring-primary-container transition-all" id="hairHistory" name="message" placeholder="Tell us about your hair goals or enquiry..." rows="5" required>{{ old('message') }}</textarea>
              <span class="text-red-600 text-sm">{{ $errors->first('message') }}</span>
            </div>
            <div>
              @captcha
              <div class="mt-2"><input type="text" id="captcha" name="captcha" class="w-full bg-surface-container-low px-4 py-3 rounded-lg text-body-md font-body-md text-on-surface placeholder:text-outline-variant focus:bg-surface focus:outline-none focus:ring-2 focus:ring-primary-container transition-all" placeholder="Enter Captcha"></div>
              <span class="text-red-600 text-sm">{{ $errors->first('captcha') }}</span>
            </div>
            <div>
              <button class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-primary-container text-on-primary hover:bg-primary py-3.5 px-8 rounded font-label-lg text-label-lg uppercase tracking-wider font-semibold transition-all shadow-md" type="submit"><span class="material-symbols-outlined text-lg">calendar_add_on</span> Send Enquiry</button>
            </div>
          </form>
        </div>

        <div class="lg:col-span-5 flex flex-col gap-6">
          <div class="bg-surface-container rounded-xl p-8 shadow-sm">
            <div class="flex items-center justify-between mb-4"><div class="flex items-center gap-2"><span class="relative flex h-3 w-3"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-container opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-primary-container"></span></span><span class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wider">Sanctuary Operational Status</span></div><span class="px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm uppercase font-semibold">Open</span></div>
            <div class="font-headline-md text-headline-md text-primary font-medium mb-1">Mortdale Atelier</div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mb-6">Welcoming guests in Mortdale and surrounding suburbs.</p>
            <div class="space-y-2.5">
              @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
              <div class="flex items-center justify-between py-2 border-b border-surface-container-highest"><span class="font-label-md text-label-md uppercase text-on-surface">{{ $day }}</span><span class="font-body-md text-body-md text-on-surface font-medium">9:30 AM – 6:30 PM</span></div>
              @endforeach
            </div>
          </div>
          <div class="relative rounded-xl overflow-hidden shadow-sm bg-surface-container-highest min-h-[260px]">
            <iframe width="100%" height="100%" style="min-height:260px;border:0;" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=151.0770%2C-33.9742%2C151.0870%2C-33.9642&amp;layer=mapnik&amp;marker=-33.9692186%2C151.0820734"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="w-full bg-primary text-on-primary py-20 px-5 lg:px-margin relative overflow-hidden">
    <div class="absolute -right-24 -bottom-24 w-96 h-96 rounded-full bg-primary-container/40 pointer-events-none"></div>
    <div class="absolute -left-20 -top-20 w-80 h-80 rounded-full bg-secondary-container/20 pointer-events-none"></div>
    <div class="max-w-5xl mx-auto relative z-10 text-center">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm uppercase tracking-widest mb-6"><span class="material-symbols-outlined text-secondary-container text-sm">star</span> Mortdale's Premier Hair &amp; Beauty Destination</div>
      <h2 class="font-headline-xl-mobile lg:text-headline-xl text-on-primary font-semibold tracking-tight text-balance">Step Into Our Mortdale Sanctuary Today</h2>
      <p class="mt-4 font-body-lg text-body-lg text-surface/90 max-w-2xl mx-auto leading-relaxed">Experience tailored luxury, bespoke colour, and rejuvenating treatments in a warm, unhurried atmosphere.</p>
      <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
        <a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-secondary-container text-on-secondary-container hover:bg-secondary-fixed-dim px-8 py-4 rounded font-label-lg text-label-lg uppercase tracking-wider font-semibold transition-all shadow-md" href="{{ route('appointment') }}"><span class="material-symbols-outlined text-lg">event_available</span> Book Appointment Online</a>
        @if(!empty($siteSettings->tel_no))
        <a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-surface/10 hover:bg-surface/20 text-on-primary px-8 py-4 rounded font-label-lg text-label-lg uppercase tracking-wider font-semibold transition-all" href="tel:{{ preg_replace('/[^0-9+]/','',$siteSettings->tel_no) }}"><span class="material-symbols-outlined text-lg">call</span> Call {{ $siteSettings->tel_no }}</a>
        @endif
      </div>
    </div>
  </section>
</div>
@endsection
