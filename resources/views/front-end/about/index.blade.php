@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'About'])
@section('content')
@php
  $heroImage = ($model && $model->bgimage) ? asset('uploads/Page/bg/'.$model->bgimage) : (($model && $model->image) ? asset('uploads/Page/thumbnail/'.$model->image) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuDrr4-0tZUtelBIqT_MIXjMOIzbqUqEvNpuMY8qhuKMzGvHY29jqQhyAV8F4dCS8ZRolSERlSmSOJI_ODgv373QccH2sDEq8RuziROJlCwIBFC4NGducz1ti1bQ5-pMKAKl8sMPSK9dYnaXjfNnkOPA9fmJHuowFCjvXs5V_G7Kr0Jun4lYq18rYoletLRDP64BmT8i-vdRj9x5ILf45kmIQy6lAn4sdANZnHdOxBnv');
  $aboutImage = ($model && $model->image) ? asset('uploads/Page/thumbnail/'.$model->image) : $heroImage;
@endphp
<div class="flex flex-col w-full">
<!-- Section 1: Editorial Page Hero -->
<section class="relative w-full overflow-hidden bg-surface py-space-xl lg:py-28">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="flex flex-col items-start space-y-space-sm mb-space-lg">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-high text-primary font-label-md text-label-md tracking-wider">
        <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
        OUR STORY &amp; PHILOSOPHY
      </div>
      <h1 class="font-headline-xl-mobile lg:text-headline-xl text-primary max-w-4xl tracking-tight">
        Crafting Beauty &amp; Confidence with Mindful Artistry
      </h1>
      <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mt-space-xs">
        A tranquil sanctuary in Mortdale, Sydney, where personalized care, Australian-certified expertise, and genuine salon-grade formulations come together in seamless harmony.
      </p>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-stretch mt-space-lg">
      <div class="lg:col-span-8 relative rounded-xl overflow-hidden shadow-xl bg-surface-container-low min-h-[380px] lg:min-h-[460px] group">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="RB Hair & Beauty Lounge interior" src="{{ $heroImage }}"/>
        <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/80 via-inverse-surface/20 to-transparent flex flex-col justify-end p-space-lg">
          <span class="font-label-sm text-label-sm uppercase text-secondary-fixed tracking-widest mb-1">Mortdale, Sydney</span>
          <p class="font-headline-sm text-headline-sm text-on-primary font-light italic max-w-lg">
            "Every strand treated with reverence, every client received as cherished family."
          </p>
        </div>
      </div>
      <div class="lg:col-span-4 flex flex-col justify-between gap-space-md">
        <div class="p-space-lg rounded-xl bg-surface-container-low shadow-sm flex flex-col justify-between">
          <div class="flex items-center justify-between mb-space-sm">
            <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-semibold">Accessibility</span>
            <span class="material-symbols-outlined text-primary text-[22px]">calendar_today</span>
          </div>
          <div>
            <span class="font-headline-lg-mobile lg:text-headline-lg text-primary block">7 Days</span>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Open {{ $site_data->open_hours ?? 'Monday to Sunday, 9:30 AM to 6:30 PM' }} for effortless pampering.</p>
          </div>
        </div>
        <div class="p-space-lg rounded-xl bg-surface-container-low shadow-sm flex flex-col justify-between">
          <div class="flex items-center justify-between mb-space-sm">
            <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-semibold">Excellence</span>
            <span class="material-symbols-outlined text-primary text-[22px]">verified</span>
          </div>
          <div>
            <span class="font-headline-lg-mobile lg:text-headline-lg text-primary block">100% Certified</span>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $site_data->cert_title ?? 'Australian certified hairdressers and senior dermal aestheticians.' }}</p>
          </div>
        </div>
        <div class="p-space-lg rounded-xl bg-surface-container-low shadow-sm flex flex-col justify-between">
          <div class="flex items-center justify-between mb-space-sm">
            <span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-semibold">Trust &amp; Community</span>
            <span class="material-symbols-outlined text-primary text-[22px]">favorite</span>
          </div>
          <div>
            <span class="font-headline-lg-mobile lg:text-headline-lg text-primary block">3,500+</span>
            <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Beloved local Sydney clients and glowing 5-star Google community reviews.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Section 2: The Founders' Journey & Vision -->
