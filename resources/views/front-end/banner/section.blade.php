@php
    $placementBanners = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('section_banners')) {
            $placementBanners = \App\Models\Model\SuperAdmin\Banner\SectionBanner::activeFor($placement)->get();
        }
    } catch (\Throwable $e) {
        $placementBanners = collect();
    }
@endphp
@if($placementBanners->count())
    <section class="w-full py-10 lg:py-14 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-10 space-y-6">
            @foreach($placementBanners as $banner)
                @php
                    $buttonHref = '#';
                    if ($banner->button_link) {
                        $buttonHref = preg_match('~^https?://~i', $banner->button_link)
                            ? $banner->button_link
                            : url($banner->button_link);
                    }
                    $hasImage = !empty($banner->image);
                @endphp
                <div class="relative overflow-hidden rounded-2xl border border-surface-container-highest shadow-sm {{ $hasImage ? 'min-h-[260px] md:min-h-[320px]' : '' }}"
                    @if($hasImage)
                        style="background-image:url('{{ asset('uploads/SectionBanner/thumbnail/'.$banner->image) }}'); background-size:cover; background-position:center;"
                    @else
                        style="background: linear-gradient(135deg, #f4faf7 0%, #ffffff 100%);"
                    @endif>
                    @if($hasImage)
                        <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(10,41,30,0.72) 0%, rgba(10,41,30,0.42) 55%, rgba(10,41,30,0.18) 100%);"></div>
                    @endif
                    <div class="relative z-10 p-8 md:p-10 lg:p-12 flex flex-col md:flex-row md:items-end md:justify-between gap-6 {{ $hasImage ? 'min-h-[260px] md:min-h-[320px] justify-end' : '' }}">
                        <div class="max-w-2xl">
                            <h2 class="font-headline-md text-[30px] md:text-[38px] leading-[1.15] font-semibold mb-3 {{ $hasImage ? 'text-white' : 'text-primary' }}" style="font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;">{{ $banner->title }}</h2>
                            @if($banner->subtitle)
                                <p class="text-[16px] md:text-[18px] leading-[1.7] mb-3 {{ $hasImage ? 'text-white/88' : 'text-on-surface-variant' }}">{{ $banner->subtitle }}</p>
                            @endif
                            @if($banner->content)
                                <div class="text-[15px] md:text-[16px] leading-[1.75] {{ $hasImage ? 'text-white/85' : 'text-on-surface-variant' }} prose max-w-none">{!! $banner->content !!}</div>
                            @endif
                        </div>
                        @if($banner->button_text)
                            <div class="shrink-0">
                                <a href="{{ $buttonHref }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-lg text-[13px] uppercase tracking-[0.12em] font-semibold transition-colors shadow-sm {{ $hasImage ? 'bg-white text-primary hover:bg-surface-container-low' : 'bg-primary text-on-primary hover:bg-primary-container' }}" style="font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;">
                                    <span>{{ $banner->button_text }}</span>
                                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif
