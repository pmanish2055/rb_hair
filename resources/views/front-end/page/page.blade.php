@extends('layouts.front-end.stitch', ['pagetitle' => $model->title ?? 'Page'])
@section('content')
<div class="flex flex-col w-full">
  @include('front-end.banner.section', ['page' => 'page', 'anchor' => 'page_top'])
  <section class="relative w-full bg-surface-container-low px-5 lg:px-margin py-space-xl overflow-hidden">
    <div class="absolute -top-24 -right-20 w-96 h-96 rounded-full bg-primary-fixed/20 blur-3xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto relative z-10">
      <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider mb-space-md">
        <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
        <span class="text-outline-variant">/</span>
        <span class="text-primary font-semibold">{{ $model->title }}</span>
      </nav>
      <h1 class="font-headline-xl-mobile lg:text-headline-xl text-on-surface font-semibold tracking-tight">{{ $model->title }}</h1>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-5 lg:px-margin py-space-xl w-full">
    <div class="grid grid-cols-1 {{ !empty($model->image) ? 'lg:grid-cols-12' : '' }} gap-gutter items-start">
      <div class="{{ !empty($model->image) ? 'lg:col-span-7' : '' }} bg-surface-container-lowest rounded-2xl shadow-sm p-space-lg">
        <div class="prose max-w-none font-body-md text-on-surface-variant leading-relaxed">
          {!! $model->content !!}
        </div>
      </div>
      @if(!empty($model->image))
      <div class="lg:col-span-5">
        <div class="rounded-2xl overflow-hidden shadow-md bg-surface-container-lowest">
          <img src="{{ asset('uploads/Page/thumbnail/'.$model->image) }}" alt="{{ $model->title }}" class="w-full h-auto object-cover">
        </div>
      </div>
      @endif
    </div>
  </section>
  @include('front-end.banner.section', ['page' => 'page', 'anchor' => 'page_bottom'])
</div>
@endsection
