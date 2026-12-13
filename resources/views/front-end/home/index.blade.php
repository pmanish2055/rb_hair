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
  $spotlights = isset($categories) ? $categories->take(2)->values() : collect();
  $phone = $site_data->tel_no ?? '(02) 8065 4661';
  $phoneHref = 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
  $hours = $site_data->open_hours ?? 'Monday – Sunday, 9:30 AM – 6:30 PM';
  $address = $site_data->address ?? "Shop 3/46 Morts Road, Mortdale NSW 2223";
@endphp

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
        <div class="relative min-h-[76vh] md:min-h-[84vh] lg:min-h-[88vh] flex items-end justify-center">
          <!-- Background media -->
          <div class="absolute inset-0 bg-[#292D29] hero-media-anim">
            @if($isVideo)
              @php
                $heroVideoExt = strtolower(pathinfo((string)($hero->video ?? ''), PATHINFO_EXTENSION));
                $heroVideoMime = $heroVideoExt === 'webm' ? 'video/webm' : ($heroVideoExt === 'ogg' || $heroVideoExt === 'ogv' ? 'video/ogg' : 'video/mp4');
              @endphp
              <video class="hero-media-video w-full h-full object-cover absolute inset-0" style="opacity:1;" autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="{{ $heroPoster }}" aria-label="{{ $heroTitle !== '' ? $heroTitle : 'RB Hair & Beauty Lounge hero video' }}">
                <source src="{{ $heroVideo }}" type="{{ $heroVideoMime }}">
              </video>
            @else
              <img alt="{{ $heroTitle !== '' ? $heroTitle : 'RB Hair & Beauty Lounge' }}" class="w-full h-full object-cover absolute inset-0" style="opacity:1;" src="{{ $heroImg }}" onerror="this.style.display='none';this.parentElement.style.backgroundImage='url({{ asset('uploads/Banner/slide-1_1554633321.jpg') }})';this.parentElement.style.backgroundSize='cover';this.parentElement.style.backgroundPosition='center';">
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
      <div class="aspect-[4/5] overflow-hidden rounded-xl bg-surface-container shadow-md">
        @php
          $welcomeThumb = $welcome && $welcome->image ? 'uploads/Page/thumbnail/'.$welcome->image : null;
          if (!$welcomeThumb || !file_exists(public_path($welcomeThumb))) {
              $welcomeThumb = 'uploads/Gallery/thumbnail/52594339_529558790902576_820812574328094720_o_1554794203.jpg';
          }
        @endphp
        <img alt="Luminous glossy hair portrait" class="w-full h-full object-cover" src="{{ asset($welcomeThumb) }}">
      </div>
    </div>
  </div>
</section>

