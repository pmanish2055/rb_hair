@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Gallery'])
@section('content')
@php
  $albumList = isset($albums) ? $albums : collect();
  $videoList = isset($videos) ? $videos : collect();
  $imagePaginator = ($images ?? null) instanceof \Illuminate\Pagination\LengthAwarePaginator ? $images : null;
  $galleryItems = $imagePaginator ? $imagePaginator->getCollection() : collect($images ?? []);
  $imageTotal = $imagePaginator ? $imagePaginator->total() : $galleryItems->count();
  $videoPaginator = $videoList instanceof \Illuminate\Pagination\LengthAwarePaginator ? $videoList : null;
  $videoCollection = $videoPaginator ? $videoPaginator->getCollection() : collect($videoList);
  $videoTotal = $videoPaginator ? $videoPaginator->total() : $videoCollection->count();
  $selectedAlbumId = (string) request()->query('album_id', 'all');
  $galleryFilterQuery = request()->except(['album_id', 'images_page']);
  $galleryFilterUrl = function ($albumId) use ($galleryFilterQuery) {
    $query = $galleryFilterQuery;
    if ($albumId !== 'all') {
      $query['album_id'] = $albumId;
    }

    return url('albums') . ($query ? '?' . http_build_query($query) : '') . '#gallery';
  };
  $scGalleryHero = $staticContents['gallery']['hero'] ?? null;
  $scGalleryCta = $staticContents['gallery']['cta'] ?? null;
@endphp

