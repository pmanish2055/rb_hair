@extends('layouts.front-end.stitch')
@section('content')
@php
  $heroSlides = isset($banners) ? $banners->values() : collect();
  $defaultHeroImg = asset('uploads/Banner/slide-1_1554633321.jpg');
  if ($heroSlides->isEmpty()) {
      $heroSlides = collect([(object)[
          'image' => null,
          'title' => '',
          'subtitle' => '',
          'content' => '',
      ]]);
  }
  $welcome = isset($first_page) ? $first_page->first() : null;
  $spotlights = isset($categories) ? $categories->values() : collect();
  $phone = $site_data->tel_no ?? '(02) 8065 4661';
  $phoneHref = 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
  $hours = $site_data->open_hours ?? 'Monday – Sunday, 9:30 AM – 6:30 PM';
  $address = $site_data->address ?? "Shop 3/46 Morts Road, Mortdale NSW 2223";
@endphp

@include('front-end.banner.section', ['page' => 'home', 'anchor' => 'page_top'])

<!-- 1. Full Hero (media background + overlay content) -->
<section class="w-full bg-white no-reveal" id="home-hero-slider">
  <div class="relative overflow-hidden">
    @foreach($heroSlides as $i => $hero)
      @php
        $mediaType = $hero->media_type ?? 'image';
        $heroImg = $hero && !empty($hero->image) ? asset('uploads/Banner/'.$hero->image) : $defaultHeroImg;
        $heroVideo = ($hero && !empty($hero->video)) ? asset('uploads/Banner/video/'.$hero->video) : null;
        $isVideo = ($mediaType === 'video' && !empty($heroVideo));
        $heroTitle = $hero && !empty($hero->title) ? trim(html_entity_decode((string) $hero->title, ENT_QUOTES | ENT_HTML5, 'UTF-8')) : '';
        $heroSubtitle = $hero && !empty($hero->subtitle) ? trim(html_entity_decode((string) $hero->subtitle, ENT_QUOTES | ENT_HTML5, 'UTF-8')) : '';
        $heroContentRaw = $hero && !empty($hero->content) ? (string) $hero->content : '';
        $heroFacts = [];
        if ($heroContentRaw !== '' && preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $heroContentRaw, $heroListMatch)) {
            foreach ($heroListMatch[1] as $heroListItem) {
                $heroFact = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($heroListItem), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                if ($heroFact !== '') {
                    $heroFacts[] = $heroFact;
                }
            }
        }
        $heroContent = $heroFacts ? '' : trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($heroContentRaw), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $heroPoster = $hero && !empty($hero->image) ? asset('uploads/Banner/'.$hero->image) : $defaultHeroImg;
        $hasHeroText = ($heroTitle !== '' || $heroSubtitle !== '' || $heroContent !== '' || $heroFacts);
      @endphp
      <div class="hero-slide {{ $i === 0 ? '' : 'hidden' }}" data-hero-slide="{{ $i }}">
        <div class="relative min-h-[76vh] md:min-h-[min(88vh,56.25vw)] flex items-end justify-center">
          <!-- Background media: blurred fill + contained media (nothing is cropped) -->
          <div class="absolute inset-0 bg-[#292D29] hero-media-anim overflow-hidden">
            <img src="{{ $heroPoster }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover blur-2xl saturate-150 scale-[1.15] opacity-90 md:hidden">
            @if($isVideo)
              @php
                $heroVideoExt = strtolower(pathinfo((string)($hero->video ?? ''), PATHINFO_EXTENSION));
                $heroVideoMime = $heroVideoExt === 'webm' ? 'video/webm' : ($heroVideoExt === 'ogg' || $heroVideoExt === 'ogv' ? 'video/ogg' : 'video/mp4');
              @endphp
              <video class="hero-media-video w-full h-full object-contain md:object-cover object-[50%_38%] absolute inset-0" style="opacity:1;" autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="{{ $heroPoster }}" aria-label="{{ $heroTitle !== '' ? $heroTitle : 'RB Hair & Beauty Lounge hero video' }}">
                <source src="{{ $heroVideo }}" type="{{ $heroVideoMime }}">
              </video>
            @else
              <img alt="{{ $heroTitle !== '' ? $heroTitle : 'RB Hair & Beauty Lounge' }}" class="w-full h-full object-contain md:object-cover object-[50%_38%] absolute inset-0" style="opacity:1;" src="{{ $heroImg }}" onerror="this.onerror=null;this.style.display='none';this.parentElement.style.backgroundImage='url({{ asset('uploads/Banner/slide-1_1554633321.jpg') }})';this.parentElement.style.backgroundSize='cover';this.parentElement.style.backgroundPosition='center';">
            @endif
          <!-- Readability scrim: media stays clear at the top, copy sits on a deep-green fade -->
            <div class="absolute inset-0 hero-readability-scrim" style="background: linear-gradient(180deg, rgba(15,42,28,0.06) 0%, rgba(15,42,28,0.03) 35%, rgba(15,42,28,0.48) 58%, rgba(15,42,28,0.80) 80%, rgba(15,42,28,0.94) 100%);"></div>
            <div class="absolute inset-x-0 bottom-0 h-[38%]" style="background: linear-gradient(180deg, rgba(15,42,28,0.0) 0%, rgba(12,35,23,0.35) 60%, rgba(12,35,23,0.55) 100%);"></div>
          </div>

          <!-- Content over media (centered at bottom; only backend-provided text) -->
          <div class="relative z-10 w-full max-w-5xl mx-auto px-5 sm:px-6 md:px-10 pt-32 sm:pt-40 lg:pt-48 pb-10 sm:pb-12 lg:pb-14">
            <div class="hero-copy mx-auto max-w-3xl text-white text-center">
              @if($heroSubtitle !== '')
                <div class="inline-flex items-center justify-center gap-3 mb-4 sm:mb-5 hero-anim hero-anim-d1">
                  <span class="hidden sm:block h-px w-8 bg-white/55"></span>
                  <span class="inline-flex items-center rounded-full border border-white/25 bg-black/15 backdrop-blur-sm px-4 py-2 text-[10px] sm:text-[11px] md:text-[12px] uppercase tracking-[0.22em] text-white font-semibold shadow-sm" style="font-family:'Poppins',sans-serif;">
                    {{ $heroSubtitle }}
                  </span>
                  <span class="hidden sm:block h-px w-8 bg-white/55"></span>
                </div>
              @endif

              @if($heroTitle !== '')
                <h1 class="hero-title font-headline-xl text-[40px] sm:text-[52px] md:text-[62px] lg:text-[74px] leading-[1.05] tracking-[-0.01em] font-semibold mb-4 sm:mb-5 hero-anim hero-anim-d2" style="font-family:'El Messiri',sans-serif;color:#ffffff !important;text-shadow:0 10px 32px rgba(0,0,0,0.42);">
                  {{ $heroTitle }}
                </h1>
              @endif

              @if($heroContent !== '')
                <p class="text-[15px] sm:text-[17px] md:text-[19px] leading-[1.75] sm:leading-[1.8] max-w-2xl mx-auto mb-7 sm:mb-8 hero-anim hero-anim-d3" style="font-family:'Poppins',sans-serif;color:rgba(255,255,255,0.97) !important;text-shadow:0 2px 14px rgba(0,0,0,0.35);">
                  {{ $heroContent }}
                </p>
              @endif

              @if(count($heroFacts))
                <ul class="hero-facts flex flex-wrap items-center justify-center gap-x-4 sm:gap-x-6 gap-y-2 max-w-3xl mx-auto mb-7 sm:mb-8 hero-anim hero-anim-d3" style="text-shadow:0 2px 14px rgba(0,0,0,0.35);">
                  @foreach($heroFacts as $heroFact)
                    <li class="inline-flex items-center gap-2 sm:gap-2.5 text-[13px] sm:text-[14px] md:text-[15px] leading-[1.6] tracking-[0.01em]" style="font-family:'Poppins',sans-serif;color:rgba(255,255,255,0.97) !important;">
                      <span aria-hidden="true" class="inline-block h-1.5 w-1.5 rounded-full flex-shrink-0" style="background-color:#EDE80B;"></span>
                      <span>{{ $heroFact }}</span>
                    </li>
                  @endforeach
                </ul>
              @endif

              @php
                $btn1Text = $hero->button_text ?? null;
                $btn1Link = $hero->button_link ?? null;
                $btn2Text = $hero->button2_text ?? null;
                $btn2Link = $hero->button2_link ?? null;
                $hasButtonFields = !is_null($btn1Text) || !is_null($btn1Link) || !is_null($btn2Text) || !is_null($btn2Link);
                if (!$hasButtonFields) {
                    $btn1Text = 'Book Appointment';
                    $btn1Link = route('appointment');
                    $btn2Text = 'Explore Services';
                    $btn2Link = route('services');
                }
                $btn1Text = is_string($btn1Text) ? trim($btn1Text) : '';
                $btn1Link = is_string($btn1Link) ? trim($btn1Link) : '';
                $btn2Text = is_string($btn2Text) ? trim($btn2Text) : '';
                $btn2Link = is_string($btn2Link) ? trim($btn2Link) : '';
                $showBtn1 = $btn1Text !== '';
                $showBtn2 = $btn2Text !== '';
              @endphp
              @if($showBtn1 || $showBtn2)
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 {{ $hasHeroText ? 'mb-2' : 'mt-2' }} hero-anim hero-anim-d4">
                  @if($showBtn1)
                    <a class="hero-btn-primary inline-flex items-center justify-center bg-[#0F9948] hover:bg-[#145C39] px-7 sm:px-8 py-3.5 sm:py-4 min-h-[48px] text-[12px] sm:text-[13px] uppercase tracking-[0.14em] font-semibold transition-all duration-300 rounded-md shadow-[0_10px_24px_rgba(0,0,0,0.16)] hover:-translate-y-px w-full sm:w-auto" href="{{ $btn1Link !== '' ? $btn1Link : '#' }}" style="font-family:'Poppins',sans-serif;color:#ffffff !important;">
                      {{ $btn1Text }}
                    </a>
                  @endif
                  @if($showBtn2)
                    <a class="hero-btn-secondary inline-flex items-center justify-center border border-white/75 bg-black/10 hover:bg-white px-7 sm:px-8 py-3.5 sm:py-4 min-h-[48px] text-[12px] sm:text-[13px] uppercase tracking-[0.14em] font-semibold transition-all duration-300 rounded-md backdrop-blur-[2px] w-full sm:w-auto" href="{{ $btn2Link !== '' ? $btn2Link : '#' }}" style="font-family:'Poppins',sans-serif;color:#ffffff !important;">
                      {{ $btn2Text }}
                    </a>
                  @endif
                </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    @endforeach

    @if($heroSlides->count() > 1)
      <button type="button" class="hero-prev absolute left-4 md:left-8 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-white/30 text-white border border-white/30 backdrop-blur-sm shadow flex items-center justify-center transition-colors" aria-label="Previous slide">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
      </button>
      <button type="button" class="hero-next absolute right-4 md:right-8 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-white/30 text-white border border-white/30 backdrop-blur-sm shadow flex items-center justify-center transition-colors" aria-label="Next slide">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
      </button>
    @endif
  </div>
