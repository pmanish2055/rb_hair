@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Products'])
@section('content')
@php
  $productItems = collect($products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->items() : $products);
  $cats = collect($categories ?? []);
  $total = $products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->total() : $productItems->count();
@endphp
<div class="flex flex-col w-full">
  <!-- Editorial Header & Filter -->
  <section class="w-full py-16 lg:py-20 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">Home Hair Care</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold max-w-3xl mb-5">
        Salon Hair Care Products
      </h1>
      <p class="text-[18px] leading-[1.65] text-on-surface-variant max-w-2xl mb-10">
        Genuine shampoos, masks, and serums chosen by our Mortdale stylists to keep your colour bright and your hair smooth at home.
      </p>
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

  @include('front-end.banner.section', ['placement' => 'products_page'])

  <!-- 3-Column Product Grid -->
  <section class="max-w-7xl mx-auto px-6 md:px-10 py-16 lg:py-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8" id="productGrid">
      @forelse($productItems as $product)
        @php
          $displayPrice = $product->sale_price ?: $product->price;
          $pImg = $product->image ? asset('uploads/Product/thumbnail/'.$product->image) : asset('resources/front-end/images/no-image.jpg');
        @endphp
        <article class="product-item group bg-surface-container-lowest rounded-xl overflow-hidden border border-surface-container-highest shadow-sm hover:shadow-lg transition-shadow flex flex-col">
          <a href="{{ route('product', $product->slug) }}" class="aspect-square overflow-hidden bg-surface-container block">
            <img alt="{{ $product->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ $pImg }}">
          </a>
          <div class="p-7 flex-1 flex flex-col justify-between">
            <div>
              <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1.5">RB Salon Product</span>
              <h3 class="font-headline-sm text-[22px] text-primary font-semibold mb-2">
                <a href="{{ route('product', $product->slug) }}" class="hover:text-primary-container transition-colors">{{ $product->title }}</a>
              </h3>
              <p class="text-[15px] leading-[1.6] text-on-surface-variant mb-5">{{ \Illuminate\Support\Str::limit(strip_tags($product->content ?? ''), 110) }}</p>
            </div>
            <div class="flex items-center justify-between pt-4 border-t border-surface-container-highest gap-4">
              <span class="text-[17px] font-semibold text-on-surface">
                @if(!empty($displayPrice))
                  ${{ number_format((float)$displayPrice, 2) }} <span class="text-[12px] font-normal text-on-surface-variant">AUD</span>
                @else
                  <span class="text-[14px] font-normal text-on-surface-variant">Enquire in salon</span>
                @endif
              </span>
              <a class="bg-primary text-on-primary hover:bg-primary-container px-5 py-2.5 text-[12px] uppercase tracking-wider font-semibold rounded transition-colors shrink-0" href="{{ route('product', $product->slug) }}">View Product</a>
            </div>
          </div>
        </article>
      @empty
        <div class="sm:col-span-2 lg:col-span-3 bg-surface-container-lowest border border-surface-container-highest rounded-xl p-10 text-center text-on-surface-variant">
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
  <section class="w-full py-16 bg-[#0a462e] text-white">
    <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div>
        <span class="text-[12px] uppercase tracking-widest text-secondary-fixed-dim font-semibold block mb-1">Mortdale Salon Pickup</span>
        <h2 class="font-headline-lg text-[32px] lg:text-[38px] text-white font-semibold">Not Sure Which Product Suits Your Hair?</h2>
        <p class="text-[17px] text-white/85 mt-1">Our friendly stylists can help you pick the right shampoo, mask, or serum.</p>
      </div>
      <a class="bg-white text-primary hover:bg-secondary-fixed px-8 py-4 text-[13px] uppercase tracking-wider font-semibold rounded shadow-md shrink-0 transition-colors" href="{{ route('appointment') }}">Book Free Chat</a>
    </div>
  </section>
</div>
@endsection
