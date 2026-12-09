@extends('layouts.front-end.stitch')
@section('content')
@php
  $heroSlides = isset($banners) ? $banners->values() : collect();
  $defaultHeroImg = asset('uploads/Banner/slide-1_1554633321.jpg');
  if ($heroSlides->isEmpty()) {
      $heroSlides = collect([(object)[
          'image' => null,
          'title' => 'Beautiful Hair & Relaxing Beauty Care',
          'subtitle' => 'Mortdale, Sydney • Open 7 Days',
          'content' => 'Friendly, personal service, custom hair and skin treatments, and trusted salon products in the heart of Mortdale.',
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
        $heroTitle = $hero && !empty($hero->title) ? $hero->title : 'Beautiful Hair & Relaxing Beauty Care';
        $heroSubtitle = $hero && !empty($hero->subtitle) ? $hero->subtitle : 'Mortdale, Sydney • Open 7 Days';
        $heroContent = $hero && !empty($hero->content) ? strip_tags($hero->content) : 'Friendly, personal service, custom hair and skin treatments, and trusted salon products in the heart of Mortdale.';
        $heroPoster = $hero && !empty($hero->image) ? asset('uploads/Banner/'.$hero->image) : $defaultHeroImg;
      @endphp
      <div class="hero-slide {{ $i === 0 ? '' : 'hidden' }}" data-hero-slide="{{ $i }}">
        <div class="relative min-h-[76vh] md:min-h-[84vh] lg:min-h-[88vh] flex items-end sm:items-center">
          <!-- Background media -->
          <div class="absolute inset-0 bg-[#0f1f17] hero-media-anim">
            @if($isVideo)
              @php
                $heroVideoExt = strtolower(pathinfo((string)($hero->video ?? ''), PATHINFO_EXTENSION));
                $heroVideoMime = $heroVideoExt === 'webm' ? 'video/webm' : ($heroVideoExt === 'ogg' || $heroVideoExt === 'ogv' ? 'video/ogg' : 'video/mp4');
              @endphp
              <video class="hero-media-video w-full h-full object-cover absolute inset-0" style="opacity:0.58;" autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="{{ $heroPoster }}" aria-label="{{ $heroTitle }}">
                <source src="{{ $heroVideo }}" type="{{ $heroVideoMime }}">
              </video>
            @else
              <img alt="{{ $heroTitle }}" class="w-full h-full object-cover absolute inset-0" style="opacity:0.58;" src="{{ $heroImg }}" onerror="this.style.display='none';this.parentElement.style.backgroundImage='url({{ asset('uploads/Banner/slide-1_1554633321.jpg') }})';this.parentElement.style.backgroundSize='cover';this.parentElement.style.backgroundPosition='center';">
            @endif
            <!-- Premium overlay for readability -->
            <div class="absolute inset-0" style="background: linear-gradient(100deg, rgba(7,28,21,0.78) 0%, rgba(10,35,26,0.60) 34%, rgba(10,35,26,0.30) 72%, rgba(10,35,26,0.16) 100%);"></div>
            <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(0,0,0,0.18) 0%, rgba(0,0,0,0.08) 35%, rgba(0,0,0,0.42) 100%);"></div>
          </div>

          <!-- Content over media -->
          <div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 md:px-10 pt-24 pb-16 sm:py-20 lg:py-24">
            <div class="hero-copy max-w-3xl text-white">
              <div class="inline-flex items-center gap-3 mb-5 sm:mb-6 hero-anim hero-anim-d1">
                <span class="hidden sm:block h-px w-10 bg-white/55"></span>
                <span class="inline-flex items-center rounded-full border border-white/25 bg-black/10 backdrop-blur-sm px-4 py-2 text-[10px] sm:text-[11px] md:text-[12px] uppercase tracking-[0.22em] text-white font-semibold shadow-sm" style="font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;">
                  {{ $heroSubtitle }}
                </span>
              </div>

              <p class="hero-kicker text-[12px] sm:text-[13px] uppercase tracking-[0.26em] font-semibold mb-4 hero-anim hero-anim-d1" style="font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;color:rgba(255,255,255,0.84);">RB Hair &amp; Beauty Lounge</p>

              <h1 class="hero-title font-headline-xl text-[40px] sm:text-[52px] md:text-[62px] lg:text-[74px] leading-[1.05] tracking-[-0.01em] font-semibold mb-5 sm:mb-6 drop-shadow-[0_8px_22px_rgba(0,0,0,0.28)] hero-anim hero-anim-d2" style="font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;color:#ffffff !important;">
                {!! $heroTitle !!}
              </h1>

              <p class="text-[16px] sm:text-[18px] md:text-[20px] leading-[1.75] sm:leading-[1.8] max-w-2xl mb-8 sm:mb-9 drop-shadow-[0_2px_10px_rgba(0,0,0,0.18)] hero-anim hero-anim-d3" style="font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;color:rgba(255,255,255,0.94) !important;">
                {{ $heroContent }}
              </p>

              <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 mb-7 sm:mb-8 hero-anim hero-anim-d4">
                <a class="hero-btn-primary inline-flex items-center justify-center bg-white hover:bg-surface-container-low px-7 sm:px-8 py-3.5 sm:py-4 min-h-[48px] text-[12px] sm:text-[13px] uppercase tracking-[0.14em] font-semibold transition-all duration-300 rounded-md shadow-[0_10px_24px_rgba(0,0,0,0.14)] hover:-translate-y-px" href="{{ route('appointment') }}" style="font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;color:#0f2d22 !important;">
                  Book Appointment
                </a>
                <a class="hero-btn-secondary inline-flex items-center justify-center border border-white/75 bg-white/[0.03] hover:bg-white px-7 sm:px-8 py-3.5 sm:py-4 min-h-[48px] text-[12px] sm:text-[13px] uppercase tracking-[0.14em] font-semibold transition-all duration-300 rounded-md backdrop-blur-[2px]" href="{{ route('services') }}" style="font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;color:#ffffff !important;">
                  Explore Services
                </a>
              </div>

              <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[12px] sm:text-[13px] hero-anim hero-anim-d5" style="font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;color:rgba(255,255,255,0.92);">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-black/10 backdrop-blur-sm px-3 py-2">
                  <span class="material-symbols-outlined text-[17px]" style="color:rgba(255,255,255,0.9) !important;">schedule</span>
                  <span style="color:rgba(255,255,255,0.96) !important;">Open 7 Days: {{ $hours }}</span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endforeach

    @if($heroSlides->count() > 1)
      <button type="button" class="hero-prev absolute left-4 md:left-8 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-white/30 text-white border border-white/30 backdrop-blur-sm shadow flex items-center justify-center transition-colors" aria-label="Previous slide">
        <span class="material-symbols-outlined">chevron_left</span>
      </button>
      <button type="button" class="hero-next absolute right-4 md:right-8 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-white/30 text-white border border-white/30 backdrop-blur-sm shadow flex items-center justify-center transition-colors" aria-label="Next slide">
        <span class="material-symbols-outlined">chevron_right</span>
      </button>
      <div class="absolute bottom-6 sm:bottom-7 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
        @foreach($heroSlides as $i => $hero)
          <button type="button" class="hero-dot h-2.5 rounded-full transition-all {{ $i === 0 ? 'bg-white w-7' : 'bg-white/40 w-2.5 hover:bg-white/70' }}" data-hero-dot="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}"></button>
        @endforeach
      </div>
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
        @if($welcome && $welcome->image)
          <img alt="{{ $welcome->title }}" class="w-full h-full object-cover" src="{{ asset('uploads/Page/thumbnail/'.$welcome->image) }}">
        @else
          <img alt="Luminous glossy hair portrait" class="w-full h-full object-cover" src="{{ asset('uploads/Gallery/thumbnail/IMG_5036_1691726369.jpeg') }}">
        @endif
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
        $catDesc = \Illuminate\Support\Str::limit(strip_tags($cat->content ?? $cat->short_description ?? 'Discover our expert service tailored for you.'), 180);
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

<!-- 4. Featured Products -->
<section class="w-full py-20 lg:py-24 bg-surface">
  <div class="max-w-7xl mx-auto px-6 md:px-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
      <div>
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Home Hair Care</span>
        <h2 class="font-headline-lg text-[36px] lg:text-[42px] leading-[1.18] text-primary font-semibold">Featured Products</h2>
      </div>
      <a class="text-[13px] uppercase tracking-wider font-semibold text-primary border-b-2 border-primary pb-0.5 self-start sm:self-auto" href="{{ route('productList') }}">Shop All Products</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      @forelse(($featuredProducts ?? collect())->take(3) as $product)
        @php
          $pImg = $product->image ? asset('uploads/Product/thumbnail/'.$product->image) : asset('resources/front-end/images/no-image.jpg');
          $pPrice = $product->sale_price ?: $product->price;
        @endphp
        <a class="group bg-surface-container-lowest rounded-xl overflow-hidden border border-surface-container-highest shadow-sm hover:shadow-md transition-shadow" href="{{ route('product', $product->slug) }}">
          <div class="aspect-square overflow-hidden bg-surface-container">
            <img alt="{{ $product->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ $pImg }}">
          </div>
          <div class="p-6">
            <span class="text-[11px] uppercase tracking-widest text-secondary font-semibold block mb-1">Featured</span>
            <h3 class="font-headline-sm text-[22px] text-on-surface mb-1">{{ $product->title }}</h3>
            <p class="text-[15px] text-on-surface-variant mb-3">{{ \Illuminate\Support\Str::limit(strip_tags($product->content ?? ''), 90) }}</p>
            @if(!empty($pPrice))
              <span class="text-[16px] font-semibold text-primary">${{ number_format((float)$pPrice, 2) }}</span>
            @endif
          </div>
        </a>
      @empty
        <div class="md:col-span-3 text-on-surface-variant">Featured products will appear here once added.</div>
      @endforelse
    </div>
  </div>
</section>

<!-- 4b. Gallery Preview -->
<section class="w-full py-16 lg:py-20 bg-surface-container-lowest border-y border-surface-container-high/40">
  <div class="max-w-7xl mx-auto px-6 md:px-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
      <div>
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Inside Our Lounge</span>
        <h2 class="font-headline-lg text-[36px] lg:text-[42px] leading-[1.18] text-primary font-semibold">A Glimpse of Our Work</h2>
      </div>
      <a class="text-[13px] uppercase tracking-wider font-semibold text-primary border-b-2 border-primary pb-0.5 self-start sm:self-auto" href="{{ url('albums') }}">View Full Gallery</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-5">
      @forelse(($galleryImages ?? collect())->take(6) as $i => $g)
        @php $gImg = asset('uploads/Gallery/thumbnail/'.$g->image); $gFull = asset('uploads/Gallery/'.$g->image); @endphp
        <a href="{{ url('albums') }}" class="group relative overflow-hidden rounded-xl bg-surface-container border border-surface-container-highest shadow-sm block {{ $i === 0 ? 'md:col-span-2 md:row-span-2' : '' }}">
          <div class="{{ $i === 0 ? 'aspect-[4/5] md:aspect-auto md:min-h-full md:h-full min-h-[260px]' : 'aspect-[4/5]' }} overflow-hidden">
            <img src="{{ $gImg }}" alt="{{ $g->title ?? 'RB Hair & Beauty Lounge' }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.04]" onerror="this.onerror=null;this.src='{{ $gFull }}';">
          </div>
          <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-transparent to-transparent opacity-70 group-hover:opacity-100 transition-opacity"></div>
          <div class="absolute left-4 bottom-4 right-4">
            <span class="inline-flex items-center gap-2 text-white text-[12px] uppercase tracking-[0.12em] font-semibold opacity-0 group-hover:opacity-100 transition-opacity">View Gallery <span class="material-symbols-outlined text-[16px]">arrow_forward</span></span>
          </div>
        </a>
      @empty
        <div class="col-span-2 md:col-span-3 text-on-surface-variant">Gallery images will appear here soon.</div>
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
      <div class="w-full h-96 rounded-xl border border-surface-container-highest shadow-sm overflow-hidden bg-surface-container">
        <iframe width="100%" height="100%" style="min-height:384px;border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.openstreetmap.org/export/embed.html?bbox=151.0770%2C-33.9742%2C151.0870%2C-33.9642&amp;layer=mapnik&amp;marker=-33.9692186%2C151.0820734"></iframe>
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