</section>

@include('front-end.banner.section', ['page' => 'home', 'anchor' => 'after_hero'])

<!-- 2. Welcome Split (Image Right, Copy Left) -->
<section class="w-full py-20 lg:py-24 bg-surface">
  <div class="max-w-7xl mx-auto px-6 md:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
    <div class="lg:col-span-6">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">Welcome to RB Hair &amp; Beauty Lounge</span>
      <h2 class="font-headline-lg text-[36px] lg:text-[42px] leading-[1.18] text-primary font-semibold mb-6">{{ $welcome->title ?? 'A Calm, Friendly Place for Personal Care' }}</h2>
      <div class="text-[17px] leading-[1.7] text-on-surface-variant mb-5 prose max-w-none">
        {!! $welcome->content ?? '<p>We take the time to listen to what you want, giving every guest tailored hair and beauty care with genuine salon products.</p><p>Whether you are coming in for fresh colour, smooth keratin hair, or a relaxing facial, you are well looked after from start to finish.</p>' !!}
      </div>
      <a class="inline-flex items-center gap-2 text-[14px] uppercase tracking-wider font-semibold text-primary border-b-2 border-primary pb-1 hover:text-primary-container transition-colors" href="{{ route('about.index') }}">
        Our Story <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
      </a>
    </div>
    <div class="lg:col-span-6">
      <div class="aspect-square overflow-hidden rounded-xl bg-surface-container shadow-md">
        @php
          $welcomeThumb = 'uploads/Page/welcome-story.jpg';
          if (!file_exists(public_path($welcomeThumb))) {
              $welcomeThumb = $welcome && $welcome->image ? 'uploads/Page/thumbnail/'.$welcome->image : null;
              if (!$welcomeThumb || !file_exists(public_path($welcomeThumb))) {
                  $welcomeThumb = 'uploads/Gallery/thumbnail/52594339_529558790902576_820812574328094720_o_1554794203.jpg';
              }
          }
        @endphp
        <img alt="RB Hair & Beauty Lounge stylist at work" class="w-full h-full object-cover" src="{{ asset($welcomeThumb) }}">
      </div>
    </div>
  </div>
