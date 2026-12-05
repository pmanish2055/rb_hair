@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Gallery'])
@section('content')
@php
  $imgs = collect($images instanceof \Illuminate\Pagination\LengthAwarePaginator ? $images->items() : $images);
  $albumList = collect($albums instanceof \Illuminate\Pagination\LengthAwarePaginator ? $albums->items() : ($albums ?? []));
@endphp
<div class="flex flex-col w-full">
  <!-- Editorial Header & Filter -->
  <section class="w-full py-16 lg:py-20 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">Our Work</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold max-w-3xl mb-5">
        Real Hair &amp; Beauty Results
      </h1>
      <p class="text-[18px] leading-[1.65] text-on-surface-variant max-w-2xl mb-10">
        See real client transformations from our Mortdale salon—from soft balayage and shiny keratin hair to neat brows and glowing skin.
      </p>
      <div class="flex flex-wrap items-center gap-3">
        <button class="gallery-filter-btn px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold bg-primary text-on-primary shadow-sm transition-colors" data-category="all">All Work</button>
        @foreach($albumList as $alb)
          <button class="gallery-filter-btn px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold bg-surface-container-lowest text-on-surface-variant hover:text-primary border border-surface-container-highest transition-colors" data-category="album-{{ $alb->id }}">{{ $alb->title }}</button>
        @endforeach
      </div>
    </div>
  </section>

  @include('front-end.banner.section', ['placement' => 'albums_page'])

  <!-- Featured Before & After -->
  <section class="max-w-7xl mx-auto px-6 md:px-10 py-16 lg:py-20">
    <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-8 lg:p-10">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
          <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Before &amp; After</span>
          <h2 class="font-headline-lg text-[34px] text-primary font-semibold">Warm Honey Balayage</h2>
        </div>
        <p class="text-[15px] text-on-surface-variant max-w-md">Soft highlights blended gently from the roots, toned for warmth, and finished with a nourishing hair mask.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
          <div class="aspect-[4/5] overflow-hidden rounded-xl bg-surface-container mb-3">
            <img alt="Before Balayage" class="w-full h-full object-cover" src="{{ asset('uploads/Gallery/thumbnail/53529092_536089696916152_5616830746489520128_o_1554794172.jpg') }}">
          </div>
          <span class="text-[13px] uppercase tracking-wider font-semibold text-on-surface-variant">Before — Natural Hair</span>
        </div>
        <div>
          <div class="aspect-[4/5] overflow-hidden rounded-xl bg-surface-container mb-3">
            <img alt="After Honey-Beige Balayage" class="w-full h-full object-cover" src="{{ asset('uploads/Gallery/thumbnail/56386428_549858362205952_5248645181846061056_o_1554794154.jpg') }}">
          </div>
          <span class="text-[13px] uppercase tracking-wider font-semibold text-primary">After — Soft Honey Balayage</span>
        </div>
      </div>
    </div>
  </section>

  <!-- 3-Col Portfolio Grid -->
  <section class="w-full bg-surface-container-low py-16 lg:py-20 border-t border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <div class="mb-10">
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Gallery</span>
        <h2 class="font-headline-lg text-[36px] text-primary font-semibold">Recent Client Results</h2>
      </div>
      @if($imgs->count() > 0)
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8" id="portfolioGrid">
        @foreach($imgs as $gallery)
          @php
            $cat = 'album-'.($gallery->album_id ?? '0');
            $title = $gallery->title ?: 'Gallery Image';
            $albumName = optional($albumList->firstWhere('id', $gallery->album_id))->title;
          @endphp
          <article class="portfolio-item group bg-surface-container-lowest rounded-xl overflow-hidden border border-surface-container-highest shadow-sm hover:shadow-lg transition-shadow" data-category="{{ $cat }}">
            <a href="{{ asset('uploads/Gallery/thumbnail/'.$gallery->image) }}" target="_blank" class="aspect-[3/4] overflow-hidden bg-surface-container block">
              <img alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ asset('uploads/Gallery/thumbnail/'.$gallery->image) }}">
            </a>
            <div class="p-6">
              <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">{{ $albumName ?: 'Salon Work' }}</span>
              <h3 class="font-headline-sm text-[22px] text-primary font-semibold mb-1.5">{{ $title }}</h3>
              <p class="text-[15px] text-on-surface-variant">RB Hair &amp; Beauty Lounge, Mortdale</p>
            </div>
          </article>
        @endforeach
      </div>
      @if($images instanceof \Illuminate\Pagination\LengthAwarePaginator && $images->hasPages())
        <div class="mt-12">{{ $images->links() }}</div>
      @endif
      @else
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest p-10 text-center text-on-surface-variant">Gallery images will appear here once added.</div>
      @endif
    </div>
  </section>

  <!-- CTA -->
  <section class="w-full py-16 bg-[#0a462e] text-white">
    <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div>
        <span class="text-[12px] uppercase tracking-widest text-secondary-fixed-dim font-semibold block mb-1">Like What You See?</span>
        <h2 class="font-headline-lg text-[32px] lg:text-[38px] text-white font-semibold">Book Your Next Visit</h2>
        <p class="text-[17px] text-white/85 mt-1">Bring your inspiration photos to our Mortdale salon and we will help you get the look.</p>
      </div>
      <a class="bg-white text-primary hover:bg-secondary-fixed px-8 py-4 text-[13px] uppercase tracking-wider font-semibold rounded shadow-md shrink-0 transition-colors" href="{{ route('appointment') }}">Book Appointment</a>
    </div>
  </section>
</div>

<script>
  document.querySelectorAll('.gallery-filter-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var cat = btn.dataset.category;
      document.querySelectorAll('.gallery-filter-btn').forEach(function(b) {
        b.classList.remove('bg-primary', 'text-on-primary', 'shadow-sm');
        b.classList.add('bg-surface-container-lowest', 'text-on-surface-variant');
      });
      btn.classList.remove('bg-surface-container-lowest', 'text-on-surface-variant');
      btn.classList.add('bg-primary', 'text-on-primary', 'shadow-sm');
      document.querySelectorAll('.portfolio-item').forEach(function(item) {
        item.style.display = (cat === 'all' || item.dataset.category === cat) ? 'block' : 'none';
      });
    });
  });
</script>
@endsection
