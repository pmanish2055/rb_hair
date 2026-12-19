@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Services'])
@section('page-specific-css')
<style>
  .services-page {
    --services-green: #164b36;
    --services-gold: #b99a66;
    --services-ink: #242b25;
    --services-muted: #6c726b;
    color: var(--services-ink);
  }

  .services-page *,
  .services-page *::before,
  .services-page *::after {
    box-sizing: border-box;
  }

  .services-category-block {
    padding: clamp(64px, 8vw, 104px) 0;
    background: #fff;
  }

  .services-category-block--soft {
    background: #f6f4ee;
  }

  .services-category-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    align-items: stretch;
    gap: clamp(20px, 2.5vw, 32px);
    width: min(calc(100% - 44px), 1220px);
    margin-inline: auto;
  }

  .services-category-intro {
    align-self: center;
  }

  .services-category-intro .rb-eyebrow {
    margin: 0 0 14px;
    color: var(--services-green);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .22em;
    line-height: 1.5;
    text-transform: uppercase;
  }

  .services-category-intro h2 {
    margin: 0 0 20px;
    color: var(--services-ink) !important;
    font-family: 'Playfair Display', Georgia, serif !important;
    font-size: clamp(32px, 3vw, 42px) !important;
    font-weight: 500 !important;
    letter-spacing: -.025em;
    line-height: 1.14 !important;
  }

  .services-category-intro h2 span,
  .services-category-intro h2 em {
    display: block;
  }

  .services-category-intro h2 em {
    color: #087a3c;
    font-style: normal;
  }

  .services-category-intro > p:last-child {
    max-width: 380px;
    margin: 0;
    color: var(--services-muted) !important;
    font-size: 15px;
    line-height: 1.75;
    text-align: left !important;
  }

  .service-list-card {
    display: flex;
    flex-direction: column;
    min-width: 0;
    overflow: hidden;
    border: 1px solid #e8e5dd;
    background: #fff;
    box-shadow: 0 8px 24px rgba(16, 45, 30, .06);
  }

  .services-page .rb-service-card {
    position: relative;
    display: block;
    min-width: 0;
    aspect-ratio: 1.25;
    overflow: hidden;
    isolation: isolate;
    background: #d9dfd6;
    color: #fff;
    text-decoration: none;
  }

  .services-page .rb-service-card::before,
  .services-page .rb-service-card::after,
  .services-page .rb-service-card > img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
  }

  .services-page .rb-service-card::before {
    z-index: 2;
    inset: 14px;
    width: auto;
    height: auto;
    border: 1px solid transparent;
    content: "";
    pointer-events: none;
    transform: scale(.97);
    transition: opacity .3s ease, transform .4s ease, border-color .3s ease;
  }

  .services-page .rb-service-card::after {
    z-index: -1;
    background: rgba(31, 26, 22, .36);
    content: "";
    transition: background .25s ease;
  }

  .services-page .rb-service-card > img {
    z-index: -2;
    object-fit: cover;
    transition: transform .7s cubic-bezier(.2, .7, .2, 1);
  }

  .services-page .rb-service-card:hover > img,
  .services-page .rb-service-card:focus-visible > img {
    transform: scale(1.08);
  }

  .services-page .rb-service-card:hover::after,
  .services-page .rb-service-card:focus-visible::after {
    background: rgba(31, 26, 22, .48);
  }

  .services-page .rb-service-card:hover::before,
  .services-page .rb-service-card:focus-visible::before {
    border-color: #e6d49e;
    transform: scale(1);
  }

  .services-page .rb-service-card-content {
    position: absolute;
    z-index: 1;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 22px;
    text-align: center;
    transition: transform .35s ease;
  }

  .services-page .rb-service-card-content > span {
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .services-page .rb-service-card:hover .rb-service-card-content,
  .services-page .rb-service-card:focus-visible .rb-service-card-content {
    transform: translateY(-3px);
  }

  .services-page .rb-service-number {
    margin-bottom: 12px;
    color: #e6d49e;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: .18em;
    text-transform: uppercase;
  }

  .services-page .rb-service-title {
    color: #fff !important;
    font-family: 'Playfair Display', Georgia, serif !important;
    font-size: clamp(18px, 1.8vw, 23px);
    font-weight: 500;
    letter-spacing: .025em;
    line-height: 1.12;
    text-transform: uppercase;
    transition: color .25s ease, letter-spacing .35s ease;
  }

  .services-page .rb-service-card:hover .rb-service-title,
  .services-page .rb-service-card:focus-visible .rb-service-title {
    color: #e6d49e !important;
    letter-spacing: .07em;
  }

  .services-page .rb-service-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 14px;
    color: rgba(255, 255, 255, .9) !important;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: .12em;
    text-transform: uppercase;
  }

  .service-list-card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 18px;
    padding: 20px;
  }

  .service-list-card-body p {
    margin: 0;
    color: var(--services-muted) !important;
    font-size: 14px;
    line-height: 1.75;
    text-align: left !important;
  }

  .service-list-card-book {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--services-green) !important;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .12em;
    text-decoration: none;
    text-transform: uppercase;
  }

  .service-list-card-book:hover {
    color: #087a3c !important;
  }

  @media (max-width: 900px) {
    .services-category-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .services-category-intro {
      grid-column: 1 / -1;
      max-width: 560px;
    }
  }

  @media (max-width: 600px) {
    .services-category-grid {
      grid-template-columns: minmax(0, 1fr);
      gap: 20px;
      width: min(calc(100% - 36px), 480px);
    }

    .services-category-block {
      padding: 58px 0;
    }

    .services-page .rb-service-card {
      aspect-ratio: 1.2;
    }
  }
