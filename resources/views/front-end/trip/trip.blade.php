@extends('layouts.front-end.stitch', ['pagetitle' => $model->title ?? 'Trip'])
@section('content')
@php
  $cats = collect(explode(',', (string)($model->category ?? '')))->filter()->map(fn($c)=> optional(\App\Helpers\TreeHelper::getCheckboxValue('trip_categories',$c))->title)->filter()->implode(', ');
  $destinations = collect(explode(',', (string)($model->destination ?? '')))->filter();
  $isBhutan = $destinations->contains(function($d){ $v = \App\Helpers\TreeHelper::getCheckboxValue('destinations',$d); return $v && ($v->slug ?? '') === 'bhutan'; });
@endphp
<div class="flex flex-col w-full">
  <section class="w-full py-14 lg:py-16 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[12px] uppercase tracking-wider text-on-surface-variant mb-5 flex-wrap">
        <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
        <span class="text-primary font-semibold">{{ $model->title }}</span>
      </nav>
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">{{ $cats ?: 'Trip' }}</span>
      <h1 class="font-headline-xl text-[40px] lg:text-[52px] leading-[1.12] text-primary font-semibold max-w-4xl">{{ $model->title }}</h1>
      @if($model->price)<p class="mt-4 text-[20px] text-primary font-semibold">${{ $model->price }} <span class="text-[14px] font-medium text-on-surface-variant">{{ $isBhutan ? 'Per day / per person' : '/p' }}</span></p>@endif
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20 w-full">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
      <div class="lg:col-span-8 space-y-8">
        @if(!empty($model->image))
          <div class="rounded-2xl overflow-hidden bg-surface-container border border-surface-container-highest shadow-sm">
            <img alt="{{ $model->title }}" src="{{ asset('uploads/Trip/thumbnail/'.$model->image) }}" class="w-full h-auto object-cover">
          </div>
        @endif
        <div class="prose max-w-none text-[17px] leading-[1.85] text-on-surface-variant">{!! $model->content !!}</div>

        @if(!empty($model->itinerary_overview) || !empty($model->itinerary_details) || !empty($model->include_exclude))
        <div class="space-y-4">
          @if(!empty($model->itinerary_overview))
          <details class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6 group" open>
            <summary class="cursor-pointer list-none font-headline-sm text-[24px] text-primary font-semibold flex items-center justify-between gap-4"><span>Overview</span><span class="material-symbols-outlined text-outline group-open:rotate-180 transition-transform">expand_more</span></summary>
            <div class="prose max-w-none text-[16px] leading-[1.8] text-on-surface-variant mt-4">{!! $model->itinerary_overview !!}</div>
          </details>
          @endif
          @if(!empty($model->itinerary_details))
          <details class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6 group">
            <summary class="cursor-pointer list-none font-headline-sm text-[24px] text-primary font-semibold flex items-center justify-between gap-4"><span>Itinerary</span><span class="material-symbols-outlined text-outline group-open:rotate-180 transition-transform">expand_more</span></summary>
            <div class="prose max-w-none text-[16px] leading-[1.8] text-on-surface-variant mt-4">{!! $model->itinerary_details !!}</div>
          </details>
          @endif
          @if(!empty($model->include_exclude))
          <details class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6 group">
            <summary class="cursor-pointer list-none font-headline-sm text-[24px] text-primary font-semibold flex items-center justify-between gap-4"><span>Includes / Excludes</span><span class="material-symbols-outlined text-outline group-open:rotate-180 transition-transform">expand_more</span></summary>
            <div class="prose max-w-none text-[16px] leading-[1.8] text-on-surface-variant mt-4">{!! $model->include_exclude !!}</div>
          </details>
          @endif
        </div>
        @endif

        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-8">
          <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-1">Booking</span>
          <h2 class="font-headline-md text-[30px] text-primary font-semibold mb-6">Book This Trip</h2>
          <form method="post" action="{{ route('book-trip') }}" enctype="multipart/form-data" class="space-y-5">
            {!! csrf_field() !!}
            <input type="hidden" name="trip_id" value="{{ $model->id }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div><label class="block text-[13px] font-semibold text-on-surface mb-2" for="name">Your Name *</label><input id="name" name="name" value="{{ old('name') }}" required class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" type="text"><span class="text-red-600 text-sm">{{ $errors->first('name') }}</span></div>
              <div><label class="block text-[13px] font-semibold text-on-surface mb-2" for="email">Your Email *</label><input id="email" name="email" value="{{ old('email') }}" required class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" type="email"><span class="text-red-600 text-sm">{{ $errors->first('email') }}</span></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div><label class="block text-[13px] font-semibold text-on-surface mb-2" for="number">Phone *</label><input id="number" name="number" value="{{ old('number') }}" required class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" type="text"><span class="text-red-600 text-sm">{{ $errors->first('number') }}</span></div>
              <div><label class="block text-[13px] font-semibold text-on-surface mb-2" for="booking_date">Date *</label><input id="booking_date" name="booking_date" value="{{ old('booking_date') }}" required class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" type="date"><span class="text-red-600 text-sm">{{ $errors->first('booking_date') }}</span></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
              <div><label class="block text-[13px] font-semibold text-on-surface mb-2" for="group_size">Group Size *</label><input id="group_size" name="group_size" min="1" value="{{ old('group_size') }}" required class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" type="number"><span class="text-red-600 text-sm">{{ $errors->first('group_size') }}</span></div>
              <div><label class="block text-[13px] font-semibold text-on-surface mb-2" for="country">Country *</label>
                <select id="country" name="country" required class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none">
                  <option value="">Select Country</option>
                  @foreach(($countries ?? []) as $country)
                    <option value="{{ $country }}" {{ old('country') == $country ? 'selected' : '' }}>{{ $country }}</option>
                  @endforeach
                </select>
                <span class="text-red-600 text-sm">{{ $errors->first('country') }}</span>
              </div>
            </div>
            <div><label class="block text-[13px] font-semibold text-on-surface mb-2" for="message">Message</label><textarea id="message" name="message" rows="4" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none">{{ old('message') }}</textarea></div>
            <div>
              <label class="block text-[13px] font-semibold text-on-surface mb-2" for="captcha">Verification Code</label>
              @include('front-end.partials.captcha')
              <div class="mt-2"><input type="text" id="captcha" name="captcha" class="w-full max-w-xs bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" placeholder="Enter the code above" autocomplete="off"></div>
              <span class="text-red-600 text-sm">{{ $errors->first('captcha') }}</span>
            </div>
            <button class="bg-primary text-on-primary hover:bg-primary-container px-8 py-4 text-[13px] uppercase tracking-wider font-semibold rounded-lg shadow-sm transition-colors" type="submit">Book Now</button>
          </form>
        </div>
      </div>

      <aside class="lg:col-span-4 space-y-8">
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6">
          <h2 class="font-headline-sm text-[22px] text-primary font-semibold mb-4">Search Trips</h2>
          <form method="get" action="{{ route('search-keywords') }}" class="flex gap-2">
            <input type="text" name="keywords" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" placeholder="Search trips" required>
            <button type="submit" class="bg-primary text-on-primary px-4 rounded-lg hover:bg-primary-container transition-colors" aria-label="Search"><span class="material-symbols-outlined">search</span></button>
          </form>
        </div>

        @if(isset($popularTrips) && count($popularTrips))
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6">
          <h2 class="font-headline-sm text-[22px] text-primary font-semibold mb-4">Popular Trips</h2>
          <div class="space-y-4">
            @foreach($popularTrips as $popularTrip)
              <a href="{{ route('trip',$popularTrip->slug) }}" class="flex gap-4 group items-start">
                <img alt="{{ $popularTrip->title }}" src="{{ asset('uploads/Trip/thumbnail/'.$popularTrip->image) }}" class="w-20 h-16 object-cover rounded-lg bg-surface-container flex-shrink-0">
                <div class="min-w-0"><p class="text-[15px] font-semibold text-primary leading-snug group-hover:text-primary-container transition-colors">{{ $popularTrip->title }}</p></div>
              </a>
            @endforeach
          </div>
        </div>
        @endif

        @if(!empty($model->route_map))
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6">
          <h2 class="font-headline-sm text-[22px] text-primary font-semibold mb-4">Route Map</h2>
          <a href="{{ asset('uploads/Trip/thumbnail/'.$model->route_map) }}" target="_blank" rel="noopener" class="block rounded-xl overflow-hidden"><img src="{{ asset('uploads/Trip/thumbnail/'.$model->route_map) }}" class="w-full h-auto object-cover" alt="Route map"></a>
        </div>
        @endif
      </aside>
    </div>
  </section>
</div>
@endsection
