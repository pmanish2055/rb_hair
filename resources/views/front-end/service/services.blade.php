@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Services'])
@section('content')
@php
  $allServices = collect($services ?? []);
  $hairSlugs = ['hair-straightening','hair-treatment','colour-foils','hair-cut'];
  $hair = $allServices->filter(fn($s)=>in_array($s->slug,$hairSlugs))->values();
  $beauty = $allServices->reject(fn($s)=>in_array($s->slug,$hairSlugs))->values();
  $defaults = [
    'hair-straightening' => ['tag'=>'Thermal & Chemical Smoothing','badge'=>'Signature Transformation','icon'=>'star','time'=>'From 180 min','desc'=>'Experience the pinnacle of long-lasting smoothness with authentic Brasil Cacau Keratin and permanent Japanese thermal straightening. Designed to seal cuticles, banish environmental frizz, and bestow mirror-like sheen.','note'=>'Complimentary diagnostic consultation included. Formulation tailored precisely to fine, textured, or chemically treated hair.','noteIcon'=>'info','cta'=>'Explore Protocols'],
    'hair-treatment' => ['tag'=>'Wine Therapy & Nutri Care','badge'=>'Intensive Restoration','icon'=>'spa','time'=>'45 – 60 min','desc'=>'Targeted biological replenishment for brittle, stressed, or over-processed tresses. Utilizing authentic Nutri Care lipids and rich antioxidant Wine Therapy Hydra masks that fortify keratin bonds from cortex to ends.','note'=>'Includes relaxing pressure-point scalp massage to stimulate microcirculation and follicle vitality.','noteIcon'=>'psychology_alt','cta'=>'Explore Therapies'],
    'colour-foils' => ['tag'=>'Balayage & Highlighting','badge'=>'Bespoke Chromatics','icon'=>'palette','time'=>'90 – 150 min','desc'=>'Curated dimensional color balancing your complexion and eye warmth. From seamless sun-kissed balayage to full-head micro-foils, flawless root retouching, 100% grey coverage, and translucent gloss toners.','note'=>'We formulate with gentle bond-preserving complexes that protect cuticle integrity during lift.','noteIcon'=>'verified_user','cta'=>'View Color Palette'],
    'hair-cut' => ['tag'=>'Cut, Blowdry & Finish','badge'=>'Architectural Craft','icon'=>'content_cut','time'=>'45 – 60 min','desc'=>'Precision haircuts shaped to accentuate bone structure and natural flow. Includes customized texturizing, face-framing fringe detail, revitalizing hair wash, and our celebrated high-volume bouncy blowout.','note'=>'Full consultation included for women, men, and teens seeking modern or timeless styling.','noteIcon'=>'face','cta'=>'Explore Styling Menus'],
    'facial' => ['tag'=>'Deep Cleanse & Glow','badge'=>'','icon'=>'spa','time'=>'60 – 75 min','desc'=>'Customized deep cleansing facial therapies featuring vapor extraction, botanical exfoliation, pure fruit-enzyme hydrators, and targeted anti-aging masks. Concluded with our signature pressure-point lymph drainage facial massage.','note'=>'','noteIcon'=>'','cta'=>'Explore Facials'],
    'face-bleach' => ['tag'=>'Tone Evening','badge'=>'','icon'=>'','time'=>'','desc'=>'A gentle, tone-evening herbal formulation designed to lighten fine facial vellus hair and lift dull skin surfaces, revealing an instant, sun-dappled glow without irritation.','note'=>'Infused with aloe and cucumber to calm sensitive complexions.','noteIcon'=>'','cta'=>'Details'],
    'threading' => ['tag'=>'Precision Beauty','badge'=>'Specialist Art','icon'=>'','time'=>'From 15 min','desc'=>'Centuries-old authentic thread artistry providing razor-sharp eyebrow sculpting, upper lip, chin, and full-face hair removal with minimal pull and zero chemical sensitizers.','note'=>'','noteIcon'=>'','cta'=>'Details'],
    'eye-treatment' => ['tag'=>'Eye Artistry','badge'=>'','icon'=>'','time'=>'30 – 45 min','desc'=>'Elevate your natural gaze with lash lifting, semi-permanent vegetable tinting, brow laminating, and soothing anti-puffiness cooling eye contour compress rituals.','note'=>'Long-lasting definition lasting 6–8 weeks with gentle ophthalmologically-safe pigments.','noteIcon'=>'','cta'=>'Details'],
    'waxing' => ['tag'=>'Silky Smooth','badge'=>'','icon'=>'','time'=>'Hygienic Care','desc'=>'Utmost hygiene using premium warm strip and peel-off hot waxes formulated with chamomile and lavender. Quick, clean, and finished with refreshing anti-redness tea tree lotions.','note'=>'','noteIcon'=>'','cta'=>'Details'],
  ];
  $img = function($s){ return $s && $s->image ? asset('uploads/ServiceCategory/thumbnail/'.$s->image) : asset('resources/front-end/images/no-image.jpg'); };