</section>

@include('front-end.banner.section', ['page' => 'home', 'anchor' => 'after_welcome'])

<!-- 3. Services -->
<section class="relative overflow-hidden w-full py-16 lg:py-24" style="background:#145C39;">
  <div class="absolute -top-28 -right-28 w-96 h-96 rounded-full pointer-events-none" style="border:1.5px solid rgba(214,197,165,0.16);" aria-hidden="true"></div>
  <div class="absolute -bottom-36 -left-28 w-80 h-80 rounded-full pointer-events-none" style="border:1.5px solid rgba(214,197,165,0.10);" aria-hidden="true"></div>
  <div class="max-w-7xl mx-auto px-6 md:px-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 lg:mb-10">
      <div>
        <span class="inline-flex items-center gap-3 text-[11px] uppercase tracking-[0.24em] font-semibold mb-4" style="color:#D6C5A5 !important;">
          <span class="h-px w-9 bg-[#D6C5A5]"></span>
          What We Do
        </span>
        <h2 class="font-headline-lg text-[36px] lg:text-[42px] leading-[1.18] font-semibold" style="color:#FFFFFF !important;">Explore Our Services</h2>
      </div>
      <a href="{{ route('services') }}" class="text-[13px] uppercase tracking-wider font-semibold border-b-2 pb-0.5 self-start sm:self-auto shrink-0" style="color:#E8D9B8 !important;border-color:#D6C5A5 !important;">View All Services</a>
    </div>

    <div id="rb-service-scroller" class="rb-service-scroller flex gap-5 overflow-x-auto snap-x snap-mandatory px-2 -mx-2 pt-4 pb-6 cursor-grab select-none">
      @forelse($spotlights as $idx => $cat)
        @php
          $catImg = $cat->image ? asset('uploads/ServiceCategory/thumbnail/'.$cat->image) : ($idx % 2 == 0 ? asset('uploads/Gallery/thumbnail/53529092_536089696916152_5616830746489520128_o_1554794172.jpg') : asset('uploads/Gallery/thumbnail/56247767_549858485539273_1388117049061933056_o_1554794154.jpg'));
          $catImgFallback = $cat->image ? asset('uploads/ServiceCategory/'.$cat->image) : $catImg;
        @endphp
        <article class="rb-service-card group relative shrink-0 snap-start w-[254px] sm:w-[276px] lg:w-[296px] rounded-[20px] overflow-hidden">
          <a href="{{ route('category', $cat->slug) }}" class="relative block aspect-[4/5] overflow-hidden bg-[#EEF3EE]" aria-label="{{ $cat->title }}">
            <img src="{{ $catImg }}" alt="{{ $cat->title }}" loading="lazy" draggable="false" class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.04]" onerror="this.onerror=null;this.src='{{ $catImgFallback }}';">
          </a>
          <div class="flex flex-col items-center justify-center text-center px-5 py-6 min-h-[112px]">
            <span class="block w-8 h-px bg-[#D6C5A5] mb-2.5" aria-hidden="true"></span>
            <h3 class="line-clamp-2" style="font-family:'El Messiri',sans-serif;">
              <a href="{{ route('category', $cat->slug) }}" class="text-[21px] lg:text-[22px] leading-snug font-semibold">{{ $cat->title }}</a>
            </h3>
          </div>
        </article>
      @empty
        <div class="text-on-surface-variant text-[15px] py-6">Services will appear here once added.</div>
      @endforelse
    </div>

    @if($spotlights->count() > 1)
      <div class="flex items-center mt-1">
        <div class="flex-1 h-1.5 rounded-full overflow-hidden" style="background:rgba(255,255,255,0.16);">
          <div id="rb-service-progress" class="h-full rounded-full transition-all duration-200" style="width:18%;background:#E8D9B8;"></div>
        </div>
      </div>
    @endif
  </div>