<section class="w-full bg-surface-container-low py-space-xl lg:py-24">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="flex items-center gap-space-sm mb-space-xs">
      <span class="font-label-sm text-label-sm text-secondary font-semibold tracking-widest uppercase">01 / The Founders</span>
      <div class="h-[1px] w-12 bg-secondary/40"></div>
    </div>
    <h2 class="font-headline-lg-mobile lg:text-headline-lg text-primary mb-space-lg max-w-2xl">
      Meet the Visionaries Behind RB Hair &amp; Beauty Lounge
    </h2>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
      <div class="lg:col-span-5 relative">
        <div class="relative z-10 rounded-xl overflow-hidden shadow-xl bg-surface">
          <img class="w-full h-[480px] object-cover" alt="Mausami Rajbhandari Piya and Sandesh Rajbhandari" src="{{ $aboutImage }}"/>
        </div>
        <div class="absolute -bottom-4 -right-4 w-full h-full rounded-xl bg-secondary-container/20 -z-0"></div>
        <div class="absolute bottom-6 left-6 z-20 bg-surface/95 backdrop-blur-md px-space-md py-3 rounded-lg shadow-md flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-on-primary">
            <span class="material-symbols-outlined text-[20px]">workspace_premium</span>
          </div>
          <div>
            <span class="font-label-md text-label-md text-primary block uppercase">Mausami &amp; Sandesh</span>
            <span class="font-body-sm text-body-sm text-on-surface-variant">Founders &amp; Master Directors</span>
          </div>
        </div>
      </div>
      <div class="lg:col-span-7 space-y-space-md lg:pl-space-md">
        <div class="font-body-lg text-body-lg text-on-surface leading-relaxed prose max-w-none">
          {!! $model->content ?? '<p>Rooted in a profound passion for authentic hair artistry and holistic personal care, <strong class="text-primary font-semibold">Mausami Rajbhandari Piya</strong> and <strong class="text-primary font-semibold">Sandesh Rajbhandari</strong> founded RB Hair &amp; Beauty Lounge with an uncompromising commitment: to bring a deeply caring, family-like hospitality combined with elevated international salon benchmarks to Mortdale.</p>' !!}
        </div>
        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
          Witnessing how often the salon experience felt transactional or hurried in Sydney, Mausami and Sandesh envisioned a sanctuary where consultation is never rushed. Each guest is warmly welcomed with genuine care, given dedicated diagnostic attention, and guided through bespoke transformations tailored to individual lifestyle, skin tone, and hair textures.
        </p>
        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
          Under their stewardship, RB Hair &amp; Beauty Lounge has grown into a cherished destination—renowned equally for its intricate dimensional foil work, world-class smoothing protocols, and restorative facial therapies.
        </p>
        <div class="p-space-lg rounded-xl bg-surface-container shadow-sm relative overflow-hidden mt-space-lg">
          <span class="material-symbols-outlined text-secondary/30 text-5xl absolute -top-2 -left-2 select-none pointer-events-none">format_quote</span>
          <blockquote class="font-headline-sm text-headline-sm text-primary italic relative z-10 mb-space-sm pl-space-sm">
            "Beauty is not a routine; it is an uplifting experience of feeling pampered, heard, and completely renewed."
          </blockquote>
          <div class="flex items-center gap-2 pl-space-sm">
            <div class="w-6 h-[2px] bg-secondary"></div>
            <span class="font-label-md text-label-md uppercase tracking-wider text-secondary font-semibold">
              Mausami Rajbhandari Piya &amp; Sandesh Rajbhandari
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Section 3: Core Pillars & Philosophy -->
<section class="w-full bg-surface py-space-xl lg:py-24">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="text-center max-w-2xl mx-auto mb-space-xl">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-high text-primary font-label-md text-label-md tracking-wider mb-space-xs">
        <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
        02 / SALON PRINCIPLES
      </div>
      <h2 class="font-headline-lg-mobile lg:text-headline-lg text-primary tracking-tight">The RB Standard of Care</h2>
      <p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">Our four foundational promises ensure every moment spent in our lounge leaves you deeply refreshed and radiantly confident.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
      <div class="p-space-lg rounded-xl bg-surface-container shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-lg bg-primary-container text-on-primary flex items-center justify-center mb-space-md shadow-sm"><span class="material-symbols-outlined text-2xl">license</span></div>
          <h3 class="font-headline-sm text-headline-sm text-primary mb-space-xs">Australian Certified Artistry</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">Every hairdresser and dermal therapist on our team holds Australian qualifications, ensuring precision scissor craft, nuanced color theory, and advanced hygienic application across all sessions.</p>
        </div>
        <div class="pt-space-md mt-space-md border-t border-outline-variant/30 flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check_circle</span><span class="font-label-sm text-label-sm text-primary font-semibold">Senior Stylists on Site</span></div>
      </div>
      <div class="p-space-lg rounded-xl bg-surface-container shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center mb-space-md shadow-sm"><span class="material-symbols-outlined text-2xl">spa</span></div>
          <h3 class="font-headline-sm text-headline-sm text-primary mb-space-xs">Authentic &amp; Genuine Formulations</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">We exclusively use proven, authentic luxury formulations—including Brasil Cacau Keratin, Nutri Care restorative masks, and Wine Therapy Hydra Serums to guarantee luminous, damage-free outcomes.</p>
        </div>
        <div class="pt-space-md mt-space-md border-t border-outline-variant/30 flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check_circle</span><span class="font-label-sm text-label-sm text-primary font-semibold">Zero Compromise on Quality</span></div>
      </div>
      <div class="p-space-lg rounded-xl bg-surface-container shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-lg bg-primary text-on-primary flex items-center justify-center mb-space-md shadow-sm"><span class="material-symbols-outlined text-2xl">chair</span></div>
          <h3 class="font-headline-sm text-headline-sm text-primary mb-space-xs">A Relaxing, Unhurried Sanctuary</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">Step away from the suburban bustle into a calming botanical haven. Enjoy soothing herbal teas, plush ergonomic reclining basins, and attentive stylists dedicated entirely to your consultation.</p>
        </div>
        <div class="pt-space-md mt-space-md border-t border-outline-variant/30 flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check_circle</span><span class="font-label-sm text-label-sm text-primary font-semibold">Dedicated 1-on-1 Focus</span></div>
      </div>
      <div class="p-space-lg rounded-xl bg-surface-container shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col justify-between">
        <div>
          <div class="w-12 h-12 rounded-lg bg-secondary text-on-secondary flex items-center justify-center mb-space-md shadow-sm"><span class="material-symbols-outlined text-2xl">auto_fix_high</span></div>
          <h3 class="font-headline-sm text-headline-sm text-primary mb-space-xs">Integrated Hair &amp; Beauty</h3>
          <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">A unified destination for comprehensive self-care: from precision Japanese straightening and balayage to delicate facial threading, henna tints, and rejuvenating Ayurvedic head rituals.</p>
        </div>
        <div class="pt-space-md mt-space-md border-t border-outline-variant/30 flex items-center gap-2"><span class="material-symbols-outlined text-secondary text-sm">check_circle</span><span class="font-label-sm text-label-sm text-primary font-semibold">Full Rituals Under One Roof</span></div>
      </div>
    </div>
  </div>