<div class="flex flex-col w-full">
  @include('front-end.banner.section', ['page' => 'gallery', 'anchor' => 'page_top'])
  <!-- Gallery -->
  <section class="relative w-full pt-14 lg:pt-20 pb-10 lg:pb-12 bg-surface overflow-hidden">
    @if(optional($scGalleryHero)->imageUrl())
      <img src="{{ $scGalleryHero->imageUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
      <div class="absolute inset-0" style="background-color:rgba(247,244,236,{{ (optional($scGalleryHero)->settings['bg_opacity'] ?? 35) / 100 }});" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 md:px-10">
      <div class="max-w-3xl mb-8">
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3" style="font-family:'Poppins',sans-serif;">{{ $scGalleryHero->eyebrow ?? 'RB Hair & Beauty Lounge' }}</span>
        <h1 class="font-headline-xl text-[40px] sm:text-[48px] lg:text-[56px] leading-[1.1] text-primary font-semibold mb-4" style="font-family:'El Messiri',sans-serif;">{{ $scGalleryHero->title ?? 'Gallery' }}</h1>
        <p class="text-left text-[16px] sm:text-[17px] leading-[1.8] text-on-surface-variant max-w-2xl" style="font-family:'Poppins',sans-serif;">{{ $scGalleryHero->subtitle ?? 'Real styles, real results — from fresh cuts and colour to keratin smoothing and beauty care, created at our Mortdale salon.' }}</p>
      </div>

      @if($albumList->count() > 0 || $imageTotal > 0 || $videoTotal > 0)
        <div class="flex flex-wrap gap-2 mt-8" id="gallery-filters">
          @if($albumList->count() > 0 || $imageTotal > 0)
            <a href="{{ $galleryFilterUrl('all') }}" class="gallery-filter-btn px-4 py-2 rounded-full text-[12px] uppercase tracking-[0.12em] font-semibold border transition-colors {{ $selectedAlbumId === 'all' ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface-variant border-surface-container-highest hover:text-primary' }}" @if($selectedAlbumId === 'all') aria-current="page" @endif>All</a>
          @endif
          @foreach($albumList as $album)
            <a href="{{ $galleryFilterUrl($album->id) }}" class="gallery-filter-btn px-4 py-2 rounded-full text-[12px] uppercase tracking-[0.12em] font-semibold border transition-colors {{ $selectedAlbumId === (string) $album->id ? 'bg-primary text-on-primary border-primary' : 'bg-white text-on-surface-variant border-surface-container-highest hover:text-primary' }}" @if($selectedAlbumId === (string) $album->id) aria-current="page" @endif>{{ $album->title }}</a>
          @endforeach
          @if($videoTotal > 0)
            <a href="#videos" class="gallery-filter-btn px-4 py-2 rounded-full text-[12px] uppercase tracking-[0.12em] font-semibold border transition-colors bg-white text-on-surface-variant border-surface-container-highest hover:text-primary">Videos</a>
          @endif
        </div>
      @endif
    </div>
  </section>
  <section id="gallery" class="w-full pt-10 lg:pt-14 pb-14 lg:pb-20 bg-surface">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 md:px-10">

      @if($galleryItems->count() > 0)
        <div class="columns-2 md:columns-3 lg:columns-4 gap-4 md:gap-5 [column-fill:_balance]" id="gallery-grid">
          @foreach($galleryItems as $i => $item)
            @php
              $imgUrl = asset('uploads/Gallery/'.$item->image);
              $thumbUrl = asset('uploads/Gallery/thumbnail/'.$item->image);
              $rawTitle = trim((string) $item->title);
              $looksLikeFile = $rawTitle === '' || (!str_contains($rawTitle, ' ') && (strlen($rawTitle) > 24 || str_contains($rawTitle, '_') || preg_match('/\.(jpe?g|png|webp)$/i', $rawTitle)));
              $displayTitle = $looksLikeFile ? 'RB Hair & Beauty Lounge' : $rawTitle;
              $ratios = ['aspect-[4/5]', 'aspect-square', 'aspect-[3/4]', 'aspect-square', 'aspect-[4/5]', 'aspect-[5/4]', 'aspect-square'];
              $ratio = $ratios[$i % count($ratios)];
            @endphp
            <button type="button"
              class="gallery-item group relative mb-4 md:mb-5 w-full overflow-hidden rounded-2xl bg-[#EAE2D2] border border-surface-container-highest/70 shadow-sm hover:shadow-xl transition-all duration-300 text-left break-inside-avoid block"
              data-album="album-{{ $item->album_id }}"
              data-full="{{ $imgUrl }}"
              data-title="{{ e($displayTitle) }}"
              data-album-title="{{ e($item->album_title) }}"
              aria-label="View gallery image">
              <div class="{{ $ratio }} overflow-hidden">
                <img src="{{ $thumbUrl }}" alt="{{ $displayTitle }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.04]" onerror="this.onerror=null;this.src='{{ $imgUrl }}';">
              </div>
              <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
              <div class="absolute inset-x-0 bottom-0 p-3 sm:p-4 flex items-end justify-between gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 text-[#292D29] px-3 py-1.5 text-[10px] uppercase tracking-[0.12em] font-semibold shadow-sm">
                  <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg>
                  View
                </span>
              </div>
            </button>
          @endforeach
        </div>
        @if($imagePaginator && $imagePaginator->hasPages())
          <div class="mt-8 flex justify-center" id="gallery-pagination">
            {{ $imagePaginator->links() }}
          </div>
        @endif
      @else
        <div class="bg-surface-container-low border border-surface-container-highest rounded-xl p-10 text-center">
          <span class="material-symbols-outlined text-[40px] text-primary/40 mb-3">photo_library</span>
          <p class="text-on-surface-variant text-[16px]">Gallery photos will appear here soon.</p>
        </div>
      @endif

      
    </div>
  </section>
  @include('front-end.banner.section', ['page' => 'gallery', 'anchor' => 'after_grid'])
</div>