@endphp
<div class="flex flex-col w-full">
<section class="relative w-full bg-gradient-to-b from-surface-container-high/60 via-surface to-surface overflow-hidden">
  <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-primary-fixed/20 blur-3xl pointer-events-none"></div>
  <div class="absolute top-20 right-[-10%] w-[32rem] h-[32rem] rounded-full bg-secondary-fixed/20 blur-3xl pointer-events-none"></div>
  <div class="max-w-7xl mx-auto px-5 lg:px-margin pt-14 pb-12 relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-end">
      <div class="lg:col-span-8 space-y-space-md">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm uppercase tracking-wider shadow-sm">
          <span class="w-2 h-2 rounded-full bg-secondary-container"></span><span>03 / Curated Salon Menu</span>
        </div>
        <h1 class="font-headline-xl-mobile lg:text-headline-xl text-on-surface tracking-tight leading-tight">
          Indulgent Hair Artistry <br class="hidden sm:inline"/>
          <span class="font-headline-xl-mobile lg:text-headline-xl italic text-primary">&amp; Rejuvenating Beauty Rituals</span>
        </h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl leading-relaxed">Every treatment at RB Hair &amp; Beauty Lounge is tailored to your unique hair texture, facial contours, and lifestyle—delivered with Australian-certified mastery and authentic premium formulations in our serene Mortdale sanctuary.</p>
      </div>
      <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col justify-end gap-space-sm pt-4 lg:pt-0">
        <div class="p-space-md bg-surface-container-lowest rounded-xl shadow-sm flex items-center justify-between">
          <div><span class="block font-label-sm text-label-sm uppercase text-secondary font-semibold">Opening Hours</span><span class="font-body-md text-body-md text-on-surface font-medium">{{ $site_data->open_hours ?? 'Mon – Sun: 9:30 AM – 6:30 PM' }}</span></div>
          <div class="w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary"><span class="material-symbols-outlined text-[20px]">schedule</span></div>
        </div>
        <div class="p-space-md bg-primary-container text-on-primary rounded-xl shadow-md flex items-center justify-between">
          <div><span class="block font-label-sm text-label-sm uppercase text-primary-fixed font-semibold">Mortdale Studio</span><span class="font-body-md text-body-md font-medium text-surface">{{ $site_data->address ?? 'Shop 3/46 Morts Road' }}</span></div>
          @if(!empty($site_data->tel_no))<a aria-label="Call salon" class="w-10 h-10 rounded-full bg-surface/10 hover:bg-surface/20 flex items-center justify-center text-on-primary transition-colors" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}"><span class="material-symbols-outlined text-[20px]">call</span></a>@endif
        </div>
      </div>
    </div>
    <div class="mt-12 pt-6 flex flex-wrap items-center gap-space-sm">
      <span class="font-label-sm text-label-sm uppercase text-on-surface-variant tracking-wider mr-2 hidden md:inline-block">Filter Rituals:</span>
      <button class="category-btn px-space-md py-2 rounded-full font-label-md text-label-md transition-all duration-200 bg-primary text-on-primary shadow-sm" id="btn-all" onclick="filterCategory('all')">All Services ({{ $allServices->count() }})</button>
      <button class="category-btn px-space-md py-2 rounded-full font-label-md text-label-md transition-all duration-200 bg-surface-container-lowest text-on-surface-variant hover:text-primary hover:bg-surface-container-high" id="btn-hair" onclick="filterCategory('hair')">Hair Artistry &amp; Care ({{ $hair->count() }})</button>
      <button class="category-btn px-space-md py-2 rounded-full font-label-md text-label-md transition-all duration-200 bg-surface-container-lowest text-on-surface-variant hover:text-primary hover:bg-surface-container-high" id="btn-skin" onclick="filterCategory('skin')">Dermal &amp; Facial Rituals ({{ $beauty->count() }})</button>
    </div>
  </div>