<!-- 3. Alternating Editorial Service Spotlights -->
<section class="w-full py-20 lg:py-24 bg-surface-container-low">
  <div class="max-w-7xl mx-auto px-6 md:px-10 space-y-20">
    @forelse($spotlights as $idx => $cat)
      @php
        $catImg = $cat->image ? asset('uploads/ServiceCategory/thumbnail/'.$cat->image) : ($idx % 2 == 0 ? asset('uploads/Gallery/thumbnail/53529092_536089696916152_5616830746489520128_o_1554794172.jpg') : asset('uploads/Gallery/thumbnail/56247767_549858485539273_1388117049061933056_o_1554794154.jpg'));
        $catDesc = \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($cat->content ?? $cat->short_description ?? 'Discover our expert service tailored for you.'), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 180);
        $isEven = $idx % 2 == 0;
      @endphp
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 {{ $isEven ? '' : 'order-2 lg:order-1 lg:pr-8' }}">
          @if($isEven)
            <div class="aspect-[4/3] overflow-hidden rounded-xl bg-surface-container shadow-sm">
              <img alt="{{ $cat->title }}" class="w-full h-full object-cover" src="{{ $catImg }}">
            </div>
          @else
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">{{ str_pad($idx+1, 2, '0', STR_PAD_LEFT) }} / Featured Service</span>
            <h2 class="font-headline-lg text-[34px] lg:text-[40px] leading-[1.2] text-primary font-semibold mb-4">{{ $cat->title }}</h2>
            <p class="text-[17px] leading-[1.7] text-on-surface-variant mb-7">{{ $catDesc }}</p>
            <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-6 py-3 text-[13px] uppercase tracking-wider font-semibold rounded transition-colors" href="{{ route('category', $cat->slug) }}">View Service</a>
          @endif
        </div>
        <div class="lg:col-span-6 {{ $isEven ? 'lg:pl-8' : 'order-1 lg:order-2' }}">
          @if($isEven)
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">{{ str_pad($idx+1, 2, '0', STR_PAD_LEFT) }} / Featured Service</span>
            <h2 class="font-headline-lg text-[34px] lg:text-[40px] leading-[1.2] text-primary font-semibold mb-4">{{ $cat->title }}</h2>
            <p class="text-[17px] leading-[1.7] text-on-surface-variant mb-7">{{ $catDesc }}</p>
            <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-6 py-3 text-[13px] uppercase tracking-wider font-semibold rounded transition-colors" href="{{ route('category', $cat->slug) }}">View Service</a>
          @else
            <div class="aspect-[4/3] overflow-hidden rounded-xl bg-surface-container shadow-sm">
              <img alt="{{ $cat->title }}" class="w-full h-full object-cover" src="{{ $catImg }}">
            </div>
          @endif
        </div>
      </div>
    @empty
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6">
          <div class="aspect-[4/3] overflow-hidden rounded-xl bg-surface-container shadow-sm">
            <img alt="Hair Colour" class="w-full h-full object-cover" src="{{ asset('uploads/Gallery/thumbnail/53529092_536089696916152_5616830746489520128_o_1554794172.jpg') }}">
          </div>
        </div>
        <div class="lg:col-span-6 lg:pl-8">
          <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">01 / Hair Colour</span>
          <h2 class="font-headline-lg text-[34px] lg:text-[40px] leading-[1.2] text-primary font-semibold mb-4">Natural Colour &amp; Foils</h2>
          <p class="text-[17px] leading-[1.7] text-on-surface-variant mb-7">Soft balayage, rich all-over colour, and fine foils with gentle care so your hair stays healthy and grows out smoothly.</p>
          <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-6 py-3 text-[13px] uppercase tracking-wider font-semibold rounded transition-colors" href="{{ route('services') }}">View All Services</a>
        </div>
      </div>
    @endforelse
  </div>
</section>

@include('front-end.banner.section', ['placement' => 'home_after_services'])

