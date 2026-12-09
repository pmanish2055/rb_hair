@extends('layouts.front-end.stitch', ['pagetitle' => $model->title ?? 'About Us'])
@section('content')
@php
  $heroImage = ($model && $model->bgimage) ? asset('uploads/Page/bg/'.$model->bgimage) : (($model && $model->image) ? asset('uploads/Page/thumbnail/'.$model->image) : asset('uploads/Banner/slide-3_1554633350.jpg'));
  $aboutImage = ($model && $model->image) ? asset('uploads/Page/thumbnail/'.$model->image) : $heroImage;
@endphp
<div class="flex flex-col w-full">
  <section class="w-full py-16 lg:py-24 bg-surface">
    <div class="max-w-7xl mx-auto px-6 md:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
      <div class="lg:col-span-6">
        <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">About Us</span>
        <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold mb-6">{{ $model->title ?? 'About RB Hair & Beauty Lounge' }}</h1>
        <div class="prose max-w-none text-[17px] leading-[1.75] text-on-surface-variant">
          {!! $model->content ?? '' !!}
        </div>
        <div class="mt-8">
          <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-8 py-4 text-[13px] uppercase tracking-wider font-semibold rounded shadow-sm transition-colors" href="{{ route('appointment') }}">Book Appointment</a>
        </div>
      </div>
      <div class="lg:col-span-6">
        <div class="aspect-[4/5] overflow-hidden rounded-2xl bg-surface-container shadow-lg">
          <img src="{{ $aboutImage }}" alt="{{ $model->title ?? 'About RB Hair & Beauty Lounge' }}" class="w-full h-full object-cover">
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
