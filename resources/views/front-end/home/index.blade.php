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

<!-- 1. Editorial 50/50 Split Hero -->
<section class="w-full bg-surface-container-low border-b border-surface-container-highest" id="home-hero-slider">
  <div class="relative overflow-hidden">
    @foreach($heroSlides as $i => $hero)
      @php
        $heroImg = $hero && !empty($hero->image) ? asset('uploads/Banner/'.$hero->image) : $defaultHeroImg;
        $heroTitle = $hero && !empty($hero->title) ? $hero->title : 'Beautiful Hair & Relaxing Beauty Care';
        $heroSubtitle = $hero && !empty($hero->subtitle) ? $hero->subtitle : 'Mortdale, Sydney • Open 7 Days';
        $heroContent = $hero && !empty($hero->content) ? strip_tags($hero->content) : 'Friendly, personal service, custom hair and skin treatments, and trusted salon products in the heart of Mortdale.';
      @endphp
      <div class="hero-slide {{ $i === 0 ? '' : 'hidden' }}" data-hero-slide="{{ $i }}">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 min-h-[680px]">
          <div class="lg:col-span-6 relative min-h-[440px] lg:min-h-full overflow-hidden bg-surface-container">
            <img alt="{{ $heroTitle }}" class="w-full h-full object-cover absolute inset-0" src="{{ $heroImg }}" onerror="this.style.display='none';this.parentElement.style.backgroundImage='url({{ asset('uploads/Banner/slide-1_1554633321.jpg') }})';this.parentElement.style.backgroundSize='cover';this.parentElement.style.backgroundPosition='center';">
          </div>
          <div class="lg:col-span-6 flex flex-col justify-center px-8 md:px-14 py-16 lg:py-24">
            <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold mb-4">{{ $heroSubtitle }}</span>
            <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold mb-6">{!! $heroTitle !!}</h1>
            <p class="text-[17px] lg:text-[18px] leading-[1.65] text-on-surface-variant max-w-lg mb-9">{{ $heroContent }}</p>
            <div class="flex flex-wrap items-center gap-5 mb-8">
              <a class="bg-primary text-on-primary hover:bg-primary-container px-7 py-3.5 text-[13px] uppercase tracking-wider font-semibold transition-colors rounded shadow-md" href="{{ route('appointment') }}">Book Appointment</a>
              <a class="border border-primary text-primary hover:bg-primary hover:text-on-primary px-7 py-3.5 text-[13px] uppercase tracking-wider font-semibold transition-colors rounded" href="{{ route('services') }}">View Services</a>
            </div>
            <div class="text-[14px] text-on-surface-variant font-medium">
              Open 7 Days: {{ $hours }} &nbsp;•&nbsp; <a class="text-primary font-semibold hover:underline" href="{{ $phoneHref }}">{{ $phone }}</a>
            </div>
          </div>
        </div>
      </div>
    @endforeach

    @if($heroSlides->count() > 1)
      <button type="button" class="hero-prev absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-surface/80 hover:bg-surface text-primary border border-surface-container-highest shadow flex items-center justify-center transition-colors" aria-label="Previous slide">
        <span class="material-symbols-outlined">chevron_left</span>
      </button>
      <button type="button" class="hero-next absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-surface/80 hover:bg-surface text-primary border border-surface-container-highest shadow flex items-center justify-center transition-colors" aria-label="Next slide">
        <span class="material-symbols-outlined">chevron_right</span>
      </button>
      <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
        @foreach($heroSlides as $i => $hero)
          <button type="button" class="hero-dot h-2.5 rounded-full transition-all {{ $i === 0 ? 'bg-primary w-7' : 'bg-primary/30 w-2.5 hover:bg-primary/50' }}" data-hero-dot="{{ $i }}" aria-label="Go to slide {{ $i + 1 }}"></button>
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
    });
    dots.forEach(function(dot, dIdx){
      var active = dIdx === index;
      dot.classList.toggle('bg-primary', active);
      dot.classList.toggle('w-7', active);
      dot.classList.toggle('bg-primary/30', !active);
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
