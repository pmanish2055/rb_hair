@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Products'])
@section('content')
@php
  $productItems = collect($products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->items() : $products);
  $cats = collect($categories ?? []);
@endphp
<div class="flex flex-col w-full">
  <div class="relative w-full overflow-hidden">
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[900px] h-[360px] bg-gradient-to-b from-primary/10 via-secondary-container/10 to-transparent blur-3xl pointer-events-none rounded-full"></div>
    <section class="relative max-w-7xl mx-auto px-5 lg:px-margin pt-space-md pb-space-lg">
      <nav class="flex items-center gap-space-xs font-label-md text-label-md uppercase text-on-surface-variant tracking-wider mb-space-md">
        <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
        <span class="text-primary font-semibold">{{ $bredcrumb ?? 'Products' }}</span>
      </nav>
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-md">
        <div class="max-w-3xl">
          <div class="inline-flex items-center gap-space-xs bg-surface-container-high px-space-md py-1 rounded-full text-primary font-label-sm text-label-sm uppercase tracking-wider mb-space-sm shadow-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Authentic Salon-Grade Formulations
          </div>
          <h1 class="font-headline-xl-mobile lg:text-headline-xl text-on-surface font-semibold tracking-tight">Curated Apothecary &amp; <span class="italic font-normal text-primary">Hair Preservation</span></h1>
          <p class="font-body-lg text-body-lg text-on-surface-variant mt-space-sm leading-relaxed">Every formulation available at RB Hair &amp; Beauty Lounge is 100% genuine, Australian-approved, and salon-tested. Hand-selected by master stylists to protect and prolong your hair health between Mortdale lounge visits.</p>
        </div>
        <div class="flex items-center gap-space-sm shrink-0">
          <div class="bg-surface-container-lowest shadow-sm rounded-xl px-space-md py-space-sm flex items-center gap-space-sm">
            <div class="w-10 h-10 rounded-full bg-primary-container/15 flex items-center justify-center text-primary"><span class="material-symbols-outlined text-[20px]">verified</span></div>
            <div><div class="font-label-sm text-label-sm uppercase text-on-surface-variant">Mortdale Lounge</div><div class="font-label-lg text-label-lg text-primary font-semibold">Authorized Retailer</div></div>
          </div>
        </div>
      </div>
      <div class="mt-space-lg grid grid-cols-2 md:grid-cols-4 gap-space-sm">
        <div class="bg-surface-container-lowest shadow-sm rounded-xl p-space-sm px-space-md flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary text-[22px]">verified_user</span><span class="font-label-sm text-label-sm uppercase text-on-surface font-semibold tracking-wider">100% Genuine Stock</span></div>
        <div class="bg-surface-container-lowest shadow-sm rounded-xl p-space-sm px-space-md flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary text-[22px]">eco</span><span class="font-label-sm text-label-sm uppercase text-on-surface font-semibold tracking-wider">Salon Quality</span></div>
        <div class="bg-surface-container-lowest shadow-sm rounded-xl p-space-sm px-space-md flex items-center gap-space-sm"><span class="material-symbols-outlined text-secondary text-[22px]">medical_services</span><span class="font-label-sm text-label-sm uppercase text-on-surface font-semibold tracking-wider">Stylist Prescription</span></div>
        <div class="bg-surface-container-lowest shadow-sm rounded-xl p-space-sm px-space-md flex items-center gap-space-sm"><span class="material-symbols-outlined text-primary text-[22px]">storefront</span><span class="font-label-sm text-label-sm uppercase text-on-surface font-semibold tracking-wider">Mortdale Pickup</span></div>
      </div>
    </section>
  </div>

  @include('front-end.banner.section', ['placement' => 'products_page'])

  <section class="max-w-7xl mx-auto px-5 lg:px-margin pt-space-lg pb-space-sm w-full">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md bg-surface-container-lowest p-space-md rounded-2xl shadow-sm">
      <div class="flex items-center gap-space-xs overflow-x-auto pb-1 lg:pb-0" id="filterContainer">
        <button class="filter-btn active whitespace-nowrap bg-primary text-on-primary px-space-md py-space-xs rounded-full font-label-md text-label-md uppercase tracking-wider font-semibold shadow-sm transition-all" data-category="all">All Products ({{ $products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->total() : $productItems->count() }})</button>
        @foreach($cats->take(6) as $cat)
          <a href="{{ route('product_categories', $cat->slug) }}" class="whitespace-nowrap bg-surface-container-low hover:bg-surface-container text-on-surface-variant hover:text-primary px-space-md py-space-xs rounded-full font-label-md text-label-md uppercase tracking-wider font-semibold transition-all">{{ $cat->title }}</a>
        @endforeach
      </div>
      <div class="flex flex-col sm:flex-row items-center gap-space-sm shrink-0">
        <div class="relative w-full sm:w-64">
          <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
          <input class="w-full pl-9 pr-space-md py-2 bg-surface-container-low rounded-lg font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-1 focus:ring-primary" id="searchInput" placeholder="Search product..." type="text"/>
        </div>
        <div class="relative w-full sm:w-auto">
          <select class="w-full bg-surface-container-low font-label-md text-label-md uppercase text-on-surface-variant py-2 pl-space-md pr-8 rounded-lg focus:outline-none focus:ring-1 focus:ring-primary cursor-pointer" id="sortSelect">
            <option value="featured">Sort: Featured</option>
            <option value="price-asc">Price: Low to High</option>
            <option value="price-desc">Price: High to Low</option>
            <option value="name">Name</option>
          </select>
        </div>
      </div>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-5 lg:px-margin py-space-lg w-full">
    @if($productItems->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-space-md" id="productGrid">
      @foreach($productItems as $product)
      @php $displayPrice = $product->sale_price ?: $product->price; @endphp
      <div class="product-item group bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between" data-category="all" data-name="{{ strtolower($product->title) }}" data-price="{{ (float)($displayPrice ?: 0) }}">
        <div class="relative bg-surface-container-low overflow-hidden aspect-[4/3.2]">
          <a href="{{ route('product', $product->slug) }}">
            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $product->image ? asset('uploads/Product/thumbnail/'.$product->image) : asset('resources/front-end/images/no-image.jpg') }}" alt="{{ $product->title }}"/>
          </a>
          @if($product->product_type == 'hot')<div class="absolute top-3 left-3 bg-secondary text-on-secondary px-space-xs py-0.5 rounded font-label-sm text-label-sm uppercase font-semibold">Sale</div>@endif
          @if($product->popular_product == 'yes')<div class="absolute top-3 right-3 bg-surface-container-lowest/90 backdrop-blur-sm text-primary px-space-xs py-0.5 rounded font-label-sm text-label-sm font-semibold">Popular</div>@endif
        </div>
        <div class="p-space-md flex-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between text-on-surface-variant mb-1">
              <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-semibold">RB Salon Product</span>
            </div>
            <h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors"><a href="{{ route('product', $product->slug) }}">{{ $product->title }}</a></h3>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 line-clamp-2">{{ \Illuminate\Support\Str::limit(strip_tags($product->content ?? ''), 90) }}</p>
          </div>
          <div class="mt-space-md pt-space-sm border-t border-surface-container-high/60 flex items-center justify-between">
            <div>
              <span class="font-label-sm text-label-sm text-outline uppercase block">Price</span>
              @if($displayPrice)
                <span class="font-headline-sm text-headline-sm text-primary font-semibold">${{ $displayPrice }} <span class="font-body-sm text-body-sm font-normal text-on-surface-variant">AUD</span></span>
                @if($product->sale_price && $product->price)<div class="font-label-sm text-on-surface-variant line-through">${{ $product->price }}</div>@endif
              @else
                <span class="font-label-md text-on-surface-variant">Enquire in salon</span>
              @endif
            </div>
            <a href="{{ route('product', $product->slug) }}" class="bg-primary text-on-primary hover:bg-tertiary p-2 rounded-lg transition-colors flex items-center justify-center shadow-sm" title="View"><span class="material-symbols-outlined text-[20px]">arrow_forward</span></a>
          </div>
        </div>
      </div>
      @endforeach
    </div>
    @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator && $products->hasPages())
      <div class="mt-space-xl">{{ $products->links() }}</div>
    @endif
    @else
      <div class="bg-surface-container-lowest rounded-2xl p-space-xl text-center shadow-sm"><h2 class="font-headline-md text-primary">Products Coming Soon</h2><p class="font-body-md text-on-surface-variant mt-space-sm">Please check back later or visit our Mortdale salon.</p></div>
    @endif
  </section>

  <section class="max-w-7xl mx-auto px-5 lg:px-margin py-space-md w-full">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
      <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex items-start gap-space-md"><div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[26px]">local_mall</span></div><div><h4 class="font-headline-sm text-headline-sm text-on-surface font-medium">Collect in Mortdale</h4><p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-relaxed">Ready at {{ $site_data->address ?? 'Shop 3/46 Morts Road, Mortdale' }}. Collect during salon hours.</p></div></div>
      <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex items-start gap-space-md"><div class="w-12 h-12 rounded-xl bg-secondary/10 text-secondary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[26px]">verified</span></div><div><h4 class="font-headline-sm text-headline-sm text-on-surface font-medium">100% Genuine Certified</h4><p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-relaxed">Directly sourced through verified Australian distributors. Sealed, fresh, and salon-approved.</p></div></div>
      <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex items-start gap-space-md"><div class="w-12 h-12 rounded-xl bg-tertiary/10 text-tertiary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[26px]">support_agent</span></div><div><h4 class="font-headline-sm text-headline-sm text-on-surface font-medium">Stylist Guidance</h4><p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-relaxed">Not sure what your hair needs? Our team can prescribe the right home regimen.</p></div></div>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-5 lg:px-margin pt-space-lg pb-space-xl w-full">
    <div class="relative bg-gradient-to-r from-primary to-[#093e29] text-on-primary rounded-3xl p-space-lg lg:p-space-xl overflow-hidden shadow-xl">
      <div class="relative max-w-2xl">
        <div class="inline-flex items-center gap-space-xs font-label-sm text-label-sm uppercase tracking-wider text-secondary-fixed font-semibold mb-space-xs"><span class="material-symbols-outlined text-[16px]">pin_drop</span> Mortdale Atelier Experience</div>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-white font-semibold">Need a Tailored Hair Care Prescription?</h2>
        <p class="font-body-lg text-body-lg text-surface-container mt-space-sm leading-relaxed">Not sure if your tresses need lipid hydration, protein bonding, or keratin balance? Visit our Mortdale salon lounge for an in-person diagnostic, or call our team.</p>
        <div class="mt-space-lg flex flex-col sm:flex-row items-center gap-space-md">
          <a class="w-full sm:w-auto bg-secondary-container hover:bg-secondary text-on-secondary px-space-lg py-space-sm rounded-lg font-label-lg text-label-lg uppercase font-semibold tracking-wider transition-colors shadow-md text-center" href="{{ route('appointment') }}">Book Consultation</a>
          @if(!empty($site_data->tel_no))<a class="w-full sm:w-auto bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 text-white px-space-lg py-space-sm rounded-lg font-label-lg text-label-lg uppercase font-semibold tracking-wider transition-colors flex items-center justify-center gap-space-xs" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}"><span class="material-symbols-outlined text-[20px]">phone</span>Call {{ $site_data->tel_no }}</a>@endif
        </div>
      </div>
    </div>
  </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const searchInput = document.getElementById('searchInput');
  const sortSelect = document.getElementById('sortSelect');
  const productGrid = document.getElementById('productGrid');
  if (!productGrid) return;
  const products = Array.from(productGrid.querySelectorAll('.product-item'));
  function filterAndSort() {
    const q = (searchInput?.value || '').toLowerCase().trim();
    products.forEach(card => {
      const name = (card.dataset.name || '').toLowerCase();
      card.classList.toggle('hidden', q && !name.includes(q));
    });
    const visible = products.filter(c => !c.classList.contains('hidden'));
    const sortVal = sortSelect?.value || 'featured';
    if (sortVal === 'price-asc') visible.sort((a,b)=>parseFloat(a.dataset.price||0)-parseFloat(b.dataset.price||0));
    if (sortVal === 'price-desc') visible.sort((a,b)=>parseFloat(b.dataset.price||0)-parseFloat(a.dataset.price||0));
    if (sortVal === 'name') visible.sort((a,b)=>(a.dataset.name||'').localeCompare(b.dataset.name||''));
    visible.forEach(c => productGrid.appendChild(c));
  }
  searchInput?.addEventListener('input', filterAndSort);
  sortSelect?.addEventListener('change', filterAndSort);
});
</script>
@endsection
