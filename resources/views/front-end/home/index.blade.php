@extends('layouts.front-end.stitch')
@section('content')
@php
  $heroSlides = isset($banners) ? $banners->values() : collect();
  $defaultHeroBg = 'https://lh3.googleusercontent.com/aida-public/AB6AXuB09uVOAkdz0Ir0Z6zspt8_K5rzaxtXY_tZj_RJ-hSIkmaXTqdiGVlREDzHpMljrvvG28APDouJ5ZjZA_vMUO1VLBs_WgiKzoQPtfuGPseWW6X0bSSWR4d2ZSdIF-G3Bm52F1Avqdrio7QnJY49_9dSjfqLkX0-xo5CE1ZJXBRopWUYItszNl9UCIGfDK7z2UOV3gXNd7T79vpaegSatRwYKWaLdtUi2NciT1enoX06';
  if ($heroSlides->isEmpty()) {
      $heroSlides = collect([(object)[
          'image' => null,
          'title' => 'Bespoke Hair Artistry & Holistic Beauty',
          'subtitle' => 'Mortdale, Sydney • Australian Certified',
          'content' => 'Australian certified hairdressers and beauticians dedicated to VIP care, customised treatments, and genuine products in a serene Mortdale sanctuary.',
      ]]);
  }
  $welcome = isset($first_page) ? $first_page->first() : null;
@endphp

<section id="home-hero-slider" class="relative w-full min-h-[870px] -mt-20 pt-32 pb-space-xl overflow-hidden">
  @foreach($heroSlides as $i => $hero)
    @php
      $heroBg = $hero && !empty($hero->image) ? asset('uploads/Banner/'.$hero->image) : $defaultHeroBg;
      $heroTitle = $hero && !empty($hero->title) ? $hero->title : 'Bespoke Hair Artistry & Holistic Beauty';
      $heroSubtitle = $hero && !empty($hero->subtitle) ? $hero->subtitle : 'Mortdale, Sydney • Australian Certified';
      $heroContent = $hero && !empty($hero->content) ? strip_tags($hero->content) : 'Australian certified hairdressers and beauticians dedicated to VIP care, customised treatments, and genuine products in a serene Mortdale sanctuary.';
    @endphp
    <div class="hero-slide absolute inset-0 transition-opacity duration-700 ease-in-out {{ $i === 0 ? 'opacity-100 z-[1]' : 'opacity-0 z-0 pointer-events-none' }}" data-hero-slide="{{ $i }}">
      <div class="absolute inset-0 bg-cover bg-center w-full h-full" style="background-image: url('{{ $heroBg }}')"></div>
      <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/90 via-inverse-surface/50 to-transparent"></div>
      <div class="relative z-10 min-h-[870px] flex items-end pb-space-xl max-w-7xl mx-auto px-5 lg:px-margin w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-end w-full">
          <div class="lg:col-span-8 text-surface">
            <span class="inline-block font-label-sm text-label-sm uppercase text-secondary-fixed-dim bg-inverse-surface/60 border border-secondary-container/40 px-3 py-1 rounded mb-space-sm tracking-widest backdrop-blur-sm">{{ $heroSubtitle }}</span>
            <h1 class="font-headline-xl-mobile lg:text-[56px] lg:leading-[64px] text-surface mb-space-md font-semibold">{!! $heroTitle !!}</h1>
            <p class="font-body-lg text-body-lg text-surface/90 max-w-2xl mb-space-lg">{{ $heroContent }}</p>
            <div class="flex flex-wrap items-center gap-space-md">
              <a class="bg-primary text-on-primary hover:bg-primary-container px-space-lg py-space-md font-label-lg text-label-lg uppercase transition-all duration-300 shadow-md rounded" href="{{ route('appointment') }}">Book Appointment</a>
              <a class="bg-surface/10 backdrop-blur-md border border-surface/20 text-surface hover:bg-surface/20 hover:border-secondary-container px-space-lg py-space-md font-label-lg text-label-lg uppercase transition-colors rounded" href="{{ route('services') }}">Explore Services</a>
            </div>
          </div>
          <div class="lg:col-span-4 hidden lg:flex flex-col items-end text-right text-surface/80">
            <span class="font-label-sm text-label-sm uppercase text-secondary-fixed-dim mb-space-xs font-semibold tracking-wider">Open Daily</span>
            <span class="font-body-md text-body-md text-surface font-medium">{{ $site_data->open_hours ?? '9:30 AM – 6:30 PM' }}</span>
            @if(!empty($site_data->tel_no))<span class="font-body-md text-body-md mt-space-xs text-secondary-fixed">{{ $site_data->tel_no }}</span>@endif
          </div>
        </div>
      </div>
    </div>
  @endforeach

  @if($heroSlides->count() > 1)
    <button type="button" class="hero-prev absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-surface/15 hover:bg-surface/25 text-surface border border-surface/20 backdrop-blur-sm flex items-center justify-center transition-colors" aria-label="Previous slide">
      <span class="material-symbols-outlined">chevron_left</span>
    </button>
    <button type="button" class="hero-next absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-surface/15 hover:bg-surface/25 text-surface border border-surface/20 backdrop-blur-sm flex items-center justify-center transition-colors" aria-label="Next slide">
      <span class="material-symbols-outlined">chevron_right</span>
    </button>
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
      @foreach($heroSlides as $i => $hero)
        <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full transition-all {{ $i === 0 ? 'bg-surface w-7' : 'bg-surface/45 hover:bg-surface/70' }}" data-hero-dot="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}"></button>
      @endforeach
    </div>
  @endif