</section>

<!-- Section 4: Inside the Salon Sanctuary & Mortdale Experience -->
<section class="w-full bg-surface-container-low py-space-xl lg:py-24">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-space-xl gap-space-md">
      <div>
        <div class="flex items-center gap-space-sm mb-space-xs">
          <span class="font-label-sm text-label-sm text-secondary font-semibold tracking-widest uppercase">03 / The Atmosphere</span>
          <div class="h-[1px] w-12 bg-secondary/40"></div>
        </div>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-primary tracking-tight">Designed for Tranquility &amp; Rejuvenation</h2>
      </div>
      <p class="font-body-md text-body-md text-on-surface-variant max-w-md">A sun-drenched, botanical retreat nestled on Morts Road, engineered intentionally for calm minds and flawless transformations.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
      <div class="md:col-span-7 rounded-xl overflow-hidden shadow-md group relative min-h-[340px]">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Salon styling stations" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDT5wF145GwC_WImkhrrsq1TZwW4D1PYLpvbkPj0PPhd9nDpy8SKwQdF0ew78XSRpY03QbzRnkhIRY71OkeZw_hIlB22p6TcjBLltPyKuuTSDJYiFMlhFwRhLRQ4mP1kUBdyMnKyTuwfUkQwmwDfJjH28D7VyYLWGk2XFkRUDo2mbZ4cd_QT-CGFDy_1G6yBgz_ICJYA0hnFRXkESKtD0NeT7KVUJdCKQ5aDwI8TMuT"/>
        <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/60 via-transparent to-transparent flex items-end p-space-md"><span class="font-label-md text-label-md text-on-primary tracking-wide">Styling Suites &amp; Custom Mirror Consoles</span></div>
      </div>
      <div class="md:col-span-5 rounded-xl overflow-hidden shadow-md group relative min-h-[340px]">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Hair washing basin area" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDWvBajA1GV3t0HmFQV4gaIPiLhp3BdDTKD92LCzkT7x1iS414Bxlv5pNWQWJYlWtXbbv1IRNXo5AGKwIKUVZh1Hm-Gy2l6dLIayl0AI9jCr-jfFmgD3y_dIPq3iBcq30RYxAKYLXrCnjl_zb523vNXD9f6Qug-SSJ_rw60Ku2lnhVsyskaIIkWIlXmogYJGLqwmmVggsWKIfeIFkUl8ZA10QlITV1xfPyMzoSs34Qu"/>
        <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/60 via-transparent to-transparent flex items-end p-space-md"><span class="font-label-md text-label-md text-on-primary tracking-wide">Hydro-Therapy &amp; Scalp Ritual Basins</span></div>
      </div>
      <div class="md:col-span-4 rounded-xl overflow-hidden shadow-md group relative min-h-[240px]">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Luxury hair care products" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDgkxK5z6Vd9cBWF-7nibR7MT6EW6pE3x7ghiXN-d-C_WVbBkqg-Sbmc1F8R0u0CXeFvwAGXlOVv7FJoGPbXYP_-rRcn23z6Vu8GT7W2TG3BSDLpfvRgxJf35P-4WkZ6TnHZ9Bt3crPEc-crv-Mh6eyq8rUT4uhlb2SSV7Ysa8-GYEahbDVDsp11szRkGuhx1P1bHUEBpxnBQdSa27ioLFWecgVsU66bMH9A9CfvDlk"/>
        <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/60 via-transparent to-transparent flex items-end p-space-md"><span class="font-label-sm text-label-sm text-on-primary tracking-wide">Curated Authentic Product Bar</span></div>
      </div>
      <div class="md:col-span-4 rounded-xl overflow-hidden shadow-md group relative min-h-[240px]">
        <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Salon reception" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDeygMiHFhoHNJ7CR7OqffdrcTe9MtMe6JL33AvIRE5iijyW1Rmhf40NFpq1xDyKQWxbeCLN8RHG9F1Ik6ukcUWoM1rVwyVM9c_TGZaJUevr34gcmZc72YWkBDhOptEj_-qcZeKg-zTUyF3emm6ZGjn038t2S8sB5d3u-Q6_csBwufEtjw_D8z28RD8P17F9v7TkTzWQ6Jp-6W333hDCoXuijzEgg2P-SfMyJiYL12a"/>
        <div class="absolute inset-0 bg-gradient-to-t from-inverse-surface/60 via-transparent to-transparent flex items-end p-space-md"><span class="font-label-sm text-label-sm text-on-primary tracking-wide">Welcome &amp; Consultation Lounge</span></div>
      </div>
      <div class="md:col-span-4 rounded-xl bg-surface p-space-lg shadow-md flex flex-col justify-between">
        <div>
          <div class="flex items-center gap-space-sm mb-space-sm">
            <div class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center"><span class="material-symbols-outlined text-[18px]">local_parking</span></div>
            <span class="font-label-md text-label-md text-secondary uppercase font-semibold">Mortdale Convenience</span>
          </div>
          <h4 class="font-headline-sm text-headline-sm text-primary mb-space-xs">Prime Location &amp; Easy Access</h4>
          <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">Situated directly opposite the <strong>IGA Car Park</strong> on Morts Road with effortless two-hour complimentary parking, easy pram/wheelchair accessibility, and just a 2-minute stroll from Mortdale Railway Station.</p>
        </div>
        <div class="pt-space-sm flex items-center justify-between text-primary font-label-md text-label-md">
          <span>{{ $site_data->address ?? 'Shop 3/46 Morts Rd, Mortdale' }}</span>
          <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Section 5: Real Client Voices & Testimonials -->
