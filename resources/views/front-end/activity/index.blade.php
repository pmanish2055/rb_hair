@extends('layouts.front-end.stitch', ['pagetitle' => $activity->title ?? 'Activity'])
@section('content')
@php $gallery = collect($activity->gallery ?? []); @endphp
<div class="flex flex-col w-full">
  <section class="w-full py-14 lg:py-16 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">Activity</span>
      <h1 class="font-headline-xl text-[40px] lg:text-[52px] leading-[1.12] text-primary font-semibold max-w-4xl">{{ $activity->title }}</h1>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20 w-full">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
      <div class="lg:col-span-8">
        @if($gallery->count())
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
            @foreach($gallery as $g)
              <a href="{{ asset('uploads/ActivityGallery/thumbnail/'.$g->image) }}" class="block rounded-2xl overflow-hidden bg-surface-container border border-surface-container-highest shadow-sm group" target="_blank" rel="noopener">
                <img src="{{ asset('uploads/ActivityGallery/thumbnail/'.$g->image) }}" alt="{{ $activity->title }}" class="w-full h-72 object-cover group-hover:scale-105 transition-transform duration-700">
              </a>
            @endforeach
          </div>
        @elseif(!empty($activity->image))
          <div class="rounded-2xl overflow-hidden bg-surface-container border border-surface-container-highest shadow-sm mb-8">
            <img src="{{ asset('uploads/Activity/thumbnail/'.$activity->image) }}" alt="{{ $activity->title }}" class="w-full h-auto object-cover">
          </div>
        @endif
        <div class="prose max-w-none text-[17px] leading-[1.85] text-on-surface-variant">
          {!! $activity->content !!}
        </div>
      </div>

      <aside class="lg:col-span-4 space-y-8">
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6">
          <h2 class="font-headline-sm text-[22px] text-primary font-semibold mb-4">Popular Trips</h2>
          <div class="space-y-4">
            @foreach(($popularTrips ?? []) as $popularTrip)
              @php $cats = collect(explode(',', (string)$popularTrip->category))->filter(); @endphp
              <a href="{{ route('trip',$popularTrip->slug) }}" class="flex gap-4 group items-start">
                <img alt="{{ $popularTrip->title }}" src="{{ asset('uploads/Trip/thumbnail/'.$popularTrip->image) }}" class="w-20 h-16 object-cover rounded-lg bg-surface-container flex-shrink-0">
                <div class="min-w-0">
                  <p class="text-[15px] font-semibold text-primary leading-snug group-hover:text-primary-container transition-colors">{{ $popularTrip->title }}</p>
                  <p class="text-[12px] text-on-surface-variant mt-1">
                    @foreach($cats as $cat)
                      {{ optional(\App\Helpers\TreeHelper::getCheckboxValue('trip_categories',$cat))->title }}
                    @endforeach
                  </p>
                </div>
              </a>
            @endforeach
          </div>
        </div>

        @if(!empty($activity->image))
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6">
          <h2 class="font-headline-sm text-[22px] text-primary font-semibold mb-4">{{ $activity->title }} Routes</h2>
          <a href="{{ asset('uploads/Activity/thumbnail/'.$activity->image) }}" target="_blank" rel="noopener" class="block rounded-xl overflow-hidden">
            <img src="{{ asset('uploads/Activity/thumbnail/'.$activity->image) }}" class="w-full h-auto object-cover" alt="{{ $activity->title }} route">
          </a>
        </div>
        @endif
      </aside>
    </div>
  </section>
</div>
@endsection
