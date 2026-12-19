@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? ($model->title ?? 'Service')])
@section('content')
@php
  $heroImg = $model && $model->image ? asset('uploads/ServiceCategory/thumbnail/'.$model->image) : asset('resources/front-end/images/top-ban.jpg');
  $serviceItems = collect($services instanceof \Illuminate\Pagination\LengthAwarePaginator ? $services->items() : $services);
@endphp
<div class="flex flex-col w-full">
@include('front-end.banner.section', ['page' => 'service_categories', 'anchor' => 'page_top'])
<section class="relative w-full py-space-md overflow-hidden {{ optional($staticContents['service_categories']['hero'] ?? null)->imageUrl() ? '' : 'bg-surface-container-low/70' }}">
  @if(optional($staticContents['service_categories']['hero'] ?? null)->imageUrl())
    <img src="{{ optional($staticContents['service_categories']['hero'] ?? null)->imageUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-surface-container-low/70" aria-hidden="true"></div>
  @endif
  <div class="relative max-w-7xl mx-auto px-5 lg:px-margin">
    <nav aria-label="Breadcrumbs" class="flex flex-wrap items-center gap-space-xs text-on-surface-variant font-label-md text-label-md uppercase mb-space-sm">
      <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
      <span class="text-outline-variant">/</span>
      <a class="hover:text-primary transition-colors" href="{{ route('services') }}">Services</a>
      <span class="text-outline-variant">/</span>
      <span class="text-primary font-semibold">{{ $model->title ?? $bredcrumb }}</span>
    </nav>
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md pt-space-xs">
      <div class="flex items-center gap-space-sm">
        <span class="inline-flex items-center px-space-sm py-1 rounded bg-secondary-container/20 text-on-secondary-container font-label-sm text-label-sm tracking-wider uppercase font-semibold">Signature Service</span>
        <span class="hidden sm:inline-block w-1.5 h-1.5 rounded-full bg-primary/40"></span>
        <span class="text-on-surface-variant font-label-sm text-label-sm tracking-wider uppercase hidden sm:inline-block">Mortdale Atelier</span>
      </div>
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm bg-surface-container-lowest/80 p-space-sm rounded-lg shadow-sm">
        <div class="flex items-center gap-space-xs px-space-xs"><span class="material-symbols-outlined text-primary text-[20px]">schedule</span><div><p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Hours</p><p class="font-label-md text-label-md text-on-surface font-semibold">{{ $site_data->open_hours ?? '9:30–6:30' }}</p></div></div>
        <div class="flex items-center gap-space-xs px-space-xs"><span class="material-symbols-outlined text-secondary text-[20px]">workspace_premium</span><div><p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Stylist</p><p class="font-label-md text-label-md text-on-surface font-semibold">Certified</p></div></div>
        <div class="flex items-center gap-space-xs px-space-xs"><span class="material-symbols-outlined text-primary-container text-[20px]">eco</span><div><p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Products</p><p class="font-label-md text-label-md text-on-surface font-semibold">Authentic</p></div></div>
        <div class="flex items-center gap-space-xs px-space-xs"><span class="material-symbols-outlined text-tertiary text-[20px]">store</span><div><p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Location</p><p class="font-label-md text-label-md text-on-surface font-semibold">Mortdale</p></div></div>
      </div>
    </div>
  </div>
</section>