<section class="w-full bg-surface py-space-xl lg:py-24">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="flex items-center gap-space-sm mb-space-xs">
      <span class="font-label-sm text-label-sm text-secondary font-semibold tracking-widest uppercase">04 / Client Stories</span>
      <div class="h-[1px] w-12 bg-secondary/40"></div>
    </div>
    <h2 class="font-headline-lg-mobile lg:text-headline-lg text-primary mb-space-xl max-w-xl">Words of Warmth from Our Sydney Guests</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
      <div class="p-space-lg rounded-xl bg-surface-container-low shadow-sm flex flex-col justify-between">
        <div>
          <div class="flex items-center gap-1 text-secondary mb-space-md">
            @for($s=0;$s<5;$s++)<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>@endfor
          </div>
          <p class="font-headline-sm text-headline-sm text-on-surface font-light italic leading-relaxed mb-space-md">"Brilliant and professional services. Not only the services are affordable but you feel you're well listened to and taken care of. Mausami and her team genuinely care about hair health."</p>
        </div>
        <div class="flex items-center gap-3 pt-space-md border-t border-outline-variant/30">
          <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center font-bold text-sm">MS</div>
          <div><span class="font-label-md text-label-md text-primary block">Maria Shrestha</span><span class="font-body-sm text-body-sm text-on-surface-variant">Mortdale Resident • Regular Client</span></div>
        </div>
      </div>
      <div class="p-space-lg rounded-xl bg-surface-container-low shadow-sm flex flex-col justify-between">
        <div>
          <div class="flex items-center gap-1 text-secondary mb-space-md">
            @for($s=0;$s<5;$s++)<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">star</span>@endfor
          </div>
          <p class="font-headline-sm text-headline-sm text-on-surface font-light italic leading-relaxed mb-space-md">"The experience I had during the sessions was truly family-like. Sandesh and Mausami take all the time needed to consult and understand exactly what you want. Best salon in St George!"</p>
        </div>
        <div class="flex items-center gap-3 pt-space-md border-t border-outline-variant/30">
          <div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-bold text-sm">SS</div>
          <div><span class="font-label-md text-label-md text-primary block">Sumina Shrestha</span><span class="font-body-sm text-body-sm text-on-surface-variant">Balayage &amp; Facial Client</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

