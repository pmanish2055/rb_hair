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
  @include('front-end.banner.section', ['page' => 'product', 'anchor' => 'page_top'])
  <!-- Breadcrumb / header -->
  <section class="relative w-full border-b border-surface-container-highest overflow-hidden {{ optional($staticContents['product']['hero'] ?? null)->imageUrl() ? '' : 'bg-surface-container-low' }}">
    @if(optional($staticContents['product']['hero'] ?? null)->imageUrl())
      <img src="{{ optional($staticContents['product']['hero'] ?? null)->imageUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
      <div class="absolute inset-0 bg-surface-container-low/75" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-7xl mx-auto px-6 md:px-10 py-6">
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
  <section class="max-w-7xl mx-auto px-6 md:px-10 py-10 lg:py-16">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
      <!-- Image -->
      <div class="lg:col-span-5">
        <div class="bg-[#FBF8F1] rounded-2xl border border-surface-container-highest shadow-sm overflow-hidden p-5 sm:p-8">
          <div class="aspect-[4/5] max-h-[480px] mx-auto flex items-center justify-center overflow-hidden">
            <img class="max-w-full max-h-full w-auto h-auto object-contain" src="{{ $img }}" alt="{{ $product->title }}">
          </div>
        </div>
        <div class="grid grid-cols-3 gap-3 mt-4">
          @php
            $scBadgePoints = optional($staticContents['product']['badges'] ?? null)->settings['points'] ?? [
                ['title' => 'Genuine Stock', 'text' => 'Salon-approved'],
                ['title' => 'Salon Pickup', 'text' => 'Mortdale'],
                ['title' => 'Stylist Advice', 'text' => 'Personalised'],
            ];
            $scBadgeIcons = ['verified', 'storefront', 'support_agent'];
          @endphp
          @foreach($scBadgePoints as $badgeIdx => $badge)
          <div class="bg-surface-container-lowest p-3 sm:p-4 rounded-xl border border-surface-container-highest flex items-start gap-2.5">
            <span class="material-symbols-outlined text-primary text-[20px] mt-0.5">{{ $scBadgeIcons[$badgeIdx] ?? 'verified' }}</span>
            <div><p class="text-[12px] sm:text-[13px] font-semibold text-primary leading-tight">{{ $badge['title'] ?? '' }}</p><p class="text-[11px] sm:text-[12px] text-on-surface-variant mt-0.5">{{ $badge['text'] ?? '' }}</p></div>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Details -->
      <div class="lg:col-span-7">
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3" style="font-family:'Poppins',sans-serif;">RB Hair &amp; Beauty Lounge</span>
        <h1 class="font-headline-xl text-[34px] sm:text-[40px] lg:text-[46px] leading-[1.12] text-primary font-semibold mb-4" style="font-family:'El Messiri',sans-serif;">{{ $product->title }}</h1>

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
            <p class="text-[12px] uppercase tracking-widest text-secondary font-semibold mb-3">{{ optional($staticContents['product']['about'] ?? null)->eyebrow ?? 'About This Product' }}</p>
            <div class="prose max-w-none text-[16px] leading-[1.8] text-on-surface-variant">{!! $product->content !!}</div>
          </div>
        @else
          <p class="text-[16px] leading-[1.8] text-on-surface-variant mb-8">{{ optional($staticContents['product']['about'] ?? null)->content ?? 'A salon-quality product selected by the RB Hair & Beauty Lounge team in Mortdale. Visit us or book a consultation for personalised advice on the best products for your hair.' }}</p>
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
  @include('front-end.banner.section', ['page' => 'product', 'anchor' => 'after_details'])

  @if(isset($related_products) && $related_products->count() > 0)
  <section class="w-full bg-surface-container-low py-16 lg:py-20 border-t border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
          <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">{{ optional($staticContents['product']['related'] ?? null)->eyebrow ?? 'You May Also Like' }}</span>
          <h2 class="font-headline-lg text-[36px] text-primary font-semibold">{{ optional($staticContents['product']['related'] ?? null)->title ?? 'Related Products' }}</h2>
        </div>
        <a href="{{ preg_match('~^https?://~i', optional($staticContents['product']['related'] ?? null)->button_link ?? '') ? optional($staticContents['product']['related'] ?? null)->button_link : url(optional($staticContents['product']['related'] ?? null)->button_link ?? '/products') }}" class="text-[13px] uppercase tracking-wider font-semibold text-primary hover:text-primary-container transition-colors">{{ optional($staticContents['product']['related'] ?? null)->button_text ?? 'View All Products' }}</a>
      </div>
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-5 sm:gap-x-7 lg:gap-x-8 gap-y-10 md:gap-y-12">
        @foreach($related_products as $rp)
          @php
            $rpPrice = (float) $rp->price;
            $rpSale = (float) $rp->sale_price;
            $rpHasSale = $rpSale > 0 && ($rpPrice <= 0 || $rpSale < $rpPrice);
            $rpCurrent = $rpHasSale ? $rpSale : $rpPrice;
            $rpDiscount = ($rpHasSale && $rpPrice > 0) ? (int) round((1 - ($rpSale / $rpPrice)) * 100) : 0;
            $rpPopular = (($rp->popular_product ?? 'no') === 'yes');
            $rpImg = $rp->image ? asset('uploads/Product/thumbnail/'.$rp->image) : asset('resources/front-end/images/no-image.jpg');
          @endphp
          <article class="product-item group relative flex flex-col">
            <a href="{{ route('product', $rp->slug ?? '#') }}" class="relative block aspect-square overflow-hidden bg-[#FBF8F1] rounded-xl border border-surface-container-highest/70 p-4 sm:p-5">
              @if($rpDiscount > 0 || $rpPopular)
                <div class="absolute left-3 top-3 z-10 flex flex-wrap items-center gap-1.5">
                  @if($rpDiscount > 0)
                    <span class="bg-[#EDE80B] text-[#292D29] text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.08em] px-2.5 py-1.5 leading-none rounded-sm">{{ $rpDiscount }}% Off</span>
                  @endif
                  @if($rpPopular)
                    <span class="bg-[#292D29] text-white text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.08em] px-2.5 py-1.5 leading-none rounded-sm">Bestseller</span>
                  @endif
                </div>
              @endif
              <div class="w-full h-full flex items-center justify-center overflow-hidden rounded-lg">
                <img class="max-w-full max-h-full w-auto h-auto object-contain transition-transform duration-500 ease-out group-hover:scale-[1.04]" src="{{ $rpImg }}" alt="{{ $rp->title ?? 'Related Product' }}" loading="lazy">
              </div>
            </a>
            <div class="pt-4 sm:pt-5 text-center flex flex-col flex-1">
              <h3 class="text-[11px] sm:text-[12.5px] font-semibold uppercase tracking-[0.06em] leading-[1.55] text-[#292D29] mb-2 px-1">
                <a href="{{ route('product', $rp->slug ?? '#') }}" class="hover:text-primary transition-colors">{{ $rp->title }}</a>
              </h3>
              <div class="mt-auto flex items-center justify-center gap-2 flex-wrap">
                @if($rpCurrent > 0)
                  <span class="text-[14px] sm:text-[15px] font-semibold text-[#292D29]">${{ number_format($rpCurrent, 2) }}</span>
                  @if($rpHasSale && $rpPrice > $rpSale)
                    <span class="text-[12px] sm:text-[13px] text-on-surface-variant line-through">${{ number_format($rpPrice, 2) }}</span>
                  @endif
                @else
                  <span class="text-[12px] uppercase tracking-wider font-semibold text-on-surface-variant">Enquire in salon</span>
                @endif
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @include('front-end.banner.section', ['page' => 'product', 'anchor' => 'after_related'])
  <!-- CTA -->
  <section class="w-full py-16 bg-[#145C39] text-white">
    <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div>
        <span class="text-[12px] uppercase tracking-widest text-secondary-fixed-dim font-semibold block mb-1">{{ optional($staticContents['product']['cta'] ?? null)->eyebrow ?? 'Personal Hair Concierge' }}</span>
        <h2 class="font-headline-lg text-[32px] lg:text-[38px] text-white font-semibold">{{ optional($staticContents['product']['cta'] ?? null)->title ?? 'Need help choosing the right product?' }}</h2>
        <p class="text-[17px] text-white/85 mt-1">{{ optional($staticContents['product']['cta'] ?? null)->subtitle ?? 'Speak with our stylists at our Mortdale lounge for tailored advice.' }}</p>
      </div>
      <a class="bg-white text-primary hover:bg-secondary-fixed px-8 py-4 text-[13px] uppercase tracking-wider font-semibold rounded shadow-md shrink-0 transition-colors" href="{{ preg_match('~^https?://~i', optional($staticContents['product']['cta'] ?? null)->button_link ?? '') ? optional($staticContents['product']['cta'] ?? null)->button_link : url(optional($staticContents['product']['cta'] ?? null)->button_link ?? '/appointment') }}">{{ optional($staticContents['product']['cta'] ?? null)->button_text ?? 'Book Consultation' }}</a>
    </div>
  </section>
  @include('front-end.banner.section', ['page' => 'product', 'anchor' => 'page_bottom'])
</div>
@endsection

