@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Careers'])
@section('content')
@php
  $careerItems = collect($careers ?? []);
  $careerCats = $careerItems->map(fn($c) => optional(\App\Helpers\TreeHelper::getCareerCategory($c->category_id))->title)->filter()->unique()->values();
@endphp
<div class="flex flex-col w-full">
  <section class="relative w-full bg-surface-container-low px-5 lg:px-margin py-space-xl overflow-hidden">
    <div class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
    <div class="absolute left-1/3 -bottom-20 w-80 h-80 rounded-full bg-secondary-container/15 blur-2xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto relative z-10">
      <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider mb-space-md">
        <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
        <span class="text-outline-variant">/</span>
        <span class="text-primary font-semibold">Careers</span>
      </nav>
      <div class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-full bg-surface-container-highest text-primary font-label-sm text-label-sm uppercase tracking-widest mb-space-md shadow-sm">
        <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Atelier Careers &amp; Artisan Opportunities
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-end mb-space-xl">
        <div class="lg:col-span-8">
          <h1 class="font-headline-xl-mobile lg:text-headline-xl text-on-surface tracking-tight leading-tight">Elevate Your Craft in a Sanctuary of Mindful <span class="italic font-normal text-primary">Artistry</span></h1>
        </div>
        <div class="lg:col-span-4">
          <p class="font-body-md text-body-md text-on-surface-variant">We are expanding our Mortdale team of passionate hair stylists, colourists, and beauty artisans. Flourish in an unhurried, supportive environment dedicated to continuous education, client reverence, and genuine work-life balance.</p>
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
        <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-sm"><div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-primary shrink-0"><span class="material-symbols-outlined text-[20px]">timer_pause</span></div><div><h4 class="font-label-md text-label-md uppercase text-on-surface tracking-wider">Unhurried 1-on-1</h4><p class="font-body-sm text-body-sm text-on-surface-variant">Mindful appointment cadence</p></div></div>
        <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-sm"><div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-primary shrink-0"><span class="material-symbols-outlined text-[20px]">school</span></div><div><h4 class="font-label-md text-label-md uppercase text-on-surface tracking-wider">Masterclass Growth</h4><p class="font-body-sm text-body-sm text-on-surface-variant">Continuous learning culture</p></div></div>
        <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-sm"><div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-secondary shrink-0"><span class="material-symbols-outlined text-[20px]">payments</span></div><div><h4 class="font-label-md text-label-md uppercase text-on-surface tracking-wider">Rewarding Packages</h4><p class="font-body-sm text-body-sm text-on-surface-variant">Transparent compensation</p></div></div>
        <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-sm"><div class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center text-primary shrink-0"><span class="material-symbols-outlined text-[20px]">nature_people</span></div><div><h4 class="font-label-md text-label-md uppercase text-on-surface tracking-wider">Supportive Team</h4><p class="font-body-sm text-body-sm text-on-surface-variant">Warm family culture</p></div></div>
      </div>
    </div>
  </section>

  <section class="w-full bg-surface px-5 lg:px-margin py-space-xl" id="open-roles">
    <div class="max-w-7xl mx-auto">
      <div class="text-center max-w-2xl mx-auto mb-space-lg">
        <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary font-semibold">Current Opportunities</span>
        <h2 class="font-headline-lg-mobile lg:text-headline-lg text-on-surface mt-1">Open Atelier Positions</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mt-2">Select a role to review responsibilities and apply directly to our leadership team.</p>
      </div>

      @if($careerCats->count() > 0)
      <div class="flex flex-wrap items-center justify-center gap-space-sm mb-space-xl" id="role-filters">
        <button class="role-filter-btn px-space-md py-space-xs rounded-full font-label-md text-label-md uppercase tracking-wider bg-primary text-on-primary shadow-sm transition-all" data-category="all" type="button">All Roles ({{ $careerItems->count() }})</button>
        @foreach($careerCats as $cat)
          @php $catKey = \Illuminate\Support\Str::slug($cat); @endphp
          <button class="role-filter-btn px-space-md py-space-xs rounded-full font-label-md text-label-md uppercase tracking-wider bg-surface-container-high text-on-surface-variant hover:text-primary hover:bg-surface-container-highest transition-all" data-category="{{ $catKey }}" type="button">{{ $cat }}</button>
        @endforeach
      </div>
      @endif

      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter" id="roles-grid">
        @forelse($careerItems as $career)
          @php
            $catTitle = optional(\App\Helpers\TreeHelper::getCareerCategory($career->category_id))->title ?: 'General';
            $catKey = \Illuminate\Support\Str::slug($catTitle);
          @endphp
          <div class="role-card bg-surface-container-low rounded-xl p-space-lg flex flex-col justify-between shadow-sm hover:shadow-md transition-shadow" data-category="{{ $catKey }}">
            <div>
              <div class="flex flex-wrap items-center justify-between gap-space-xs mb-space-sm">
                <span class="px-space-sm py-0.5 rounded-full bg-surface-container-highest text-primary font-label-sm text-label-sm uppercase tracking-wider">{{ $catTitle }}</span>
                @if($career->deadline)
                  <span class="font-label-sm text-label-sm text-secondary font-semibold uppercase tracking-wider">Deadline {{ date('d M Y', strtotime($career->deadline)) }}</span>
                @endif
              </div>
              <h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold mb-space-xs">{{ $career->title }}</h3>
              <div class="flex flex-wrap items-center gap-space-xs mb-space-md">
                <span class="px-2 py-0.5 rounded bg-surface-container-lowest text-on-surface-variant font-label-sm text-label-sm uppercase">Mortdale, Sydney</span>
                <span class="px-2 py-0.5 rounded bg-surface-container-lowest text-primary font-label-sm text-label-sm uppercase font-semibold">Open Position</span>
              </div>
              <div class="space-y-space-sm mb-space-md text-on-surface-variant font-body-sm text-body-sm">
                <p>{{ \Illuminate\Support\Str::limit(strip_tags($career->content ?? $career->job_requirements ?? ''), 180) }}</p>
              </div>
            </div>
            <div class="pt-space-md flex items-center justify-between">
              <span class="text-on-surface-variant font-label-sm text-label-sm uppercase flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">work</span> Career Opportunity</span>
              <a class="bg-primary text-on-primary hover:bg-primary-container px-space-md py-space-sm rounded font-label-lg text-label-lg uppercase tracking-wider shadow-sm transition-all flex items-center gap-1" href="{{ route('career-single', $career->slug) }}">View Role &amp; Apply <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
            </div>
          </div>
        @empty
          <div class="md:col-span-2 bg-surface-container-lowest rounded-2xl p-space-xl text-center shadow-sm">
            <h3 class="font-headline-md text-primary">No Open Positions Right Now</h3>
            <p class="font-body-md text-on-surface-variant mt-space-sm">We’re always happy to hear from passionate artisans. Send us a general expression of interest below.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <section class="w-full bg-surface px-5 lg:px-margin py-space-xl" id="apply-section">
    <div class="max-w-7xl mx-auto">
      <div class="bg-surface-container-low rounded-xl shadow-md overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-5 p-space-lg lg:p-space-xl flex flex-col justify-between bg-surface-container">
          <div>
            <div class="inline-flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-surface-container-highest text-primary font-label-sm text-label-sm uppercase tracking-wider mb-space-md"><span class="material-symbols-outlined text-[16px]">lock</span> 100% Salon Confidentiality</div>
            <h3 class="font-headline-md text-headline-md text-on-surface mb-space-md">Ready to Join Our Mortdale Sanctuary?</h3>
            <p class="font-body-md text-body-md text-on-surface-variant mb-space-lg leading-relaxed">Whether you're looking for an immediate opening or would like to start a confidential conversation, we'd love to hear from you.</p>
            <div class="space-y-space-md mb-space-lg">
              @if(!empty($site_data->email))
              <div class="flex items-start gap-space-sm"><span class="material-symbols-outlined text-primary text-[20px] mt-0.5">mail</span><div><span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Email</span><a class="block font-body-md text-body-md text-primary font-semibold hover:underline" href="mailto:{{ $site_data->email }}">{{ $site_data->email }}</a></div></div>
              @endif
              @if(!empty($site_data->tel_no))
              <div class="flex items-start gap-space-sm"><span class="material-symbols-outlined text-primary text-[20px] mt-0.5">call</span><div><span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Salon Direct Line</span><a class="block font-body-md text-body-md text-primary font-semibold hover:underline" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}">{{ $site_data->tel_no }}</a></div></div>
              @endif
              @if(!empty($site_data->address))
              <div class="flex items-start gap-space-sm"><span class="material-symbols-outlined text-primary text-[20px] mt-0.5">location_on</span><div><span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">Sanctuary Address</span><span class="block font-body-md text-body-md text-on-surface">{{ $site_data->address }}</span></div></div>
              @endif
            </div>
          </div>
          <div class="p-space-md rounded-xl bg-surface-container-highest text-on-surface-variant font-body-sm text-body-sm">
            <div class="flex items-center gap-space-xs font-label-sm text-label-sm uppercase tracking-wider text-primary font-semibold mb-1"><span class="material-symbols-outlined text-[16px]">verified_user</span> Discretion Guaranteed</div>
            All inquiries and submissions are handled confidentially by our leadership team.
          </div>
        </div>
        <div class="lg:col-span-7 p-space-lg lg:p-space-xl bg-surface-container-lowest">
          @if(session()->has('message'))
            <div class="mb-space-md p-space-md rounded-lg bg-surface-container text-primary flex items-start gap-space-sm"><span class="material-symbols-outlined text-[24px] text-primary shrink-0">check_circle</span><div><h5 class="font-label-md text-label-md uppercase tracking-wider font-bold">Inquiry Received</h5><p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">{{ session()->get('message') }}</p></div></div>
          @endif
          <form class="space-y-space-md" method="post" action="{{ route('career.mail') }}" enctype="multipart/form-data">
            {!! csrf_field() !!}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
              <div><label class="block font-label-sm text-label-sm uppercase tracking-wider text-on-surface mb-1" for="applicantName">Full Name *</label><input class="w-full rounded-lg bg-surface-container-low px-space-md py-space-sm font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-sm" id="applicantName" name="name" value="{{ old('name') }}" required type="text"/><span class="text-red-600 text-sm">{{ $errors->first('name') }}</span></div>
              <div><label class="block font-label-sm text-label-sm uppercase tracking-wider text-on-surface mb-1" for="applicantEmail">Email Address *</label><input class="w-full rounded-lg bg-surface-container-low px-space-md py-space-sm font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-sm" id="applicantEmail" name="email" value="{{ old('email') }}" required type="email"/><span class="text-red-600 text-sm">{{ $errors->first('email') }}</span></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
              <div><label class="block font-label-sm text-label-sm uppercase tracking-wider text-on-surface mb-1" for="applicantPhone">Mobile Contact *</label><input class="w-full rounded-lg bg-surface-container-low px-space-md py-space-sm font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-sm" id="applicantPhone" name="phone" value="{{ old('phone') }}" required type="text"/><span class="text-red-600 text-sm">{{ $errors->first('phone') }}</span></div>
              <div><label class="block font-label-sm text-label-sm uppercase tracking-wider text-on-surface mb-1" for="applicantAddress">Address *</label><input class="w-full rounded-lg bg-surface-container-low px-space-md py-space-sm font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-sm" id="applicantAddress" name="address" value="{{ old('address') }}" required type="text"/><span class="text-red-600 text-sm">{{ $errors->first('address') }}</span></div>
            </div>
            <div>
              <label class="block font-label-sm text-label-sm uppercase tracking-wider text-on-surface mb-1">CV / Resume (Optional)</label>
              <input class="w-full rounded-lg bg-surface-container-low px-space-md py-space-sm font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-sm" type="file" name="cv" accept=".pdf,.doc,.docx"/>
              <span class="text-red-600 text-sm">{{ $errors->first('cv') }}</span>
            </div>
            <div>
              @captcha
              <div class="mt-space-sm"><input type="text" id="captcha" name="captcha" class="w-full rounded-lg bg-surface-container-low px-space-md py-space-sm font-body-md text-body-md text-on-surface focus:outline-none focus:ring-2 focus:ring-primary shadow-sm" placeholder="Enter Captcha"></div>
              <span class="text-red-600 text-sm">{{ $errors->first('captcha') }}</span>
            </div>
            <div class="pt-space-sm flex flex-col sm:flex-row items-center justify-between gap-space-md">
              <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-secondary">encrypted</span> Confidential direct submission</p>
              <button class="w-full sm:w-auto bg-primary hover:bg-primary-container text-on-primary px-space-xl py-space-sm rounded font-label-lg text-label-lg uppercase tracking-wider font-semibold shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-space-xs" type="submit"><span class="material-symbols-outlined text-[18px]">send</span> Submit Application</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <section class="w-full bg-[#0a291e] text-on-primary px-5 lg:px-margin py-space-xl">
    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center justify-between gap-space-lg">
      <div class="space-y-space-xs max-w-2xl text-center lg:text-left">
        <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed-dim font-semibold">Casual Atelier Invitation</span>
        <h3 class="font-headline-md text-headline-md text-surface">Prefer an Informal Coffee &amp; Studio Walkthrough?</h3>
        <p class="font-body-md text-body-md text-surface/80">Drop by {{ $site_data->address ?? 'our Mortdale salon' }} or speak directly with our directors.</p>
      </div>
      <div class="flex flex-col sm:flex-row items-center gap-space-md shrink-0">
        @if(!empty($site_data->tel_no))
        <a class="w-full sm:w-auto bg-primary-container text-on-primary hover:bg-primary px-space-lg py-space-sm rounded font-label-lg text-label-lg uppercase tracking-wider shadow-sm transition-all text-center flex items-center justify-center gap-2" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}"><span class="material-symbols-outlined text-[18px]">call</span> Call {{ $site_data->tel_no }}</a>
        @endif
        @if(!empty($site_data->email))
        <a class="w-full sm:w-auto bg-surface/10 hover:bg-surface/20 text-surface px-space-lg py-space-sm rounded font-label-lg text-label-lg uppercase tracking-wider transition-colors text-center flex items-center justify-center gap-2" href="mailto:{{ $site_data->email }}"><span class="material-symbols-outlined text-[18px]">mail</span> Email Us</a>
        @endif
      </div>
    </div>
  </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const filterButtons = document.querySelectorAll('.role-filter-btn');
  const roleCards = document.querySelectorAll('.role-card');
  filterButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const category = btn.getAttribute('data-category');
      filterButtons.forEach(b => { b.classList.remove('bg-primary','text-on-primary','shadow-sm'); b.classList.add('bg-surface-container-high','text-on-surface-variant'); });
      btn.classList.add('bg-primary','text-on-primary','shadow-sm'); btn.classList.remove('bg-surface-container-high','text-on-surface-variant');
      roleCards.forEach(card => { card.style.display = (category === 'all' || card.getAttribute('data-category') === category) ? 'flex' : 'none'; });
    });
  });
});
</script>
@endsection