</section>

<section class="w-full py-space-xl bg-surface">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
    <div class="lg:col-span-6 relative">
      <div class="w-full aspect-[4/5] overflow-hidden bg-surface-container rounded-lg border border-surface-container-highest">
        @if($welcome && $welcome->image)
          <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" src="{{ asset('uploads/Page/thumbnail/'.$welcome->image) }}" alt="{{ $welcome->title }}"/>
        @else
          <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" src="https://lh3.googleusercontent.com/aida-public/AB6AXuClzP8guCpgt0XGpcUIvmcfWQVBlkaygZix_ezDGF2efsmZDjXMqzg-hEuU6CkyJ1wDy2tv96YUjtLWTK_RAqlWEgdu_qwFTqwYUttNf9pSJe9csQz84Aae-twCQpci59hVhCqHRaEVsRmEcj-BmDnIF1TACpoaLsWP0lnom1Z_kYW9VO_VOcrdBia2ahUQ6JHrXgHXrJ-iviMw9vCddzHPPY2zqnYJEgYnec9h-wP2" alt="RB Hair & Beauty Lounge"/>
        @endif
      </div>
      <div class="hidden md:block bg-surface-container-low p-space-lg max-w-xs -mt-20 ml-auto relative z-10 shadow-lg border-l-4 border-primary rounded-r">
        <span class="font-label-sm text-label-sm uppercase text-primary font-semibold block mb-space-xs tracking-wider">01 / Philosophy</span>
        <p class="font-headline-sm text-headline-sm text-on-surface">Every client leaves feeling like the best version of themselves.</p>
      </div>
    </div>
    <div class="lg:col-span-6 flex flex-col justify-center">
      <span class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wider mb-space-sm inline-flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-secondary-container"></span>Welcome to RB Hair &amp; Beauty Lounge</span>
      <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface mb-space-md">{{ $welcome->title ?? 'A Sanctuary of Unhurried Luxury & Tailored Care' }}</h2>
      <div class="font-body-lg text-body-lg text-on-surface-variant mb-space-md prose max-w-none">{!! $welcome->content ?? 'RB Hair & Beauty Lounge offers a wide range of services tailored to meet our clients’ needs.' !!}</div>
      <div class="flex items-center gap-space-lg">
        <a class="font-label-lg text-label-lg uppercase text-primary hover:text-primary-container transition-colors flex items-center gap-space-xs font-semibold group" href="{{ route('about.index') }}">Our Story <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span></a>
      </div>
    </div>
  </div>
