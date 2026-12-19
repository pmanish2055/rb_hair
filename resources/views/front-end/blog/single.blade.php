@extends('layouts.front-end.stitch', ['pagetitle' => $blog->title ?? 'Blog'])
@section('content')
@php
  $category = null;
  try { $category = \App\Helpers\TreeHelper::getBlogCategory($blog->category_id); } catch (\Throwable $e) { $category = null; }
@endphp
<div class="flex flex-col w-full">
  @include('front-end.banner.section', ['page' => 'blog', 'anchor' => 'page_top'])
  <section class="w-full py-14 lg:py-16 bg-surface-container-low border-b border-surface-container-highest">
    <div class="max-w-7xl mx-auto px-6 md:px-10">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[12px] uppercase tracking-wider text-on-surface-variant mb-5 flex-wrap">
        <a class="hover:text-primary transition-colors" href="{{ route('home.index') }}">Home</a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
        <a class="hover:text-primary transition-colors" href="{{ route('blogs') }}">Blog</a>
        <span class="material-symbols-outlined text-[14px] text-outline">chevron_right</span>
        <span class="text-primary font-semibold">{{ $blog->title }}</span>
      </nav>
      <span class="text-[12px] uppercase tracking-widest text-secondary font-semibold block mb-2">{{ optional($staticContents['blog']['hero'] ?? null)->eyebrow ?? 'Journal' }}</span>
      <h1 class="font-headline-xl text-[40px] lg:text-[52px] leading-[1.12] text-primary font-semibold max-w-4xl">{{ $blog->title }}</h1>
      <div class="flex flex-wrap items-center gap-4 mt-5 text-[14px] text-on-surface-variant">
        <span>{{ date('d M Y', strtotime($blog->created_at ?? now())) }}</span>
        @if(!empty($blog->author))<span>By {{ $blog->author }}</span>@endif
        @if($category && !empty($category->slug))<a class="text-primary font-semibold hover:underline" href="{{ route('blog-by-category', $category->slug) }}">{{ $category->title ?? '' }}</a>@endif
      </div>
    </div>
  </section>

  <section class="max-w-7xl mx-auto px-6 md:px-10 py-14 lg:py-20 w-full">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
      <article class="lg:col-span-8">
        @if(!empty($blog->image))
          <div class="rounded-2xl overflow-hidden bg-surface-container border border-surface-container-highest shadow-sm mb-8">
            <img alt="{{ $blog->title }}" src="{{ asset('uploads/Blog/thumbnail/'.$blog->image) }}" class="w-full h-auto object-cover">
          </div>
        @endif
        <div class="prose max-w-none text-[17px] leading-[1.85] text-on-surface-variant">
          {!! $blog->content !!}
        </div>
      </article>

      <aside class="lg:col-span-4 space-y-8">
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6">
          <h2 class="font-headline-sm text-[22px] text-primary font-semibold mb-4">Search</h2>
          <form method="get" action="{{ route('blog-search') }}" class="flex gap-2">
            <input type="text" name="search" class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-3 text-[15px] focus:border-primary focus:outline-none" placeholder="Search posts" required>
            <button type="submit" class="bg-primary text-on-primary px-4 rounded-lg hover:bg-primary-container transition-colors" aria-label="Search"><span class="material-symbols-outlined">search</span></button>
          </form>
        </div>

        @if(isset($recent_blogs) && count($recent_blogs))
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6">
          <h2 class="font-headline-sm text-[22px] text-primary font-semibold mb-4">Recent Posts</h2>
          <div class="space-y-4">
            @foreach($recent_blogs as $recent_blog)
              @php $rcat = null; try { $rcat = \App\Helpers\TreeHelper::getBlogCategory($recent_blog->category_id); } catch (\Throwable $e) { $rcat = null; } @endphp
              <a href="{{ route('blog-single', $recent_blog->slug) }}" class="flex gap-4 group items-start">
                <img alt="{{ $recent_blog->title }}" src="{{ asset('uploads/Blog/thumbnail/'.$recent_blog->image) }}" class="w-20 h-16 object-cover rounded-lg bg-surface-container flex-shrink-0">
                <div class="min-w-0">
                  <p class="text-[15px] font-semibold text-primary leading-snug group-hover:text-primary-container transition-colors">{{ $recent_blog->title }}</p>
                  @if($rcat)<p class="text-[12px] text-on-surface-variant mt-1">{{ $rcat->title ?? '' }}</p>@endif
                </div>
              </a>
            @endforeach
          </div>
        </div>
        @endif

        @if(isset($tags) && count($tags))
        <div class="bg-surface-container-lowest rounded-2xl border border-surface-container-highest shadow-sm p-6">
          <h2 class="font-headline-sm text-[22px] text-primary font-semibold mb-4">Tags</h2>
          <div class="flex flex-wrap gap-2">
            @foreach($tags as $tag)
              <a href="{{ route('blog-by-tag', $tag) }}" class="px-3 py-1.5 rounded-full bg-surface-container-low border border-surface-container-highest text-[12px] font-semibold text-on-surface-variant hover:text-primary hover:border-primary/30 transition-colors">{{ $tag }}</a>
            @endforeach
          </div>
        </div>
        @endif
      </aside>
    </div>
  </section>
  @include('front-end.banner.section', ['page' => 'blog', 'anchor' => 'page_bottom'])
</div>
@endsection