<!-- 4. Products Banner -->
<section class="w-full py-16 lg:py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6 md:px-10">
    @php
      $bannerProducts = ($featuredProducts ?? collect())->values();
      $bannerMain = $bannerProducts->get(0);
      $bannerSecond = $bannerProducts->get(1);
      $bannerThird = $bannerProducts->get(2);
      $bannerMainImg = $bannerMain && $bannerMain->image ? asset('uploads/Product/thumbnail/'.$bannerMain->image) : null;
      $bannerMainFull = $bannerMain && $bannerMain->image ? asset('uploads/Product/'.$bannerMain->image) : null;
      $bannerSecondImg = $bannerSecond && $bannerSecond->image ? asset('uploads/Product/thumbnail/'.$bannerSecond->image) : null;
      $bannerThirdImg = $bannerThird && $bannerThird->image ? asset('uploads/Product/thumbnail/'.$bannerThird->image) : null;
      $fallbackImg = asset('uploads/Gallery/thumbnail/IMG_5036_1691726369.jpeg');
      $mainPrice = $bannerMain ? (float) $bannerMain->price : 0;
      $mainSale = $bannerMain ? (float) $bannerMain->sale_price : 0;
      $mainHasSale = $mainSale > 0 && ($mainPrice <= 0 || $mainSale < $mainPrice);
      $mainCurrent = $mainHasSale ? $mainSale : $mainPrice;
      $mainDiscount = ($mainHasSale && $mainPrice > 0) ? (int) round((1 - ($mainSale / $mainPrice)) * 100) : 0;
      $mainPopular = $bannerMain && (($bannerMain->popular_product ?? 'no') === 'yes');
    @endphp

    <div class="rb-products-banner reveal-scale relative overflow-hidden rounded-[28px] shadow-[0_30px_80px_rgba(20,92,57,0.22)]" style="background:linear-gradient(120deg,#0E3B26 0%,#145C39 48%,#1E7A50 100%);border:1px solid rgba(214,197,165,0.35);">
      <div class="absolute -top-28 -right-20 w-[420px] h-[420px] rounded-full pointer-events-none" style="border:1.5px solid rgba(214,197,165,0.28);"></div>
      <div class="absolute -top-10 -right-4 w-[300px] h-[300px] rounded-full pointer-events-none" style="background:radial-gradient(circle, rgba(214,197,165,0.20) 0%, rgba(214,197,165,0) 70%);"></div>
      <div class="absolute -bottom-36 -left-24 w-[380px] h-[380px] rounded-full pointer-events-none" style="background:radial-gradient(circle, rgba(255,255,255,0.10) 0%, rgba(255,255,255,0) 70%);"></div>
      <span aria-hidden="true" class="absolute -bottom-8 right-4 font-headline-lg font-semibold text-white/[0.05] select-none pointer-events-none leading-none" style="font-size:clamp(110px,18vw,220px);">RB</span>

      <div class="relative grid grid-cols-1 lg:grid-cols-12 items-center">
        <div class="lg:col-span-5 px-8 pt-12 pb-10 sm:px-12 lg:px-14 lg:py-16 relative z-10">
          <span class="inline-flex items-center gap-2.5 rounded-full bg-white/10 border border-white/20 backdrop-blur-sm px-4 py-2 text-[10px] sm:text-[11px] uppercase tracking-[0.22em] font-semibold text-[#F3E9D2] mb-7">
            <span class="material-symbols-outlined text-[16px] text-[#EDE80B]" style="font-variation-settings:'FILL' 1;" aria-hidden="true">auto_awesome</span>
            Salon Favourites · In-Store Edit
          </span>

          <h2 class="font-headline-lg text-[38px] sm:text-[48px] lg:text-[56px] leading-[1.08] text-white font-semibold mb-5">
            Take the <em class="text-[#E8D9B8]">salon</em><br>
            home with you
          </h2>

          <p class="text-[15.5px] sm:text-[17px] leading-[1.8] text-[#E4F0E9] max-w-md mb-9">
            The same professional products we use in our chairs — hand-picked care to keep your colour, shine and style looking fresh between visits.
          </p>

          <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3.5 mb-10">
            <a href="{{ route('productList') }}" class="inline-flex items-center justify-center gap-2.5 rounded-full bg-[#FBF8F1] px-8 py-4 min-h-[52px] text-[12px] uppercase tracking-[0.16em] font-semibold shadow-[0_14px_30px_rgba(0,0,0,0.18)] transition-all duration-300 hover:-translate-y-px hover:bg-white" style="color:#145C39 !important;font-family:'Poppins',sans-serif;">
              Shop All Products
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
            <a href="{{ route('appointment') }}" class="inline-flex items-center justify-center gap-2.5 rounded-full border border-white/45 bg-white/5 px-8 py-4 min-h-[52px] text-[12px] uppercase tracking-[0.16em] font-semibold transition-all duration-300 hover:bg-white/15 hover:-translate-y-px" style="color:#ffffff !important;font-family:'Poppins',sans-serif;">
              Book Appointment
            </a>
          </div>

          <div class="grid grid-cols-3 gap-4 pt-8" style="border-top:1px solid rgba(255,255,255,0.16);">
            <div>
              <span class="material-symbols-outlined text-[#E8D9B8] text-[22px] mb-1.5 block" aria-hidden="true">workspace_premium</span>
              <p class="text-[11px] sm:text-[12px] uppercase tracking-[0.12em] font-semibold text-white leading-relaxed">Professional<br>Brands</p>
            </div>
            <div>
              <span class="material-symbols-outlined text-[#E8D9B8] text-[22px] mb-1.5 block" aria-hidden="true">chat_bubble</span>
              <p class="text-[11px] sm:text-[12px] uppercase tracking-[0.12em] font-semibold text-white leading-relaxed">Expert Advice<br>In Salon</p>
            </div>
            <div>
              <span class="material-symbols-outlined text-[#E8D9B8] text-[22px] mb-1.5 block" aria-hidden="true">spa</span>
              <p class="text-[11px] sm:text-[12px] uppercase tracking-[0.12em] font-semibold text-white leading-relaxed">For Healthy,<br>Shiny Hair</p>
            </div>
          </div>
        </div>

        <div class="lg:col-span-7 relative px-6 pb-12 pt-2 sm:px-10 lg:px-12 lg:py-14 lg:pl-4">
          <div class="relative mx-auto max-w-[560px] min-h-[380px] sm:min-h-[440px] flex items-center justify-center">
            @if($bannerSecondImg)
              <div class="hidden sm:block absolute right-0 top-2 w-44 lg:w-52 rotate-[7deg] rounded-2xl bg-[#FBF8F1] p-3 shadow-[0_24px_45px_rgba(0,0,0,0.28)]">
                <div class="aspect-square rounded-xl bg-white overflow-hidden flex items-center justify-center p-3">
                  <img src="{{ $bannerSecondImg }}" alt="{{ $bannerSecond->title }}" loading="lazy" class="max-w-full max-h-full object-contain" onerror="this.onerror=null;this.closest('div').parentElement.style.display='none';">
                </div>
                <p class="text-[10px] uppercase tracking-[0.1em] font-semibold text-[#655D53] text-center mt-2.5 px-1 truncate">{{ $bannerSecond->title }}</p>
              </div>
            @endif

            <div class="relative z-10 w-full max-w-[340px] sm:max-w-[360px] -rotate-2 rounded-[24px] bg-[#FBF8F1] p-4 sm:p-5 shadow-[0_35px_70px_rgba(0,0,0,0.35)]">
              <div class="flex items-center justify-between gap-2 mb-3 px-0.5">
                <span class="text-[10px] uppercase tracking-[0.16em] font-bold text-[#145C39]">Featured</span>
                <span class="flex flex-wrap justify-end gap-1.5">
                  @if($mainDiscount > 0)
                    <span class="bg-[#EDE80B] text-[#292D29] text-[9px] sm:text-[10px] font-bold uppercase tracking-[0.08em] px-2 py-1 leading-none rounded-sm">{{ $mainDiscount }}% Off</span>
                  @endif
                  @if($mainPopular)
                    <span class="bg-[#292D29] text-white text-[9px] sm:text-[10px] font-bold uppercase tracking-[0.08em] px-2 py-1 leading-none rounded-sm">Bestseller</span>
                  @endif
                </span>
              </div>

              <a href="{{ $bannerMain ? route('product', $bannerMain->slug) : route('productList') }}" class="block aspect-square rounded-2xl bg-white overflow-hidden flex items-center justify-center p-5 border border-[#EAE2D2]">
                <img
                  src="{{ $bannerMainImg ?: $fallbackImg }}"
                  alt="{{ $bannerMain ? $bannerMain->title : 'RB Hair & Beauty Lounge products' }}"
                  loading="lazy"
                  class="max-w-full max-h-full w-auto h-auto object-contain"
                  onerror="this.onerror=null;this.src='{{ $bannerMainFull ?: $fallbackImg }}';"
                >
              </a>

              <div class="pt-4 px-1 pb-1 text-center">
                @if($bannerMain)
                  <h3 class="text-[12px] sm:text-[13px] font-semibold uppercase tracking-[0.06em] text-[#292D29] leading-relaxed mb-2">
                    <a href="{{ route('product', $bannerMain->slug) }}" class="hover:text-[#145C39] transition-colors">{{ $bannerMain->title }}</a>
                  </h3>
                @endif
                <div class="flex items-center justify-center gap-2 flex-wrap">
                  @if($mainCurrent > 0)
                    <span class="text-[16px] font-semibold text-[#145C39]">${{ number_format($mainCurrent, 2) }}</span>
                    @if($mainHasSale && $mainPrice > $mainSale)
                      <span class="text-[13px] text-on-surface-variant line-through">${{ number_format($mainPrice, 2) }}</span>
                    @endif
                  @else
                    <span class="text-[11px] uppercase tracking-[0.12em] font-semibold text-on-surface-variant">Enquire in salon</span>
                  @endif
                </div>
              </div>
            </div>

            @if($bannerThirdImg)
              <a href="{{ route('product', $bannerThird->slug) }}" class="absolute left-0 bottom-0 sm:left-2 flex items-center gap-3 rounded-2xl bg-white/95 backdrop-blur p-2.5 pr-4 shadow-[0_18px_40px_rgba(0,0,0,0.28)] max-w-[240px] transition-transform duration-300 hover:-translate-y-1">
                <span class="w-12 h-12 shrink-0 rounded-xl bg-[#F7F4EC] overflow-hidden flex items-center justify-center p-1.5">
                  <img src="{{ $bannerThirdImg }}" alt="{{ $bannerThird->title }}" loading="lazy" class="max-w-full max-h-full object-contain" onerror="this.parentElement.style.display='none';">
                </span>
                <span class="min-w-0">
                  <span class="block text-[10px] uppercase tracking-[0.1em] font-semibold text-[#0F9948]">Also Loved</span>
                  <span class="block text-[12px] font-semibold text-[#292D29] truncate">{{ $bannerThird->title }}</span>
                </span>
              </a>
            @endif

            <div class="absolute -top-2 right-2 sm:top-0 sm:right-6 w-24 h-24 sm:w-28 sm:h-28 pointer-events-none z-20">
              <svg viewBox="0 0 100 100" class="rb-spin-slow w-full h-full drop-shadow-[0_10px_20px_rgba(0,0,0,0.25)]" aria-hidden="true">
                <defs><path id="rb-seal-circle" d="M 50,50 m -36,0 a 36,36 0 1,1 72,0 a 36,36 0 1,1 -72,0"/></defs>
                <circle cx="50" cy="50" r="49" fill="#E8D9B8"/>
                <circle cx="50" cy="50" r="27" fill="#145C39"/>
                <text fill="#145C39" style="font-family:'Poppins',sans-serif;font-size:10.5px;font-weight:700;letter-spacing:2.5px;"><textPath href="#rb-seal-circle">SALON APPROVED · RB HAIR ·</textPath></text>
              </svg>
              <span class="absolute inset-0 flex items-center justify-center text-[#E8D9B8] pointer-events-none" style="transform:translateY(1px);">
                <span class="material-symbols-outlined text-[26px]" style="font-variation-settings:'FILL' 1;" aria-hidden="true">spa</span>
              </span>
            </div>
          </div>
        </div>
      </div>

      @if($bannerProducts->isNotEmpty())
        <div class="relative z-10 overflow-hidden py-4" style="border-top:1px solid rgba(255,255,255,0.14);background:rgba(9,28,18,0.22);">
          <div class="rb-marquee-track flex whitespace-nowrap w-max">
            @for($repeat = 0; $repeat < 2; $repeat++)
              <span class="flex items-center">
                @foreach($bannerProducts as $marqueeProduct)
                  <span class="text-[11px] sm:text-[12px] uppercase tracking-[0.18em] font-semibold text-white/75 px-5">{{ $marqueeProduct->title }}</span>
                  <span class="text-[#D6C5A5] text-[10px]" aria-hidden="true">◆</span>
                @endforeach
              </span>
            @endfor
          </div>
        </div>
      @endif
    </div>
  </div>