<section class="w-full py-space-xl relative overflow-hidden bg-gradient-to-b from-surface via-surface-container-lowest to-surface">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
      <div class="lg:col-span-7 flex flex-col items-start">
        <div class="flex items-center gap-space-xs mb-space-sm"><span class="w-8 h-[2px] bg-secondary-container"></span><span class="font-label-md text-label-md uppercase tracking-wider text-secondary font-semibold">{{ optional($staticContents['service_categories']['hero'] ?? null)->eyebrow ?? 'Bespoke Salon Service' }}</span></div>
        <h1 class="font-headline-xl-mobile lg:text-headline-xl text-primary font-semibold tracking-tight mb-space-md">{{ $model->title ?? $bredcrumb }}</h1>
        <div class="font-body-lg text-body-lg text-on-surface-variant mb-space-lg leading-relaxed prose max-w-none">{!! $model->content ?? 'Experience premium care tailored to your style and needs at RB Hair & Beauty Lounge.' !!}</div>
        <div class="flex flex-wrap items-center gap-space-md w-full sm:w-auto">
          <a class="bg-primary-container text-on-primary hover:bg-primary px-space-lg py-space-sm font-label-lg text-label-lg uppercase rounded shadow-md transition-all duration-300 font-semibold tracking-wider flex items-center justify-center gap-space-xs" href="{{ route('appointment') }}"><span>Book Appointment</span><span class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
          <a class="bg-surface-container-lowest text-primary hover:bg-surface-container-high px-space-lg py-space-sm font-label-lg text-label-lg uppercase rounded shadow-sm transition-all duration-300 font-semibold tracking-wider flex items-center justify-center gap-space-xs" href="{{ route('services') }}"><span>All Services</span><span class="material-symbols-outlined text-[18px]">grid_view</span></a>
        </div>
      </div>
      <div class="lg:col-span-5 relative">
        <div class="relative rounded-xl overflow-hidden shadow-xl bg-surface-container aspect-[4/5] w-full">
          <img class="w-full h-full object-cover" alt="{{ $model->title ?? 'Service' }}" src="{{ $heroImg }}"/>
          <div class="absolute inset-0 bg-gradient-to-t from-primary/70 via-transparent to-transparent"></div>
          <div class="absolute top-space-md left-space-md bg-surface-container-lowest/90 backdrop-blur-md px-space-sm py-1 rounded-full shadow-md flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full bg-secondary-container"></span><span class="font-label-sm text-label-sm text-primary font-semibold uppercase tracking-wider">RB Signature Service</span></div>
        </div>
        <div class="absolute -top-6 -right-6 w-32 h-32 bg-primary/10 rounded-full blur-2xl -z-10 pointer-events-none"></div>
        <div class="absolute -bottom-8 -left-8 w-40 h-40 bg-secondary-container/15 rounded-full blur-3xl -z-10 pointer-events-none"></div>
      </div>
    </div>
  </div>
</section>

@if($serviceItems->count() > 0)
<section class="w-full py-space-xl bg-surface-container-low">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
      <div>
        <div class="flex items-center gap-space-xs mb-space-xs"><span class="w-6 h-[2px] bg-secondary-container"></span><span class="font-label-md text-label-md uppercase tracking-wider text-secondary font-semibold">Service Menu</span></div>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-primary font-semibold tracking-tight">Available {{ $model->title ?? 'Services' }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mt-space-xs max-w-xl">Choose from our carefully curated options below and book your appointment with our certified team.</p>
      </div>
      <a class="inline-flex items-center gap-space-xs font-label-lg text-label-lg uppercase text-primary font-semibold hover:text-primary-container transition-colors" href="{{ route('appointment') }}">Book Now <span class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
      @foreach($serviceItems as $item)
      <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
        <div>
          <div class="flex items-center justify-between gap-space-sm mb-space-sm">
            <span class="px-space-sm py-1 rounded bg-primary-container/10 text-primary font-label-sm text-label-sm font-semibold uppercase tracking-wider">{{ $model->title ?? 'Service' }}</span>
            @if(isset($item->price) && $item->price)<span class="font-headline-sm text-headline-sm text-secondary font-semibold">${{ $item->price }}</span>@endif
          </div>
          <h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold mb-space-xs">{{ $item->title }}</h3>
          @if(!empty($item->description) || !empty($item->content))
            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($item->description ?? $item->content), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 120) }}</p>
          @endif
        </div>
        <div class="pt-space-md mt-space-md border-t border-surface-container flex items-center justify-between">
          <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Certified care</span>
          <a class="font-label-md text-label-md text-primary font-semibold hover:text-primary-container transition-colors" href="{{ route('appointment') }}">Book →</a>
        </div>
      </div>
      @endforeach
    </div>
    @if($services instanceof \Illuminate\Pagination\LengthAwarePaginator && $services->hasPages())
      <div class="mt-space-xl">{{ $services->links() }}</div>
    @endif
  </div>
</section>
@endif