</style>
@endsection

@section('content')
@php
  $allCategories = collect($services ?? []);
  $hairSlugs = ['hair-straightening','hair-treatment','colour-foils','hair-cut'];
  $hair = $allCategories->filter(fn($s) => in_array($s->slug, $hairSlugs))->values();
  $beauty = $allCategories->reject(fn($s) => in_array($s->slug, $hairSlugs))->values();
  $img = function($s, $fallback = null) {
      if ($s && $s->image) return asset('uploads/ServiceCategory/thumbnail/'.$s->image);
      return $fallback ?: asset('resources/front-end/images/no-image.jpg');
  };
  $defaults = [
    'hair-straightening' => ['time' => 'From 180 min', 'desc' => 'Authentic Brasil Cacau Keratin and Japanese thermal straightening for mirror-like smoothness and frizz control.'],
    'hair-treatment'     => ['time' => '45 – 60 min',   'desc' => 'Deep Nutri Care lipid replenishment and Wine Therapy masks paired with a relaxing scalp massage.'],
    'colour-foils'       => ['time' => '90 – 150 min',  'desc' => 'Seamless sun-kissed balayage, micro-foils, grey coverage, and bond-preserving gloss toners.'],
    'hair-cut'           => ['time' => '45 – 60 min',   'desc' => 'Precision haircuts tailored to your features, finished with our signature high-volume blowout.'],
    'facial'             => ['time' => '60 – 75 min',   'desc' => 'Deep cleansing, botanical exfoliation, and lymphatic drainage massage.'],
    'face-bleach'        => ['time' => '15 – 30 min',   'desc' => 'A gentle, tone-evening herbal formulation designed to lighten fine facial hair and lift dull skin surfaces.'],
    'threading'          => ['time' => 'From 15 min',   'desc' => 'Gentle cotton-thread brow sculpting, upper lip, and full-face hair removal.'],
    'eye-treatment'      => ['time' => '30 – 45 min',   'desc' => 'Lash lifts, brow tinting, and soothing anti-puffiness cooling eye contour compress rituals.'],
    'waxing'             => ['time' => '30 – 45 min',   'desc' => 'Utmost hygiene using premium warm waxes, finished with refreshing anti-redness tea tree lotions.'],
  ];
  $fallbackImgs = [
    'hair-straightening' => asset('uploads/Gallery/thumbnail/56247767_549858485539273_1388117049061933056_o_1554794154.jpg'),
    'hair-treatment' => asset('uploads/Gallery/thumbnail/56386428_549858362205952_5248645181846061056_o_1554794154.jpg'),
    'colour-foils' => asset('uploads/Gallery/thumbnail/53529092_536089696916152_5616830746489520128_o_1554794172.jpg'),
    'hair-cut' => asset('uploads/Gallery/thumbnail/IMG_5036_1691726369.jpeg'),
    'facial' => asset('uploads/Gallery/thumbnail/IMG_9576_1742825101.JPG'),
    'face-bleach' => asset('uploads/Gallery/thumbnail/IMG_9576_1742825101.JPG'),
    'threading' => asset('uploads/Gallery/thumbnail/WhatsApp Image 2025-03-22 at 08.42.00_1742825011.jpeg'),
    'eye-treatment' => asset('uploads/Gallery/thumbnail/Screenshot from 2025-03-24 09-46-20_1742825165.png'),
    'waxing' => asset('uploads/Gallery/thumbnail/Screenshot from 2025-03-24 09-46-20_1742825165.png'),
  ];
