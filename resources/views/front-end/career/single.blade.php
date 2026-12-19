@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? ($career->title ?? 'Career')])
@section('content')
@php
  $scCareerSingleHero = $staticContents['career_single']['hero'] ?? null;
  $scCareerSingleApply = $staticContents['career_single']['apply'] ?? null;
  $scCareerSingleAbout = $staticContents['career_single']['about_heading'] ?? null;
  $scCareerSingleReq = $staticContents['career_single']['requirements_heading'] ?? null;
  $scCareerSingleResp = $staticContents['career_single']['responsibilities_heading'] ?? null;
@endphp
<div class="flex flex-col w-full">
  @include('front-end.banner.section', ['page' => 'career_single', 'anchor' => 'page_top'])
  <section class="relative w-full py-14 lg:py-16 border-b border-surface-container-highest overflow-hidden {{ optional($scCareerSingleHero)->imageUrl() ? '' : 'bg-surface-container-low' }}">
    @if(optional($scCareerSingleHero)->imageUrl())
      <img src="{{ $scCareerSingleHero->imageUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
      <div class="absolute inset-0" style="background-color:rgba(251,248,241,{{ (optional($scCareerSingleHero)->settings['bg_opacity'] ?? 45) / 100 }});" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-7xl mx-auto px-6 md:px-10">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[12px] uppercase tracking-wider text-on-surface-variant mb-5">
        <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
        <a class="hover:text-primary transition-colors" href="{{ route('careers.index') }}">Careers</a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
        <span class="text-primary font-semibold">{{ $career->title }}</span>
      </nav>
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">{{ $scCareerSingleHero->eyebrow ?? 'Career Opportunity' }}</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[52px] leading-[1.12] text-primary font-semibold mb-3">{{ $career->title }}</h1>
      @if($career->deadline)<p class="text-[16px] text-on-surface-variant">{{ $scCareerSingleHero->subtitle ?? 'Applications close:' }} <span class="font-semibold text-primary">{{ date('d M Y', strtotime($career->deadline)) }}</span></p>@endif
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20 w-full">
    @if(session()->has('message'))
      <div class="mb-6 p-4 rounded-lg bg-surface-container border border-primary/10 text-primary font-medium flex items-center gap-2">
        <span class="material-symbols-outlined text-primary-container">check_circle</span>
        <span>{{ session()->get('message') }}</span>
      </div>
    @endif
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
      <div class="lg:col-span-7 space-y-8">
        @php
          $careerImg = $career->frontendImageUrl();
          $careerImgFallback = (!empty($career->image) && $careerImg && strpos($careerImg, 'uploads/Career/thumbnail/') !== false) ? $career->frontendImageFallbackUrl() : null;
        @endphp
        @if($careerImg)
          <div class="rounded-2xl overflow-hidden border border-surface-container-highest shadow-sm bg-surface-container">
            <img src="{{ $careerImg }}" alt="{{ $career->title }}" class="w-full h-auto max-h-[420px] object-cover" loading="lazy" @if($careerImgFallback) onerror="this.onerror=null;this.src='{{ $careerImgFallback }}';" @endif>
          </div>
        @endif
        @if($career->content)
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-8">
          <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-4">{{ $scCareerSingleAbout->title ?? 'About the Role' }}</h2>
          <div class="prose max-w-none text-[16px] leading-[1.8] text-on-surface-variant">{!! $career->content !!}</div>
        </div>
        @endif
        @if($career->job_requirements)
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-8">
          <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-4">{{ $scCareerSingleReq->title ?? 'Requirements' }}</h2>
          <div class="prose max-w-none text-[16px] leading-[1.8] text-on-surface-variant">{!! $career->job_requirements !!}</div>
        </div>
        @endif
        @if($career->job_responsibility)
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-8">
          <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-4">{{ $scCareerSingleResp->title ?? 'Responsibilities' }}</h2>
          <div class="prose max-w-none text-[16px] leading-[1.8] text-on-surface-variant">{!! $career->job_responsibility !!}</div>
        </div>
        @endif
      </div>

      <div class="lg:col-span-5">
        <div class="bg-surface-container-lowest p-8 rounded-2xl border border-surface-container-highest shadow-sm sticky top-28">
          <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">{{ $scCareerSingleApply->eyebrow ?? 'Apply Now' }}</span>
          <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-6">{{ $scCareerSingleApply->title ?? 'Submit Your Application' }}</h2>
          <form data-csrf-refresh="1" class="space-y-5" method="post" action="{{ route('career.mail') }}" enctype="multipart/form-data">
            {!! csrf_field() !!}
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="name">Full Name *</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="name" name="name" value="{{ old('name') }}" required type="text">
              <span class="text-red-600 text-sm">{{ $errors->first('name') }}</span>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="email">Email Address *</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="email" name="email" value="{{ old('email') }}" required type="email">
              <span class="text-red-600 text-sm">{{ $errors->first('email') }}</span>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="phone">Contact No. *</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="phone" name="phone" value="{{ old('phone') }}" required type="text">
              <span class="text-red-600 text-sm">{{ $errors->first('phone') }}</span>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="address">Address *</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="address" name="address" value="{{ old('address') }}" required type="text">
              <span class="text-red-600 text-sm">{{ $errors->first('address') }}</span>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2">CV / Resume (Optional)</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" type="file" name="cv" accept=".pdf,.doc,.docx">
              <span class="text-red-600 text-sm">{{ $errors->first('cv') }}</span>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="captcha">Verification Code</label>
              @include('front-end.partials.captcha')
              <div class="mt-2"><input type="text" id="captcha" name="captcha" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" placeholder="Enter the code above" autocomplete="off"></div>
              <span class="text-red-600 text-sm">{{ $errors->first('captcha') }}</span>
            </div>
            <button class="w-full bg-primary text-on-primary hover:bg-primary-container py-4 text-[13px] uppercase tracking-wider font-semibold transition-colors rounded-lg shadow-sm" type="submit">Submit Application</button>
          </form>
          <p class="text-[12px] text-on-surface-variant mt-4 text-center">All enquiries are handled confidentially by Mausami &amp; Sandesh.</p>
        </div>
      </div>
    </div>
  </section>
  @include('front-end.banner.section', ['page' => 'career_single', 'anchor' => 'page_bottom'])
</div>
@endsection