@include('front-end.banner.section', ['page' => 'service_categories', 'anchor' => 'after_listings'])
<section class="w-full py-space-xl bg-surface">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
      <div class="lg:col-span-6">
        <div class="flex items-center gap-space-xs mb-space-xs"><span class="w-6 h-[2px] bg-primary"></span><span class="font-label-md text-label-md uppercase tracking-wider text-primary font-semibold">The RB Assurance</span></div>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface font-semibold mb-space-md">Transparent Care, No Guesswork</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mb-space-lg">When you step into our Mortdale lounge, your hair investment is protected by our unyielding standards of technical precision and ethical transparency.</p>
        <div class="space-y-space-md">
          <div class="flex items-start gap-space-md bg-surface-container-lowest p-space-md rounded-lg shadow-sm"><span class="material-symbols-outlined text-primary text-[24px] mt-0.5 shrink-0">price_check</span><div><h3 class="font-headline-sm text-headline-sm text-on-surface font-medium">Upfront Quotes, Zero Surcharges</h3><p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Clear pricing and honest recommendations before every service.</p></div></div>
          <div class="flex items-start gap-space-md bg-surface-container-lowest p-space-md rounded-lg shadow-sm"><span class="material-symbols-outlined text-secondary text-[24px] mt-0.5 shrink-0">verified</span><div><h3 class="font-headline-sm text-headline-sm text-on-surface font-medium">Certified Professional Care</h3><p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Australian certified stylists and beauticians with genuine products.</p></div></div>
        </div>
      </div>
      <div class="lg:col-span-6 bg-surface-container-lowest p-space-xl rounded-xl shadow-md">
        <div class="flex items-center gap-space-xs mb-space-sm text-secondary font-label-md text-label-md uppercase font-semibold"><span class="material-symbols-outlined text-[20px]">star</span><span>Popular Services</span></div>
        @if(isset($popularService) && $popularService->count() > 0)
          <div class="space-y-space-md">
            @foreach($popularService as $ps)
            <a href="{{ route('category', $ps->slug) }}" class="flex items-center gap-space-md p-space-sm rounded-lg hover:bg-surface-container-low transition-colors">
              @if($ps->image)<img src="{{ asset('uploads/ServiceCategory/thumbnail/'.$ps->image) }}" alt="{{ $ps->title }}" class="w-16 h-16 rounded-lg object-cover">@endif
              <div class="flex-1"><h4 class="font-headline-sm text-headline-sm text-on-surface">{{ $ps->title }}</h4>@if($ps->price)<p class="font-label-md text-label-md text-secondary font-semibold">${{ $ps->price }}</p>@endif</div>
              <span class="material-symbols-outlined text-primary">arrow_forward</span>
            </a>
            @endforeach
          </div>
        @else
          <p class="font-body-md text-on-surface-variant">Explore our full service menu for more options.</p>
        @endif
        <div class="mt-space-lg pt-space-md border-t border-surface-container"><a href="{{ route('services') }}" class="font-label-md text-label-md uppercase text-primary font-semibold hover:underline">View all services →</a></div>
      </div>
    </div>
  </div>
</section>

<section class="w-full py-space-xl bg-[#145C39] text-on-primary relative overflow-hidden">
  <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-primary/20 blur-3xl pointer-events-none"></div>
  <div class="max-w-5xl mx-auto px-5 lg:px-margin relative z-10 text-center">
    <span class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-full bg-surface/10 text-secondary-fixed font-label-sm text-label-sm uppercase tracking-wider mb-space-md"><span class="w-1.5 h-1.5 rounded-full bg-secondary-fixed"></span>Mortdale, Sydney • 7 Days A Week</span>
    <h2 class="font-headline-xl-mobile lg:text-headline-xl text-surface font-semibold tracking-tight mb-space-md">Ready for Your {{ $model->title ?? 'Service' }} Appointment?</h2>
    <p class="font-body-lg text-body-lg text-surface/80 max-w-2xl mx-auto mb-space-xl leading-relaxed">Book your personalized appointment with our Australian certified team at {{ $site_data->address ?? 'Shop 3/46 Morts Road, Mortdale' }}.</p>
    <div class="flex flex-col sm:flex-row items-center justify-center gap-space-md">
      <a class="w-full sm:w-auto bg-primary-container text-on-primary hover:bg-primary shadow-lg px-space-xl py-space-md font-label-lg text-label-lg uppercase transition-all duration-300 rounded font-semibold tracking-wider flex items-center justify-center gap-space-xs" href="{{ route('appointment') }}"><span>Reserve Appointment</span><span class="material-symbols-outlined text-[20px]">calendar_month</span></a>
      @if(!empty($site_data->tel_no))<a class="w-full sm:w-auto bg-surface/10 hover:bg-surface/20 text-surface px-space-lg py-space-md font-label-lg text-label-lg uppercase transition-colors rounded font-semibold tracking-wider flex items-center justify-center gap-space-xs" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}"><span class="material-symbols-outlined text-[20px]">call</span><span>Call {{ $site_data->tel_no }}</span></a>@endif
    </div>
  </div>
</section>
@include('front-end.banner.section', ['page' => 'service_categories', 'anchor' => 'page_bottom'])
</div>
@endsection