@if(isset($team_member) && $team_member->count() > 0)
<section class="w-full bg-surface-container-low py-space-xl lg:py-24">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin">
    <div class="flex items-center gap-space-sm mb-space-xs">
      <span class="font-label-sm text-label-sm text-secondary font-semibold tracking-widest uppercase">05 / Our Team</span>
      <div class="h-[1px] w-12 bg-secondary/40"></div>
    </div>
    <h2 class="font-headline-lg-mobile lg:text-headline-lg text-primary mb-space-xl max-w-2xl">Experienced &amp; Professional Team</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
      @foreach($team_member as $team)
      <div class="bg-surface rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
        @if($team->image)
        <img src="{{asset('uploads/Team/thumbnail/'.$team->image)}}" alt="{{$team->name}}" class="w-full h-72 object-cover">
        @endif
        <div class="p-space-md">
          <h5 class="font-headline-sm text-headline-sm text-primary">{{$team->name}}</h5>
          <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{$team->designation}}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<!-- Section 6: Strong Appointment CTA Banner -->
<section class="w-full bg-[#0a291e] text-on-primary py-space-xl lg:py-20 relative overflow-hidden">
  <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-primary-container/20 blur-3xl pointer-events-none"></div>
  <div class="max-w-7xl mx-auto px-5 lg:px-margin relative z-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
      <div class="lg:col-span-8 space-y-space-sm">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface/10 text-secondary-fixed font-label-md text-label-md tracking-wider">
          <span class="w-1.5 h-1.5 rounded-full bg-secondary-fixed"></span>
          RESERVE YOUR TIME
        </div>
        <h2 class="font-headline-xl-mobile lg:text-headline-xl text-surface tracking-tight">Experience the RB Difference in Mortdale</h2>
        <p class="font-body-lg text-body-lg text-surface/80 max-w-2xl">Whether you seek a subtle refresh, a transformative color journey, or an unhurried afternoon of pure rejuvenation, our chairs are ready for you.</p>
      </div>
      <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-space-sm justify-center lg:items-end">
        <a class="w-full sm:w-auto lg:w-full text-center bg-primary hover:bg-primary-container text-on-primary px-space-lg py-3 rounded font-label-lg text-label-lg uppercase tracking-wider transition-all duration-300 shadow-md hover:shadow-lg flex items-center justify-center gap-2" href="{{ route('appointment') }}">
          <span>Book Appointment Online</span>
          <span class="material-symbols-outlined text-[18px]">calendar_month</span>
        </a>
        @if(!empty($site_data->tel_no))
        <a class="w-full sm:w-auto lg:w-full text-center bg-surface/10 hover:bg-surface/20 text-surface px-space-lg py-3 rounded font-label-lg text-label-lg uppercase tracking-wider transition-all duration-300 flex items-center justify-center gap-2" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}">
          <span class="material-symbols-outlined text-[18px] text-secondary-fixed">call</span>
          <span>{{ $site_data->tel_no }}</span>
        </a>
        @endif
      </div>
    </div>
  </div>
</section>
</div>
@endsection
