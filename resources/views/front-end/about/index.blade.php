@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'About'])
@section('content')
@php
  $scAboutHero = $staticContents['about']['hero'] ?? null;
  $scAboutFounders = $staticContents['about']['founders'] ?? null;
  $heroImage = optional($scAboutHero)->imageUrl() ?? (($model && $model->bgimage) ? asset('uploads/Page/bg/'.$model->bgimage) : (($model && $model->image) ? asset('uploads/Page/thumbnail/'.$model->image) : ''));
  $aboutImage = optional($scAboutFounders)->imageUrl() ?? (($model && $model->image) ? asset('uploads/Page/thumbnail/'.$model->image) : $heroImage);
  $hours = $site_data->open_hours ?? '9:30 AM – 6:30 PM';
  $cert = $site_data->cert_title ?? 'Australian certified hairdressers and senior dermal aestheticians.';
  $scAboutPillars = $staticContents['about']['pillars'] ?? null;
  $scAboutPillarsPoints = optional($scAboutPillars)->settings['points'] ?? [
      ['title' => 'Trained & Qualified', 'text' => 'Australian-qualified hairdressers and beauty therapists for haircuts, colour, and facials.'],
      ['title' => 'Trusted Products', 'text' => 'Genuine Brasil Cacau Keratin, Nutri Care masks, and Wine Therapy serums for healthy hair.'],
      ['title' => 'Calm, Friendly Salon', 'text' => 'Step out of the busy street into a peaceful Mortdale studio with 1-on-1 attention.'],
  ];
