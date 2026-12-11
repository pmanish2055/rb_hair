@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Services'])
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
<div class="flex flex-col w-full">
  <!-- Editorial Header & Filter -->
  <section class="w-full py-16 lg:py-20 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">Curated Salon Menu</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold max-w-3xl mb-5">
        Indulgent Hair Artistry &amp; Beauty Rituals
      </h1>
      <p class="text-[18px] leading-[1.65] text-on-surface-variant max-w-2xl mb-10">
        Every treatment is tailored to your unique hair texture and skin tone—delivered with Australian-certified mastery in Mortdale.
      </p>
      <div class="flex flex-wrap items-center gap-3">
        <button class="category-btn px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold bg-primary text-on-primary shadow-sm transition-colors" id="btn-all" onclick="filterCategory('all')">All Services</button>
        <button class="category-btn px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold bg-surface-container-lowest text-on-surface-variant hover:text-primary border border-surface-container-highest transition-colors" id="btn-hair" onclick="filterCategory('hair')">Hair Artistry</button>
        <button class="category-btn px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold bg-surface-container-lowest text-on-surface-variant hover:text-primary border border-surface-container-highest transition-colors" id="btn-skin" onclick="filterCategory('skin')">Facials &amp; Skin</button>
        <button class="category-btn px-6 py-2.5 rounded-full text-[13px] uppercase tracking-wider font-semibold bg-surface-container-lowest text-on-surface-variant hover:text-primary border border-surface-container-highest transition-colors" id="btn-precision" onclick="filterCategory('precision')">Threading &amp; Beauty</button>
      </div>
    </div>
  </section>

  @include('front-end.banner.section', ['placement' => 'services_page'])

  <!-- Chapter 01: Hair Services -->
  <section class="service-category-block max-w-7xl mx-auto px-6 md:px-10 py-16 lg:py-20" id="hair-section">
    <div class="mb-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Chapter 01</span>
      <h2 class="font-headline-lg text-[36px] text-primary font-semibold">Hair Artistry &amp; Care</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      @foreach($hair as $s)
        @php
          $d = $defaults[$s->slug] ?? [];
          $time = $d['time'] ?? '';
          $desc = $d['desc'] ?? \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($s->content ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 160);
          $image = $img($s, $fallbackImgs[$s->slug] ?? null);
        @endphp
        <article class="group bg-surface-container-lowest rounded-xl overflow-hidden border border-surface-container-highest shadow-sm hover:shadow-lg transition-shadow flex flex-col">
          <div class="h-72 overflow-hidden bg-surface-container">
            <img alt="{{ $s->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ $image }}">
          </div>
          <div class="p-8 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-baseline justify-between mb-3 gap-4">
                <h3 class="font-headline-md text-[26px] text-primary font-semibold">{{ $s->title }}</h3>
                @if($time)<span class="text-[13px] uppercase tracking-wider text-secondary font-semibold shrink-0">{{ $time }}</span>@endif
              </div>
              <p class="text-left text-[16px] leading-[1.65] text-on-surface-variant mb-6">{{ $desc }}</p>
            </div>
            <div class="flex items-center gap-4">
              <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-6 py-3 text-[13px] uppercase tracking-wider font-semibold rounded transition-colors" href="{{ route('appointment') }}">Book Appointment</a>
              <a class="text-[13px] uppercase tracking-wider font-semibold text-primary hover:text-primary-container transition-colors" href="{{ route('category', $s->slug) }}">View Details</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </section>

  <!-- Chapter 02: Beauty & Skin -->
  <section class="service-category-block w-full bg-surface-container-low py-16 lg:py-20" id="beauty-section">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <div class="mb-10">
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Chapter 02</span>
        <h2 class="font-headline-lg text-[36px] text-primary font-semibold">Beauty &amp; Dermal Care</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($beauty as $s)
          @php
            $d = $defaults[$s->slug] ?? [];
            $time = $d['time'] ?? '';
            $desc = $d['desc'] ?? \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($s->content ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 140);
            $image = $img($s, $fallbackImgs[$s->slug] ?? null);
          @endphp
          <article class="group bg-surface-container-lowest rounded-xl overflow-hidden border border-surface-container-highest shadow-sm hover:shadow-lg transition-shadow flex flex-col">
            <div class="h-60 overflow-hidden bg-surface-container">
              <img alt="{{ $s->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="{{ $image }}">
            </div>
            <div class="p-7 flex-1 flex flex-col justify-between">
              <div>
                <div class="flex items-baseline justify-between mb-2 gap-3">
                  <h3 class="font-headline-sm text-[22px] text-primary font-semibold">{{ $s->title }}</h3>
                  @if($time)<span class="text-[12px] uppercase text-secondary font-semibold shrink-0">{{ $time }}</span>@endif
                </div>
                <p class="text-left text-[15px] leading-[1.6] text-on-surface-variant mb-5">{{ $desc }}</p>
              </div>
              <div class="flex items-center gap-4">
                <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-5 py-2.5 text-[12px] uppercase tracking-wider font-semibold rounded transition-colors" href="{{ route('appointment') }}">Book</a>
                <a class="text-[12px] uppercase tracking-wider font-semibold text-primary hover:text-primary-container transition-colors" href="{{ route('category', $s->slug) }}">Details</a>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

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
