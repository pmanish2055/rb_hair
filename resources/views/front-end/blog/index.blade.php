@extends('layouts.front-end.stitch', ['pagetitle' => 'Blog'])
@section('content')
@php $blogItems = collect($blogs ?? []); @endphp
<div class="flex flex-col w-full">
  @include('front-end.banner.section', ['page' => 'blog', 'anchor' => 'page_top'])
  <section class="w-full py-16 lg:py-20 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-3">{{ optional($staticContents['blog']['hero'] ?? null)->eyebrow ?? 'Journal' }}</span>
      <h1 class="font-headline-xl text-[44px] lg:text-[56px] leading-[1.12] text-primary font-semibold max-w-3xl mb-5">{{ optional($staticContents['blog']['hero'] ?? null)->title ?? 'Our Blogs' }}</h1>
      <p class="text-[18px] leading-[1.65] text-on-surface-variant max-w-2xl">{{ optional($staticContents['blog']['hero'] ?? null)->subtitle ?? 'Tips, trends, and salon insights from the RB Hair & Beauty team in Mortdale.' }}</p>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20 w-full">
    @if(isset($blogs) && $blogs->count())
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($blogs as $blog)
          <article class="group bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm hover:shadow-lg transition-shadow overflow-hidden flex flex-col">
            <a href="{{ route('blog-single', $blog->slug) }}" class="aspect-[4/3] overflow-hidden bg-surface-container block">
              <img alt="{{ $blog->title }}" src="{{ asset('uploads/Blog/thumbnail/'.$blog->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
            </a>
            <div class="p-6 flex flex-col flex-1">
              <span class="text-[12px] uppercase tracking-wider text-secondary font-semibold mb-2">{{ date('d M Y', strtotime($blog->created_at)) }}</span>
              <h2 class="font-headline-sm text-[24px] leading-[1.25] text-primary font-semibold mb-3">
                <a href="{{ route('blog-single', $blog->slug) }}" class="hover:text-primary-container transition-colors">{{ $blog->title }}</a>
              </h2>
              <p class="text-[15px] leading-[1.75] text-on-surface-variant mb-5 flex-1">{{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($blog->content), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 140) }}</p>
              <a href="{{ route('blog-single', $blog->slug) }}" class="inline-flex items-center gap-2 text-[13px] uppercase tracking-wider font-semibold text-primary hover:text-primary-container transition-colors">
                <span>Read More</span><span class="material-symbols-outlined text-[18px]">arrow_forward</span>
              </a>
            </div>
          </article>
        @endforeach
      </div>
      <div class="mt-12">{!! $blogs->render() !!}</div>
    @else
      <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest p-10 text-center max-w-2xl mx-auto">
        <h2 class="font-headline-md text-[28px] text-primary font-semibold mb-2">No posts yet</h2>
        <p class="text-[16px] text-on-surface-variant">Check back soon for salon tips and updates.</p>
      </div>
    @endif
  </section>
  @include('front-end.banner.section', ['page' => 'blog', 'anchor' => 'page_bottom'])
</div>
@endsection
