@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Careers'])
@section('content')
@php
  $careerItems = collect($careers ?? []);
  $scCareersHero = $staticContents['careers']['hero'] ?? null;
  $scCareersListings = $staticContents['careers']['listings'] ?? null;
  $scCareersApply = $staticContents['careers']['apply'] ?? null;
  $scCareersPoints = optional($scCareersHero)->settings['points'] ?? [
      ['title' => 'Paid Training', 'text' => 'Colour & Keratin skills'],
      ['title' => 'Flexible Hours', 'text' => 'Full-time & part-time'],
      ['title' => 'Above-Award Pay', 'text' => 'Plus product bonuses'],
  ];
@endphp
<div class="flex flex-col w-full">
  @include('front-end.banner.section', ['page' => 'careers', 'anchor' => 'page_top'])
  <!-- Editorial Culture Split -->
  <section class="relative w-full py-16 lg:py-24 border-b border-surface-container-highest overflow-hidden {{ optional($scCareersHero)->imageUrl() ? '' : 'bg-surface-container-low' }}">
    @if(optional($scCareersHero)->imageUrl())
      <img src="{{ $scCareersHero->imageUrl() }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover">
      <div class="absolute inset-0 bg-surface-container-low/80" aria-hidden="true"></div>
    @endif
    <div class="relative max-w-7xl mx-auto px-6 md:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
      <div class="lg:col-span-6">
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">{{ $scCareersHero->eyebrow ?? 'Careers' }}</span>
        <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold mb-6">
          {{ $scCareersHero->title ?? 'Join Our Friendly Mortdale Team' }}
        </h1>
        <p class="text-[18px] leading-[1.65] text-on-surface-variant mb-6">
          {{ $scCareersHero->subtitle ?? 'Run by Mausami & Sandesh, our salon offers a warm team culture, paid training, flexible hours, and above-award pay.' }}
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
          @foreach($scCareersPoints as $point)
          <div class="bg-surface-container-lowest p-4 rounded-xl border border-surface-container-highest">
            <span class="text-[13px] font-semibold text-primary block">{{ $point['title'] ?? '' }}</span>
            <span class="text-[13px] text-on-surface-variant">{{ $point['text'] ?? '' }}</span>
          </div>
          @endforeach
        </div>
        <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-8 py-4 text-[13px] uppercase tracking-wider font-semibold transition-colors rounded shadow-sm" href="{{ \Illuminate\Support\Str::startsWith($scCareersHero->button_link ?? '', '#') ? $scCareersHero->button_link : url($scCareersHero->button_link ?? '#open-roles') }}">{{ $scCareersHero->button_text ?? 'View Open Roles' }}</a>
      </div>
      <div class="lg:col-span-6">
        <div class="aspect-[4/3] overflow-hidden rounded-2xl bg-surface-container shadow-lg">
          @php
            $teamImgSrc = null;
            $teamImgFallback = null;
            if (file_exists(public_path('uploads/Career/career-team.jpg'))) {
                $teamImgSrc = asset('uploads/Career/career-team.jpg');
            } elseif (file_exists(public_path('uploads/Gallery/thumbnail/IMG_5036_1691726369.jpeg'))) {
                $teamImgSrc = asset('uploads/Gallery/thumbnail/IMG_5036_1691726369.jpeg');
                $teamImgFallback = asset('uploads/Gallery/IMG_5036_1691726369.jpeg');
            } elseif (!empty($career_bg->bgimage) && file_exists(public_path('uploads/Page/bg/' . $career_bg->bgimage))) {
                $teamImgSrc = asset('uploads/Page/bg/' . $career_bg->bgimage);
            } elseif (!empty($career_bg->image) && file_exists(public_path('uploads/Page/thumbnail/' . $career_bg->image))) {
                $teamImgSrc = asset('uploads/Page/thumbnail/' . $career_bg->image);
                $teamImgFallback = asset('uploads/Page/' . $career_bg->image);
            } elseif (!empty($career_bg->image) && file_exists(public_path('uploads/Page/' . $career_bg->image))) {
                $teamImgSrc = asset('uploads/Page/' . $career_bg->image);
            }
          @endphp
          @if($teamImgSrc)
            <img alt="RB Hair &amp; Beauty Lounge team" class="w-full h-full object-cover" src="{{ $teamImgSrc }}" @if($teamImgFallback) onerror="this.onerror=null;this.src='{{ $teamImgFallback }}';" @endif>
          @endif
        </div>
      </div>
    </div>
  </section>

  @include('front-end.banner.section', ['page' => 'careers', 'anchor' => 'after_intro'])
  <!-- Open Positions -->
  <section class="w-full py-16 lg:py-20 bg-surface" id="open-roles">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <div class="mb-12">
              <p class="rb-eyebrow">{{ $scCareersListings->eyebrow ?? 'Now Hiring' }}</p>

        <h2 class="font-headline-lg text-[36px] text-primary font-semibold">{{ $scCareersListings->title ?? 'Open Positions' }}</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        @forelse($careerItems as $career)
          @php
            $catTitle = optional(\App\Helpers\TreeHelper::getCareerCategory($career->category_id))->title ?: 'Open Role';
            $careerImg = $career->frontendImageUrl();
            $careerImgFallback = (!empty($career->image) && $careerImg && strpos($careerImg, 'uploads/Career/thumbnail/') !== false) ? $career->frontendImageFallbackUrl() : null;
          @endphp
          <article class="bg-surface-container-lowest rounded-xl border border-surface-container-highest shadow-sm overflow-hidden flex flex-col">
            @if($careerImg)
              <a href="{{ route('career-single', $career->slug) }}" class="block aspect-[16/9] overflow-hidden bg-surface-container">
                <img src="{{ $careerImg }}" alt="{{ $career->title }}" class="w-full h-full object-cover transition-transform duration-700 hover:scale-[1.03]" loading="lazy" @if($careerImgFallback) onerror="this.onerror=null;this.src='{{ $careerImgFallback }}';" @endif>
              </a>
            @endif
            <div class="p-8 flex flex-col justify-between flex-1">
              <div>
                <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">{{ $catTitle }}</span>
                <h3 class="font-headline-md text-[26px] text-primary font-semibold mb-3">{{ $career->title }}</h3>
                <p class="text-[16px] leading-[1.65] text-on-surface-variant mb-6">{{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($career->content ?? $career->job_requirements ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 180) }}</p>
                @if($career->deadline)
                  <p class="text-[13px] text-on-surface-variant mb-4">Apply by {{ date('d M Y', strtotime($career->deadline)) }}</p>
                @endif
              </div>
              <div class="flex items-center gap-4">
                <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-6 py-3 text-[13px] uppercase tracking-wider font-semibold rounded transition-colors" href="{{ route('career-single', $career->slug) }}">View &amp; Apply</a>
                <a class="text-[13px] uppercase tracking-wider font-semibold text-primary hover:text-primary-container transition-colors" href="#apply-section">Quick Apply</a>
              </div>
            </div>
          </article>
        @empty
          <div class="md:col-span-2 bg-surface-container-lowest rounded-xl border border-surface-container-highest p-10 text-center">
            <h3 class="font-headline-md text-[26px] text-primary font-semibold mb-2">No Open Positions Right Now</h3>
            <p class="text-[16px] text-on-surface-variant">We’re always happy to hear from passionate hair and beauty professionals. Send a general application below.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Application Form -->
  @include('front-end.banner.section', ['page' => 'careers', 'anchor' => 'after_listings'])
  <section class="w-full py-16 lg:py-20 bg-surface-container-low border-t border-surface-container-highest" id="apply-section">
    <div class="max-w-3xl mx-auto px-6 md:px-10">
      <div class="bg-surface-container-lowest p-8 lg:p-12 rounded-2xl border border-surface-container-highest shadow-sm">
        <div class="text-center mb-10">
                        <p class="rb-eyebrow">{{ $scCareersApply->eyebrow ?? 'Confidential Application' }}</p>

          <h2 class="font-headline-lg text-[36px] text-primary font-semibold mb-3">{{ $scCareersApply->title ?? 'Start a Conversation' }}</h2>
          <p class="text-[16px] text-on-surface-variant">{{ $scCareersApply->subtitle ?? 'All enquiries are reviewed personally by Mausami & Sandesh in strict confidence.' }}</p>
        </div>
        @if(session()->has('message'))
          <div class="mb-6 p-4 rounded-lg bg-surface-container border border-primary/10 text-primary font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-primary-container">check_circle</span>
            <span>{{ session()->get('message') }}</span>
          </div>
        @endif
        @if(session()->has('error'))
          <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-700 font-medium flex items-center gap-2">
            <span class="material-symbols-outlined text-red-500">error</span>
            <span>{{ session()->get('error') }}</span>
          </div>
        @endif
        <form data-csrf-refresh="1" class="space-y-6" method="post" action="{{ route('career.mail') }}" enctype="multipart/form-data">
          {!! csrf_field() !!}
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="applicantName">Full Name *</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="applicantName" name="name" value="{{ old('name') }}" placeholder="Your full name" required type="text">
              <span class="text-red-600 text-sm">{{ $errors->first('name') }}</span>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="applicantEmail">Email Address *</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="applicantEmail" name="email" value="{{ old('email') }}" placeholder="you@example.com" required type="email">
              <span class="text-red-600 text-sm">{{ $errors->first('email') }}</span>
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="applicantPhone">Phone Number *</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="applicantPhone" name="phone" value="{{ old('phone') }}" placeholder="0400 000 000" required type="text">
              <span class="text-red-600 text-sm">{{ $errors->first('phone') }}</span>
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="applicantAddress">Address *</label>
              <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] text-on-surface focus:border-primary focus:outline-none" id="applicantAddress" name="address" value="{{ old('address') }}" placeholder="Your suburb/city" required type="text">
              <span class="text-red-600 text-sm">{{ $errors->first('address') }}</span>
            </div>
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
      </div>
    </div>
  </section>
  @include('front-end.banner.section', ['page' => 'careers', 'anchor' => 'page_bottom'])
</div>
@endsection
