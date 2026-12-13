@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'About'])
@section('content')
@php
  $heroImage = ($model && $model->bgimage) ? asset('uploads/Page/bg/'.$model->bgimage) : (($model && $model->image) ? asset('uploads/Page/thumbnail/'.$model->image) : asset('uploads/Banner/slide-3_1554633350.jpg'));
  $aboutImage = ($model && $model->image) ? asset('uploads/Page/thumbnail/'.$model->image) : $heroImage;
  $hours = $site_data->open_hours ?? '9:30 AM – 6:30 PM';
  $cert = $site_data->cert_title ?? 'Australian certified hairdressers and senior dermal aestheticians.';
@endphp
<div class="flex flex-col w-full">
  <!-- 1. Editorial Hero & Quick Credentials -->
  <section class="w-full py-16 lg:py-24 bg-surface">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">Our Story</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold max-w-4xl mb-5">
        {{ $model->title ?? 'Personal Hair & Beauty Care You Can Trust' }}
      </h1>
      <p class="text-[18px] leading-[1.65] text-on-surface-variant max-w-2xl mb-12">
        A calm, welcoming salon in Mortdale, Sydney, known for friendly service, qualified stylists, and genuine salon products.
      </p>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
        <div class="lg:col-span-8 relative rounded-xl overflow-hidden shadow-lg min-h-[420px]">
          <img alt="{{ $model->title ?? 'RB Hair & Beauty Lounge Interior' }}" class="w-full h-full object-cover" src="{{ $heroImage }}">
          <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/80 via-transparent to-transparent flex items-end p-8">
            <p class="text-left font-headline-sm text-[22px] text-white italic max-w-lg">
              “Every guest is listened to, cared for, and treated like family.”
            </p>
          </div>
        </div>
        <div class="lg:col-span-4 flex flex-col justify-between gap-5">
          <div class="bg-surface-container-lowest p-6 rounded-xl border border-surface-container-highest shadow-sm">
            <span class="text-[12px] uppercase tracking-wider text-secondary font-semibold block mb-1">Open 7 Days</span>
            <span class="font-headline-lg text-[32px] text-primary font-semibold block">{{ $hours }}</span>
            <p class="text-left text-[15px] text-on-surface-variant mt-1">Open Monday to Sunday for your convenience.</p>
          </div>
          <div class="bg-surface-container-lowest p-6 rounded-xl border border-surface-container-highest shadow-sm">
            <span class="text-[12px] uppercase tracking-wider text-secondary font-semibold block mb-1">Australian Certified</span>
            <span class="font-headline-lg text-[32px] text-primary font-semibold block">100% Qualified</span>
            <p class="text-left text-[15px] text-on-surface-variant mt-1">{{ $cert }}</p>
          </div>
          <div class="bg-surface-container-lowest p-6 rounded-xl border border-surface-container-highest shadow-sm">
            <span class="text-[12px] uppercase tracking-wider text-secondary font-semibold block mb-1">Local Reviews</span>
            <span class="font-headline-lg text-[32px] text-primary font-semibold block">3,500+ Clients</span>
            <p class="text-left text-[15px] text-on-surface-variant mt-1">5-star local Mortdale &amp; Sydney reviews.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. The Founders -->
  @include('front-end.banner.section', ['page' => 'about', 'anchor' => 'page_top'])
  <section class="w-full py-20 lg:py-24 bg-surface-container-low">
    <div class="max-w-7xl mx-auto px-6 md:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
      <div class="lg:col-span-5">
        <div class="aspect-[4/5] overflow-hidden rounded-xl shadow-lg bg-surface-container">
          <img alt="Mausami Rajbhandari Piya and Sandesh Rajbhandari" class="w-full h-full object-cover" src="{{ $aboutImage }}">
        </div>
      </div>
      <div class="lg:col-span-7">
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">01 / Our Founders</span>
        <h2 class="font-headline-lg text-[36px] lg:text-[42px] leading-[1.18] text-primary font-semibold mb-6">
          Meet Mausami &amp; Sandesh
        </h2>
        <div class="text-[17px] leading-[1.7] text-on-surface mb-5 prose max-w-none">
          {!! $model->content ?? '<p><strong class="text-primary">Mausami Rajbhandari Piya</strong> and <strong class="text-primary">Sandesh Rajbhandari</strong> opened RB Hair &amp; Beauty Lounge to bring warm, family-style hospitality and great hair and beauty care to Mortdale.</p><p>We take time to understand your hair type, skin needs, and daily routine so you leave feeling confident and refreshed.</p>' !!}
        </div>
        <blockquote class="bg-surface-container-lowest p-6 rounded-xl border-l-4 border-primary font-headline-sm text-[21px] text-primary italic shadow-sm mt-8">
          “A salon visit should feel relaxing, friendly, and leave you feeling your absolute best.”
        </blockquote>
      </div>
    </div>
  </section>

  <!-- 3. Core Pillars -->
  @include('front-end.banner.section', ['page' => 'about', 'anchor' => 'after_story'])
  <section class="w-full py-20 lg:py-24 bg-surface">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <div class="max-w-2xl mb-12">
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">02 / Why Choose Us</span>
        <h2 class="font-headline-lg text-[36px] lg:text-[42px] leading-[1.18] text-primary font-semibold">Our Promise to Every Guest</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-surface-container-highest shadow-sm">
          <div class="w-12 h-12 rounded-lg bg-primary text-on-primary flex items-center justify-center mb-5">
            <span class="material-symbols-outlined text-[24px]">verified</span>
          </div>
          <h3 class="font-headline-sm text-[22px] text-primary mb-3">Trained &amp; Qualified</h3>
          <p class="text-left text-[16px] leading-[1.65] text-on-surface-variant">Australian-qualified hairdressers and beauty therapists for haircuts, colour, and facials.</p>
        </div>
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-surface-container-highest shadow-sm">
          <div class="w-12 h-12 rounded-lg bg-secondary-container text-on-surface flex items-center justify-center mb-5">
            <span class="material-symbols-outlined text-[24px]">spa</span>
          </div>
          <h3 class="font-headline-sm text-[22px] text-primary mb-3">Trusted Products</h3>
          <p class="text-left text-[16px] leading-[1.65] text-on-surface-variant">Genuine Brasil Cacau Keratin, Nutri Care masks, and Wine Therapy serums for healthy hair.</p>
        </div>
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-surface-container-highest shadow-sm">
          <div class="w-12 h-12 rounded-lg bg-primary text-on-primary flex items-center justify-center mb-5">
            <span class="material-symbols-outlined text-[24px]">chair</span>
          </div>
          <h3 class="font-headline-sm text-[22px] text-primary mb-3">Calm, Friendly Salon</h3>
          <p class="text-[16px] leading-[1.65] text-on-surface-variant">Step out of the busy street into a peaceful Mortdale studio with 1-on-1 attention.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Inside the Lounge -->
  <section class="w-full py-20 bg-surface-container-low">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <div class="relative rounded-xl overflow-hidden shadow-md aspect-[4/3]">
          <img alt="Styling Suites" class="w-full h-full object-cover" src="{{ asset('uploads/Gallery/thumbnail/53529092_536089696916152_5616830746489520128_o_1554794172.jpg') }}">
          <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-inverse-surface/80 to-transparent p-6">
            <span class="text-[14px] uppercase tracking-wider text-white font-semibold">Styling Chairs &amp; Mirrors</span>
          </div>
        </div>
        <div class="relative rounded-xl overflow-hidden shadow-md aspect-[4/3]">
          <img alt="Scalp Ritual Basins" class="w-full h-full object-cover" src="{{ asset('uploads/Gallery/thumbnail/56247767_549858485539273_1388117049061933056_o_1554794154.jpg') }}">
          <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-inverse-surface/80 to-transparent p-6">
            <span class="text-[14px] uppercase tracking-wider text-white font-semibold">Relaxing Wash Lounge</span>
          </div>
        </div>
      </div>
      <div class="text-center">
        <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-8 py-4 text-[13px] uppercase tracking-wider font-semibold rounded shadow-md transition-colors" href="{{ route('appointment') }}">Book Your Visit</a>
      </div>
    </div>
  </section>
  @include('front-end.banner.section', ['page' => 'about', 'anchor' => 'page_bottom'])
</div>
@endsection