</section>

@include('front-end.banner.section', ['placement' => 'services_page'])

<section class="service-category-block max-w-7xl mx-auto px-5 lg:px-margin py-16" id="hair-section">
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-12">
    <div>
      <div class="flex items-center gap-2 mb-2"><span class="font-label-sm text-label-sm uppercase text-secondary font-semibold tracking-wider">Chapter 01</span><span class="w-8 h-[1px] bg-secondary-fixed-dim"></span><span class="font-label-sm text-label-sm uppercase text-on-surface-variant">Hair Rejuvenation</span></div>
      <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface">Hair Services</h2>
      <p class="font-body-md text-body-md text-on-surface-variant max-w-xl mt-2">From high-precision scissorcraft to Brazilian thermal reconstruction and bespoke dimensional balayage.</p>
    </div>
    <div class="hidden md:flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm"><span class="material-symbols-outlined text-[18px] text-primary">verified</span><span>Australian Certified Master Stylists</span></div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
    @foreach($hair as $s)
      @php $d = $defaults[$s->slug] ?? ['tag'=>'Hair Service','badge'=>'','icon'=>'spa','time'=>'','desc'=>\Illuminate\Support\Str::limit(strip_tags($s->content ?? ''),180),'note'=>'','noteIcon'=>'info','cta'=>'Explore']; @endphp
      <article class="group bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col">
        <div class="relative h-64 sm:h-72 w-full overflow-hidden bg-surface-container">
          <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" alt="{{ $s->title }}" src="{{ $img($s) }}"/>
          <div class="absolute inset-0 bg-gradient-to-t from-on-surface/60 via-transparent to-transparent"></div>
          @if(!empty($d['badge']))
          <div class="absolute top-4 left-4 bg-surface/90 backdrop-blur-md px-3 py-1 rounded-full text-primary font-label-sm text-label-sm shadow-sm flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-secondary">{{ $d['icon'] ?: 'star' }}</span><span>{{ $d['badge'] }}</span></div>
          @endif
          <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-on-primary">
            <span class="font-label-md text-label-md uppercase tracking-wider text-surface-container-lowest">{{ $d['tag'] }}</span>
            @if(!empty($d['time']))<span class="font-label-sm text-label-sm bg-primary/80 backdrop-blur-sm px-2.5 py-1 rounded text-on-primary">{{ $d['time'] }}</span>@endif
          </div>
        </div>
        <div class="p-6 flex-1 flex flex-col justify-between">
          <div>
            <h3 class="font-headline-md text-headline-md text-on-surface mb-2 group-hover:text-primary transition-colors">{{ $s->title }}</h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-4 leading-relaxed">{{ $d['desc'] }}</p>
            @if(!empty($d['note']))
            <div class="p-3 bg-surface-container-low rounded-lg mb-6 flex items-start gap-2"><span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">{{ $d['noteIcon'] ?: 'info' }}</span><p class="font-body-sm text-body-sm text-on-surface-variant">{{ $d['note'] }}</p></div>
            @endif
          </div>
          <div class="pt-4 flex items-center justify-between gap-4">
            <a class="font-label-lg text-label-lg text-primary hover:text-primary-container font-semibold inline-flex items-center gap-1 group/link" href="{{ route('category', $s->slug) }}">{{ $d['cta'] }} <span class="material-symbols-outlined text-[16px] transition-transform group-hover/link:translate-x-1">arrow_forward</span></a>
            <a class="px-5 py-2.5 rounded bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md uppercase tracking-wider transition-colors shadow-sm" href="{{ route('appointment') }}">Book Appointment</a>
          </div>
        </div>
      </article>
    @endforeach
  </div>
</section>