</section>

<style>
  .rb-service-scroller{ scrollbar-width:none; -ms-overflow-style:none; -webkit-overflow-scrolling:touch; }
  .rb-service-scroller::-webkit-scrollbar{ display:none; width:0; height:0; }
  .rb-service-scroller.rb-dragging{ cursor:grabbing !important; scroll-snap-type:none !important; }
  .rb-service-card{ background:#FFFFFF; border:1px solid #E7DFCE; box-shadow:0 10px 28px rgba(6,32,20,0.28); transition:transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s cubic-bezier(.22,1,.36,1), border-color .3s ease; }
  .rb-service-card:hover{ transform:translateY(-4px); border-color:#D6C5A5; box-shadow:0 20px 42px rgba(6,32,20,0.38); }
  .rb-service-card h3 a{ color:#145C39; transition:color .3s ease; }
  .rb-service-card:hover h3 a{ color:#0F9948; }
  .rb-service-card:focus-within{ outline:2px solid #0F9948; outline-offset:3px; }
  @media (prefers-reduced-motion: reduce){ .rb-service-card{ transition:none; } .rb-service-card:hover{ transform:none; } }
</style>

<script>
(function () {
  var scroller = document.getElementById('rb-service-scroller');
  var progress = document.getElementById('rb-service-progress');
  if (!scroller) return;
  var suppressClickUntil = 0;

  function updateProgress() {
    if (!progress) return;
    var max = scroller.scrollWidth - scroller.clientWidth;
    var pct = max > 0 ? (scroller.scrollLeft / max) : 0;
    progress.style.width = (18 + pct * 82) + '%';
  }

  scroller.addEventListener('scroll', function () { window.requestAnimationFrame(updateProgress); }, { passive: true });
  window.addEventListener('resize', updateProgress);
  updateProgress();
  window.setTimeout(updateProgress, 300);

  var dragging = false, startX = 0, startScroll = 0, moved = false;
  scroller.addEventListener('pointerdown', function (event) {
    if (event.pointerType !== 'mouse' || event.button !== 0) return;
    dragging = true; moved = false;
    startX = event.clientX; startScroll = scroller.scrollLeft;
  });
  scroller.addEventListener('pointermove', function (event) {
    if (!dragging) return;
    var dx = event.clientX - startX;
    if (Math.abs(dx) > 6) {
      moved = true;
      scroller.classList.add('rb-dragging');
      scroller.scrollLeft = startScroll - dx;
    }
  });
  function endDrag() {
    if (!dragging) return;
    dragging = false;
    scroller.classList.remove('rb-dragging');
    if (moved) suppressClickUntil = Date.now() + 250;
  }
  scroller.addEventListener('pointerup', endDrag);
  scroller.addEventListener('pointercancel', endDrag);
  scroller.addEventListener('pointerleave', endDrag);
  scroller.addEventListener('click', function (event) {
    if (Date.now() < suppressClickUntil) {
      event.preventDefault();
      event.stopPropagation();
    }
  }, true);
})();
</script>

@include('front-end.banner.section', ['page' => 'home', 'anchor' => 'after_services'])

<!-- 4. Products Banner -->
<section class="w-full py-10 lg:py-14 bg-white">
  <div class="max-w-7xl mx-auto px-6 md:px-10">
    @php
      $bannerProducts = ($featuredProducts ?? collect())->values();
      $bannerLineup = $bannerProducts->take(3);
      $fallbackImg = asset('uploads/Gallery/thumbnail/52594339_529558790902576_820812574328094720_o_1554794203.jpg');
    @endphp

    <div class="relative overflow-hidden rounded-[20px] border border-[#EDE6D6] shadow-[0_18px_45px_rgba(20,92,57,0.08)] bg-[#FAF6EE]">
      <div class="grid grid-cols-1 lg:grid-cols-2 items-stretch">

        <!-- Visual: simple product lineup on a soft cream shelf -->
        <div class="relative overflow-hidden min-h-[210px] sm:min-h-[240px] lg:min-h-[318px]" style="background:linear-gradient(120deg,#F6F0E4 0%,#EFE7D6 55%,#E9DFC9 100%);">
          <div class="absolute inset-0 pointer-events-none" style="background:radial-gradient(circle at 50% 30%, rgba(255,255,255,0.75) 0%, rgba(255,255,255,0) 65%);"></div>

          @if($bannerLineup->isNotEmpty())
            <div class="relative h-full flex items-end justify-center gap-2 sm:gap-5 px-6 pt-8 pb-8 lg:pb-9">
              @foreach($bannerLineup as $lineupIndex => $lineupProduct)
                @php
                  $lineupImg = $lineupProduct->image ? asset('uploads/Product/thumbnail/'.$lineupProduct->image) : null;
                  $lineupFull = $lineupProduct->image ? asset('uploads/Product/'.$lineupProduct->image) : null;
                  $isCenter = ($lineupIndex === 1 && $bannerLineup->count() > 1);
                  $lineupHeight = $isCenter
                    ? 'h-36 sm:h-44 lg:h-52'
                    : 'h-28 sm:h-36 lg:h-44';
                @endphp
                @if($lineupImg)
                  <a href="{{ route('product', $lineupProduct->slug) }}" class="group relative flex flex-col items-center transition-transform duration-300 hover:-translate-y-1 {{ $isCenter ? 'z-10' : '' }}" aria-label="{{ $lineupProduct->title }}">
                    <img
                      src="{{ $lineupImg }}"
                      alt="{{ $lineupProduct->title }}"
                      loading="lazy"
                      class="w-auto {{ $lineupHeight }} object-contain drop-shadow-[0_14px_18px_rgba(41,45,41,0.18)]"
                      onerror="this.onerror=null;this.src='{{ $lineupFull }}';"
                    >
                    <span class="block mt-2.5 h-2 w-3/4 rounded-full bg-black/10 blur-[3px]" aria-hidden="true"></span>
                  </a>
                @endif
              @endforeach
              <div class="absolute inset-x-10 bottom-8 lg:bottom-9 h-px pointer-events-none" style="background:linear-gradient(90deg,transparent,rgba(180,160,115,0.5),transparent);" aria-hidden="true"></div>
            </div>
          @else
            <img src="{{ $fallbackImg }}" alt="RB Hair &amp; Beauty Lounge" loading="lazy" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none';">
          @endif
        </div>

        <!-- Copy -->
        <div class="relative flex items-center bg-[#FBF8F1] px-7 py-9 sm:px-10 lg:px-12 lg:py-10">
          <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-44 h-44 pointer-events-none hidden md:block" viewBox="0 0 160 160" fill="none" stroke="#145C39" stroke-width="1.4" opacity="0.12" aria-hidden="true">
            <path d="M22 142 C 52 104, 92 62, 140 20"/>
            <path d="M52 104 Q 30 92 28 66 Q 54 72 62 94 Q 60 104 52 104 Z"/>
            <path d="M74 80 Q 58 62 64 38 Q 86 52 86 72 Q 82 82 74 80 Z"/>
            <path d="M96 56 Q 86 34 98 14 Q 114 34 106 52 Q 102 58 96 56 Z"/>
            <path d="M58 112 Q 76 104 90 112 Q 82 130 64 128 Q 56 122 58 112 Z"/>
            <path d="M84 86 Q 102 76 116 84 Q 108 102 90 100 Q 82 95 84 86 Z"/>
          </svg>

          <div class="relative max-w-md">
            <span class="inline-flex items-center gap-3 text-[11px] uppercase tracking-[0.26em] font-semibold text-[#145C39] mb-4">
              <span class="h-px w-8 bg-[#C9A86A]"></span>
              Our Products
            </span>
            <h2 class="font-headline-lg text-[30px] sm:text-[36px] lg:text-[40px] leading-[1.18] text-[#145C39] font-semibold mb-3">
              Care Beyond the Salon
            </h2>
            <p class="text-[15px] leading-[1.75] text-[#655D53] mb-7">
              Discover our premium hair and beauty products for lasting beauty.
            </p>
            <a href="{{ route('productList') }}" class="inline-flex items-center justify-center gap-2.5 rounded-full bg-[#145C39] px-7 py-3.5 min-h-[48px] text-[12px] uppercase tracking-[0.14em] font-semibold transition-all duration-300 hover:-translate-y-px hover:bg-[#0F9948] shadow-[0_10px_24px_rgba(20,92,57,0.22)]" style="color:#ffffff !important;font-family:'Poppins',sans-serif;">
              Explore Products
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

@include('front-end.banner.section', ['page' => 'home', 'anchor' => 'after_products'])

@include('front-end.home.video-section')

@include('front-end.banner.section', ['page' => 'home', 'anchor' => 'before_gallery'])

<!-- 4b. Gallery Preview -->
<section class="w-full py-16 lg:py-20 bg-surface-container-lowest border-y border-surface-container-high/40">
  <div class="max-w-7xl mx-auto px-6 md:px-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10 lg:mb-12">
      <div>
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Inside Our Lounge</span>
        <h2 class="font-headline-lg text-[34px] lg:text-[40px] leading-[1.18] text-primary font-semibold">A Glimpse of Our Work</h2>
      </div>
      <a class="text-[13px] uppercase tracking-wider font-semibold text-primary border-b-2 border-primary pb-0.5 self-start sm:self-auto" href="{{ url('albums') }}">View Full Gallery</a>
    </div>

    @php
      $galleryItems = ($galleryImages ?? collect())->take(6)->values();
    @endphp

    <div class="rb-gallery-rail flex items-start gap-4 lg:gap-5 overflow-x-auto lg:overflow-visible px-2 -mx-2 pt-4 pb-6">
      @forelse($galleryItems as $idx => $g)
        @php $gImg = asset('uploads/Gallery/thumbnail/'.$g->image); $gFull = asset('uploads/Gallery/'.$g->image); $gTitle = $g->title ?? 'RB Hair & Beauty Lounge'; $cardOffset = ($idx % 2 === 1) ? 'mt-8 lg:mt-12' : 'mt-0'; @endphp
        <button
          type="button"
          class="rb-home-gallery-item group relative block shrink-0 flex-1 min-w-[176px] sm:min-w-[196px] lg:min-w-0 aspect-[4/5] overflow-hidden rounded-[18px] bg-surface-container text-left {{ $cardOffset }}"
          data-home-gallery-item
          data-full="{{ $gFull }}"
          data-title="{{ $gTitle }}"
          aria-label="View photo: {{ $gTitle }}"
        >
          <img src="{{ $gImg }}" alt="{{ $gTitle }}" loading="lazy" draggable="false" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.04]" onerror="this.onerror=null;this.src='{{ $gFull }}';">
        </button>
      @empty
        <div class="col-span-2 sm:col-span-3 lg:col-span-4 text-on-surface-variant py-6">Gallery images will appear here soon.</div>
      @endforelse
    </div>
  </div>

  <!-- Home gallery lightbox -->
  <style>
    #home-gallery-lightbox{ opacity:0; transition:opacity .3s ease; }
    #home-gallery-lightbox.lb-open{ opacity:1; }
    #home-gallery-lightbox-img{ transform:scale(.97); transition:transform .35s cubic-bezier(.22,1,.36,1); }
    #home-gallery-lightbox.lb-open #home-gallery-lightbox-img{ transform:scale(1); }
    .rb-home-gallery-item:focus-visible{ outline:2px solid #0F9948; outline-offset:3px; }
    .rb-gallery-rail{ scrollbar-width:none; -ms-overflow-style:none; -webkit-overflow-scrolling:touch; }
    .rb-gallery-rail::-webkit-scrollbar{ display:none; width:0; height:0; }
    @media (prefers-reduced-motion: reduce){ #home-gallery-lightbox, #home-gallery-lightbox-img{ transition:none; } }
  </style>
  <div id="home-gallery-lightbox" class="fixed inset-0 z-[100] hidden" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Gallery image viewer">
    <div class="absolute inset-0" id="home-gallery-lightbox-backdrop" style="background:rgba(20,26,22,0.94);"></div>
    <div class="relative z-10 w-full h-full flex flex-col items-center justify-center p-4 sm:p-6">
      <div class="absolute top-0 left-0 right-0 z-20 flex items-center justify-between gap-4 px-4 sm:px-6 py-4 pointer-events-none">
        <span id="home-gallery-lightbox-counter" class="text-white/85 text-[13px] font-medium tracking-wide pointer-events-auto" style="font-family:'Poppins',sans-serif;"></span>
      </div>
      <button type="button" id="home-gallery-lightbox-prev" class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/10 hover:bg-white/25 text-white border border-white/20 flex items-center justify-center backdrop-blur-sm transition-colors" aria-label="Previous image">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
      </button>
      <figure class="max-w-6xl w-full flex flex-col items-center px-2 sm:px-12">
        <div class="relative inline-block max-w-full">
          <button type="button" id="home-gallery-lightbox-close" class="absolute top-2 right-2 sm:top-3 sm:right-3 z-30 inline-flex items-center justify-center w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white hover:bg-[#F7F4EC] shadow-lg transition-colors" style="color:#292D29 !important;" aria-label="Close gallery">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
          </button>
          <img id="home-gallery-lightbox-img" src="" alt="" class="max-h-[76vh] w-auto max-w-full object-contain rounded-lg shadow-2xl bg-black/20">
        </div>
        <figcaption class="mt-4 text-center">
          <p id="home-gallery-lightbox-title" class="text-white text-[15px] font-medium" style="font-family:'Poppins',sans-serif;"></p>
        </figcaption>
      </figure>
      <button type="button" id="home-gallery-lightbox-next" class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/10 hover:bg-white/25 text-white border border-white/20 flex items-center justify-center backdrop-blur-sm transition-colors" aria-label="Next image">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
      </button>
    </div>
  </div>

  <script>
  (function () {
    var lb = document.getElementById('home-gallery-lightbox');
    var lbImg = document.getElementById('home-gallery-lightbox-img');
    var counter = document.getElementById('home-gallery-lightbox-counter');
    var titleEl = document.getElementById('home-gallery-lightbox-title');
    var closeBtn = document.getElementById('home-gallery-lightbox-close');
    var prevBtn = document.getElementById('home-gallery-lightbox-prev');
    var nextBtn = document.getElementById('home-gallery-lightbox-next');
    var backdrop = document.getElementById('home-gallery-lightbox-backdrop');
    var items = Array.prototype.slice.call(document.querySelectorAll('[data-home-gallery-item]'));
    if (!lb || !lbImg || !items.length) return;
    var index = 0;

    function openAt(i) {
      index = (i + items.length) % items.length;
      var it = items[index];
      lbImg.src = it.getAttribute('data-full') || '';
      lbImg.alt = it.getAttribute('data-title') || '';
      if (titleEl) titleEl.textContent = it.getAttribute('data-title') || '';
      if (counter) counter.textContent = (index + 1) + ' / ' + items.length;
      lb.classList.remove('hidden');
      lb.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      requestAnimationFrame(function () { lb.classList.add('lb-open'); });
      if (closeBtn) closeBtn.focus({ preventScroll: true });
    }

    function close() {
      lb.classList.remove('lb-open');
      lb.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      setTimeout(function () {
        if (!lb.classList.contains('lb-open')) {
          lb.classList.add('hidden');
          lbImg.src = '';
        }
      }, 300);
    }

    function move(step) { openAt(index + step); }

    items.forEach(function (it, i) {
      it.addEventListener('click', function () { openAt(i); });
    });
    if (closeBtn) closeBtn.addEventListener('click', close);
    if (backdrop) backdrop.addEventListener('click', close);
    if (prevBtn) prevBtn.addEventListener('click', function () { move(-1); });
    if (nextBtn) nextBtn.addEventListener('click', function () { move(1); });
    document.addEventListener('keydown', function (e) {
      if (lb.classList.contains('hidden')) return;
      if (e.key === 'Escape') close();
      if (e.key === 'ArrowLeft') move(-1);
      if (e.key === 'ArrowRight') move(1);
    });
  })();
  </script>
</section>

<!-- 5. Client Voices -->
<section class="w-full py-20 bg-surface-container-low">
  <div class="max-w-7xl mx-auto px-6 md:px-10">
    <div class="mb-12">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Client Voices</span>
      <h2 class="font-headline-lg text-[36px] lg:text-[42px] leading-[1.18] text-primary font-semibold">Loved by Our Mortdale Community</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      @forelse(($testimonials ?? collect())->take(3) as $testimonial)
        <div class="bg-surface-container-lowest p-8 rounded-xl border border-surface-container-highest shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex gap-1 text-[#ca8a04] mb-4">
              @for($s=0;$s<5;$s++)<span class="material-symbols-outlined text-[18px]" style="font-variation-settings:'FILL' 1;">star</span>@endfor
            </div>
            <p class="text-[16px] leading-[1.65] text-on-surface mb-6">“{!! strip_tags($testimonial->content) !!}”</p>
          </div>
          <div>
            <h4 class="font-headline-sm text-[19px] text-on-surface font-semibold">{{ $testimonial->name }}</h4>
            <span class="text-[12px] uppercase tracking-wider text-primary font-medium">{{ $testimonial->profession ?: 'RB Hair & Beauty Client' }}</span>
          </div>
        </div>
      @empty
        <div class="md:col-span-3 text-on-surface-variant">Client testimonials will appear here once added.</div>
      @endforelse
    </div>
  </div>
</section>

@include('front-end.banner.section', ['page' => 'home', 'anchor' => 'after_testimonials'])
@include('front-end.banner.section', ['page' => 'home', 'anchor' => 'before_cta'])

<!-- 6. Visit & Book Banner -->
<section class="w-full py-20 bg-surface">
  <div class="max-w-7xl mx-auto px-6 md:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
    <div class="lg:col-span-5">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Visit Us</span>
      <h2 class="font-headline-lg text-[36px] text-primary font-semibold mb-5">Mortdale Sanctuary</h2>
      <div class="space-y-4 text-[16px] text-on-surface-variant mb-8">
        <p><strong class="text-on-surface">Address:</strong> {!! nl2br(e($site_data->address ?? 'Shop 3/46 Morts Road, Mortdale NSW 2223')) !!}</p>
        <p><strong class="text-on-surface">Hours:</strong> {{ $site_data->open_hours ?? 'Monday – Sunday, 9:30 AM – 6:30 PM' }}</p>
        @if(!empty($site_data->tel_no))
          <p><strong class="text-on-surface">Phone:</strong> <a class="text-primary font-semibold hover:underline" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}">{{ $site_data->tel_no }}</a></p>
        @endif
        @if(!empty($site_data->email))
          <p><strong class="text-on-surface">Email:</strong> <a class="text-primary font-semibold hover:underline" href="mailto:{{ $site_data->email }}">{{ $site_data->email }}</a></p>
        @endif
      </div>
      <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-8 py-3.5 text-[13px] uppercase tracking-wider font-semibold rounded shadow-md transition-colors" href="{{ route('appointment') }}">Book Appointment</a>
    </div>
    <div class="lg:col-span-7">
      <div class="relative w-full h-[300px] sm:h-[360px] lg:h-[400px] rounded-xl border border-surface-container-highest shadow-sm overflow-hidden bg-surface-container">
        <img alt="Map showing RB Hair &amp; Beauty Lounge near Mortdale station" class="absolute inset-0 w-full h-full object-cover" src="{{ asset('uploads/Site/mortdale-map.jpg') }}" loading="lazy">
        <div class="absolute inset-0 pointer-events-none" style="background:linear-gradient(180deg, rgba(20,40,29,0.0) 45%, rgba(20,40,29,0.22) 100%);"></div>
        <div class="absolute pointer-events-none" style="left:69%; top:48%; transform:translate(-50%,-100%);">
          <span class="flex flex-col items-center">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-[#0F9948] text-white ring-4 ring-white/80 shadow-[0_10px_24px_rgba(20,40,29,0.35)]">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            </span>
            <span class="mt-2 whitespace-nowrap rounded-full bg-white/95 px-3 py-1.5 text-[10px] uppercase tracking-[0.12em] font-semibold text-[#145C39] shadow-sm">RB Hair &amp; Beauty Lounge</span>
          </span>
        </div>
        <a href="https://www.google.com/maps/dir/?api=1&amp;destination=Shop+3%2F46+Morts+Road%2C+Mortdale+NSW+2223" target="_blank" rel="noopener" class="absolute bottom-4 right-4 inline-flex items-center gap-2 rounded-md bg-white/95 px-4 py-2.5 text-[11px] uppercase tracking-[0.12em] font-semibold text-[#145C39] shadow-md hover:bg-[#145C39] hover:text-white transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="3 11 22 2 13 21 11 13 3 11"></polygon></svg>
          Get Directions
        </a>
        <span class="absolute bottom-1.5 left-3 text-[9px] text-[#292D29]/70">© OpenStreetMap contributors</span>
      </div>
    </div>
  </div>
</section>

@include('front-end.banner.section', ['page' => 'home', 'anchor' => 'page_bottom'])

<script>
(function(){
  var slider = document.getElementById('home-hero-slider');
  if (!slider) return;
  var slides = Array.prototype.slice.call(slider.querySelectorAll('[data-hero-slide]'));
  var dots = Array.prototype.slice.call(slider.querySelectorAll('[data-hero-dot]'));
  var prev = slider.querySelector('.hero-prev');
  var next = slider.querySelector('.hero-next');
  if (slides.length < 2) return;
  var index = 0, timer = null;
  function show(i){
    index = (i + slides.length) % slides.length;
    slides.forEach(function(slide, sIdx){
      var active = sIdx === index;
      slide.classList.toggle('hidden', !active);
      // Pause non-active videos, play active (keeps autoplay smooth)
      var vids = slide.querySelectorAll('video');
      vids.forEach(function(v){
        if (active) { var p = v.play(); if (p && p.catch) p.catch(function(){}); }
        else { try { v.pause(); v.currentTime = 0; } catch(e){} }
      });
    });
    dots.forEach(function(dot, dIdx){
      var active = dIdx === index;
      dot.classList.toggle('bg-white', active);
      dot.classList.toggle('w-7', active);
      dot.classList.toggle('bg-white/40', !active);
      dot.classList.toggle('w-2.5', !active);
    });
  }
  function start(){ stop(); timer = setInterval(function(){ show(index + 1); }, 5000); }
  function stop(){ if (timer) { clearInterval(timer); timer = null; } }
  if (prev) prev.addEventListener('click', function(){ show(index - 1); start(); });
  if (next) next.addEventListener('click', function(){ show(index + 1); start(); });
  dots.forEach(function(dot){
    dot.addEventListener('click', function(){
      var i = parseInt(dot.getAttribute('data-hero-dot'), 10);
      if (!isNaN(i)) { show(i); start(); }
    });
  });
  slider.addEventListener('mouseenter', stop);
  slider.addEventListener('mouseleave', start);
  start();
})();
</script>
@endsection
