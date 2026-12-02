@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? ($model->title ?? 'Product')])
@section('content')
@php
  $product = $model;
  $displayPrice = $product->sale_price ?: $product->price;
  $cats = [];
  if (!empty($product->category)) {
    foreach (explode(',', $product->category) as $cat) {
      $c = \App\Helpers\TreeHelper::getCheckboxValue('product_categories', $cat);
      if ($c) $cats[] = $c;
    }
  }
  $img = $product->image ? asset('uploads/Product/thumbnail/'.$product->image) : asset('resources/front-end/images/no-image.jpg');
@endphp
<div class="flex flex-col w-full">
  <div class="relative w-full overflow-hidden">
    <div class="absolute -top-32 -left-20 w-96 h-96 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/3 -right-24 w-[30rem] h-[30rem] rounded-full bg-secondary-container/10 blur-3xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-5 lg:px-margin py-space-md">
      <nav aria-label="Breadcrumb" class="flex items-center gap-space-sm text-body-sm font-body-sm text-on-surface-variant/80 mb-space-lg flex-wrap">
        <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
        <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
        <a class="hover:text-primary transition-colors" href="{{ route('productList') }}">Products</a>
        <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
        <span class="text-primary font-medium">{{ $product->title }}</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        <div class="lg:col-span-7 flex flex-col gap-space-md">
          <div class="relative bg-surface-container-lowest rounded-xl overflow-hidden shadow-xl aspect-[4/3] flex items-center justify-center group">
            <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ $img }}" alt="{{ $product->title }}">
            <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/20 via-transparent to-transparent pointer-events-none"></div>
            <div class="absolute top-4 left-4 flex flex-wrap gap-2 pointer-events-none">
              <span class="bg-primary/95 text-on-primary font-label-sm text-label-sm uppercase px-3 py-1.5 rounded-full shadow-md backdrop-blur-md tracking-wider">Salon-Grade Product</span>
              @if($product->popular_product === 'yes')<span class="bg-secondary text-on-secondary font-label-sm text-label-sm uppercase px-3 py-1.5 rounded-full shadow-sm tracking-wider">Popular</span>@endif
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm flex items-start gap-3"><span class="material-symbols-outlined text-primary text-[24px]">verified</span><div><h4 class="font-label-lg text-label-lg text-primary font-semibold">Genuine Stock</h4><p class="font-body-sm text-body-sm text-on-surface-variant">Authentic salon-approved formulation.</p></div></div>
            <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm flex items-start gap-3"><span class="material-symbols-outlined text-secondary text-[24px]">storefront</span><div><h4 class="font-label-lg text-label-lg text-primary font-semibold">Mortdale Pickup</h4><p class="font-body-sm text-body-sm text-on-surface-variant">Available at our lounge.</p></div></div>
            <div class="bg-surface-container-lowest p-4 rounded-xl shadow-sm flex items-start gap-3"><span class="material-symbols-outlined text-primary-container text-[24px]">support_agent</span><div><h4 class="font-label-lg text-label-lg text-primary font-semibold">Stylist Advice</h4><p class="font-body-sm text-body-sm text-on-surface-variant">Ask our team for the right regimen.</p></div></div>
          </div>
        </div>

        <div class="lg:col-span-5 flex flex-col bg-surface-container-lowest p-space-md sm:p-space-lg rounded-2xl shadow-xl">
          <div class="flex items-center justify-between gap-2 mb-2">
            <span class="font-label-md text-label-md uppercase tracking-widest text-secondary font-semibold">RB Hair &amp; Beauty Lounge</span>
          </div>
          <h1 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface mb-2 font-normal leading-tight">{{ $product->title }}</h1>
          @if(count($cats))
            <p class="font-body-sm text-on-surface-variant mb-space-md">@foreach($cats as $c)<span class="inline-block mr-2">{{ $c->title }}</span>@endforeach</p>
          @endif

          <div class="bg-surface-container-low p-space-md rounded-xl mb-space-md flex flex-col gap-2">
            <div class="flex items-baseline justify-between">
              <div class="flex items-baseline gap-2">
                @if($displayPrice)
                  <span class="font-headline-md text-headline-md text-primary font-semibold">${{ $displayPrice }}</span>
                  <span class="font-label-md text-label-md text-on-surface-variant uppercase">AUD</span>
                  @if($product->sale_price && $product->price)<span class="text-on-surface-variant line-through ml-2">${{ $product->price }}</span>@endif
                @else
                  <span class="font-headline-sm text-primary font-semibold">Enquire in salon</span>
                @endif
              </div>
              @if($product->product_type == 'hot')<span class="bg-primary/10 text-primary font-label-sm text-label-sm px-2 py-0.5 rounded font-semibold uppercase">Sale</span>@endif
            </div>
          </div>

          <div class="flex flex-col gap-3 mb-space-md">
            <a href="{{ route('appointment') }}" class="w-full bg-primary text-on-primary hover:bg-primary-container px-space-md py-3.5 rounded-lg font-label-lg text-label-lg uppercase tracking-wider font-semibold transition-all duration-300 shadow-md hover:shadow-lg flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[20px]">calendar_month</span><span>Book Consultation / Enquire</span></a>
            <a href="{{ route('contact-us.index') }}" class="w-full bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-fixed-dim px-space-md py-3 rounded-lg font-label-lg text-label-lg uppercase tracking-wider font-semibold transition-all shadow-sm flex items-center justify-center gap-2"><span class="material-symbols-outlined text-[20px]">call</span><span>Contact Salon</span></a>
          </div>

          <div class="pt-space-sm border-t border-surface-variant/40 space-y-2.5">
            <div class="flex items-center gap-2.5 text-body-sm font-body-sm text-on-surface-variant"><span class="material-symbols-outlined text-primary text-[18px]">verified_user</span><span>Genuine salon product</span></div>
            <div class="flex items-center gap-2.5 text-body-sm font-body-sm text-on-surface-variant"><span class="material-symbols-outlined text-primary text-[18px]">location_on</span><span>{{ $site_data->address ?? 'Mortdale, NSW' }}</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @if(!empty($product->content))
  <section class="max-w-7xl mx-auto px-5 lg:px-margin py-space-xl">
    <div class="bg-surface-container-lowest rounded-2xl shadow-xl overflow-hidden p-space-md sm:p-space-lg">
      <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-semibold">Product Details</span>
      <h2 class="font-headline-md text-on-surface mb-4 font-normal">About This Product</h2>
      <div class="prose max-w-none font-body-md text-on-surface-variant leading-relaxed">{!! $product->content !!}</div>
    </div>
  </section>
  @endif

  @if(isset($related_products) && $related_products->count() > 0)
  <section class="max-w-7xl mx-auto px-5 lg:px-margin pb-space-xl">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-space-md">
      <div>
        <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary font-semibold">You May Also Like</span>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface font-normal">Related Products</h2>
      </div>
      <a href="{{ route('productList') }}" class="font-label-md text-primary uppercase tracking-wider font-semibold">View All Products</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
      @foreach($related_products as $rp)
        @php $rpPrice = $rp->sale_price ?: $rp->price; @endphp
        <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
          <div class="relative bg-surface-container-low overflow-hidden aspect-[4/3.2]">
            <a href="{{ route('product', $rp->slug ?? '#') }}"><img class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" src="{{ $rp->image ? asset('uploads/Product/thumbnail/'.$rp->image) : asset('resources/front-end/images/no-image.jpg') }}" alt="{{ $rp->title ?? 'Related Product' }}"></a>
            @if($rp->product_type == 'hot')<div class="absolute top-3 left-3 bg-secondary text-on-secondary px-space-xs py-0.5 rounded font-label-sm text-label-sm uppercase font-semibold">Sale</div>@endif
          </div>
          <div class="p-space-md flex-1 flex flex-col justify-between">
            <div>
              <h3 class="font-headline-sm text-headline-sm text-on-surface hover:text-primary transition-colors"><a href="{{ route('product', $rp->slug ?? '#') }}">{{ $rp->title }}</a></h3>
            </div>
            <div class="mt-space-md pt-space-sm border-t border-surface-container-high/60 flex items-center justify-between">
              <div>@if($rpPrice)<span class="font-headline-sm text-headline-sm text-primary font-semibold">${{ $rpPrice }} <span class="font-body-sm font-normal text-on-surface-variant">AUD</span></span>@else<span class="font-label-md text-on-surface-variant">Enquire</span>@endif</div>
              <a href="{{ route('product', $rp->slug ?? '#') }}" class="bg-primary text-on-primary hover:bg-tertiary p-2 rounded-lg transition-colors flex items-center justify-center shadow-sm"><span class="material-symbols-outlined text-[20px]">arrow_forward</span></a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </section>
  @endif

  <section class="max-w-7xl mx-auto px-5 lg:px-margin pb-space-xl">
    <div class="bg-gradient-to-r from-[#004229] via-primary to-[#005234] text-on-primary rounded-2xl p-space-md sm:p-space-xl shadow-2xl relative overflow-hidden">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center relative">
        <div class="lg:col-span-7 flex flex-col gap-2">
          <div class="flex items-center gap-2"><span class="material-symbols-outlined text-secondary-fixed text-[22px]">contact_support</span><span class="font-label-md text-label-md uppercase tracking-widest text-secondary-fixed font-semibold">Personal Hair Concierge</span></div>
          <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-primary font-normal leading-tight">Need help choosing the right product?</h2>
          <p class="font-body-lg text-body-lg text-on-primary/80 max-w-xl">Speak with our master stylists at our Mortdale lounge for tailored advice.</p>
        </div>
        <div class="lg:col-span-5 flex flex-col sm:flex-row lg:flex-col gap-3 justify-center">
          <a class="bg-secondary-fixed text-on-secondary-fixed hover:bg-secondary-fixed-dim px-space-md py-4 rounded-lg font-label-lg text-label-lg uppercase tracking-wider font-semibold transition-all shadow-md text-center flex items-center justify-center gap-2" href="{{ route('appointment') }}"><span class="material-symbols-outlined text-[20px]">calendar_month</span><span>Book Consultation</span></a>
          <a class="bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 text-on-primary px-space-md py-3.5 rounded-lg font-label-lg text-label-lg uppercase tracking-wider font-semibold transition-all text-center flex items-center justify-center gap-2 backdrop-blur-sm" href="{{ route('productList') }}"><span class="material-symbols-outlined text-[20px]">grid_view</span><span>Browse Products</span></a>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
