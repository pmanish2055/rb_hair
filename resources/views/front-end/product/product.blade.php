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
  <!-- Breadcrumb / header -->
  <section class="w-full bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10 py-6">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[12px] uppercase tracking-wider text-on-surface-variant">
        <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
        <a class="hover:text-primary transition-colors" href="{{ route('productList') }}">Products</a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
        <span class="text-primary font-semibold">{{ $product->title }}</span>
      </nav>
    </div>
  </section>

  <!-- Product detail -->
  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
      <!-- Image -->
      <div class="lg:col-span-6">
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm overflow-hidden">
          <div class="aspect-[4/4] bg-surface-container overflow-hidden">
            <img class="w-full h-full object-cover" src="{{ $img }}" alt="{{ $product->title }}">
          </div>
        </div>
        <div class="grid grid-cols-3 gap-4 mt-5">
          <div class="bg-surface-container-lowest p-4 rounded-xl border border-surface-container-highest flex items-start gap-3">
            <span class="material-symbols-outlined text-primary text-[22px]">verified</span>
            <div><p class="text-[13px] font-semibold text-primary">Genuine Stock</p><p class="text-[12px] text-on-surface-variant mt-0.5">Salon-approved</p></div>
          </div>
          <div class="bg-surface-container-lowest p-4 rounded-xl border border-surface-container-highest flex items-start gap-3">
            <span class="material-symbols-outlined text-primary text-[22px]">storefront</span>
            <div><p class="text-[13px] font-semibold text-primary">Salon Pickup</p><p class="text-[12px] text-on-surface-variant mt-0.5">Mortdale lounge</p></div>
          </div>
          <div class="bg-surface-container-lowest p-4 rounded-xl border border-surface-container-highest flex items-start gap-3">
            <span class="material-symbols-outlined text-primary text-[22px]">support_agent</span>
            <div><p class="text-[13px] font-semibold text-primary">Stylist Advice</p><p class="text-[12px] text-on-surface-variant mt-0.5">Tailored for you</p></div>
          </div>
        </div>
      </div>

      <!-- Details -->
      <div class="lg:col-span-6">
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">RB Hair &amp; Beauty Lounge</span>
        <h1 class="font-headline-xl text-[40px] lg:text-[48px] leading-[1.12] text-primary font-semibold mb-4">{{ $product->title }}</h1>

        @if(count($cats))
          <div class="flex flex-wrap gap-2 mb-6">
            @foreach($cats as $c)
              <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container-high text-primary text-[12px] uppercase tracking-wider font-semibold">{{ $c->title }}</span>
            @endforeach
          </div>
        @endif

        <div class="bg-surface-container-low rounded-2xl border border-surface-container-highest p-6 mb-8">
          <div class="flex items-end justify-between gap-4 flex-wrap">
            <div>
              <p class="text-[12px] uppercase tracking-widest text-on-surface-variant font-semibold mb-1">Price</p>
              @if($displayPrice)
                <div class="flex items-baseline gap-2">
                  <span class="font-headline-md text-[34px] text-primary font-semibold">${{ number_format((float)$displayPrice, 2) }}</span>
                  <span class="text-[13px] text-on-surface-variant uppercase tracking-wider font-semibold">AUD</span>
                  @if($product->sale_price && $product->price)
                    <span class="text-[16px] text-on-surface-variant line-through ml-1">${{ number_format((float)$product->price, 2) }}</span>
                  @endif
                </div>
              @else
                <p class="font-headline-sm text-[24px] text-primary font-semibold">Enquire in salon</p>
              @endif
            </div>
            @if($product->product_type == 'hot' || ($product->sale_price && $product->price))
              <span class="bg-secondary-fixed text-secondary px-3 py-1.5 rounded-full text-[12px] uppercase tracking-wider font-semibold">Special Offer</span>
            @endif
          </div>
        </div>

        @if(!empty($product->content))
          <div class="mb-8">
            <p class="text-[12px] uppercase tracking-widest text-secondary font-semibold mb-3">About This Product</p>
            <div class="prose max-w-none text-[16px] leading-[1.8] text-on-surface-variant">{!! $product->content !!}</div>
          </div>
        @else
          <p class="text-[16px] leading-[1.8] text-on-surface-variant mb-8">A salon-quality product selected by the RB Hair &amp; Beauty Lounge team in Mortdale. Visit us or book a consultation for personalised advice on the best products for your hair.</p>
        @endif

        <div class="flex flex-col sm:flex-row gap-4 mb-8">
          <a href="{{ route('appointment') }}" class="inline-flex items-center justify-center gap-2 bg-primary text-on-primary hover:bg-primary-container px-8 py-4 text-[13px] uppercase tracking-wider font-semibold transition-colors rounded-lg shadow-sm">
            <span class="material-symbols-outlined text-[18px]">calendar_month</span> Book Consultation
          </a>
          <a href="{{ route('contact-us.index') }}" class="inline-flex items-center justify-center gap-2 bg-surface-container-high text-primary hover:bg-primary-container hover:text-on-primary px-8 py-4 text-[13px] uppercase tracking-wider font-semibold transition-colors rounded-lg">
            <span class="material-symbols-outlined text-[18px]">call</span> Contact Salon
          </a>
        </div>

        <div class="pt-6 border-t border-surface-container-highest space-y-3 text-[14px] text-on-surface-variant">
          <p class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[18px]">verified_user</span> Genuine salon product</p>
          <p class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[18px]">location_on</span> {{ $site_data->address ?? 'Mortdale, NSW' }}</p>
          <p class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[18px]">schedule</span> {{ $site_data->open_hours ?? 'Monday – Sunday, 9:30 AM – 6:30 PM' }}</p>
        </div>
      </div>
    </div>
  </section>

  @if(isset($related_products) && $related_products->count() > 0)
  <section class="w-full bg-surface-container-low py-16 lg:py-20 border-t border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
          <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">You May Also Like</span>
          <h2 class="font-headline-lg text-[36px] text-primary font-semibold">Related Products</h2>
        </div>
        <a href="{{ route('productList') }}" class="text-[13px] uppercase tracking-wider font-semibold text-primary hover:text-primary-container transition-colors">View All Products</a>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach($related_products as $rp)
          @php
            $rpPrice = $rp->sale_price ?: $rp->price;
            $rpImg = $rp->image ? asset('uploads/Product/thumbnail/'.$rp->image) : asset('resources/front-end/images/no-image.jpg');
          @endphp
          <article class="group bg-surface-container-lowest rounded-xl overflow-hidden border border-surface-container-highest shadow-sm hover:shadow-lg transition-shadow flex flex-col">
            <a href="{{ route('product', $rp->slug ?? '#') }}" class="aspect-square overflow-hidden bg-surface-container block">
              <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ $rpImg }}" alt="{{ $rp->title ?? 'Related Product' }}">
            </a>
            <div class="p-6 flex-1 flex flex-col justify-between">
              <div>
                <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1.5">RB Salon Product</span>
                <h3 class="font-headline-sm text-[20px] text-primary font-semibold mb-2"><a href="{{ route('product', $rp->slug ?? '#') }}" class="hover:text-primary-container transition-colors">{{ $rp->title }}</a></h3>
              </div>
              <div class="flex items-center justify-between pt-4 border-t border-surface-container-highest gap-3">
                <span class="text-[16px] font-semibold text-on-surface">@if($rpPrice)${{ number_format((float)$rpPrice, 2) }} <span class="text-[12px] font-normal text-on-surface-variant">AUD</span>@else<span class="text-[13px] font-normal text-on-surface-variant">Enquire</span>@endif</span>
                <a href="{{ route('product', $rp->slug ?? '#') }}" class="bg-primary text-on-primary hover:bg-primary-container px-4 py-2 text-[12px] uppercase tracking-wider font-semibold rounded transition-colors">View</a>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- CTA -->
  <section class="w-full py-16 bg-[#0a462e] text-white">
    <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div>
        <span class="text-[12px] uppercase tracking-widest text-secondary-fixed-dim font-semibold block mb-1">Personal Hair Concierge</span>
        <h2 class="font-headline-lg text-[32px] lg:text-[38px] text-white font-semibold">Need help choosing the right product?</h2>
        <p class="text-[17px] text-white/85 mt-1">Speak with our stylists at our Mortdale lounge for tailored advice.</p>
      </div>
      <a class="bg-white text-primary hover:bg-secondary-fixed px-8 py-4 text-[13px] uppercase tracking-wider font-semibold rounded shadow-md shrink-0 transition-colors" href="{{ route('appointment') }}">Book Consultation</a>
    </div>
  </section>
</div>
@endsection
