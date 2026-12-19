@extends('layouts.front-end.stitch', ['pagetitle' => 'Our Team'])
@section('content')
@php $teamItems = $teams ?? collect(); @endphp
<div class="flex flex-col w-full">
  @include('front-end.banner.section', ['page' => 'team', 'anchor' => 'page_top'])
  <section class="w-full py-16 lg:py-20 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">{{ optional($staticContents['team']['hero'] ?? null)->eyebrow ?? 'Our Team' }}</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold max-w-3xl mb-5">{{ optional($staticContents['team']['hero'] ?? null)->title ?? 'Meet the People Behind RB' }}</h1>
      <p class="text-[18px] leading-[1.65] text-on-surface-variant max-w-2xl">{{ optional($staticContents['team']['hero'] ?? null)->subtitle ?? 'Friendly, experienced professionals dedicated to helping you look and feel your best.' }}</p>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20 w-full">
    @if($teamItems->count())
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach($teamItems as $team)
          <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm hover:shadow-lg transition-shadow overflow-hidden group">
            <div class="aspect-[4/5] overflow-hidden bg-surface-container">
              <img src="{{ asset('uploads/Team/thumbnail/'.$team->image) }}" alt="{{ $team->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            </div>
            <div class="p-6">
              <h2 class="font-headline-sm text-[24px] text-primary font-semibold leading-tight">{{ $team->name }}</h2>
              @if(!empty($team->designation))<p class="text-[13px] uppercase tracking-wider text-secondary font-semibold mt-1">{{ $team->designation }}</p>@endif
              @if(!empty($team->description))<div class="text-[15px] leading-[1.75] text-on-surface-variant mt-3 prose max-w-none">{!! $team->description !!}</div>@endif
              <div class="flex items-center gap-3 mt-4">
                @if(!empty($team->facebook))<a href="{{ $team->facebook }}" class="w-9 h-9 rounded-full bg-surface-container-low border border-surface-container-highest flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-colors" aria-label="Facebook" target="_blank" rel="noopener"><span class="text-[13px] font-bold">f</span></a>@endif
                @if(!empty($team->instagram))<a href="{{ $team->instagram }}" class="w-9 h-9 rounded-full bg-surface-container-low border border-surface-container-highest flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-colors" aria-label="Instagram" target="_blank" rel="noopener"><span class="text-[13px] font-bold">ig</span></a>@endif
                @if(!empty($team->twitter))<a href="{{ $team->twitter }}" class="w-9 h-9 rounded-full bg-surface-container-low border border-surface-container-highest flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-colors" aria-label="Twitter" target="_blank" rel="noopener"><span class="text-[13px] font-bold">x</span></a>@endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest p-10 text-center max-w-2xl mx-auto">
        <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-2">{{ optional($staticContents['team']['empty'] ?? null)->title ?? 'Team details coming soon' }}</h2>
        <p class="text-[16px] text-on-surface-variant">{{ optional($staticContents['team']['empty'] ?? null)->subtitle ?? 'Please check back shortly.' }}</p>
      </div>
    @endif
  </section>
  @include('front-end.banner.section', ['page' => 'team', 'anchor' => 'page_bottom'])
</div>
@endsection