@include('front-end.home.video-section', [
  'videos' => $videoList,
  'videoSectionMoreUrl' => url('albums') . '#videos',
  'videoSectionInitialLimit' => max(1, $videoCollection->count()),
  'videoSectionShowAction' => false,
])
<section class="w-full pb-8 lg:pb-10 bg-surface bg-[#F6F4EE]">
<div class="max-w-7xl mx-auto p-5 sm:px-6 md:px-10 bg-[#145C39] rounded-2xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
          <span class="text-[12px] uppercase tracking-widest text-white/60 font-semibold block mb-2">{{ $scGalleryCta->eyebrow ?? 'Love what you see?' }}</span>
          <h3 class="font-headline-lg text-[30px] md:text-[36px] text-white font-semibold leading-[1.2]">{{ $scGalleryCta->title ?? 'Let’s create your next look.' }}</h3>
          <p class="text-white/78 text-[15px] mt-3 max-w-xl">{{ $scGalleryCta->content ?? 'Book an appointment with our friendly Mortdale team for hair, colour, keratin, or beauty care.' }}</p>
        </div>
        <a href="{{ preg_match('~^https?://~i', $scGalleryCta->button_link ?? '') ? $scGalleryCta->button_link : url($scGalleryCta->button_link ?? '/appointment') }}" class="inline-flex items-center justify-center bg-white text-primary hover:bg-surface-container-low px-7 py-3.5 min-h-[48px] text-[12px] uppercase tracking-[0.14em] font-semibold rounded-md shadow-sm transition-all duration-300 shrink-0">{{ $scGalleryCta->button_text ?? 'Book Appointment' }}</a>
      </div>
</section>

<!-- Lightbox -->
<style>
  #gallery-lightbox { opacity: 0; transition: opacity .28s ease; }
  #gallery-lightbox.lb-open { opacity: 1; }
  #gallery-lightbox-backdrop { background: rgba(20,20,20,0.45); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
</style>
@include('front-end.banner.section', ['page' => 'gallery', 'anchor' => 'page_bottom'])
<div id="gallery-lightbox" class="fixed inset-0 z-[100] hidden" aria-hidden="true">
  <div class="absolute inset-0" id="gallery-lightbox-backdrop"></div>
  <div class="relative z-10 w-full h-full flex flex-col items-center justify-center p-4 sm:p-6">
    <div class="absolute top-0 left-0 right-0 z-20 flex items-center justify-between gap-4 px-4 sm:px-6 py-4 pointer-events-none">
      <span id="gallery-lightbox-counter" class="text-white/85 text-[13px] font-medium tracking-wide pointer-events-auto" style="font-family:'Poppins',sans-serif;"></span>
    </div>
    <button type="button" id="gallery-lightbox-prev" class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/12 hover:bg-white/25 text-white border border-white/20 flex items-center justify-center backdrop-blur-sm" aria-label="Previous image">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
    </button>
    <figure class="max-w-6xl w-full flex flex-col items-center px-2 sm:px-12">
      <div class="relative inline-block max-w-full">
        <button type="button" id="gallery-lightbox-close" class="absolute top-2 right-2 sm:top-3 sm:right-3 z-30 inline-flex items-center justify-center w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white text-[#292D29] hover:bg-[#F7F4EC] border border-white/30 shadow-lg" aria-label="Close gallery">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
        <img id="gallery-lightbox-img" src="" alt="" class="max-h-[76vh] w-auto max-w-full object-contain rounded-md shadow-2xl bg-black/20">
      </div>
      <figcaption class="mt-4 text-center">
        <p id="gallery-lightbox-title" class="text-white text-[15px] font-medium" style="font-family:'Poppins',sans-serif;"></p>
        <p id="gallery-lightbox-album" class="text-white/60 text-[12px] uppercase tracking-[0.1em] mt-1" style="font-family:'Poppins',sans-serif;"></p>
      </figcaption>
    </figure>
    <button type="button" id="gallery-lightbox-next" class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/12 hover:bg-white/25 text-white border border-white/20 flex items-center justify-center backdrop-blur-sm" aria-label="Next image">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
    </button>
  </div>
</div>

<script>
(function(){
  var items = [].slice.call(document.querySelectorAll('.gallery-item'));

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
    document.body.classList.add('lb-active');
    requestAnimationFrame(function(){ lb.classList.add('lb-open'); });
  }
  function close(){
    lb.classList.remove('lb-open');
    lb.setAttribute('aria-hidden','true');
    document.body.classList.remove('lb-active');
    document.body.style.overflow = '';
    setTimeout(function(){
      if(!lb.classList.contains('lb-open')){
        lb.classList.add('hidden');
        lbImg.src = '';
      }
    }, 280);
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