</section>

<style>
  .rb-products-banner .rb-spin-slow{ animation: rbSealSpin 18s linear infinite; }
  @keyframes rbSealSpin{ to{ transform: rotate(360deg); } }
  .rb-products-banner .rb-marquee-track{ animation: rbMarquee 30s linear infinite; }
  .rb-products-banner:hover .rb-marquee-track{ animation-play-state: paused; }
  @keyframes rbMarquee{ from{ transform: translateX(0); } to{ transform: translateX(-50%); } }
  @media (prefers-reduced-motion: reduce){
    .rb-products-banner .rb-spin-slow, .rb-products-banner .rb-marquee-track{ animation: none !important; }
  }
</style>

@include('front-end.home.video-section')

<!-- 4b. Gallery Preview -->
<section class="w-full py-14 lg:py-16 bg-surface-container-lowest border-y border-surface-container-high/40">
  <div class="max-w-7xl mx-auto px-6 md:px-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
      <div>
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Inside Our Lounge</span>
        <h2 class="font-headline-lg text-[34px] lg:text-[40px] leading-[1.18] text-primary font-semibold">A Glimpse of Our Work</h2>
      </div>
      <a class="text-[13px] uppercase tracking-wider font-semibold text-primary border-b-2 border-primary pb-0.5 self-start sm:self-auto" href="{{ url('albums') }}">View Full Gallery</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4">
      @forelse(($galleryImages ?? collect())->take(4) as $g)
        @php $gImg = asset('uploads/Gallery/thumbnail/'.$g->image); $gFull = asset('uploads/Gallery/'.$g->image); @endphp
        <a href="{{ url('albums') }}" class="group relative overflow-hidden rounded-lg bg-surface-container border border-surface-container-highest shadow-sm block">
          <div class="aspect-[4/4.8] sm:aspect-[4/5] max-h-[320px] overflow-hidden">
            <img src="{{ $gImg }}" alt="{{ $g->title ?? 'RB Hair & Beauty Lounge' }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.04]" onerror="this.onerror=null;this.src='{{ $gFull }}';">
          </div>
          <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-60 group-hover:opacity-100 transition-opacity"></div>
          <div class="absolute left-3 bottom-3 right-3">
            <span class="inline-flex items-center gap-1.5 text-white text-[11px] uppercase tracking-[0.1em] font-semibold opacity-0 group-hover:opacity-100 transition-opacity">View <span class="material-symbols-outlined text-[15px]">arrow_forward</span></span>
          </div>
        </a>
      @empty
        <div class="col-span-2 sm:col-span-3 lg:col-span-4 text-on-surface-variant">Gallery images will appear here soon.</div>
      @endforelse
    </div>
  </div>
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

@include('front-end.banner.section', ['placement' => 'home_before_cta'])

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
