@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Products'])
@section('content')
@php
  $productItems = collect($products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->items() : $products);
  $cats = collect($categories ?? []);
  $total = $products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->total() : $productItems->count();
@endphp
<div class="flex flex-col w-full">
  <!-- Page Header -->
  <section class="w-full py-12 lg:py-16 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3" style="font-family:'Poppins',sans-serif;">RB Hair &amp; Beauty Lounge</span>
      <h1 class="font-headline-xl text-[40px] sm:text-[48px] lg:text-[56px] leading-[1.1] text-primary font-semibold mb-8" style="font-family:'El Messiri',sans-serif;">Products</h1>
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
          <a href="{{ route('productList') }}" class="px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold {{ request()->routeIs('productList') ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:text-primary border border-surface-container-highest' }} transition-colors">All Products</a>
          @foreach($cats->take(6) as $cat)
            <a href="{{ route('product_categories', $cat->slug) }}" class="px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold {{ (isset($model) && isset($model->slug) && $model->slug == $cat->slug) ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-on-surface-variant hover:text-primary border border-surface-container-highest' }} transition-colors">{{ $cat->title }}</a>
          @endforeach
        </div>
        <div class="inline-flex items-center gap-2 bg-surface-container-lowest border border-surface-container-highest px-4 py-2 rounded-full text-[13px] font-semibold text-primary">
          <span class="material-symbols-outlined text-[18px]">inventory_2</span>
          <span>{{ $total }} Products</span>
        </div>
      </div>
    </div>
  </section>

  @include('front-end.banner.section', ['page' => $bannerPage ?? 'products', 'anchor' => 'page_top'])

  <!-- Borderless Product Grid (editorial / storefront style) -->
  <section class="max-w-7xl mx-auto px-6 md:px-10 py-16 lg:py-20">
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-x-5 sm:gap-x-7 lg:gap-x-8 gap-y-10 md:gap-y-12" id="productGrid">
      @forelse($productItems as $product)
        @php
          $pPrice = (float) $product->price;
          $pSale = (float) $product->sale_price;
          $pHasSale = $pSale > 0 && ($pPrice <= 0 || $pSale < $pPrice);
          $displayPrice = $pHasSale ? $pSale : $pPrice;
          $pDiscount = ($pHasSale && $pPrice > 0) ? (int) round((1 - ($pSale / $pPrice)) * 100) : 0;
          $pPopular = (($product->popular_product ?? 'no') === 'yes');
          $pImg = $product->image ? asset('uploads/Product/thumbnail/'.$product->image) : asset('resources/front-end/images/no-image.jpg');
        @endphp
        <article class="product-item group relative flex flex-col">
          <a href="{{ route('product', $product->slug) }}" class="relative block aspect-square overflow-hidden bg-[#FBF8F1] rounded-xl border border-surface-container-highest/70 p-4 sm:p-5">
            @if($pDiscount > 0 || $pPopular)
              <div class="absolute left-3 top-3 z-10 flex flex-wrap items-center gap-1.5">
                @if($pDiscount > 0)
                  <span class="bg-[#EDE80B] text-[#292D29] text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.08em] px-2.5 py-1.5 leading-none rounded-sm">{{ $pDiscount }}% Off</span>
                @endif
                @if($pPopular)
                  <span class="bg-[#292D29] text-white text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.08em] px-2.5 py-1.5 leading-none rounded-sm">Bestseller</span>
                @endif
              </div>
            @endif
            <div class="w-full h-full flex items-center justify-center overflow-hidden rounded-lg">
              <img alt="{{ $product->title }}" loading="lazy" class="max-w-full max-h-full w-auto h-auto object-contain transition-transform duration-500 ease-out group-hover:scale-[1.04]" src="{{ $pImg }}">
            </div>
          </a>
          <div class="pt-4 sm:pt-5 text-center flex flex-col flex-1">
            <h3 class="text-[11px] sm:text-[12.5px] font-semibold uppercase tracking-[0.06em] leading-[1.55] text-[#292D29] mb-2 px-1">
              <a href="{{ route('product', $product->slug) }}" class="hover:text-primary transition-colors">{{ $product->title }}</a>
            </h3>
            <div class="mt-auto flex items-center justify-center gap-2 flex-wrap">
              @if($displayPrice > 0)
                <span class="text-[14px] sm:text-[15px] font-semibold text-[#292D29]">${{ number_format($displayPrice, 2) }}</span>
                @if($pHasSale && $pPrice > $pSale)
                  <span class="text-[12px] sm:text-[13px] text-on-surface-variant line-through">${{ number_format($pPrice, 2) }}</span>
                @endif
              @else
                <span class="text-[12px] uppercase tracking-wider font-semibold text-on-surface-variant">Enquire in salon</span>
              @endif
            </div>
          </div>
        </article>
      @empty
        <div class="col-span-2 lg:col-span-3 xl:col-span-4 py-12 text-center text-on-surface-variant">
          No products found.
        </div>
      @endforelse
    </div>

    @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator && $products->hasPages())
      <div class="mt-12">
        {{ $products->links() }}
      </div>
    @endif
  </section>

  <!-- In-Salon Pickup Banner -->
  @include('front-end.banner.section', ['page' => $bannerPage ?? 'products', 'anchor' => 'after_grid'])
  <section class="w-full py-16 bg-[#145C39] text-white">
    <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div>
        <span class="text-[12px] uppercase tracking-widest text-secondary-fixed-dim font-semibold block mb-1">Mortdale Salon Pickup</span>
        <h2 class="font-headline-lg text-[32px] lg:text-[38px] text-white font-semibold">Not Sure Which Product Suits Your Hair?</h2>
        <p class="text-[17px] text-white/85 mt-1">Our friendly stylists can help you pick the right shampoo, mask, or serum.</p>
      </div>
      <a class="bg-white text-primary hover:bg-secondary-fixed px-8 py-4 text-[13px] uppercase tracking-wider font-semibold rounded shadow-md shrink-0 transition-colors" href="{{ route('appointment') }}">Book Free Chat</a>
    </div>
  </section>
  @include('front-end.banner.section', ['page' => $bannerPage ?? 'products', 'anchor' => 'page_bottom'])
</div>
@endsection
