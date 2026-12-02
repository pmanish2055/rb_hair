@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Gallery'])
@section('content')
@php
  $imgs = collect($images instanceof \Illuminate\Pagination\LengthAwarePaginator ? $images->items() : $images);
  $albumList = collect($albums instanceof \Illuminate\Pagination\LengthAwarePaginator ? $albums->items() : ($albums ?? []));
@endphp
<div class="flex flex-col w-full">
  <section class="relative w-full overflow-hidden bg-surface py-space-xl">
    <div class="absolute -top-24 -right-20 w-96 h-96 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -left-28 w-80 h-80 rounded-full bg-secondary-fixed/40 blur-3xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-5 lg:px-margin relative z-10">
      <nav class="flex items-center gap-space-xs text-on-surface-variant mb-space-md font-label-sm text-label-sm uppercase tracking-wider">
        <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
        <span class="text-primary font-semibold">Gallery</span>
      </nav>
      <div class="inline-flex items-center gap-2 bg-surface-container-high px-space-md py-1.5 rounded-full mb-space-md shadow-sm ring-1 ring-primary/15">
        <span class="inline-block w-2 h-2 rounded-full bg-primary animate-pulse"></span>
        <span class="font-label-md text-label-md text-primary tracking-widest uppercase">Authentic Salon Artistry &amp; Client Transformations</span>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-end">
        <div class="lg:col-span-8">
          <h1 class="font-headline-xl-mobile lg:text-headline-xl text-on-surface font-semibold tracking-tight">A Visual Diary of Radiant <span class="italic font-normal text-primary">Hair Artistry</span> &amp; <span class="italic font-normal text-secondary">Refined Beauty</span></h1>
          <p class="font-body-lg text-body-lg text-on-surface-variant mt-space-md max-w-2xl leading-relaxed">Every photograph chronicles real work at our Mortdale lounge. Naturally illuminated transformations crafted with certified precision, bond-building formulations, and restorative mindful care.</p>
        </div>
        <div class="lg:col-span-4 flex flex-col items-start lg:items-end justify-end">
          <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-md border-l-4 border-primary max-w-xs">
            <div class="flex items-center gap-2 text-secondary font-semibold font-label-md text-label-md"><span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span><span>MORTDALE ATELIER STANDARD</span></div>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Real salon work, natural presentation, and certified care.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('front-end.banner.section', ['placement' => 'albums_page'])

  <section class="sticky top-20 z-30 w-full bg-surface-container/95 backdrop-blur-md shadow-sm border-y border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-5 lg:px-margin py-space-sm">
      <div class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-sm">
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0 text-nowrap" id="filterPills">
          <button class="gallery-filter-btn px-4 py-2 rounded-full font-label-md text-label-md uppercase transition-all duration-200 bg-primary text-on-primary shadow-sm" data-category="all">All Work <span class="ml-1 opacity-75 text-[10px]">({{ $images instanceof \Illuminate\Pagination\LengthAwarePaginator ? $images->total() : $imgs->count() }})</span></button>
          @foreach($albumList as $alb)
            <button class="gallery-filter-btn px-4 py-2 rounded-full font-label-md text-label-md uppercase transition-all duration-200 bg-surface-container-lowest text-on-surface hover:bg-surface-container-high" data-category="album-{{ $alb->id }}">{{ $alb->title }}</button>
          @endforeach
        </div>
        <div class="flex items-center gap-space-sm shrink-0">
          <div class="relative w-full sm:w-60">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">search</span>
            <input class="w-full bg-surface-container-lowest text-on-surface pl-9 pr-3 py-1.5 rounded-lg text-body-sm font-body-sm border border-outline-variant focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary placeholder-on-surface-variant/60" id="gallerySearchInput" placeholder="Search..." type="text"/>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="w-full max-w-7xl mx-auto px-5 lg:px-margin py-space-xl">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-space-lg">
      <div><span class="font-label-md text-label-md uppercase text-secondary font-semibold tracking-wider">Curated Collection</span><h3 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface">Client Transformation Archive</h3></div>
      <p class="font-body-sm text-body-sm text-on-surface-variant max-w-md mt-2 md:mt-0">Browse our real salon work and transformations from Mortdale.</p>
    </div>
    @if($imgs->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter" id="portfolioGrid">
      @foreach($imgs as $gallery)
      @php $cat = 'album-'.($gallery->album_id ?? '0'); $title = $gallery->title ?: 'Gallery Image'; @endphp
      <article class="portfolio-item group bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between" data-category="{{ $cat }}" data-title="{{ strtolower($title) }}">
        <div class="relative overflow-hidden aspect-[4/5]">
          <a href="{{ asset('uploads/Gallery/thumbnail/'.$gallery->image) }}" target="_blank">
            <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" src="{{ asset('uploads/Gallery/thumbnail/'.$gallery->image) }}" alt="{{ $title }}"/>
          </a>
          <div class="absolute inset-0 bg-gradient-to-t from-on-surface/80 via-on-surface/10 to-transparent opacity-70 group-hover:opacity-90 transition-opacity"></div>
          <div class="absolute inset-x-4 bottom-4 text-surface-container-lowest">
            <h4 class="font-headline-sm text-headline-sm text-white mb-1">{{ $title }}</h4>
            <div class="font-label-sm text-label-sm text-secondary-fixed-dim">RB Hair &amp; Beauty Lounge</div>
          </div>
        </div>
      </article>
      @endforeach
    </div>
    @if($images instanceof \Illuminate\Pagination\LengthAwarePaginator && $images->hasPages())
      <div class="mt-space-xl">{{ $images->links() }}</div>
    @endif
    @else
      <div class="bg-surface-container-lowest rounded-2xl p-space-xl text-center shadow-sm"><h2 class="font-headline-md text-primary">Gallery Coming Soon</h2></div>
    @endif
  </section>

  <section class="w-full bg-[#072618] text-on-primary py-space-xl my-space-lg">
    <div class="max-w-7xl mx-auto px-5 lg:px-margin relative">
      <div class="absolute -top-16 -right-10 w-96 h-96 bg-primary-container/20 rounded-full blur-3xl pointer-events-none"></div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center relative z-10">
        <div class="lg:col-span-8">
          <span class="bg-surface/10 text-secondary-fixed-dim px-3 py-1 rounded-full font-label-sm text-label-sm uppercase tracking-widest font-semibold inline-block mb-space-sm">Reserve Your Mortdale Consultation</span>
          <h2 class="font-headline-xl-mobile lg:text-headline-xl text-surface font-semibold tracking-tight">Ready for Your <span class="italic text-secondary-fixed">Signature Transformation?</span></h2>
          <p class="font-body-lg text-body-lg text-surface/80 mt-space-sm max-w-2xl leading-relaxed">Book your personalized 1-on-1 appointment with our Australian-certified team.</p>
        </div>
        <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-space-sm mt-space-lg lg:mt-0 justify-end">
          <a class="bg-secondary-container hover:bg-secondary text-on-secondary-container hover:text-on-secondary font-label-lg text-label-lg uppercase tracking-wider py-4 px-6 rounded-lg text-center font-bold shadow-lg transition-all duration-300" href="{{ route('appointment') }}">Book Appointment Online</a>
          @if(!empty($site_data->tel_no))<a class="bg-surface/10 hover:bg-surface/20 text-surface border border-surface/20 font-label-lg text-label-lg uppercase tracking-wider py-3.5 px-6 rounded-lg text-center font-semibold transition-colors flex items-center justify-center gap-2" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}"><span class="material-symbols-outlined text-[18px]">call</span>Call {{ $site_data->tel_no }}</a>@endif
        </div>
      </div>
    </div>
  </section>
