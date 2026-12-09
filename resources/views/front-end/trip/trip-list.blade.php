@extends('layouts.front-end.stitch', ['pagetitle' => $model->title ?? 'Trips'])
@section('content')
@php $tripItems = collect($trips ?? []); @endphp
<div class="flex flex-col w-full">
  <section class="w-full py-16 lg:py-20 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">Trips</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold max-w-3xl mb-5">{{ $model->title ?? 'Trips' }}</h1>
      @if(isset($key))<p class="text-[16px] text-on-surface-variant">Searching for: <span class="font-semibold text-primary">{{ $key }}</span></p>@endif
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20 w-full">
    @if(isset($model->image) && isset($path))
      <div class="rounded-2xl overflow-hidden bg-surface-container border border-surface-container-highest shadow-sm mb-8">
        <img src="{{ asset('uploads/'.$path.'/thumbnail/'.$model->image) }}" class="w-full h-auto object-cover" alt="{{ $model->title ?? 'Trip' }}">
      </div>
    @endif
    @if(!empty($model->content))
      <div class="prose max-w-none text-[17px] leading-[1.8] text-on-surface-variant mb-10">{!! $model->content !!}</div>
    @endif

    @if($tripItems->count())
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($tripItems as $trip)
          @php
            $destinations = collect(explode(',', (string)$trip->destination))->filter()->map(function($d){ return optional(\App\Helpers\TreeHelper::getCheckboxValue('destinations',$d))->title; })->filter()->implode(', ');
          @endphp
          <article class="group bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm hover:shadow-lg transition-shadow overflow-hidden flex flex-col">
            <a href="{{ route('trip',$trip->slug) }}" class="aspect-[4/3] overflow-hidden bg-surface-container block relative">
              <img alt="{{ $trip->title }}" src="{{ asset('uploads/Trip/thumbnail/'.$trip->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
              @if($trip->trip_type=='new')<span class="absolute top-4 left-4 bg-primary text-on-primary text-[11px] uppercase tracking-wider font-semibold px-3 py-1 rounded-full">New</span>@endif
              @if($trip->trip_type=='hot')<span class="absolute top-4 left-4 bg-secondary-container text-white text-[11px] uppercase tracking-wider font-semibold px-3 py-1 rounded-full">Hot</span>@endif
            </a>
            <div class="p-6 flex flex-col flex-1">
              @if($destinations)<p class="text-[12px] uppercase tracking-wider text-secondary font-semibold mb-2">{{ $destinations }}</p>@endif
              <h2 class="font-headline-sm text-[24px] leading-[1.25] text-primary font-semibold mb-3">
                <a href="{{ route('trip',$trip->slug) }}" class="hover:text-primary-container transition-colors">{{ $trip->title }}</a>
              </h2>
              <div class="mt-auto flex items-center justify-between gap-4 pt-2">
                <div class="text-[15px] font-semibold text-primary">@if($trip->price)${{ $trip->price }}@endif</div>
                <a href="{{ route('trip',$trip->slug) }}" class="inline-flex items-center gap-2 text-[13px] uppercase tracking-wider font-semibold text-primary hover:text-primary-container transition-colors">
                  <span>View</span><span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
              </div>
            </div>
          </article>
        @endforeach
      </div>
      <div class="mt-12">{!! $trips->render() !!}</div>
    @else
      <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest p-10 text-center max-w-2xl mx-auto">
        <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-2">No trips found</h2>
        <p class="text-[16px] text-on-surface-variant">Please check back later.</p>
      </div>
    @endif
  </section>
</div>
@endsection