@endphp
<div class="flex flex-col w-full services-page">
  @include('front-end.banner.section', ['page' => 'services', 'anchor' => 'page_top'])
  <!-- Page Header -->
  <section class="relative w-full py-12 lg:py-16 border-b border-surface-container-highest overflow-hidden {{ optional($staticContents['services']['hero'] ?? null)->imageUrl() ? '' : 'bg-surface-container-low' }}">
    @if(optional($staticContents['services']['hero'] ?? null)->imageUrl())
      <img src="{{ optional($staticContents['services']['hero'] ?? null)->imageUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
      <div class="absolute inset-0" style="background-color:rgba(251,248,241,{{ (optional($staticContents['services']['hero'] ?? null)->settings['bg_opacity'] ?? 35) / 100 }});" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3" style="font-family:'Poppins',sans-serif;">{{ optional($staticContents['services']['hero'] ?? null)->eyebrow ?? 'RB Hair & Beauty Lounge' }}</span>
      <h1 class="font-headline-xl text-[40px] sm:text-[48px] lg:text-[56px] leading-[1.1] text-primary font-semibold mb-8" style="font-family:'El Messiri',sans-serif;">{{ optional($staticContents['services']['hero'] ?? null)->title ?? 'Services' }}</h1>
      <div class="flex flex-wrap items-center gap-3">
        <button class="category-btn px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold bg-primary text-on-primary shadow-sm transition-colors" id="btn-all" onclick="filterCategory('all')">All Services</button>
        <button class="category-btn px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold bg-surface-container-lowest text-on-surface-variant hover:text-primary border border-surface-container-highest transition-colors" id="btn-hair" onclick="filterCategory('hair')">Hair Artistry</button>
        <button class="category-btn px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold bg-surface-container-lowest text-on-surface-variant hover:text-primary border border-surface-container-highest transition-colors" id="btn-skin" onclick="filterCategory('skin')">Facials &amp; Skin</button>
        <button class="category-btn px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold bg-surface-container-lowest text-on-surface-variant hover:text-primary border border-surface-container-highest transition-colors" id="btn-precision" onclick="filterCategory('precision')">Threading &amp; Beauty</button>
      </div>
    </div>
  </section>

  <!-- Chapter 01: Hair Services -->
  <section class="services-category-block" id="hair-section">
    <div class="services-category-grid">
      <div class="services-category-intro">
        <p class="rb-eyebrow">Chapter 01</p>
        <h2><span>Hair Artistry</span><em>&amp; Care</em></h2>
        <p>Thoughtful cuts, colour and treatments tailored to your style and hair goals.</p>
      </div>
      @foreach($hair as $s)
        @php
          $d = $defaults[$s->slug] ?? [];
          $time = $d['time'] ?? '';
          $desc = $d['desc'] ?? \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($s->content ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 160);
          $image = $img($s, $fallbackImgs[$s->slug] ?? null);
        @endphp
        <article class="service-list-card">
          <a class="rb-service-card" href="{{ route('category', $s->slug) }}" aria-label="View {{ $s->title }} details">
            <img alt="{{ $s->title }}" loading="lazy" src="{{ $image }}">
            <span class="rb-service-card-content">
              <span>
                @if($time)<span class="rb-service-number">{{ $time }}</span>@endif
                <span class="rb-service-title">{{ $s->title }}</span>
                <span class="rb-service-link">View Details <span aria-hidden="true">→</span></span>
              </span>
            </span>
          </a>
          <div class="service-list-card-body">
            <p>{{ $desc }}</p>
            <a class="service-list-card-book" href="{{ route('appointment') }}">Book Appointment <span aria-hidden="true">→</span></a>
          </div>
        </article>
      @endforeach
    </div>
  </section>

  <!-- Chapter 02: Beauty & Skin -->
  @include('front-end.banner.section', ['page' => 'services', 'anchor' => 'after_hair'])
  <section class="services-category-block services-category-block--soft" id="beauty-section">
    <div class="services-category-grid">
      <div class="services-category-intro">
        <p class="rb-eyebrow">Chapter 02</p>
        <h2><span>Beauty &amp;</span><em>Dermal Care</em></h2>
        <p>Restore your glow with considered skin, eye and beauty treatments in a calming space.</p>
      </div>
      @foreach($beauty as $s)
        @php
          $d = $defaults[$s->slug] ?? [];
          $time = $d['time'] ?? '';
          $desc = $d['desc'] ?? \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($s->content ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 140);
          $image = $img($s, $fallbackImgs[$s->slug] ?? null);
        @endphp
        <article class="service-list-card">
          <a class="rb-service-card" href="{{ route('category', $s->slug) }}" aria-label="View {{ $s->title }} details">
            <img alt="{{ $s->title }}" loading="lazy" src="{{ $image }}">
            <span class="rb-service-card-content">
              <span>
                @if($time)<span class="rb-service-number">{{ $time }}</span>@endif
                <span class="rb-service-title">{{ $s->title }}</span>
                <span class="rb-service-link">View Details <span aria-hidden="true">→</span></span>
              </span>
            </span>
          </a>
          <div class="service-list-card-body">
            <p>{{ $desc }}</p>
            <a class="service-list-card-book" href="{{ route('appointment') }}">Book Appointment <span aria-hidden="true">→</span></a>
          </div>
        </article>
      @endforeach
    </div>
  </section>

  @include('front-end.banner.section', ['page' => 'services', 'anchor' => 'after_beauty'])
  <!-- Consultation CTA -->
  <section class="w-full py-16 bg-[#145C39] text-white">
    <div class="max-w-7xl mx-auto px-6 md:px-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
      <div>
        <span class="text-[12px] uppercase tracking-widest text-secondary-fixed-dim font-semibold block mb-1">Complimentary Advice</span>
        <h2 class="font-headline-lg text-[32px] lg:text-[38px] text-white font-semibold">Not Sure What to Book?</h2>
        <p class="text-[17px] text-white/85 mt-1">Visit our Mortdale studio for a personalised hair and skin consultation.</p>
      </div>
      <a class="bg-white text-primary hover:bg-secondary-fixed px-8 py-4 text-[13px] uppercase tracking-wider font-semibold rounded shadow-md shrink-0 transition-colors" href="{{ route('appointment') }}">Book Consultation</a>
    </div>
  </section>
</div>

@include('front-end.banner.section', ['page' => 'services', 'anchor' => 'page_bottom'])
<script>
  function filterCategory(category) {
    var hair = document.getElementById('hair-section');
    var beauty = document.getElementById('beauty-section');
    document.querySelectorAll('.category-btn').forEach(function(btn) {
      btn.classList.remove('bg-primary', 'text-on-primary');
      btn.classList.add('bg-surface-container-lowest', 'text-on-surface-variant');
    });
    var active = document.getElementById('btn-' + category);
    if (active) {
      active.classList.remove('bg-surface-container-lowest', 'text-on-surface-variant');
      active.classList.add('bg-primary', 'text-on-primary');
    }
    if (category === 'all') {
      if (hair) hair.style.display = 'block';
      if (beauty) beauty.style.display = 'block';
    } else if (category === 'hair') {
      if (hair) hair.style.display = 'block';
      if (beauty) beauty.style.display = 'none';
    } else {
      if (hair) hair.style.display = 'none';
      if (beauty) beauty.style.display = 'block';
    }
  }
</script>
@endsection