<section class="service-category-block bg-surface-container-low/40 py-16" id="beauty-section">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-12">
      <div>
        <div class="flex items-center gap-2 mb-2"><span class="font-label-sm text-label-sm uppercase text-secondary font-semibold tracking-wider">Chapter 02</span><span class="w-8 h-[1px] bg-secondary-fixed-dim"></span><span class="font-label-sm text-label-sm uppercase text-on-surface-variant">Dermal &amp; Esthetics</span></div>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface">Beauty &amp; Skin Rejuvenation</h2>
        <p class="font-body-md text-body-md text-on-surface-variant max-w-xl mt-2">Ayurvedic-inspired holistic care, radiant dermal nourishment, and gentle hygienic beauty rituals.</p>
      </div>
      <div class="flex items-center gap-3"><span class="px-3 py-1 bg-surface-container-high text-primary rounded-full font-label-sm text-label-sm font-semibold">100% Gentle On Sensitive Skin</span></div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
      @foreach($beauty as $s)
        @php $d = $defaults[$s->slug] ?? ['tag'=>'Beauty Service','badge'=>'','icon'=>'spa','time'=>'','desc'=>\Illuminate\Support\Str::limit(strip_tags($s->content ?? ''),160),'note'=>'','noteIcon'=>'','cta'=>'Details']; @endphp
        <article class="group bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col justify-between">
          <div class="relative h-56 w-full overflow-hidden bg-surface-container">
            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" alt="{{ $s->title }}" src="{{ $img($s) }}"/>
            <div class="absolute inset-0 bg-gradient-to-t from-on-surface/50 via-transparent to-transparent"></div>
            @if(!empty($d['badge']))<span class="absolute top-3 right-3 font-label-sm text-label-sm bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded-full font-semibold">{{ $d['badge'] }}</span>@endif
            <span class="absolute bottom-3 left-3 font-label-sm text-label-sm text-on-primary bg-primary/80 px-2 py-0.5 rounded backdrop-blur-sm">{{ $d['tag'] }}</span>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between mb-1"><h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors">{{ $s->title }}</h3>@if(!empty($d['time']))<span class="font-label-sm text-label-sm text-primary font-medium">{{ $d['time'] }}</span>@endif</div>
              <p class="font-body-md text-body-md text-on-surface-variant mb-4 leading-relaxed">{{ $d['desc'] }}</p>
              @if(!empty($d['note']))<div class="p-2.5 bg-surface-container-low rounded font-body-sm text-body-sm text-on-surface-variant mb-4">{{ $d['note'] }}</div>@endif
            </div>
            <div class="pt-4 flex items-center justify-between gap-2 border-t border-surface-container-high/60">
              <a class="font-label-md text-label-md text-primary font-semibold" href="{{ route('category', $s->slug) }}">{{ $d['cta'] }} →</a>
              <a class="px-4 py-2 rounded bg-primary-container hover:bg-primary text-on-primary font-label-sm text-label-sm uppercase tracking-wider transition-colors" href="{{ route('appointment') }}">Book</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-5 lg:px-margin py-20">
  <div class="bg-gradient-to-br from-surface-container to-surface-container-high/80 rounded-2xl p-8 lg:p-14 relative overflow-hidden shadow-sm">
    <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-secondary-fixed/30 blur-2xl pointer-events-none"></div>
    <div class="max-w-2xl mb-12 relative z-10">
      <span class="font-label-sm text-label-sm uppercase text-secondary font-semibold tracking-wider">The RB Distinction</span>
      <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface mt-1 mb-3">Our Three-Fold Diagnostic Standard</h2>
      <p class="font-body-md text-body-md text-on-surface-variant">We reject one-size-fits-all treatments. Every visit to our Mortdale lounge follows a rigorous three-step protocol to ensure lasting integrity, unmatched shine, and personalized relaxation.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter relative z-10">
      <div class="bg-surface-container-lowest/90 backdrop-blur-sm p-6 rounded-xl shadow-sm flex flex-col justify-between"><div><div class="w-12 h-12 rounded-lg bg-primary-fixed/50 text-primary flex items-center justify-center font-headline-md text-headline-md font-semibold mb-4">01</div><h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Personal Diagnostic</h3><p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">We begin with a careful strand elasticity check, scalp health evaluation, and aesthetic consultation to align with your facial contours, lifestyle, and beauty ambitions.</p></div></div>
      <div class="bg-surface-container-lowest/90 backdrop-blur-sm p-6 rounded-xl shadow-sm flex flex-col justify-between"><div><div class="w-12 h-12 rounded-lg bg-secondary-fixed/50 text-secondary flex items-center justify-center font-headline-md text-headline-md font-semibold mb-4">02</div><h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Authentic Formulations</h3><p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">Only verified genuine product lines enter our bowls—including original Brasil Cacau Keratin, Nutri Care protein infusions, and Italian antioxidant Wine Therapy extracts.</p></div></div>
      <div class="bg-surface-container-lowest/90 backdrop-blur-sm p-6 rounded-xl shadow-sm flex flex-col justify-between"><div><div class="w-12 h-12 rounded-lg bg-tertiary-fixed/60 text-tertiary flex items-center justify-center font-headline-md text-headline-md font-semibold mb-4">03</div><h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Tailored Home Preservation</h3><p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">Your glow should not stay in the salon. We equip you with custom wash regimens, heat styling protection recommendations, and maintenance timelines for sustained brilliance.</p></div></div>
    </div>
  </div>
