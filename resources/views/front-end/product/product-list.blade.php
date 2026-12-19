@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Products'])
@section('content')
@php
  $productItems = collect($products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->items() : $products);
  $cats = collect($categories ?? []);
  $total = $products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->total() : $productItems->count();
  $scProductsHero = $staticContents[$bannerPage ?? 'products']['hero'] ?? null;
@endphp
<div class="flex flex-col w-full">
  @include('front-end.banner.section', ['page' => $bannerPage ?? 'products', 'anchor' => 'page_top'])
  <!-- Page Header -->
  <section class="relative w-full py-12 lg:py-16 border-b border-surface-container-highest overflow-hidden {{ optional($scProductsHero)->imageUrl() ? '' : 'bg-surface-container-low' }}">
    @if(optional($scProductsHero)->imageUrl())
      <img src="{{ $scProductsHero->imageUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
      <div class="absolute inset-0" style="background-color:rgba(251,248,241,{{ (optional($scProductsHero)->settings['bg_opacity'] ?? 35) / 100 }});" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3" style="font-family:'Poppins',sans-serif;">{{ $scProductsHero->eyebrow ?? 'RB Hair & Beauty Lounge' }}</span>
      <h1 class="font-headline-xl text-[40px] sm:text-[48px] lg:text-[56px] leading-[1.1] text-primary font-semibold mb-8" style="font-family:'El Messiri',sans-serif;">{{ $scProductsHero->title ?? 'Products' }}</h1>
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

  <!-- Borderless Product Grid (editorial / storefront style) -->
  
{{-- PRODUCT SHOWCASE --}}
<section class="rb-product-showcase">

    <style>
        /* Product Showcase */
        .rb-product-showcase {
            width: 100%;
            padding: 45px 0 65px;
            background: #ffffff;
        }

        .rb-product-showcase .rb-product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            column-gap: 35px;
            row-gap: 45px;
        }

        /* Product Item */
        .rb-product-showcase .rb-product-item {
            min-width: 0;
            display: flex;
            flex-direction: column;
            text-align: center;
        }

        /* Product Image */
        .rb-product-showcase .rb-product-image {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            aspect-ratio: 1 / 1;
            overflow: hidden;
            background: #faf9f8;
            text-decoration: none;
        }

        .rb-product-showcase .rb-product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 0;
            transition: transform .5s ease;
        }

        .rb-product-showcase .rb-product-item:hover .rb-product-image img {
            transform: scale(1.04);
        }

        /* Sale Label */
        .rb-product-showcase .rb-product-sale {
            position: absolute;
            top: 18px;
            right: 18px;
            z-index: 2;
            padding: 7px 12px;
            background: #ffffff;
            color: #292d29;
            border: 1px solid #292d29;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 500;
            line-height: 1;
        }

        /* Product Information */
        .rb-product-showcase .rb-product-info {
            padding: 20px 5px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Product Title */
        .rb-product-showcase .rb-product-title {
            margin: 0 0 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.5;
            color: #292d29;
            text-transform: none;
        }

        .rb-product-showcase .rb-product-title a {
            color: inherit;
            text-decoration: none;
            transition: color .3s ease;
        }

        .rb-product-showcase .rb-product-title a:hover {
            color: #087a3c;
        }

        /* Product Price */
        .rb-product-showcase .rb-product-price {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #292d29;
            font-weight: 400;
        }

        .rb-product-showcase .rb-product-current-price {
            color: #292d29;
        }

        .rb-product-showcase .rb-product-old-price {
            color: #777777;
            text-decoration: line-through;
        }

        .rb-product-showcase .rb-product-enquiry {
            font-size: 12px;
            color: #777777;
        }

        /* Empty State */
        .rb-product-showcase .rb-product-empty {
            grid-column: 1 / -1;
            padding: 60px 20px;
            text-align: center;
            color: #777777;
        }

        /* Tablet */
        @media (max-width: 991px) {
            .rb-product-showcase .rb-product-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                column-gap: 22px;
                row-gap: 35px;
            }
        }

        /* Mobile */
        @media (max-width: 600px) {
            .rb-product-showcase {
                padding: 30px 0 45px;
            }

            .rb-product-showcase .rb-product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                column-gap: 14px;
                row-gap: 30px;
            }

            .rb-product-showcase .rb-product-info {
                padding-top: 13px;
            }

            .rb-product-showcase .rb-product-title {
                font-size: 13px;
                margin-bottom: 7px;
            }

            .rb-product-showcase .rb-product-price {
                font-size: 13px;
            }

            .rb-product-showcase .rb-product-sale {
                top: 9px;
                right: 9px;
                padding: 6px 9px;
                font-size: 10px;
            }
        }
    </style>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="rb-product-grid" id="productGrid">

            @forelse($productItems as $product)

                @php
                    $pPrice = (float) $product->price;
                    $pSale = (float) $product->sale_price;

                    $pHasSale = $pSale > 0 &&
                        ($pPrice <= 0 || $pSale < $pPrice);

                    $displayPrice = $pHasSale ? $pSale : $pPrice;

                    $pImg = $product->image
                        ? asset('uploads/Product/thumbnail/'.$product->image)
                        : asset('resources/front-end/images/no-image.jpg');
                @endphp

                <article class="rb-product-item">

                    {{-- Product Image --}}
                    <a
                        href="{{ route('product', $product->slug) }}"
                        class="rb-product-image"
                        aria-label="View {{ $product->title }}"
                    >

                        @if($pHasSale)
                            <span class="rb-product-sale">Sale!</span>
                        @endif

                        <img
                            src="{{ $pImg }}"
                            alt="{{ $product->title }}"
                            loading="lazy"
                        >

                    </a>

                    {{-- Product Details --}}
                    <div class="rb-product-info">

                        <h3 class="rb-product-title">
                            <a href="{{ route('product', $product->slug) }}">
                                {{ $product->title }}
                            </a>
                        </h3>

                        {{-- Price --}}
                        <div class="rb-product-price">

                            @if($displayPrice > 0)

                                <span class="rb-product-current-price">
                                    ${{ number_format($displayPrice, 2) }}
                                </span>

                                @if($pHasSale && $pPrice > $pSale)
                                    <span class="rb-product-old-price">
                                        ${{ number_format($pPrice, 2) }}
                                    </span>
                                @endif

                            @else

                                <span class="rb-product-enquiry">
                                    Enquire in salon
                                </span>

                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="rb-product-empty">
                    No products found.
                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator && $products->hasPages())
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @endif

    </div>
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
