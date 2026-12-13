@php
    $slotPage = $page ?? null;
    $slotAnchor = $anchor ?? null;

    if (isset($placement) && (!$slotPage || !$slotAnchor)) {
        $legacyMap = config('banner_placements.legacy', []);
        if (isset($legacyMap[$placement])) {
            $slotPage = $slotPage ?: $legacyMap[$placement]['page'];
            $slotAnchor = $slotAnchor ?: $legacyMap[$placement]['anchor'];
        }
    }

    $slotPage = $slotPage ?: 'home';
    $slotAnchor = $slotAnchor ?: 'page_top';

    $placementBanners = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('section_banners')
            && \Illuminate\Support\Facades\Schema::hasColumn('section_banners', 'page')) {
            $placementBanners = \App\Models\Model\SuperAdmin\Banner\SectionBanner::activeForSlot($slotPage, $slotAnchor)->get();
        }
    } catch (\Throwable $e) {
        $placementBanners = collect();
    }

    $sbHeightPresets = \App\Models\Model\SuperAdmin\Banner\SectionBanner::heightPresets();
    $sbTints = [
        'cream' => ['bg' => '#FBF8F1', 'heading' => '#145C39', 'body' => '#655D53', 'button_bg' => '#145C39', 'button_text' => '#FFFFFF', 'border' => 'border-[#EAE2D2]'],
        'white' => ['bg' => '#FFFFFF', 'heading' => '#145C39', 'body' => '#655D53', 'button_bg' => '#145C39', 'button_text' => '#FFFFFF', 'border' => 'border-[#EAE2D2]'],
        'green' => ['bg' => '#145C39', 'heading' => '#FFFFFF', 'body' => 'rgba(255,255,255,0.88)', 'button_bg' => '#FFFFFF', 'button_text' => '#145C39', 'border' => 'border-transparent'],
        'dark' => ['bg' => '#292D29', 'heading' => '#FFFFFF', 'body' => 'rgba(255,255,255,0.85)', 'button_bg' => '#0F9948', 'button_text' => '#FFFFFF', 'border' => 'border-transparent'],
    ];
@endphp