</section>

<section class="max-w-7xl mx-auto px-5 lg:px-margin pb-20">
  <div class="bg-[#0a291e] text-on-primary rounded-2xl p-8 lg:p-14 relative overflow-hidden shadow-xl">
    <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-primary/40 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 left-10 w-80 h-80 rounded-full bg-secondary-container/20 blur-3xl pointer-events-none"></div>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center relative z-10">
      <div class="lg:col-span-8 space-y-space-md">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface/10 text-secondary-fixed font-label-sm text-label-sm uppercase tracking-wider"><span class="material-symbols-outlined text-[14px]">calendar_today</span><span>Online Bookings Open 24/7</span></div>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-surface tracking-tight">Reserve Your Bespoke Salon Session in Mortdale</h2>
        <p class="font-body-lg text-body-lg text-surface/80 max-w-2xl leading-relaxed">Open 7 days a week{{ !empty($site_data->open_hours) ? ' ('.$site_data->open_hours.')' : '' }}. Walk-ins welcomed where available, but reservations are strongly recommended for dedicated 1-on-1 Australian-certified care.</p>
      </div>
      <div class="lg:col-span-4 flex flex-col gap-3 pt-6 lg:pt-0">
        <a class="w-full text-center bg-secondary-container hover:bg-secondary-fixed text-on-secondary-container px-6 py-4 rounded font-label-lg text-label-lg uppercase tracking-wider font-semibold shadow-md transition-all duration-200" href="{{ route('appointment') }}">Book Appointment Online</a>
        @if(!empty($site_data->tel_no))<a class="w-full text-center bg-surface/10 hover:bg-surface/20 text-surface px-6 py-3.5 rounded font-label-md text-label-md uppercase tracking-wider transition-colors flex items-center justify-center gap-2" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}"><span class="material-symbols-outlined text-[18px]">call</span><span>Call {{ $site_data->tel_no }}</span></a>@endif
      </div>
    </div>
  </div>
</section>

<script>
function filterCategory(category){
  const hair=document.getElementById('hair-section');
  const beauty=document.getElementById('beauty-section');
  const buttons=document.querySelectorAll('.category-btn');
  buttons.forEach(btn=>{btn.classList.remove('bg-primary','text-on-primary','shadow-sm');btn.classList.add('bg-surface-container-lowest','text-on-surface-variant');});
  const activeBtn=document.getElementById('btn-'+category);
  if(activeBtn){activeBtn.classList.remove('bg-surface-container-lowest','text-on-surface-variant');activeBtn.classList.add('bg-primary','text-on-primary','shadow-sm');}
  if(category==='all'){hair.style.display='block';beauty.style.display='block';}
  else if(category==='hair'){hair.style.display='block';beauty.style.display='none';hair.scrollIntoView({behavior:'smooth'});}
  else {hair.style.display='none';beauty.style.display='block';beauty.scrollIntoView({behavior:'smooth'});}
}
</script>
</div>
@endsection
