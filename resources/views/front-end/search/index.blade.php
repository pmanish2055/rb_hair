@extends('layouts.front-end.stitch', ['pagetitle' => $bredcrumb ?? 'Search'])
@section('content')
@php
  $groups = collect($searchResults ?? [])->groupByType();
  $total = collect($searchResults ?? [])->count();
@endphp
<div class="flex flex-col w-full">
  <section class="w-full py-14 lg:py-16 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Search</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[52px] leading-[1.12] text-primary font-semibold mb-3">Search Results</h1>
      <p class="text-[18px] text-on-surface-variant">Showing {{ $total }} result{{ $total == 1 ? '' : 's' }} for <span class="font-semibold text-primary">“{{ $key ?? '' }}”</span></p>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20 w-full">
    @if($total > 0)
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        @foreach($groups as $type => $modelSearchResults)
          @foreach($modelSearchResults as $searchResult)
            @php
              $img = !empty($searchResult->image) ? asset('uploads/'.$searchResult->image) : asset('resources/front-end/images/no-image.jpg');
            @endphp
            <a href="{{ $searchResult->url }}" class="group bg-surface-container-lowest rounded-xl overflow-hidden border border-surface-container-highest shadow-sm hover:shadow-lg transition-shadow block">
              <div class="aspect-[4/3] overflow-hidden bg-surface-container">
                <img src="{{ $img }}" alt="{{ $searchResult->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
              </div>
              <div class="p-5">
                <span class="text-[11px] uppercase tracking-widest text-secondary font-semibold block mb-1">{{ class_basename($type) }}</span>
                <h2 class="font-headline-sm text-[20px] text-primary font-semibold leading-snug">{{ $searchResult->title }}</h2>
              </div>
            </a>
          @endforeach
        @endforeach
      </div>
    @else
      <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest p-10 text-center max-w-2xl mx-auto">
        <span class="material-symbols-outlined text-primary text-[40px] mb-3 block">search_off</span>
        <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-2">No results found</h2>
        <p class="text-[16px] text-on-surface-variant mb-6">Try a different keyword, or explore our services and products.</p>
        <div class="flex flex-wrap justify-center gap-3">
          <a href="{{ route('services') }}" class="bg-primary text-on-primary px-6 py-3 rounded-lg text-[13px] uppercase tracking-wider font-semibold">View Services</a>
          <a href="{{ route('productList') }}" class="bg-surface-container-high text-primary px-6 py-3 rounded-lg text-[13px] uppercase tracking-wider font-semibold">View Products</a>
        </div>
      </div>
    @endif
  </section>
</div>
@endsection