@foreach($placementBanners as $banner)
    @php
        $sbLayout = $banner->layout ?: 'full_width';
        $sbWidth = $banner->banner_width ?: 'contained';
        $sbAlign = $banner->text_align ?: 'left';
        $sbVertical = $banner->vertical_align ?: 'center';
        $sbTint = $sbTints[$banner->bg_color ?? 'cream'] ?? $sbTints['cream'];

        $sbItems = $sbAlign === 'center' ? 'items-center' : ($sbAlign === 'right' ? 'items-end' : 'items-start');
        $sbText = 'text-' . $sbAlign;
        $sbJustify = $sbVertical === 'top' ? 'justify-start' : ($sbVertical === 'bottom' ? 'justify-end' : 'justify-center');

        $sbDesktopImg = $banner->desktopImageUrl();
        $sbMobileImg = $banner->mobileImageUrl();
        $sbHasImage = !empty($sbDesktopImg);

        $resolveHref = function ($link) {
            if (!$link) return '#';
            return preg_match('~^https?://~i', $link) ? $link : url($link);
        };
        $sbButtonHref = $resolveHref($banner->button_link ?? null);
        $sbImageHref = !empty($banner->image_link) ? $resolveHref($banner->image_link) : null;

        $sbOnImage = $sbLayout === 'full_width' && $sbHasImage;
        $sbHeadingColor = $sbOnImage ? '#FFFFFF' : $sbTint['heading'];
        $sbBodyColor = $sbOnImage ? 'rgba(255,255,255,0.9)' : $sbTint['body'];
        $sbButtonStyle = $sbOnImage
            ? 'background:#FFFFFF;color:#145C39;'
            : 'background:' . $sbTint['button_bg'] . ';color:' . $sbTint['button_text'] . ';';

        $sbWidthWrapper = $sbWidth === 'full'
            ? 'w-full my-6 lg:my-8'
            : ($sbWidth === 'half' ? 'max-w-3xl mx-auto px-6 md:px-10 my-6 lg:my-8' : 'max-w-7xl mx-auto px-6 md:px-10 my-6 lg:my-8');
        $sbRounded = $sbWidth === 'full' ? '' : 'rounded-[20px]';

        $sbUseFixedHeight = in_array($sbLayout, ['full_width', 'image_only'], true);
        $sbHeightProp = $sbUseFixedHeight ? 'height' : 'min-height';
        $sbDesktopPreset = $sbHeightPresets[$banner->desktop_height ?? 'auto'] ?? null;
        $sbMobilePreset = $sbHeightPresets[$banner->mobile_height ?? 'auto'] ?? null;
        $sbHeightClass = ($sbDesktopPreset || $sbMobilePreset) ? 'sbh-' . $banner->id : '';
        $sbAutoMinHeight = ($sbDesktopPreset || $sbMobilePreset) ? '' : ($sbUseFixedHeight ? 'min-h-[300px] md:min-h-[360px]' : '');

        $sbOverlay = 'linear-gradient(90deg, rgba(10,41,30,0.80) 0%, rgba(10,41,30,0.45) 55%, rgba(10,41,30,0.15) 100%)';
        if ($sbAlign === 'center') {
            $sbOverlay = 'linear-gradient(180deg, rgba(10,41,30,0.45) 0%, rgba(10,41,30,0.65) 100%)';
        } elseif ($sbAlign === 'right') {
            $sbOverlay = 'linear-gradient(-90deg, rgba(10,41,30,0.80) 0%, rgba(10,41,30,0.45) 55%, rgba(10,41,30,0.15) 100%)';
        }

        $sbPicture = function ($imgClass) use ($sbMobileImg, $sbDesktopImg, $banner) {
            $alt = $banner->title ?: 'RB Hair & Beauty Lounge';
            if ($sbMobileImg && $sbMobileImg !== $sbDesktopImg) {
                return '<picture><source media="(max-width: 767px)" srcset="' . e($sbMobileImg) . '"><img src="' . e($sbDesktopImg) . '" alt="' . e($alt) . '" loading="lazy" class="' . $imgClass . '"></picture>';
            }
            return '<img src="' . e($sbDesktopImg) . '" alt="' . e($alt) . '" loading="lazy" class="' . $imgClass . '">';
        };
    @endphp

    @if($sbDesktopPreset || $sbMobilePreset)
        <style>
            @if($sbDesktopPreset)@media (min-width: 768px){ .sbh-{{ $banner->id }} { {{ $sbHeightProp }}: {{ (int) $sbDesktopPreset['desktop'] }}px; } }@endif
            @if($sbMobilePreset)@media (max-width: 767.98px){ .sbh-{{ $banner->id }} { {{ $sbHeightProp }}: {{ (int) $sbMobilePreset['mobile'] }}px; } }@endif
        </style>
    @endif

    <div class="{{ $sbWidthWrapper }}">
        @if($sbLayout === 'full_width')
            <article class="{{ $sbHeightClass }} {{ $sbAutoMinHeight }} relative overflow-hidden {{ $sbRounded }} shadow-sm" style="background-color:{{ $sbHasImage ? '#292D29' : $sbTint['bg'] }};">
                @if($sbHasImage)
                    {!! $sbPicture('absolute inset-0 w-full h-full object-cover') !!}
                    <div class="absolute inset-0" style="background:{{ $sbOverlay }};"></div>
                @endif
                <div class="relative z-10 h-full flex flex-col {{ $sbJustify }} {{ $sbItems }} {{ $sbText }} px-6 py-12 sm:px-10 lg:px-14">
                    @if($banner->title)
                        <h2 class="font-headline-lg text-[30px] md:text-[40px] leading-[1.15] font-semibold mb-3" style="color:{{ $sbHeadingColor }} !important;font-family:'El Messiri',sans-serif;">{{ $banner->title }}</h2>
                    @endif
                    @if($banner->subtitle)
                        <p class="text-[15px] md:text-[17px] leading-[1.7] mb-3 {{ $sbAlign === 'center' ? 'mx-auto' : '' }}" style="color:{{ $sbBodyColor }} !important;">{{ $banner->subtitle }}</p>
                    @endif
                    @if($banner->content)
                        <div class="text-[14.5px] md:text-[15.5px] leading-[1.75] prose max-w-none {{ $sbOnImage ? 'text-white/85' : 'text-on-surface-variant' }}">{!! $banner->content !!}</div>
                    @endif
                    @if($banner->button_text)
                        <a href="{{ $sbButtonHref }}" class="mt-6 inline-flex items-center gap-2 px-7 py-3.5 min-h-[48px] rounded-full text-[12px] uppercase tracking-[0.14em] font-semibold transition-all duration-300 hover:-translate-y-px shadow-md" style="{{ $sbButtonStyle }}font-family:'Poppins',sans-serif;">
                            {{ $banner->button_text }}
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    @endif
                </div>
            </article>

        @elseif(in_array($sbLayout, ['image_left', 'image_right', 'split'], true))
            @php
                $sbImageFirst = $sbLayout === 'image_left' || ($sbLayout === 'split' && ($banner->image_position ?: 'left') !== 'right');
            @endphp
            <article class="{{ $sbHeightClass }} grid md:grid-cols-2 overflow-hidden {{ $sbRounded }} border {{ $sbTint['border'] }} shadow-sm" style="background-color:{{ $sbTint['bg'] }};">
                @if($sbHasImage)
                    <div class="relative h-56 sm:h-64 md:h-full md:min-h-[320px] overflow-hidden {{ $sbImageFirst ? 'order-1' : 'order-1 md:order-2' }}">
                        {!! $sbPicture('absolute inset-0 w-full h-full object-cover') !!}
                    </div>
                @endif
                <div class="flex flex-col {{ $sbJustify }} {{ $sbItems }} {{ $sbText }} px-7 py-9 sm:px-10 {{ $sbHasImage ? ($sbImageFirst ? 'order-2' : 'order-2 md:order-1') : 'md:col-span-2' }}">
                    @if($banner->title)
                        <h2 class="font-headline-lg text-[28px] md:text-[36px] leading-[1.18] font-semibold mb-3" style="color:{{ $sbHeadingColor }} !important;font-family:'El Messiri',sans-serif;">{{ $banner->title }}</h2>
                    @endif
                    @if($banner->subtitle)
                        <p class="text-[15px] md:text-[16px] leading-[1.7] mb-3" style="color:{{ $sbBodyColor }} !important;">{{ $banner->subtitle }}</p>
                    @endif
                    @if($banner->content)
                        <div class="text-[14.5px] md:text-[15px] leading-[1.75] prose max-w-none" style="color:{{ $sbBodyColor }} !important;">{!! $banner->content !!}</div>
                    @endif
                    @if($banner->button_text)
                        <a href="{{ $sbButtonHref }}" class="mt-6 inline-flex items-center gap-2 px-7 py-3.5 min-h-[48px] rounded-full text-[12px] uppercase tracking-[0.14em] font-semibold transition-all duration-300 hover:-translate-y-px shadow-md" style="{{ $sbButtonStyle }}font-family:'Poppins',sans-serif;">
                            {{ $banner->button_text }}
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    @endif
                </div>
            </article>

        @elseif($sbLayout === 'half_width')
            <article class="{{ $sbHeightClass }} overflow-hidden {{ $sbRounded }} border {{ $sbTint['border'] }} shadow-sm" style="background-color:{{ $sbTint['bg'] }};">
                @if($sbHasImage)
                    <div class="relative h-52 sm:h-60 overflow-hidden">
                        {!! $sbPicture('absolute inset-0 w-full h-full object-cover') !!}
                    </div>
                @endif
                <div class="flex flex-col {{ $sbItems }} {{ $sbText }} px-6 py-7 sm:px-8">
                    @if($banner->title)
                        <h2 class="font-headline-lg text-[26px] md:text-[32px] leading-[1.18] font-semibold mb-2.5" style="color:{{ $sbHeadingColor }} !important;font-family:'El Messiri',sans-serif;">{{ $banner->title }}</h2>
                    @endif
                    @if($banner->subtitle)
                        <p class="text-[14.5px] md:text-[15px] leading-[1.7] mb-2.5" style="color:{{ $sbBodyColor }} !important;">{{ $banner->subtitle }}</p>
                    @endif
                    @if($banner->content)
                        <div class="text-[14px] md:text-[14.5px] leading-[1.75] prose max-w-none" style="color:{{ $sbBodyColor }} !important;">{!! $banner->content !!}</div>
                    @endif
                    @if($banner->button_text)
                        <a href="{{ $sbButtonHref }}" class="mt-5 inline-flex items-center gap-2 px-6 py-3 min-h-[46px] rounded-full text-[12px] uppercase tracking-[0.14em] font-semibold transition-all duration-300 hover:-translate-y-px shadow-md" style="{{ $sbButtonStyle }}font-family:'Poppins',sans-serif;">
                            {{ $banner->button_text }}
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    @endif
                </div>
            </article>

        @elseif($sbLayout === 'image_only' && $sbHasImage)
            @php $sbFixedImage = $sbDesktopPreset || $sbMobilePreset; @endphp
            <article class="{{ $sbHeightClass }} {{ $sbAutoMinHeight }} relative overflow-hidden {{ $sbRounded }} shadow-sm">
                @if($sbImageHref)
                    <a href="{{ $sbImageHref }}" class="block w-full h-full" aria-label="{{ $banner->title ?: 'RB Hair & Beauty Lounge banner' }}">
                @endif
                @if($sbFixedImage)
                    {!! $sbPicture('absolute inset-0 w-full h-full object-cover') !!}
                @else
                    {!! $sbPicture('block w-full h-auto') !!}
                @endif
                @if($sbImageHref)
                    </a>
                @endif
            </article>

        @elseif($sbLayout === 'text_only')
            <article class="{{ $sbHeightClass }} flex flex-col {{ $sbJustify }} {{ $sbItems }} {{ $sbText }} {{ $sbRounded }} border {{ $sbTint['border'] }} shadow-sm px-6 py-10 sm:px-10" style="background-color:{{ $sbTint['bg'] }};">
                @if($banner->title)
                    <h2 class="font-headline-lg text-[28px] md:text-[36px] leading-[1.18] font-semibold mb-3" style="color:{{ $sbHeadingColor }} !important;font-family:'El Messiri',sans-serif;">{{ $banner->title }}</h2>
                @endif
                @if($banner->subtitle)
                    <p class="text-[15px] md:text-[16px] leading-[1.7] mb-3" style="color:{{ $sbBodyColor }} !important;">{{ $banner->subtitle }}</p>
                @endif
                @if($banner->content)
                    <div class="text-[14.5px] md:text-[15px] leading-[1.75] prose max-w-none" style="color:{{ $sbBodyColor }} !important;">{!! $banner->content !!}</div>
                @endif
                @if($banner->button_text)
                    <a href="{{ $sbButtonHref }}" class="mt-6 inline-flex items-center gap-2 px-7 py-3.5 min-h-[48px] rounded-full text-[12px] uppercase tracking-[0.14em] font-semibold transition-all duration-300 hover:-translate-y-px shadow-md" style="{{ $sbButtonStyle }}font-family:'Poppins',sans-serif;">
                        {{ $banner->button_text }}
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                @endif
            </article>
        @endif
    </div>
@endforeach
