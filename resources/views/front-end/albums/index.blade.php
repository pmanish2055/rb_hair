@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Gallery'])
@section('content')
@php
  $heroImage = asset('uploads/Gallery/38880892_410315116160278_7200051972076994560_o_1554794201.jpg');
  $allImages = isset($images) ? $images : collect();
  $albumList = isset($albums) ? $albums : collect();
@endphp

<div class="flex flex-col w-full">
  <!-- Hero -->
  <section class="relative w-full min-h-[46vh] md:min-h-[56vh] flex items-end overflow-hidden bg-[#292D29] no-reveal">
    <div class="absolute inset-0">
      <img src="{{ $heroImage }}" alt="RB Hair & Beauty Lounge gallery" class="w-full h-full object-cover" style="opacity:.30;object-position:35% 30%;" onerror="this.style.display='none'">
      <div class="absolute inset-0" style="background: linear-gradient(100deg, rgba(7,28,21,0.94) 0%, rgba(10,35,26,0.82) 45%, rgba(10,35,26,0.62) 100%);"></div>
      <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0,0,0,0.12) 0%, rgba(0,0,0,0.35) 100%);"></div>
    </div>
    <div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 md:px-10 pt-24 pb-12 md:pb-16">
      <div class="max-w-3xl text-white hero-copy">
        <span class="inline-flex items-center rounded-full border border-white/25 bg-black/10 backdrop-blur-sm px-4 py-2 text-[11px] sm:text-[12px] uppercase tracking-[0.22em] text-white font-semibold mb-5 hero-anim hero-anim-d1" style="font-family:'El Messiri',sans-serif;">Our Work</span>
        <h1 class="font-headline-xl text-[40px] sm:text-[52px] md:text-[62px] leading-[1.06] font-semibold mb-4 hero-anim hero-anim-d2" style="font-family:'El Messiri',sans-serif;color:#fff !important;">Gallery</h1>
        <p class="text-left text-[16px] sm:text-[18px] leading-[1.8] max-w-2xl hero-anim hero-anim-d3" style="font-family:'El Messiri',sans-serif;color:rgba(255,255,255,.92) !important;">A glimpse of our salon, styles, colour work, and happy client transformations at RB Hair &amp; Beauty Lounge.</p>
      </div>
    </div>
  </section>

  <!-- Gallery -->
  <section class="w-full py-16 lg:py-20 bg-surface">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 md:px-10">
      <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-10">
        <div>
          <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">RB Hair &amp; Beauty Lounge</span>
          <h2 class="font-headline-lg text-[34px] lg:text-[42px] leading-[1.18] text-primary font-semibold">Styles We Love Creating</h2>
        </div>
        <p class="text-left text-[15px] sm:text-[16px] leading-[1.75] text-on-surface-variant max-w-xl">From fresh cuts and balayage to smooth keratin and beauty care, explore moments from our Mortdale salon.</p>
      </div>

      @if($albumList->count() > 0)
        <div class="flex flex-wrap gap-2 mb-8" id="gallery-filters">
          <button type="button" class="gallery-filter-btn is-active px-4 py-2 rounded-full text-[12px] uppercase tracking-[0.12em] font-semibold border transition-colors" data-filter="all">All</button>
          @foreach($albumList as $album)
            <button type="button" class="gallery-filter-btn px-4 py-2 rounded-full text-[12px] uppercase tracking-[0.12em] font-semibold border transition-colors" data-filter="album-{{ $album->id }}">{{ $album->title }}</button>
          @endforeach
        </div>
      @endif

      @php
        $galleryItems = collect();
        foreach($albumList as $album){
          foreach(($album->gallery ?? collect()) as $img){
            $galleryItems->push((object)['image'=>$img->image,'title'=>$img->title ?: $album->title,'album_id'=>$album->id,'album_title'=>$album->title]);
          }
        }
        if($galleryItems->isEmpty() && $allImages->count() > 0){
          foreach($allImages as $img){
            $galleryItems->push((object)['image'=>$img->image,'title'=>$img->title ?: 'RB Hair & Beauty','album_id'=>$img->album_id ?? 0,'album_title'=>'Gallery']);
          }
        }
      @endphp

      @if($galleryItems->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5" id="gallery-grid">
          @foreach($galleryItems as $i => $item)
            @php
              $imgUrl = asset('uploads/Gallery/'.$item->image);
              $thumbUrl = asset('uploads/Gallery/thumbnail/'.$item->image);
              $rawTitle = trim((string) $item->title);
              $looksLikeFile = $rawTitle === '' || (!str_contains($rawTitle, ' ') && (strlen($rawTitle) > 24 || str_contains($rawTitle, '_') || preg_match('/\.(jpe?g|png|webp)$/i', $rawTitle)));
              $displayTitle = $looksLikeFile ? 'RB Hair & Beauty Lounge' : $rawTitle;
            @endphp
            <button type="button"
              class="gallery-item group relative overflow-hidden rounded-xl bg-surface-container border border-surface-container-highest shadow-sm hover:shadow-lg transition-all duration-300 text-left {{ $i % 7 === 0 ? 'md:row-span-2' : '' }}"
              data-album="album-{{ $item->album_id }}"
              data-full="{{ $imgUrl }}"
              data-title="{{ e($displayTitle) }}"
              data-album-title="{{ e($item->album_title) }}"
              aria-label="View {{ e($displayTitle) }} gallery image">
              <div class="{{ $i % 7 === 0 ? 'aspect-square md:aspect-auto md:h-full md:min-h-[260px]' : 'aspect-square' }} overflow-hidden">
                <img src="{{ $thumbUrl }}" alt="{{ $displayTitle }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.04]" onerror="this.onerror=null;this.src='{{ $imgUrl }}';">
              </div>
              <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-black/0 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
              <div class="absolute left-3 bottom-3 opacity-0 translate-y-1 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/30 px-3 py-1.5 text-[10px] uppercase tracking-[0.14em] font-semibold text-white">
                  <span class="material-symbols-outlined text-[14px]">open_in_full</span> View
                </span>
              </div>
            </button>
          @endforeach
        </div>
      @else
        <div class="bg-surface-container-low border border-surface-container-highest rounded-xl p-10 text-center">
          <span class="material-symbols-outlined text-[40px] text-primary/40 mb-3">photo_library</span>
          <p class="text-on-surface-variant text-[16px]">Gallery photos will appear here soon.</p>
        </div>
      @endif

      <div class="mt-14 bg-[#145C39] rounded-2xl px-6 sm:px-8 py-10 md:py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
          <span class="text-[12px] uppercase tracking-widest text-white/60 font-semibold block mb-2">Love what you see?</span>
          <h3 class="font-headline-lg text-[30px] md:text-[36px] text-white font-semibold leading-[1.2]">Let’s create your next look.</h3>
          <p class="text-white/78 text-[15px] mt-3 max-w-xl">Book an appointment with our friendly Mortdale team for hair, colour, keratin, or beauty care.</p>
        </div>
        <a href="{{ route('appointment') }}" class="inline-flex items-center justify-center bg-white text-primary hover:bg-surface-container-low px-7 py-3.5 min-h-[48px] text-[12px] uppercase tracking-[0.14em] font-semibold rounded-md shadow-sm transition-all duration-300 shrink-0">Book Appointment</a>
      </div>
    </div>
  </section>
</div>

<!-- Lightbox -->
<div id="gallery-lightbox" class="fixed inset-0 z-[100] hidden" aria-hidden="true">
  <div class="absolute inset-0 bg-black/88" id="gallery-lightbox-backdrop"></div>
  <div class="relative z-10 w-full h-full flex flex-col items-center justify-center p-4 sm:p-6">
    <div class="absolute top-4 right-4 sm:top-6 sm:right-6 flex items-center gap-2">
      <span id="gallery-lightbox-counter" class="text-white/70 text-[13px] mr-2"></span>
      <button type="button" id="gallery-lightbox-close" class="w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white border border-white/15 flex items-center justify-center" aria-label="Close">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <button type="button" id="gallery-lightbox-prev" class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white border border-white/15 flex items-center justify-center" aria-label="Previous image">
      <span class="material-symbols-outlined">chevron_left</span>
    </button>
    <figure class="max-w-6xl w-full flex flex-col items-center">
      <img id="gallery-lightbox-img" src="" alt="" class="max-h-[78vh] w-auto max-w-full object-contain rounded-lg shadow-2xl">
      <figcaption class="mt-4 text-center">
        <p id="gallery-lightbox-title" class="text-white text-[15px] font-medium"></p>
        <p id="gallery-lightbox-album" class="text-white/60 text-[12px] uppercase tracking-[0.1em] mt-1"></p>
      </figcaption>
    </figure>
    <button type="button" id="gallery-lightbox-next" class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white border border-white/15 flex items-center justify-center" aria-label="Next image">
      <span class="material-symbols-outlined">chevron_right</span>
    </button>
  </div>
</div>

<script>
(function(){
  var filterBtns = [].slice.call(document.querySelectorAll('.gallery-filter-btn'));
  var items = [].slice.call(document.querySelectorAll('.gallery-item'));
  function setActive(btn){
    filterBtns.forEach(function(b){
      b.classList.remove('is-active');
      b.style.background=''; b.style.color=''; b.style.borderColor='';
    });
    btn.classList.add('is-active');
    btn.style.background='#145C39'; btn.style.color='#fff'; btn.style.borderColor='#145C39';
  }
  function applyFilter(filter){
    items.forEach(function(item){
      var show = filter === 'all' || item.getAttribute('data-album') === filter;
      item.style.display = show ? '' : 'none';
    });
  }
  if(filterBtns.length){
    setActive(filterBtns[0]);
    filterBtns.forEach(function(btn){
      if(!btn.classList.contains('is-active')){ btn.style.borderColor='#D6C5A5'; btn.style.color='#292D29'; }
      btn.addEventListener('click', function(){ setActive(btn); applyFilter(btn.getAttribute('data-filter') || 'all'); });
    });
  }

  // Lightbox
  var lb = document.getElementById('gallery-lightbox');
  if(!lb || !items.length) return;
  var lbImg = document.getElementById('gallery-lightbox-img');
  var lbTitle = document.getElementById('gallery-lightbox-title');
  var lbAlbum = document.getElementById('gallery-lightbox-album');
  var lbCounter = document.getElementById('gallery-lightbox-counter');
  var visible = items.slice();
  var index = 0;
  function refreshVisible(){ visible = items.filter(function(it){ return it.style.display !== 'none'; }); }
  function openAt(i){
    refreshVisible();
    if(!visible.length) return;
    index = (i + visible.length) % visible.length;
    var it = visible[index];
    lbImg.src = it.getAttribute('data-full');
    lbImg.alt = it.getAttribute('data-title') || '';
    lbTitle.textContent = it.getAttribute('data-title') || '';
    lbAlbum.textContent = it.getAttribute('data-album-title') || '';
    lbCounter.textContent = (index + 1) + ' / ' + visible.length;
    lb.classList.remove('hidden');
    lb.setAttribute('aria-hidden','false');
    document.body.style.overflow = 'hidden';
  }
  function close(){
    lb.classList.add('hidden');
    lb.setAttribute('aria-hidden','true');
    lbImg.src = '';
    document.body.style.overflow = '';
  }
  function move(step){ openAt(index + step); }
  items.forEach(function(it){
    it.addEventListener('click', function(){ refreshVisible(); openAt(visible.indexOf(it)); });
  });
  document.getElementById('gallery-lightbox-close').addEventListener('click', close);
  document.getElementById('gallery-lightbox-backdrop').addEventListener('click', close);
  document.getElementById('gallery-lightbox-prev').addEventListener('click', function(){ move(-1); });
  document.getElementById('gallery-lightbox-next').addEventListener('click', function(){ move(1); });
  document.addEventListener('keydown', function(e){
    if(lb.classList.contains('hidden')) return;
    if(e.key === 'Escape') close();
    if(e.key === 'ArrowLeft') move(-1);
    if(e.key === 'ArrowRight') move(1);
  });
})();
</script>
@endsection