</div>

<script>
(function initPortfolioFilters(){
  const filterButtons=document.querySelectorAll('.gallery-filter-btn');
  const portfolioItems=document.querySelectorAll('.portfolio-item');
  const searchInput=document.getElementById('gallerySearchInput');
  function applyFilters(){
    const activeBtn=document.querySelector('.gallery-filter-btn.bg-primary');
    const selectedCategory=activeBtn?activeBtn.getAttribute('data-category'):'all';
    const q=(searchInput?searchInput.value:'').toLowerCase().trim();
    portfolioItems.forEach(item=>{
      const cat=item.getAttribute('data-category');
      const title=(item.getAttribute('data-title')||'').toLowerCase();
      const matchCat=(selectedCategory==='all'||cat===selectedCategory);
      const matchSearch=!q||title.includes(q);
      item.classList.toggle('hidden', !(matchCat&&matchSearch));
    });
  }
  filterButtons.forEach(btn=>btn.addEventListener('click',function(){
    filterButtons.forEach(b=>{b.classList.remove('bg-primary','text-on-primary','shadow-sm');b.classList.add('bg-surface-container-lowest','text-on-surface');});
    this.classList.remove('bg-surface-container-lowest','text-on-surface');this.classList.add('bg-primary','text-on-primary','shadow-sm');
    applyFilters();
  }));
  if(searchInput) searchInput.addEventListener('input', applyFilters);
})();
</script>
@endsection