</section>

<section class="w-full py-space-xl bg-surface-container-low">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-end mb-space-xl">
      <div class="lg:col-span-7">
        <span class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wider block mb-space-xs">02 / Curated Menu</span>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface">Our Specialties &amp; Featured Services</h2>
      </div>
      <div class="lg:col-span-5 lg:text-right">
        <a class="inline-flex items-center gap-space-xs font-label-lg text-label-lg uppercase text-primary hover:text-primary-container transition-colors font-semibold" href="{{ route('services') }}">Explore All Services <span class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
      </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
      <div class="lg:col-span-5 flex flex-col gap-space-md">
        <div class="w-full aspect-[3/4] overflow-hidden bg-surface-container rounded-lg border border-surface-container-highest">
          @php $featuredCat = isset($categories) ? $categories->first() : null; @endphp
          <img class="w-full h-full object-cover" src="{{ $featuredCat && $featuredCat->image ? asset('uploads/ServiceCategory/thumbnail/'.$featuredCat->image) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuDO99OKHyTxUVSHlSvf1ShyFnQvUXUHjpovMF5KAaX9QWAssmMIciZWwmHzjeAOCmMM141RevoZdSVnBaskcB04Z528Givs0EolsG26VvrjuqZRUAf9Xv9I5oLUEAGcv_lRBQdUzvf1FbtMtVd6iui3grrE_RhuGvDmZB1C5raEgk1cMenLG8D_fq2c_k7KR_-O7n5m_zx4SXH7rfzN4yGh9Fo_Xbu9vo1yax8A3xmJ' }}" alt="Featured service"/>
        </div>
        <div class="bg-surface p-space-lg rounded-lg border-l-4 border-secondary-container shadow-sm">
          <span class="font-label-sm text-label-sm uppercase text-primary font-semibold block mb-space-xs tracking-wider">Signature Specialization</span>
          <h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Hair, Threading &amp; Beauty</h3>
          <p class="font-body-md text-body-md text-on-surface-variant">From precision straightening to delicate threading and rejuvenating facials, every treatment is performed with certified expertise.</p>
        </div>
      </div>
      <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-gutter">
        @foreach(($categories ?? collect())->take(8) as $i => $cat)
        <a class="group bg-surface p-space-lg flex flex-col justify-between hover:bg-surface-container-highest/70 hover:shadow-md transition-all duration-300 rounded-lg border border-surface-container-highest" href="{{ route('category', $cat->slug) }}">
          <div>
            <span class="font-label-sm text-label-sm text-secondary font-bold block mb-space-sm">{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</span>
            <h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs group-hover:text-primary transition-colors">{{ $cat->title }}</h3>
            <p class="font-body-md text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit(strip_tags($cat->content ?? $cat->short_description ?? 'Discover our expert service tailored for you.'), 90) }}</p>
          </div>
          <span class="material-symbols-outlined text-primary group-hover:translate-x-1 transition-transform mt-space-md text-[20px]">arrow_forward</span>
        </a>
        @endforeach
      </div>
    </div>
  </div>
</section>

@include('front-end.banner.section', ['placement' => 'home_after_services'])

<section class="w-full py-space-xl bg-surface">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="max-w-2xl mb-space-xl">
      <span class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wider block mb-space-xs">03 / The RB Standard</span>
      <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface">Why Choose RB Hair &amp; Beauty Lounge</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
      <div class="bg-surface-container-low p-space-lg flex flex-col justify-between rounded-lg border border-surface-container-highest/80 hover:border-primary/40 transition-colors">
        <div><div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center mb-space-md text-primary"><span class="material-symbols-outlined text-[28px]">verified</span></div><h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Experienced Beautician &amp; Hair Dresser</h3><p class="font-body-md text-body-md text-on-surface-variant">Australian certified professionals bringing years of refined technique, attentive consultation, and consistent artistry.</p></div>
      </div>
      <div class="bg-surface-container-low p-space-lg flex flex-col justify-between rounded-lg border border-surface-container-highest/80 hover:border-primary/40 transition-colors">
        <div><div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center mb-space-md text-primary"><span class="material-symbols-outlined text-[28px]">spa</span></div><h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Friendly Environment</h3><p class="font-body-md text-body-md text-on-surface-variant">A warm, family-like atmosphere where you are genuinely listened to, unhurried, and cared for from arrival to finish.</p></div>
      </div>
      <div class="bg-surface-container-low p-space-lg flex flex-col justify-between rounded-lg border border-surface-container-highest/80 hover:border-primary/40 transition-colors">
        <div><div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center mb-space-md text-primary"><span class="material-symbols-outlined text-[28px]">diamond</span></div><h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Genuine Products With Best Price</h3><p class="font-body-md text-body-md text-on-surface-variant">Authentic, salon-grade formulations paired with transparent, accessible pricing so luxury care remains effortless.</p></div>
      </div>
    </div>
  </div>
</section>

@if(isset($featuredProducts) && $featuredProducts->count() > 0)
<section class="w-full py-space-xl bg-surface-container-low">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-end mb-space-xl">
      <div class="lg:col-span-7">
        <span class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wider block mb-space-xs">04 / Salon Apothecary</span>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface">Featured Products</h2>
      </div>
      <div class="lg:col-span-5 lg:text-right">
        <a class="inline-flex items-center gap-space-xs font-label-lg text-label-lg uppercase text-primary hover:text-primary-container transition-colors font-semibold" href="{{ route('productList') }}">View All Products <span class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
      </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
      @foreach($featuredProducts as $product)
      <div class="group bg-surface flex flex-col rounded-lg overflow-hidden border border-surface-container-highest shadow-sm">
        <div class="w-full aspect-square overflow-hidden bg-surface-container">
          <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $product->image ? asset('uploads/Product/thumbnail/'.$product->image) : asset('resources/front-end/images/no-image.jpg') }}" alt="{{ $product->title }}"/>
        </div>
        <div class="p-space-lg">
          <span class="font-label-sm text-label-sm uppercase text-secondary font-semibold block mb-space-xs tracking-wider">Featured</span>
          <h3 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">{{ $product->title }}</h3>
          <p class="font-body-md text-body-md text-on-surface-variant">{{ \Illuminate\Support\Str::limit(strip_tags($product->short_description ?? $product->content ?? ''), 90) }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<section class="w-full py-space-xl bg-surface">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-end mb-space-xl">
      <div class="lg:col-span-7">
        <span class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wider block mb-space-xs">05 / Portfolio</span>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface">Salon &amp; Hairstyle Gallery</h2>
      </div>
      <div class="lg:col-span-5 lg:text-right">
        <a class="inline-flex items-center gap-space-xs font-label-lg text-label-lg uppercase text-primary hover:text-primary-container transition-colors font-semibold" href="{{ url('albums') }}">View Full Gallery <span class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
      </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
      @php
        $galleryFallbacks = [
          'https://lh3.googleusercontent.com/aida-public/AB6AXuA4_2MV-5eH3B7eMB3ee8mfXa2oWz6LQGcmkDabSlF6KYikJB6RkcyRKx9Zhak47kMawU1zV9M78FQzzo_TR1KAiABvTopLv5AvH6TwRj45eBi9sKL9ZC9lx_iS7mW0jGpOBqOTMorLDp_6c_VYVKP-UMOqjVxeIhQa3U4HPe-xjYekIj51NQF4o_UR6D8EdA1KQWj11GLV95nTKy2TxQmvqeZrgKoQuXWgVJdC-ns',
          'https://lh3.googleusercontent.com/aida-public/AB6AXuBwwY3xnsKkksSvagu4X7k_d-aMcnfyeqWG2MmnW3B6USBoQPh8I4-vrpxfEZbeN2KfRIk5giINSgVUI1uEAW7xM0MKFgrbtnIWmUHUYRbDHFTe9Ko52oWhF6IvBas-U57HUyg_52mVJ1YP2PGicItcMs839NFIxiVP_NrF3EuJra8o7Uu_TaWkKbMVSnGUZP44tO4rvH4w4_Kpv5OqNczZHn-8QkP82qh0VGKEE3Cj',
          'https://lh3.googleusercontent.com/aida-public/AB6AXuB9Dc1wOeGGOlBIDNneWJSBiBrui2INTmJQk0pXKvRFGOm6prX1sHUVBlijdlqieQt_41c4Z4n-WMlTdHYqn4VnsfZ4xPQ4rMl09pmc6yQmGyu9Vzdi5_NpTCG6_8kTGHtR0q1AgwydhRZ-ngN6qzbxdFbNe_8WBNCgjTZbxoH8DyqFASrje-zgt7qnYyqMKXHs083WWlJb2UmqLdAz1vwnf4JRXr2kaVZQGsE5Cx_p'
        ];
        $galleryItems = isset($galleryImages) && $galleryImages->count() ? $galleryImages : collect();
      @endphp
      <div class="md:col-span-6 aspect-[4/3] overflow-hidden bg-surface-container rounded-lg border border-surface-container-highest">
        @php $g0 = $galleryItems->get(0); @endphp
        <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" src="{{ $g0 && $g0->image ? asset('uploads/Gallery/thumbnail/'.$g0->image) : $galleryFallbacks[0] }}" alt="Gallery image"/>
      </div>
      <div class="md:col-span-3 aspect-[3/4] md:aspect-auto overflow-hidden bg-surface-container rounded-lg border border-surface-container-highest">
        @php $g1 = $galleryItems->get(1); @endphp
        <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" src="{{ $g1 && $g1->image ? asset('uploads/Gallery/thumbnail/'.$g1->image) : $galleryFallbacks[1] }}" alt="Gallery image"/>
      </div>
      <div class="md:col-span-3 aspect-[3/4] md:aspect-auto overflow-hidden bg-surface-container rounded-lg border border-surface-container-highest">
        @php $g2 = $galleryItems->get(2); @endphp
        <img class="w-full h-full object-cover hover:scale-105 transition-transform duration-700" src="{{ $g2 && $g2->image ? asset('uploads/Gallery/thumbnail/'.$g2->image) : $galleryFallbacks[2] }}" alt="Gallery image"/>
      </div>
    </div>
  </div>
</section>

<section class="w-full py-space-xl bg-surface-container-low">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
      <div>
        <span class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wider block mb-space-xs">06 / Client Voices</span>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface">Many Clients Are Happy With Our Services</h2>
      </div>
      <div class="flex items-center gap-space-sm">
        <button aria-label="Previous testimonial" class="w-10 h-10 bg-surface text-on-surface hover:bg-primary hover:text-on-primary rounded border border-surface-container-highest flex items-center justify-center transition-colors shadow-sm" id="prev-testimonial"><span class="material-symbols-outlined text-[20px]">arrow_back</span></button>
        <button aria-label="Next testimonial" class="w-10 h-10 bg-surface text-on-surface hover:bg-primary hover:text-on-primary rounded border border-surface-container-highest flex items-center justify-center transition-colors shadow-sm" id="next-testimonial"><span class="material-symbols-outlined text-[20px]">arrow_forward</span></button>
      </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg" id="testimonial-grid">
      @foreach(($testimonials ?? collect())->take(3) as $testimonial)
      <div class="bg-surface p-space-lg flex flex-col justify-between rounded-lg border border-surface-container-highest shadow-sm">
        <div>
          <div class="flex items-center gap-space-xs text-[#ca8a04] mb-space-md">
            @for($s=0;$s<5;$s++)<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;">star</span>@endfor
          </div>
          <p class="font-body-lg text-body-lg text-on-surface mb-space-lg">“{!! strip_tags($testimonial->content) !!}”</p>
        </div>
        <div>
          <h4 class="font-headline-sm text-headline-sm text-on-surface">{{ $testimonial->name }}</h4>
          <span class="font-label-sm text-label-sm uppercase text-primary font-medium tracking-wider">{{ $testimonial->profession }}</span>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

@include('front-end.banner.section', ['placement' => 'home_before_cta'])

<section class="w-full py-space-xl bg-[#0a462e] text-on-primary relative overflow-hidden">
  <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-secondary-container/10 blur-3xl pointer-events-none"></div>
  <div class="relative z-10 max-w-7xl mx-auto px-5 lg:px-margin flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-lg">
    <div class="max-w-2xl">
      <span class="font-label-sm text-label-sm uppercase text-secondary-fixed-dim block mb-space-xs tracking-wider font-semibold">Online Reservations</span>
      <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-primary mb-space-sm">Are You Looking for an Online Appointment?</h2>
      <p class="font-body-lg text-body-lg text-on-primary/90">Reserve your bespoke hair or beauty session in Mortdale today and experience unhurried VIP care.</p>
    </div>
    <a class="bg-surface text-primary hover:bg-secondary-fixed hover:text-on-secondary-fixed px-space-lg py-space-md font-label-lg text-label-lg uppercase transition-all duration-300 shadow-md shrink-0 rounded font-semibold" href="{{ route('appointment') }}">Book Appointment</a>
  </div>
</section>

<section class="w-full py-space-xl bg-surface">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
    <div class="lg:col-span-5">
      <span class="font-label-sm text-label-sm uppercase text-primary font-semibold tracking-wider block mb-space-xs">07 / Visit Us</span>
      <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface mb-space-md">Mortdale Sanctuary</h2>
      <p class="font-body-md text-body-md text-on-surface-variant mb-space-lg">Conveniently located in front of the IGA Car Park on Morts Road. We welcome you seven days a week.</p>
      <div class="space-y-space-md">
        <div class="flex items-start gap-space-md">
          <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0 text-primary"><span class="material-symbols-outlined text-[22px]">location_on</span></div>
          <div><span class="font-label-sm text-label-sm uppercase text-primary font-semibold block">Address</span><p class="font-body-md text-body-md text-on-surface-variant">{{ $site_data->address ?? 'Shop 3/46 Morts Road, Mortdale, NSW 2223, Sydney Australia' }}</p></div>
        </div>
        @if(!empty($site_data->tel_no))
        <div class="flex items-start gap-space-md">
          <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0 text-primary"><span class="material-symbols-outlined text-[22px]">call</span></div>
          <div><span class="font-label-sm text-label-sm uppercase text-primary font-semibold block">Phone</span><a class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors font-medium" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}">{{ $site_data->tel_no }}</a></div>
        </div>
        @endif
        <div class="flex items-start gap-space-md">
          <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center shrink-0 text-primary"><span class="material-symbols-outlined text-[22px]">schedule</span></div>
          <div><span class="font-label-sm text-label-sm uppercase text-primary font-semibold block">Opening Hours</span><p class="font-body-md text-body-md text-on-surface-variant">{{ $site_data->open_hours ?? '9:30 AM – 6:30 PM (Mon – Sun)' }}</p></div>
        </div>
      </div>
    </div>
    <div class="lg:col-span-7">
      <div class="w-full h-96 bg-surface-container rounded-lg border border-surface-container-highest shadow-sm overflow-hidden">
        <iframe src="https://www.google.com/maps?q=Shop+3/46+Morts+Road,+Mortdale,+NSW+2223,+Sydney+Australia&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
</section>

@php
  $testimonialJs = ($testimonials ?? collect())->map(function($t){ return ['quote'=>strip_tags($t->content), 'name'=>$t->name, 'role'=>$t->profession]; })->values();
@endphp
<script>
(function(){
  const testimonials = @json($testimonialJs);
  if (!testimonials.length) return;
  let startIndex = 0;
  const grid = document.getElementById('testimonial-grid');
  const prevBtn = document.getElementById('prev-testimonial');
  const nextBtn = document.getElementById('next-testimonial');
  function renderTestimonials(){
    if(!grid) return;
    const items=[];
    for(let i=0;i<3;i++){
      const item=testimonials[(startIndex+i)%testimonials.length];
      items.push(`<div class="bg-surface p-space-lg flex flex-col justify-between rounded-lg border border-surface-container-highest shadow-sm"><div><div class="flex items-center gap-space-xs text-[#ca8a04] mb-space-md">${'<span class="material-symbols-outlined text-[18px]" style="font-variation-settings: \'FILL\' 1;">star</span>'.repeat(5)}</div><p class="font-body-lg text-body-lg text-on-surface mb-space-lg">“${item.quote}”</p></div><div><h4 class="font-headline-sm text-headline-sm text-on-surface">${item.name||''}</h4><span class="font-label-sm text-label-sm uppercase text-primary font-medium tracking-wider">${item.role||''}</span></div></div>`);
    }
    grid.innerHTML = items.join('');
  }
  if(prevBtn && nextBtn){
    prevBtn.addEventListener('click', ()=>{ startIndex=(startIndex-1+testimonials.length)%testimonials.length; renderTestimonials(); });
    nextBtn.addEventListener('click', ()=>{ startIndex=(startIndex+1)%testimonials.length; renderTestimonials(); });
  }
})();
</script>
<script>
(function(){
  var slider = document.getElementById('home-hero-slider');
  if (!slider) return;
  var slides = Array.prototype.slice.call(slider.querySelectorAll('[data-hero-slide]'));
  var dots = Array.prototype.slice.call(slider.querySelectorAll('[data-hero-dot]'));
  var prev = slider.querySelector('.hero-prev');
  var next = slider.querySelector('.hero-next');
  if (slides.length < 2) return;
  var index = 0, timer = null;
  function show(i){
    index = (i + slides.length) % slides.length;
    slides.forEach(function(slide, sIdx){
      var active = sIdx === index;
      slide.classList.toggle('opacity-100', active);
      slide.classList.toggle('z-[1]', active);
      slide.classList.toggle('opacity-0', !active);
      slide.classList.toggle('z-0', !active);
      slide.classList.toggle('pointer-events-none', !active);
    });
    dots.forEach(function(dot, dIdx){
      var active = dIdx === index;
      dot.classList.toggle('bg-surface', active);
      dot.classList.toggle('w-7', active);
      dot.classList.toggle('bg-surface/45', !active);
    });
  }
  function start(){ stop(); timer = setInterval(function(){ show(index + 1); }, 5000); }
  function stop(){ if (timer) { clearInterval(timer); timer = null; } }
  if (prev) prev.addEventListener('click', function(){ show(index - 1); start(); });
  if (next) next.addEventListener('click', function(){ show(index + 1); start(); });
  dots.forEach(function(dot){
    dot.addEventListener('click', function(){
      var i = parseInt(dot.getAttribute('data-hero-dot'), 10);
      if (!isNaN(i)) { show(i); start(); }
    });
  });
  slider.addEventListener('mouseenter', stop);
  slider.addEventListener('mouseleave', start);
  start();
})();
</script>
@endsection