@endphp
<div class="flex flex-col w-full">
  @include('front-end.banner.section', ['page' => 'about', 'anchor' => 'page_top'])
  <!-- 1. Editorial Hero & Quick Credentials -->
  <section class="relative w-full py-16 lg:py-24 bg-surface overflow-hidden">
    @if(optional($scAboutHero)->imageUrl())
      <img src="{{ $scAboutHero->imageUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
      <div class="absolute inset-0 bg-surface/80" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">{{ $scAboutHero->eyebrow ?? 'Our Story' }}</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold max-w-4xl mb-5">
        {{ $model->title ?? 'Personal Hair & Beauty Care You Can Trust' }}
      </h1>
      <p class="text-[18px] leading-[1.65] text-on-surface-variant max-w-2xl mb-12">
        {!! $scAboutHero->subtitle ?? 'A calm, welcoming salon in Mortdale, Sydney, known for friendly service, qualified stylists, and genuine salon products.' !!}
      </p>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
        @if($heroImage)
        <div class="lg:col-span-8 relative rounded-xl overflow-hidden shadow-lg min-h-[420px]">
          <img alt="{{ $model->title ?? 'RB Hair & Beauty Lounge Interior' }}" class="w-full h-full object-cover" src="{{ $heroImage }}">
          <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/80 via-transparent to-transparent flex items-end p-8">
            <p class="text-left font-headline-sm text-[22px] text-white italic max-w-lg">
              {!! $scAboutHero->content ?? '“Every guest is listened to, cared for, and treated like family.”' !!}
            </p>
          </div>
        </div>
        @endif
        <div class="lg:col-span-4 flex flex-col justify-between gap-5">
          <div class="bg-surface-container-lowest p-6 rounded-xl border border-surface-container-highest shadow-sm">
            <span class="text-[12px] uppercase tracking-wider text-secondary font-semibold block mb-1">Open 7 Days</span>
            <span class="font-headline-lg text-[22px] text-primary font-semibold block">{{ $hours }}</span>
            <p class="text-left text-[15px] text-on-surface-variant mt-1">Open Monday to Sunday for your convenience.</p>
          </div>
          <div class="bg-surface-container-lowest p-6 rounded-xl border border-surface-container-highest shadow-sm">
            <span class="text-[12px] uppercase tracking-wider text-secondary font-semibold block mb-1">Australian Certified</span>
            <span class="font-headline-lg text-[22px] text-primary font-semibold block">100% Qualified</span>
            <p class="text-left text-[15px] text-on-surface-variant mt-1">{{ $cert }}</p>
          </div>
          <div class="bg-surface-container-lowest p-6 rounded-xl border border-surface-container-highest shadow-sm">
            <span class="text-[12px] uppercase tracking-wider text-secondary font-semibold block mb-1">Local Reviews</span>
            <span class="font-headline-lg text-[22px] text-primary font-semibold block">3,500+ Clients</span>
            <p class="text-left text-[15px] text-on-surface-variant mt-1">5-star local Mortdale &amp; Sydney reviews.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. The Founders -->
  <section class="w-full py-20 lg:py-24 bg-surface-container-low">
    <div class="max-w-7xl mx-auto px-6 md:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
      <div class="lg:col-span-5">
        @if($aboutImage)
        <div class="aspect-[4/5] overflow-hidden rounded-xl shadow-lg bg-surface-container">
          <img alt="Mausami Rajbhandari Piya and Sandesh Rajbhandari" class="w-full h-full object-cover" src="{{ $aboutImage }}">
        </div>
        @endif
      </div>
      <div class="lg:col-span-7">
         <p class="rb-eyebrow">{{ $scAboutFounders->eyebrow ?? 'Our Founders' }}</p>

        <h2 class="font-headline-lg text-[36px] lg:text-[42px] leading-[1.18] text-primary font-semibold mb-6">
          {{ $scAboutFounders->title ?? 'Meet Mausami & Sandesh' }}
        </h2>
        <div class="text-[17px] leading-[1.7] text-on-surface mb-5 prose max-w-none">
          @if(!empty($scAboutFounders->content))
            {!! $scAboutFounders->content !!}
          @else
            {!! $model->content ?? '<p><strong class="text-primary">Mausami Rajbhandari Piya</strong> and <strong class="text-primary">Sandesh Rajbhandari</strong> opened RB Hair &amp; Beauty Lounge to bring warm, family-style hospitality and great hair and beauty care to Mortdale.</p><p>We take time to understand your hair type, skin needs, and daily routine so you leave feeling confident and refreshed.</p>' !!}
          @endif
        </div>
        <blockquote class="bg-surface-container-lowest p-6 rounded-xl border-l-4 border-primary font-headline-sm text-[21px] text-primary italic shadow-sm mt-8">
          {!! $scAboutFounders->subtitle ?? '“A salon visit should feel relaxing, friendly, and leave you feeling your absolute best.”' !!}
        </blockquote>
      </div>
    </div>
  </section>

  <!-- 3. Core Pillars -->
  @include('front-end.banner.section', ['page' => 'about', 'anchor' => 'after_story'])
  <section class="w-full py-20 lg:py-24 bg-surface">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <div class="max-w-2xl mb-12">
        <p class="rb-eyebrow">{{ $scAboutPillars->eyebrow ?? 'Why choose Us' }}</p>
        <h2 class="font-headline-lg text-[36px] lg:text-[42px] leading-[1.18] text-primary font-semibold">{{ $scAboutPillars->title ?? 'Our Promise to Every Guest' }}</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($scAboutPillarsPoints as $pillar)
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-surface-container-highest shadow-sm">
          <div class="w-12 h-12 rounded-lg {{ $loop->index === 1 ? 'bg-secondary-container text-on-surface' : 'bg-primary text-on-primary' }} flex items-center justify-center mb-5">
            <span class="material-symbols-outlined text-[24px]">{{ ['verified', 'spa', 'chair'][$loop->index] ?? 'verified' }}</span>
          </div>
          <h3 class="font-headline-sm text-[22px] text-primary mb-3">{{ $pillar['title'] ?? '' }}</h3>
          <p class="text-left text-[16px] leading-[1.65] text-on-surface-variant">{{ $pillar['text'] ?? '' }}</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  
  @include('front-end.banner.section', ['page' => 'about', 'anchor' => 'page_bottom'])
</div>
@endsection
