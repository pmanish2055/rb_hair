@extends('layouts.front-end.stitch')

@section('content')
@php
    $heroSlides = isset($banners) ? $banners->values() : collect();

    $spotlights = isset($categories) ? $categories->values() : collect();
    $productItems = isset($featuredProducts) ? $featuredProducts->values()->take(3) : collect();
    $galleryItems = isset($galleryImages) ? $galleryImages->take(6)->values() : collect();
    $testimonialItems = isset($testimonials) ? $testimonials->take(3)->values() : collect();

    $site = $site_data ?? null;
    $phone = !empty($site->tel_no) ? $site->tel_no : '(02) 8065 4661';
    $phoneHref = 'tel:' . preg_replace('/[^0-9+]/', '', (string) $phone);
    $hours = $site->open_hours ?? 'Monday – Sunday, 9:30 AM – 6:30 PM';
    $address = $site->address ?? 'Shop 3/46 Morts Road, Mortdale NSW 2223';
    $email = $site->email ?? '';
    $mapUrl = 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($address);

    $resolveHomeHref = function ($link) {
        $link = trim((string) $link);
        if ($link === '') return '';
        return preg_match('~^https?://~i', $link) ? $link : url($link);
    };
    $hs = isset($homepageSections) && $homepageSections instanceof \Illuminate\Support\Collection
        ? $homepageSections
        : collect();
@endphp

<div class="rb-home">
    <main>
        @include('front-end.banner.section', ['page' => 'home', 'anchor' => 'page_top'])

        {{-- Hero: dynamic admin slides only; renders nothing when none are configured --}}
        @if($heroSlides->isNotEmpty())
        <section class="rb-home-hero" id="home-hero-slider" aria-label="Featured salon information">
            <div class="rb-hero-slider">
                @foreach($heroSlides as $i => $hero)
                    @php
                        $heroImage = !empty($hero->image)
                            ? asset('uploads/Banner/' . $hero->image)
                            : '';

                        $heroVideo = !empty($hero->video)
                            ? asset('uploads/Banner/video/' . $hero->video)
                            : null;

                        $isVideo = (($hero->media_type ?? 'image') === 'video' && $heroVideo);

                        $heroTitle = trim(html_entity_decode(
                            strip_tags((string) ($hero->title ?? '')),
                            ENT_QUOTES | ENT_HTML5,
                            'UTF-8'
                        ));

                        $heroSubtitle = trim(html_entity_decode(
                            strip_tags((string) ($hero->subtitle ?? '')),
                            ENT_QUOTES | ENT_HTML5,
                            'UTF-8'
                        ));
                        $heroAdditional = trim(html_entity_decode(
                            strip_tags((string) ($hero->additional_text ?? '')),
                            ENT_QUOTES | ENT_HTML5,
                            'UTF-8'
                        ));
                        $heroHighlight = trim(html_entity_decode(
                            strip_tags((string) ($hero->highlight_text ?? '')),
                            ENT_QUOTES | ENT_HTML5,
                            'UTF-8'
                        ));
                        $heroSettings = \App\Models\Model\SuperAdmin\Banner\Banner::normalizedHeroSettings($hero->hero_settings ?? []);
                        $heroStyle = \App\Models\Model\SuperAdmin\Banner\Banner::heroInlineStyle($heroSettings);

                        $heroContentRaw = (string) ($hero->content ?? '');
                        $heroFacts = is_array($hero->hero_facts ?? null)
                            ? array_values(array_filter(array_map(function ($fact) {
                                return trim(strip_tags((string) $fact));
                            }, $hero->hero_facts), function ($fact) {
                                return $fact !== '';
                            }))
                            : [];

                        $heroContent = trim(preg_replace(
                                '/\s+/u',
                                ' ',
                                html_entity_decode(strip_tags($heroContentRaw), ENT_QUOTES | ENT_HTML5, 'UTF-8')
                            ));

                        $heroTitle = trim(preg_replace('/\s+/u', ' ', $heroTitle));
                        $heroHighlightPhrases = [];
                        foreach (explode('|', $heroHighlight) as $heroPhrase) {
                            $heroPhrase = trim(preg_replace('/\s+/u', ' ', $heroPhrase));
                            if ($heroPhrase !== '') {
                                $heroHighlightPhrases[] = $heroPhrase;
                            }
                        }
                        $heroMatches = [];
                        foreach ($heroHighlightPhrases as $heroPhrase) {
                            $heroPos = mb_stripos($heroTitle, $heroPhrase, 0, 'UTF-8');
                            if ($heroPos !== false) {
                                $heroMatches[] = [
                                    'start' => $heroPos,
                                    'length' => mb_strlen($heroPhrase, 'UTF-8'),
                                    'text' => mb_substr($heroTitle, $heroPos, mb_strlen($heroPhrase, 'UTF-8'), 'UTF-8'),
                                ];
                            }
                        }
                        usort($heroMatches, function ($a, $b) {
                            return $a['start'] === $b['start'] ? $b['length'] <=> $a['length'] : $a['start'] <=> $b['start'];
                        });
                        $heroTitleHtml = '';
                        $heroCursor = 0;
                        foreach ($heroMatches as $heroMatch) {
                            if ($heroMatch['start'] < $heroCursor) {
                                continue;
                            }
                            $heroTitleHtml .= e(mb_substr($heroTitle, $heroCursor, $heroMatch['start'] - $heroCursor, 'UTF-8'));
                            $heroTitleHtml .= '<span class="rb-hero-highlight">' . e($heroMatch['text']) . '</span>';
                            $heroCursor = $heroMatch['start'] + $heroMatch['length'];
                        }
                        $heroTitleHtml .= e(mb_substr($heroTitle, $heroCursor, mb_strlen($heroTitle, 'UTF-8') - $heroCursor, 'UTF-8'));

                        $button1Text = $hero->button_text ?? null;
                        $button1Link = $hero->button_link ?? null;
                        $button2Text = $hero->button2_text ?? null;
                        $button2Link = $hero->button2_link ?? null;

                        $button1Text = is_string($button1Text) ? trim($button1Text) : '';
                        $button1Link = is_string($button1Link) ? trim($button1Link) : '';
                        $button2Text = is_string($button2Text) ? trim($button2Text) : '';
                        $button2Link = is_string($button2Link) ? trim($button2Link) : '';
                        $button1Link = \App\Models\Model\SuperAdmin\Banner\Banner::safeHeroUrl($button1Link, '');
                        $button2Link = \App\Models\Model\SuperAdmin\Banner\Banner::safeHeroUrl($button2Link, '');

                        $videoExt = strtolower(pathinfo((string) ($hero->video ?? ''), PATHINFO_EXTENSION));
                        $videoMime = $videoExt === 'webm'
                            ? 'video/webm'
                            : (($videoExt === 'ogg' || $videoExt === 'ogv') ? 'video/ogg' : 'video/mp4');
                    @endphp

                    <article
                        class="rb-hero-slide {{ $i === 0 ? 'is-active' : '' }}"
                        data-hero-layout="{{ in_array($heroSettings['layout']['mode'], ['full', 'boxed', 'split'], true) ? $heroSettings['layout']['mode'] : 'full' }}"
                        style="{{ $heroStyle }}"
                        data-hero-slide="{{ $i }}"
                        aria-hidden="{{ $i === 0 ? 'false' : 'true' }}"
                    >
                        <div class="rb-hero-media">
                            @if($heroImage)
                                <img
                                    src="{{ $heroImage }}"
                                    alt=""
                                    aria-hidden="true"
                                    class="rb-hero-image"
                                    loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                                    fetchpriority="{{ $i === 0 ? 'high' : 'auto' }}"
                                >
                            @endif

                            @if($isVideo)
                                <video
                                    class="rb-hero-video"
                                    muted
                                    loop
                                    playsinline
                                    preload="metadata"
                                    @if($heroImage) poster="{{ $heroImage }}" @endif
                                    aria-hidden="true"
                                >
                                    <source src="{{ $heroVideo }}" type="{{ $videoMime }}">
                                </video>
                            @endif
                        </div>

                        <div class="rb-hero-shade"></div>

                        
<div class="rb-container rb-hero-content">
    <div class="rb-hero-copy">

        @if(!empty($heroAdditional))
            <p class="rb-hero-label">{{ $heroAdditional }}</p>
        @endif

        @if(!empty($heroSubtitle))
            <p class="rb-hero-kicker">{{ $heroSubtitle }}</p>
        @endif

        @if($heroTitle !== '')
            @if($i === 0)
                <h1 class="rb-hero-title">{!! $heroTitleHtml !!}</h1>
            @else
                <h2 class="rb-hero-title">{!! $heroTitleHtml !!}</h2>
            @endif
        @endif

        @if(!empty($heroContent))
            <p class="rb-hero-description">{{ $heroContent }}</p>
        @endif

        @if(!empty($heroFacts))
            <ul class="rb-hero-facts">
                @foreach($heroFacts as $fact)
                    @if(!empty($fact))
                        <li>
                            <span aria-hidden="true">✦</span>
                            {{ $fact }}
                        </li>
                    @endif
                @endforeach
            </ul>
        @endif

        @if((!empty($button1Text) && !empty($button1Link)) || (!empty($button2Text) && !empty($button2Link)))
            <div class="rb-hero-actions">

                @if(!empty($button1Text) && !empty($button1Link))
                    <a
                        class="rb-button rb-button--hero-primary"
                        data-button-style="{{ $heroSettings['buttons']['primary']['style'] }}"
                        href="{{ $button1Link }}"
                    >
                        {{ $button1Text }}
                        @if(($heroSettings['buttons']['primary']['style'] ?? 'solid') !== 'minimal')<span aria-hidden="true">→</span>@endif
                    </a>
                @endif

                @if(!empty($button2Text) && !empty($button2Link))
                    <a
                        class="rb-button rb-button--hero-secondary"
                        data-button-style="{{ $heroSettings['buttons']['secondary']['style'] }}"
                        href="{{ $button2Link }}"
                    >
                        {{ $button2Text }}
                    </a>
                @endif

            </div>
        @endif

    </div>
</div>

                    </article>
                @endforeach

                @if($heroSlides->count() > 1)
                    <button type="button" class="rb-hero-arrow rb-hero-arrow--prev" aria-label="Previous slide">
                        <span aria-hidden="true">←</span>
                    </button>

                    <button type="button" class="rb-hero-arrow rb-hero-arrow--next" aria-label="Next slide">
                        <span aria-hidden="true">→</span>
                    </button>

                    <div class="rb-hero-dots" aria-label="Choose a slide">
                        @foreach($heroSlides as $i => $hero)
                            <button
                                type="button"
                                class="rb-hero-dot {{ $i === 0 ? 'is-active' : '' }}"
                                data-hero-dot="{{ $i }}"
                                aria-label="Go to slide {{ $i + 1 }}"
                                aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                            ></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
        @endif

        @include('front-end.banner.section', ['page' => 'home', 'anchor' => 'after_hero'])

        {{-- Welcome (Homepage Management: welcome) --}}
        @if($hs->has('welcome'))
            @php $hsWelcome = $hs->get('welcome'); @endphp
            <section class="rb-section rb-welcome" id="welcome">
                <div class="rb-container rb-welcome-grid">
                    @if($hsWelcome->imageUrl())
                        <div class="rb-welcome-photo">
                            <img
                                src="{{ $hsWelcome->imageUrl() }}"
                                alt="Inside RB Hair & Beauty Lounge"
                                loading="lazy"
                            >
                        </div>
                    @endif

                    <div class="rb-welcome-copy">
                        @if($hsWelcome->eyebrow)<p class="rb-eyebrow no-line" style="letter-spacing:.1em !important;">{{ $hsWelcome->eyebrow }}</p>@endif
                        @if($hsWelcome->title)<h2>{{ $hsWelcome->title }}</h2>@endif

                        @if($hsWelcome->content)
                            <div class="rb-richtext">
                                {!! $hsWelcome->content !!}
                            </div>
                        @endif

                        @if($hsWelcome->button_text && $resolveHomeHref($hsWelcome->button_link))
                            <a class="rb-text-link" href="{{ $resolveHomeHref($hsWelcome->button_link) }}" style="display:inline-flex; flex-direction:column; align-items:flex-start; gap:4px;">
                                <span style="display:inline-flex; align-items:center; gap:10px; font-size:11px; line-height:1; transform:none !important;">
                                    {{ $hsWelcome->button_text }}
                                    <span aria-hidden="true" style="font-size:18px;">→</span>
                                </span>
                                <span style="display:block; width:108px; height:1px; background:#0F9948; font-size:0; line-height:0; transform:none !important;"></span>
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        @include('front-end.banner.section', ['page' => 'home', 'anchor' => 'after_welcome'])

        {{-- Services (Homepage Management: services) --}}
        @if($hs->has('services'))
            @php $hsServices = $hs->get('services'); @endphp
        <section class="rb-section rb-services-section" id="services">
            <div class="rb-container rb-services-layout">
                <div class="rb-services-intro">
                    @if($hsServices->eyebrow)<p class="rb-eyebrow no-line" style="letter-spacing:.1em !important;">{{ $hsServices->eyebrow }}</p>@endif

                    @if($hsServices->title)
                        @php $svcParts = preg_split('/\s+/u', trim($hsServices->title)); $svcLast = array_pop($svcParts); @endphp
                        <h2>
                            @if($svcParts)<span>{{ implode(' ', $svcParts) }} </span>@endif<em>{{ $svcLast }}</em>
                        </h2>
                    @endif
                    @if($hsServices->subtitle)<p>{{ $hsServices->subtitle }}</p>@endif
                    @if($hsServices->button_text && $resolveHomeHref($hsServices->button_link))
                        <a class="rb-text-link" href="{{ $resolveHomeHref($hsServices->button_link) }}" style="display:inline-flex; flex-direction:column; align-items:flex-start; gap:4px;">
                            <span style="display:inline-flex; align-items:center; gap:10px; font-size:11px; line-height:1; transform:none !important;">
                                {{ $hsServices->button_text }}
                                <span aria-hidden="true" style="font-size:18px;">→</span>
                            </span>
                            <span style="display:block; width:118px; height:1px; background:#0F9948; font-size:0; line-height:0; transform:none !important;"></span>
                        </a>
                    @endif
                </div>

                @if($spotlights->isNotEmpty())
                    @foreach($spotlights->take(5) as $idx => $cat)
                        @php
                            $categoryImage = !empty($cat->image)
                                ? asset('uploads/ServiceCategory/thumbnail/' . $cat->image)
                                : null;
                            $categoryImageFull = !empty($cat->image)
                                ? asset('uploads/ServiceCategory/' . $cat->image)
                                : null;
                        @endphp

                        <a class="rb-service-card" href="{{ route('category', $cat->slug) }}">
                            @if($categoryImage)
                                <img
                                    src="{{ $categoryImage }}"
                                    alt="{{ $cat->title }}"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ $categoryImageFull }}';"
                                >
                            @endif

                            <span class="rb-service-card-content">
                                <span class="rb-service-title">{{ $cat->title }}</span>
                            </span>
                        </a>
                    @endforeach
                @else
                    <p class="rb-empty-message">Our services will appear here once added.</p>
                @endif
            </div>
        </section>
        @endif

        @if($hs->has('experience'))
            @php $hsExperience = $hs->get('experience'); @endphp
        <section class="rb-section rb-experience-section" aria-labelledby="rb-experience-title">
            <div class="rb-container rb-experience-grid">
                <div class="rb-experience-intro">
                    @if($hsExperience->eyebrow)<p class="rb-eyebrow no-line" style="letter-spacing:.1em !important;">{{ $hsExperience->eyebrow }}</p>@endif

                    @if($hsExperience->title)
                        @php $expParts = preg_split('/(?<=\.)\s+/u', trim($hsExperience->title), 2); @endphp
                        <h2 class="rb-experience-title" id="rb-experience-title">
                            <span>{{ $expParts[0] }}</span>
                            @if(count($expParts) > 1)<em>{{ $expParts[1] }}</em>@endif
                        </h2>
                    @endif
                    @if(!empty($hsExperience->content))
                        @if(strpos($hsExperience->content, '<') !== false)
                            <div class="rb-experience-description">{!! $hsExperience->content !!}</div>
                        @else
                            @foreach(preg_split('/\n\s*\n/', trim($hsExperience->content)) as $expPara)
                                <p class="rb-experience-description">{{ trim($expPara) }}</p>
                            @endforeach
                        @endif
                    @elseif($hsExperience->subtitle)
                        <p class="rb-experience-description">
                            {{ $hsExperience->subtitle }}
                        </p>
                    @endif
                </div>

                <ol class="rb-experience-points">
                    @foreach(($hsExperience->settings['points'] ?? []) as $point)
                        <li class="rb-experience-point">
                            <span class="rb-experience-number" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3>{{ $point['title'] ?? '' }}</h3>
                                <p>{{ $point['text'] ?? '' }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
        @endif

        @include('front-end.banner.section', ['page' => 'home', 'anchor' => 'after_services'])

        {{-- Products (Homepage Management: products) --}}
        @if($hs->has('products'))
            @php $hsProducts = $hs->get('products'); @endphp
        <section class="rb-section rb-products-section" id="products">
            <div class="rb-container">
                <div class="rb-products-panel">
                    <div class="rb-products-showcase">
                        @if($hsProducts->subtitle)<div class="rb-products-scene-label">{{ $hsProducts->subtitle }}</div>@endif

                        @if($hsProducts->imageUrl())
                            <img class="rb-products-section-image" src="{{ $hsProducts->imageUrl() }}" alt="{{ $hsProducts->title }}" style="width:100%;height:100%;max-height:340px;object-fit:contain;border-radius:6px;">
                        @elseif($productItems->isNotEmpty())
                            <div class="rb-product-lineup">
                                @foreach($productItems as $product)
                                    @php
                                        $productImage = !empty($product->image)
                                            ? asset('uploads/Product/thumbnail/' . $product->image)
                                            : null;

                                        $productImageFull = !empty($product->image)
                                            ? asset('uploads/Product/' . $product->image)
                                            : null;
                                    @endphp

                                    <a
                                        class="rb-product-item"
                                        href="{{ route('product', $product->slug) }}"
                                        aria-label="{{ $product->title }}"
                                    >
                                        <span class="rb-product-image">
                                            @if($productImage)
                                                <img
                                                    src="{{ $productImage }}"
                                                    alt="{{ $product->title }}"
                                                    loading="lazy"
                                                    onerror="this.onerror=null;this.src='{{ $productImageFull }}';"
                                                >
                                            @else
                                                <span class="material-symbols-outlined" aria-hidden="true">spa</span>
                                            @endif
                                        </span>

                                        <span class="rb-product-name">{{ $product->title }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="rb-products-empty">
                                <span class="material-symbols-outlined" aria-hidden="true">spa</span>
                                <span>Thoughtful care for your everyday routine</span>
                            </div>
                        @endif
                    </div>

                    <div class="rb-products-copy">
                        @if($hsProducts->eyebrow)<p class="rb-eyebrow">{{ $hsProducts->eyebrow }}</p>@endif
                        @if($hsProducts->title)<h2>{{ $hsProducts->title }}</h2>@endif
                        @if($hsProducts->content)
                            @if(strpos($hsProducts->content, '<') !== false)
                                {!! $hsProducts->content !!}
                            @else
                                @foreach(preg_split('/\n\s*\n/', trim($hsProducts->content)) as $prodPara)
                                    <p>{{ trim($prodPara) }}</p>
                                @endforeach
                            @endif
                        @endif

                        @if($hsProducts->button_text && $resolveHomeHref($hsProducts->button_link))
                            <a class="rb-button rb-button--green" href="{{ $resolveHomeHref($hsProducts->button_link) }}">
                                {{ $hsProducts->button_text }}
                                <span aria-hidden="true">→</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        @endif

        @include('front-end.banner.section', ['page' => 'home', 'anchor' => 'after_products'])

        

        @include('front-end.banner.section', ['page' => 'home', 'anchor' => 'before_gallery'])

        {{-- Gallery (Homepage Management: gallery) --}}
        @if($hs->has('gallery'))
            @php $hsGallery = $hs->get('gallery'); @endphp
        <section class="rb-section rb-gallery-section" id="gallery">
            <div class="rb-container">
                <div class="rb-section-heading">
                    <div>
                        @if($hsGallery->eyebrow)<p class="rb-eyebrow no-line" style="letter-spacing:.1em !important;">{{ $hsGallery->eyebrow }}</p>@endif
                        @if($hsGallery->title)<h2>{{ $hsGallery->title }}</h2>@endif
                    </div>

                    @if($hsGallery->button_text && $resolveHomeHref($hsGallery->button_link))
                        <a class="rb-text-link" href="{{ $resolveHomeHref($hsGallery->button_link) }}">
                            {{ $hsGallery->button_text }}
                            <span aria-hidden="true">→</span>
                        </a>
                    @endif
                </div>

                @if($galleryItems->isNotEmpty())
                    <div class="rb-gallery-grid">
                        @foreach($galleryItems as $g)
                            @php
                                $galleryTitle = $g->title ?? 'RB Hair & Beauty Lounge';
                                $galleryThumb = asset('uploads/Gallery/thumbnail/' . $g->image);
                                $galleryFull = asset('uploads/Gallery/' . $g->image);
                            @endphp

                            <button
                                type="button"
                                class="rb-gallery-item"
                                data-rb-gallery
                                data-full="{{ $galleryFull }}"
                                data-title="{{ $galleryTitle }}"
                                aria-label="View photo: {{ $galleryTitle }}"
                            >
                                <img
                                    src="{{ $galleryThumb }}"
                                    alt="{{ $galleryTitle }}"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ $galleryFull }}';"
                                >
                                <span class="rb-gallery-overlay">
                                    <span>View photo <span aria-hidden="true">↗</span></span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                @else
                    <p class="rb-empty-message">Gallery images will appear here soon.</p>
                @endif
            </div>

            {{-- Gallery lightbox --}}
            <div
                class="rb-lightbox"
                id="rb-gallery-lightbox"
                role="dialog"
                aria-modal="true"
                aria-label="Gallery image viewer"
                aria-hidden="true"
                hidden
            >
                <div class="rb-lightbox-backdrop" id="rb-lightbox-backdrop"></div>

                <button type="button" class="rb-lightbox-close" id="rb-lightbox-close" aria-label="Close gallery">
                    <span aria-hidden="true">×</span>
                </button>

                <button type="button" class="rb-lightbox-arrow rb-lightbox-prev" id="rb-lightbox-prev" aria-label="Previous image">
                    <span aria-hidden="true">←</span>
                </button>

                <figure class="rb-lightbox-figure">
                    <img id="rb-lightbox-image" src="" alt="">
                    <figcaption>
                        <span id="rb-lightbox-title"></span>
                        <span id="rb-lightbox-counter"></span>
                    </figcaption>
                </figure>

                <button type="button" class="rb-lightbox-arrow rb-lightbox-next" id="rb-lightbox-next" aria-label="Next image">
                    <span aria-hidden="true">→</span>
                </button>
            </div>
        </section>
        @endif

        @if($hs->has('videos'))
        @include('front-end.home.video-section')
        @endif

        {{-- Testimonials --}}
{{-- Testimonials --}}
@php
    $ratingTotal = 0;
    $ratedCount = 0;

    foreach ($testimonialItems as $review) {
        $value = $review->rating ?? $review->stars ?? $review->star ?? null;

        if (is_numeric($value)) {
            $ratingTotal += max(0, min(5, (float) $value));
            $ratedCount++;
        }
    }

    $averageRating = $ratedCount > 0 ? $ratingTotal / $ratedCount : null;
@endphp

@if($hs->has('testimonials'))
            @php $hsTestimonials = $hs->get('testimonials'); @endphp
<section class="rb-section rb-reviews-section" id="testimonials">
    <div class="rb-container">
        <div class="rb-reviews-heading">
            <div>
                @if($hsTestimonials->eyebrow)
                    <p class="rb-eyebrow no-line" style="letter-spacing:.1em !important;">{{ $hsTestimonials->eyebrow }}</p>
                @endif
                @if($hsTestimonials->title)<h2>{{ $hsTestimonials->title }}</h2>@endif
            </div>
            <div class="rb-reviews-summary" style="margin-left:auto; text-align:right;">
                <span style="display:block; color:#6c726b; font-size:11px; font-weight:600; letter-spacing:.08em; text-transform:uppercase; margin-bottom:6px;">Client Review</span>
                @if($averageRating !== null)
                    <strong>
                        {{ number_format($averageRating, 1) }}
                        <span aria-hidden="true">★</span>
                    </strong>
                    <span>
                        Average from {{ $ratedCount }}
                        {{ $ratedCount === 1 ? 'rated review' : 'rated reviews' }}
                    </span>
                @endif
            </div>
        </div>

        @if($testimonialItems->isNotEmpty())
            <div class="rb-reviews-grid">
                @foreach($testimonialItems as $testimonial)
                    @php
                        $reviewName = trim((string) ($testimonial->name ?? ''));
                        $reviewProfession = trim((string) ($testimonial->profession ?? ''));
                        $reviewContent = trim(strip_tags((string) ($testimonial->content ?? '')));

                        // Supports common image and rating column names.
                        $photo = $testimonial->image
                            ?? $testimonial->photo
                            ?? $testimonial->avatar
                            ?? $testimonial->profile_image
                            ?? null;

                        $ratingValue = $testimonial->rating
                            ?? $testimonial->stars
                            ?? $testimonial->star
                            ?? null;

                        $rating = is_numeric($ratingValue)
                            ? max(0, min(5, (float) $ratingValue))
                            : null;

                        // Change uploads/Testimonial if your upload folder is different.
                        $reviewImage = null;
                        $photoPath = trim((string) $photo);

                        if ($photoPath !== '') {
                            if (preg_match('~^(https?:)?//~i', $photoPath) || strpos($photoPath, '/') === 0) {
                                $reviewImage = $photoPath;
                            } else {
                                $photoPath = ltrim($photoPath, '/');

                                if (strpos($photoPath, 'uploads/') === 0 || strpos($photoPath, 'storage/') === 0) {
                                    $reviewImage = asset($photoPath);
                                } else {
                                    $reviewImage = asset('uploads/Testimonial/' . $photoPath);
                                }
                            }
                        }

                        $nameParts = preg_split('/\s+/u', $reviewName, -1, PREG_SPLIT_NO_EMPTY);
                        $initials = '';

                        foreach (array_slice($nameParts ?: [], 0, 2) as $part) {
                            $initials .= strtoupper(substr($part, 0, 1));
                        }

                        if ($initials === '') {
                            $initials = 'RB';
                        }
                    @endphp

                    <article class="rb-review-card">
                        <header class="rb-review-card-header">
                            <div class="rb-review-person">
                                <span class="rb-review-avatar">
                                    @if($reviewImage)
                                        <img
                                            src="{{ $reviewImage }}"
                                            alt="{{ $reviewName !== '' ? $reviewName : 'Client' }}"
                                            loading="lazy"
                                            onerror="this.hidden=true;this.nextElementSibling.hidden=false;"
                                        >
                                    @endif

                                    <span class="rb-review-initials" @if($reviewImage) hidden @endif>
                                        {{ $initials }}
                                    </span>
                                </span>

                                <span class="rb-review-person-details">
                                    <strong>
                                        {{ $reviewName !== '' ? $reviewName : 'RB Hair & Beauty Client' }}
                                    </strong>
                                    <span>
                                        {{ $reviewProfession !== '' ? $reviewProfession : 'RB Hair & Beauty Client' }}
                                    </span>
                                </span>
                            </div>

                            @if($rating !== null)
                                <span
                                    class="rb-review-stars"
                                    aria-label="{{ number_format($rating, 1) }} out of 5 stars"
                                >
                                    @for($star = 1; $star <= 5; $star++)
                                        @php
                                            $fill = max(0, min(1, $rating - ($star - 1))) * 100;
                                        @endphp

                                        <span class="rb-review-star" aria-hidden="true">
                                            <span class="rb-review-star-base">★</span>
                                            <span class="rb-review-star-fill" style="width: {{ $fill }}%;">★</span>
                                        </span>
                                    @endfor
                                </span>
                            @endif
                        </header>

                        <blockquote class="rb-review-quote">
                            <span class="rb-review-quote-mark" aria-hidden="true">“</span>

                            <p>
                                {!! nl2br(e($reviewContent)) !!}
                            </p>
                        </blockquote>
                    </article>
                @endforeach
            </div>
        @else
            <p class="rb-empty-message">Client testimonials will appear here once added.</p>
        @endif
    </div>
</section>
        @endif

        @include('front-end.banner.section', ['page' => 'home', 'anchor' => 'after_testimonials'])
        @include('front-end.banner.section', ['page' => 'home', 'anchor' => 'before_cta'])

        

        @include('front-end.banner.section', ['page' => 'home', 'anchor' => 'page_bottom'])
    </main>
</div>

<style>
    .rb-home {
        --rb-green: #164b36;
        --rb-green-dark: #102f24;
        --rb-green-light: #e8efe6;
        --rb-gold: #b99a66;
        --rb-cream: #f6f4ee;
        --rb-sand: #e9e2d4;
        --rb-ink: #242b25;
        --rb-muted: #6c726b;
        color: var(--rb-ink);
        font-family: 'Poppins', sans-serif;
    }

    .rb-home *,
    .rb-home *::before,
    .rb-home *::after {
        box-sizing: border-box;
    }

    .rb-container {
        width: min(calc(100% - 44px), 1220px);
        margin-inline: auto;
    }

    .rb-section {
        padding: clamp(64px, 8vw, 104px) 0;
    }

    .rb-eyebrow {
        margin: 0 0 14px;
        color: var(--rb-green);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .22em;
        line-height: 1.5;
        text-transform: uppercase;
    }

    .rb-section-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 34px;
    }

    .rb-section-heading h2,
    .rb-welcome-copy h2,
    .rb-products-copy h2,
    .rb-visit-copy h2 {
        margin: 0;
        color: var(--rb-green);
        font-family: 'El Messiri', Georgia, serif;
        font-size: clamp(34px, 4.2vw, 50px);
        font-weight: 600;
        letter-spacing: -.025em;
        line-height: 1.12;
    }

    .rb-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 50px;
        padding: 14px 22px;
        border: 1px solid transparent;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .12em;
        line-height: 1.4;
        text-align: center;
        text-decoration: none;
        text-transform: uppercase;
        transition: transform .2s ease, background .2s ease, color .2s ease;
    }

    .rb-button:hover {
        transform: translateY(-2px);
    }

    .rb-button--light {
        background: #eef1df;
        color: var(--rb-green-dark) !important;
    }

    .rb-button--light:hover {
        background: #fff;
    }

    .rb-button--outline {
        border-color: rgba(255, 255, 255, .7);
        background: rgba(20, 30, 24, .12);
        color: #fff !important;
    }

    .rb-button--outline:hover {
        background: #fff;
        color: var(--rb-green-dark) !important;
    }

    .rb-button--green {
        background: var(--rb-green);
        color: #fff !important;
    }

    .rb-button--green:hover {
        background: #0f7046;
    }

    .rb-text-link {
        display: inline-flex;
        align-items: stretch;
        gap: 10px;
        color: var(--rb-green);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .12em;
        text-decoration: none;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .rb-text-link span {
        font-size: 18px;
        transition: transform .2s ease;
    }

    .rb-text-link:hover span {
        transform: translateX(4px);
    }

    /* Hero */
    .rb-home-hero {
        position: relative;
        overflow: hidden;
        background: var(--rb-green-dark);
        color: #fff;
    }

    .rb-hero-slider {
        position: relative;
    }

    .rb-hero-slide {
        position: relative;
        display: none;
        height: clamp(var(--hero-min-height, 420px), var(--hero-height-desktop, 760px), 1600px);
        min-height: var(--hero-min-height, 420px);
        overflow: hidden;
        isolation: isolate;
        align-items: center;
        background: var(--hero-background-color, var(--rb-green-dark));
        border-radius: var(--hero-border-radius, 0);
    }

    .rb-hero-slide.is-active {
        display: flex;
        animation: rbHeroFade .6s ease both;
    }

    .rb-hero-slide[data-hero-layout="boxed"] {
        width: min(100%, var(--hero-max-content-width, 1220px));
        margin: 0 auto;
    }

    .rb-hero-media,
    .rb-hero-image,
    .rb-hero-video,
    .rb-hero-shade {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }

    .rb-hero-media {
        z-index: -2;
        overflow: hidden;
        background: var(--hero-background-color, #25372d);
    }

    .rb-hero-image,
    .rb-hero-video {
        object-fit: var(--hero-bg-size, cover);
        object-position: var(--hero-bg-position-desktop, center 42%);
    }

    .rb-hero-video {
        z-index: 1;
    }

    .rb-hero-content {
        position: relative;
        display: flex;
        width: min(calc(100% - 48px), var(--hero-max-content-width, 1220px));
        max-width: none;
        min-height: 100%;
        height: 100%;
        box-sizing: border-box;
        z-index: 2;
        align-items: var(--hero-align-desktop, center);
        justify-content: var(--hero-justify-desktop, flex-start);
        padding: var(--hero-content-padding-top-desktop, 86px) var(--hero-content-padding-right-desktop, 0) var(--hero-content-padding-bottom-desktop, 106px) var(--hero-content-padding-left-desktop, 0);
    }

    .rb-hero-copy {
        width: var(--hero-content-width-desktop, 65%);
        max-width: var(--hero-max-content-width, 1220px);
        text-align: var(--hero-text-align-desktop, left);
    }

    .rb-hero-label {
        margin: 0 0 12px;
        color: var(--hero-highlight-color, #e5d19b);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .rb-hero-kicker {
        display: inline-flex;
        margin: 0 0 22px;
        padding: 9px 13px;
        border: 1px solid rgba(255, 255, 255, .34);
        border-radius: 30px;
        background: rgba(255, 255, 255, .1);
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .19em;
        text-transform: uppercase;
        backdrop-filter: blur(8px);
    }

    .rb-hero-copy h1,
    .rb-hero-copy h2 {
        max-width: var(--hero-title-max-width, 760px);
        margin: 0 0 var(--hero-title-margin-bottom, 24px);
        color: var(--hero-title-color, #fff);
        font-family: var(--hero-title-font, 'El Messiri', Georgia, serif);
        font-size: var(--hero-title-size-desktop, 72px);
        font-weight: var(--hero-title-weight, 600);
        letter-spacing: var(--hero-title-letter-spacing, -1px);
        line-height: var(--hero-title-line-height, 1.05);
        text-transform: var(--hero-title-transform, none);
        text-shadow: 0 5px 30px rgba(0, 0, 0, .2);
    }

    /* ID+class specificity with !important so the admin highlight settings
       win over the layout's global h1 descendant font/colour rules. */
    #home-hero-slider .rb-hero-highlight {
        color: var(--hero-highlight-color, #e5d19b) !important;
        font-family: var(--hero-highlight-font, Georgia, serif) !important;
        font-style: var(--hero-highlight-style, italic) !important;
        font-weight: var(--hero-highlight-weight, 400) !important;
    }

    .rb-hero-shade {
        z-index: -1;
        /* No hardcoded shade: opacity comes only from the admin setting
           (--hero-overlay-opacity is 0 unless the gradient/shade is enabled). */
        background: rgba(var(--hero-overlay-rgb, 10,30,21), var(--hero-overlay-opacity, 0));
        pointer-events: none;
    }

    .rb-hero-description {
        max-width: 580px;
        margin: 0;
        color: rgba(255, 255, 255, .9);
        font-size: clamp(14px, 1.4vw, 17px);
        line-height: 1.8;
    }

    .rb-hero-facts {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 22px;
        margin: 24px 0 0;
        padding: 0;
        list-style: none;
    }

    .rb-hero-facts li {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, .95);
        font-size: 13px;
    }

    .rb-hero-facts li span {
        color: #e5d19b;
    }

    .rb-hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 30px;
    }

    .rb-hero-actions .rb-button--hero-primary,
    .rb-hero-actions .rb-button--hero-secondary {
        display: var(--hero-primary-display, inline-flex);
        min-height: 0;
        padding: var(--hero-primary-padding-y, 15px) var(--hero-primary-padding-x, 23px);
        border: var(--hero-primary-border-width, 1px) solid var(--hero-primary-border, #fff);
        border-radius: var(--hero-primary-radius, 30px);
        background: var(--hero-primary-background, #fff);
        color: var(--hero-primary-text, #24362d) !important;
        font-size: var(--hero-primary-font-size, 13px);
        font-weight: var(--hero-primary-font-weight, 600);
        letter-spacing: .04em;
        text-transform: none;
    }

    .rb-hero-actions .rb-button--hero-secondary {
        display: var(--hero-secondary-display, inline-flex);
        padding: var(--hero-secondary-padding-y, 15px) var(--hero-secondary-padding-x, 23px);
        border-width: var(--hero-secondary-border-width, 1px);
        border-color: var(--hero-secondary-border, #fff);
        border-radius: var(--hero-secondary-radius, 30px);
        background: var(--hero-secondary-background, transparent);
        color: var(--hero-secondary-text, #fff) !important;
        font-size: var(--hero-secondary-font-size, 13px);
        font-weight: var(--hero-secondary-font-weight, 600);
    }

    .rb-hero-actions .rb-button--hero-primary,
    .rb-hero-actions .rb-button--hero-secondary {
        transition: background .2s ease, color .2s ease, transform .2s ease;
    }

    .rb-hero-actions .rb-button[data-button-style="outline"] {
        background: transparent;
    }

    .rb-hero-actions .rb-button[data-button-style="minimal"] {
        border-color: transparent;
        background: transparent;
        text-decoration: underline;
        text-underline-offset: 5px;
    }

    .rb-hero-actions .rb-button--hero-primary:hover {
        background: var(--hero-primary-hover-background, #e5d19b);
        color: var(--hero-primary-hover-text, #24362d) !important;
    }

    .rb-hero-actions .rb-button--hero-secondary:hover {
        background: var(--hero-secondary-hover-background, #fff);
        color: var(--hero-secondary-hover-text, #24362d) !important;
    }

    .rb-hero-slide[data-hero-layout="split"] {
        background: var(--hero-background-color, #25372d);
    }

    .rb-hero-slide[data-hero-layout="split"] .rb-hero-media,
    .rb-hero-slide[data-hero-layout="split"] .rb-hero-shade {
        left: 48%;
        width: 52%;
    }

    .rb-hero-slide[data-hero-layout="split"] .rb-hero-content {
        width: min(calc(100% - 48px), var(--hero-max-content-width, 1220px));
        margin-left: max(24px, calc((100% - var(--hero-max-content-width, 1220px)) / 2));
    }
    .rb-hero-arrow {
        position: absolute;
        z-index: 5;
        top: 50%;
        display: grid;
        width: 46px;
        height: 46px;
        padding: 0;
        place-items: center;
        transform: translateY(-50%);
        border: 1px solid rgba(255, 255, 255, .45);
        border-radius: 50%;
        background: rgba(255, 255, 255, .12);
        color: #fff;
        cursor: pointer;
        font-size: 20px;
        transition: background .2s ease;
        backdrop-filter: blur(6px);
    }

    .rb-hero-arrow:hover {
        background: rgba(255, 255, 255, .28);
    }

    .rb-hero-arrow--prev {
        left: 24px;
    }

    .rb-hero-arrow--next {
        right: 24px;
    }

    .rb-hero-dots {
        position: absolute;
        z-index: 5;
        right: max(22px, calc((100% - 1220px) / 2));
        bottom: 28px;
        display: flex;
        gap: 8px;
    }

    .rb-hero-dot {
        width: 8px;
        height: 8px;
        padding: 0;
        border: 0;
        border-radius: 10px;
        background: rgba(255, 255, 255, .5);
        cursor: pointer;
        transition: width .2s ease, background .2s ease;
    }

    .rb-hero-dot.is-active {
        width: 26px;
        background: #fff;
    }

    @keyframes rbHeroFade {
        from { opacity: .75; }
        to { opacity: 1; }
    }

    /* Welcome */
    .rb-welcome {
        background: #fff;
    }

    .rb-welcome-grid {
        display: grid;
        grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
        align-items: center;
        gap: clamp(42px, 7vw, 100px);
    }

    .rb-welcome-photo {
        position: relative;
        aspect-ratio: .96;
        overflow: hidden;
        border-radius: 8px 80px 8px 8px;
        background: var(--rb-cream);
    }

    .rb-welcome-photo > img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .rb-welcome-photo-note {
        position: absolute;
        right: 18px;
        bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        border: 1px solid rgba(255, 255, 255, .6);
        border-radius: 4px;
        background: rgba(255, 255, 255, .92);
        color: var(--rb-green);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .04em;
        box-shadow: 0 8px 28px rgba(25, 45, 34, .12);
    }

    .rb-welcome-note-mark {
        color: var(--rb-gold);
        font-size: 18px;
    }

    .rb-welcome-copy h2 {
        max-width: 590px;
        margin-bottom: 22px;
    }

    .rb-richtext {
        max-width: 600px;
        color: var(--rb-muted);
        font-size: 15px;
        line-height: 1.85;
    }

    .rb-richtext p {
        margin: 0 0 14px;
    }

    .rb-welcome-copy .rb-text-link {
        margin-top: 12px;
    }

    /* Section headings and services */
    .rb-services-section {
        background: #ffffff;
    }

    .rb-services-layout {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: stretch;
        gap: clamp(20px, 2.5vw, 32px);
    }

    .rb-services-intro {
        align-self: center;
    }

    .rb-services-intro h2 {
        margin: 0 0 20px;
        color: var(--rb-ink) !important;
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: clamp(32px, 3vw, 42px) !important;
        font-weight: 500 !important;
        letter-spacing: -.025em !important;
        line-height: 1.14 !important;
    }

    .rb-services-intro h2 span,
    .rb-services-intro h2 em {
        display: block;
    }

    .rb-services-intro h2 em {
        color: #087A3C ;
        font-style: normal;
    }

    .rb-services-intro > p {
        max-width: 380px;
        margin: 0;
        color: var(--rb-ink);
        font-size: 15px;
        line-height: 1.65;
        text-align: left !important;
    }

    .rb-services-intro .rb-text-link {
        margin-top: 20px;
    }

    .rb-experience-section {
        background: #fff;
    }

    .rb-experience-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(0, 3fr);
        align-items: start;
        gap: clamp(24px, 3vw, 48px);
    }

    .rb-experience-intro h2 {
        margin: 0;
        color: var(--rb-ink) !important;
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: clamp(44px, 4vw, 62px) !important;
        font-weight: 500 !important;
        letter-spacing: -.045em !important;
        line-height: 1.05 !important;
        overflow-wrap: normal !important;
        word-break: normal !important;
    }

    .rb-experience-intro h2 span {
        display: block;
        white-space: nowrap;
    }

    .rb-experience-intro h2 > em {
        display: block;
    }

    .rb-experience-intro h2 em {
        color: #0e8048;
        font-weight: 500;
    }

    .rb-experience-description {
        max-width: 340px;
        margin: 18px 0 0;
        color: var(--rb-muted);
        font-size: 15px;
        line-height: 1.85;
        text-align: left !important;
    }

    .rb-experience-description p {
        margin: 0 0 12px;
    }

    .rb-experience-description p:last-child {
        margin-bottom: 0;
    }

    .rb-experience-points {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: clamp(18px, 2vw, 30px);
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .rb-experience-point {
        display: grid;
        grid-template-columns: 24px minmax(0, 1fr);
        align-items: start;
        gap: 8px;
        min-width: 0;
        padding-top: 30px;
        border-top: 1px solid #dfe5dc;
    }

    .rb-experience-number {
        padding-top: 3px;
        color: var(--rb-green);
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;
    }

    .rb-experience-point h3 {
        margin: 0;
        color: var(--rb-ink) !important;
        font-family: 'Playfair Display', Georgia, serif !important;
        font-size: clamp(20px, 1.65vw, 25px) !important;
        font-weight: 400 !important;
        line-height: 1.3 !important;
    }

    .rb-experience-point p {
        margin: 13px 0 0;
        color: var(--rb-muted);
        font-size: 14px;
        line-height: 1.8;
        text-align: left !important;
    }

    .rb-service-card {
        position: relative;
        display: block;
        min-width: 0;
        aspect-ratio: 4 / 5;
        overflow: hidden;
        border-radius: 18px;
        background: #d9dfd6;
        color: #fff;
        text-decoration: none;
        isolation: isolate;
        box-shadow: 0 10px 28px rgba(20, 35, 25, 0.08);
    }

    .rb-service-card::before,
    .rb-service-card::after,
    .rb-service-card > img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }

    .rb-service-card::before {
        z-index: 2;
        inset: 14px;
        width: auto;
        height: auto;
        border: 1px solid rgba(230, 212, 158, 0);
        content: "";
        opacity: 0;
        pointer-events: none;
        transform: scale(.97);
        transition: opacity .3s ease, transform .4s ease, border-color .3s ease;
    }

    .rb-service-card > img {
        z-index: -2;
        object-fit: cover;
        transition: transform .7s cubic-bezier(.2, .7, .2, 1);
    }

    .rb-service-card::after {
        z-index: -1;
        background: rgba(31, 26, 22, .28);
        content: "";
        transition: background .25s ease;
    }

    .rb-service-card:hover > img,
    .rb-service-card:focus-visible > img,
    .rb-service-card:active > img {
        transform: scale(1.08);
    }

    .rb-service-card:hover::after,
    .rb-service-card:focus-visible::after,
    .rb-service-card:active::after {
        background: rgba(31, 26, 22, .4);
    }

    .rb-service-card:hover::before,
    .rb-service-card:focus-visible::before,
    .rb-service-card:active::before {
        border-color: #e6d49e;
        opacity: 1;
        transform: scale(1);
    }

    .rb-service-card-content {
        position: absolute;
        z-index: 1;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 22px;
        text-align: center;
        transition: transform .35s ease;
    }

    .rb-service-card:hover .rb-service-card-content,
    .rb-service-card:focus-visible .rb-service-card-content {
        transform: translateY(-3px);
    }

    .rb-service-number {
        margin-bottom: 12px;
        color: #e6d49e;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .18em;
    }

    .rb-service-title {
        color: #fff;
        font-family: "Playfair Display", Georgia, "Times New Roman", serif;
        font-size: clamp(18px, 1.8vw, 23px);
        font-weight: 500;
        letter-spacing: .025em;
        line-height: 1.12;
        text-transform: uppercase;
        transition: color .25s ease, letter-spacing .35s ease;
    }

    .rb-service-card:hover .rb-service-title,
    .rb-service-card:focus-visible .rb-service-title,
    .rb-service-card:active .rb-service-title {
        color: #e6d49e;
        letter-spacing: .07em;
    }

    .rb-service-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        color: rgba(255, 255, 255, .9);
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .rb-empty-message {
        margin: 0;
        color: var(--rb-muted);
        font-size: 14px;
    }

    /* Products */
    .rb-products-section {
        background: #fff;
    }

    .rb-products-panel {
        display: grid;
        grid-template-columns: minmax(0, 1.08fr) minmax(0, .92fr);
        overflow: hidden;
        border: 1px solid var(--rb-sand);
        border-radius: 7px;
        background: #fbf9f3;
    }

    .rb-products-showcase {
        position: relative;
        display: flex;
        min-height: 380px;
        flex-direction: column;
        justify-content: flex-end;
        padding: 38px;
        overflow: hidden;
        background:
            radial-gradient(ellipse at 50% 24%, rgba(255, 255, 255, .9), transparent 52%),
            linear-gradient(135deg, #f6f1e7 0%, #e8dfcd 100%);
    }

    .rb-products-showcase::after {
        position: absolute;
        right: 10%;
        bottom: 57px;
        left: 10%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(169, 142, 93, .65), transparent);
        content: "";
    }

    .rb-products-scene-label {
        position: absolute;
        top: 30px;
        left: 34px;
        color: #71664f;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .rb-product-lineup {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: end;
        gap: 14px;
    }

    .rb-product-item {
        display: flex;
        min-width: 0;
        flex-direction: column;
        align-items: center;
        color: var(--rb-green);
        text-align: center;
        text-decoration: none;
    }

    .rb-product-image {
        display: grid;
        width: 100%;
        height: 235px;
        place-items: center;
        color: var(--rb-green);
    }

    .rb-product-image img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        filter: drop-shadow(0 15px 14px rgba(37, 43, 35, .16));
        transition: transform .3s ease;
    }

    .rb-product-item:hover .rb-product-image img {
        transform: translateY(-5px);
    }

    .rb-product-image .material-symbols-outlined {
        font-size: 66px;
    }

    .rb-product-name {
        max-width: 150px;
        margin-top: 12px;
        color: #514d43;
        font-size: 10px;
        font-weight: 600;
        line-height: 1.5;
    }

    .rb-products-empty {
        position: relative;
        z-index: 1;
        display: flex;
        min-height: 240px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        color: var(--rb-green);
        text-align: center;
    }

    .rb-products-empty .material-symbols-outlined {
        font-size: 56px;
    }

    .rb-products-copy {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        padding: clamp(34px, 6vw, 70px);
    }

    .rb-products-copy h2 {
        max-width: 450px;
        margin-bottom: 18px;
    }

    .rb-products-copy > p:not(.rb-eyebrow) {
        max-width: 430px;
        margin: 0 0 26px;
        color: var(--rb-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    .rb-products-copy ul,
    .rb-products-copy ol {
        max-width: 430px;
        margin: 0 0 26px;
        padding-left: 22px;
        color: var(--rb-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    .rb-products-copy ul { list-style: disc; }
    .rb-products-copy ol { list-style: decimal; }

    /* Gallery */
    .rb-gallery-section {
        background: #fff;
    }

    .rb-gallery-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        grid-auto-rows: 120px;
        grid-auto-flow: dense;
        gap: 14px;
    }

    .rb-gallery-item {
        position: relative;
        display: block;
        min-width: 0;
        padding: 0;
        overflow: hidden;
        border: 0;
        border-radius: 12px;
        background: var(--rb-cream);
        cursor: pointer;
        text-align: left;
    }

    .rb-gallery-item:nth-child(6n + 1) { grid-column: span 2; grid-row: span 3; }
    .rb-gallery-item:nth-child(6n + 2) { grid-column: span 1; grid-row: span 2; }
    .rb-gallery-item:nth-child(6n + 3) { grid-column: span 1; grid-row: span 3; }
    .rb-gallery-item:nth-child(6n + 4) { grid-column: span 2; grid-row: span 2; }
    .rb-gallery-item:nth-child(6n + 5) { grid-column: span 1; grid-row: span 2; }
    .rb-gallery-item:nth-child(6n + 6) { grid-column: span 1; grid-row: span 2; }

    .rb-gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s ease;
    }

    .rb-gallery-item:hover img {
        transform: scale(1.05);
    }

    .rb-gallery-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: end;
        padding: 18px;
        background: linear-gradient(180deg, transparent 35%, rgba(13, 34, 24, .58));
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .12em;
        opacity: 0;
        text-transform: uppercase;
        transition: opacity .25s ease;
    }

    .rb-gallery-item:hover .rb-gallery-overlay,
    .rb-gallery-item:focus-visible .rb-gallery-overlay {
        opacity: 1;
    }

    .rb-gallery-overlay span span {
        padding-left: 5px;
        font-size: 15px;
    }

    .rb-gallery-item:focus-visible,
    .rb-button:focus-visible,
    .rb-text-link:focus-visible {
        outline: 2px solid #178449;
        outline-offset: 4px;
    }

    /* Gallery lightbox */
    .rb-lightbox[hidden] {
        display: none;
    }

    .rb-lightbox {
        position: fixed;
        z-index: 1000;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 55px 70px;
        background: rgba(13, 22, 17, .96);
        opacity: 0;
        transition: opacity .25s ease;
    }

    .rb-lightbox.is-open {
        opacity: 1;
    }

    .rb-lightbox-backdrop {
        position: absolute;
        inset: 0;
    }

    .rb-lightbox-figure {
        position: relative;
        z-index: 1;
        display: flex;
        max-width: min(100%, 1100px);
        max-height: 100%;
        flex-direction: column;
        align-items: center;
        margin: 0;
    }

    .rb-lightbox-figure img {
        display: block;
        max-width: 100%;
        max-height: 78vh;
        border-radius: 4px;
        object-fit: contain;
    }

    .rb-lightbox-figure figcaption {
        display: flex;
        width: 100%;
        justify-content: space-between;
        gap: 20px;
        padding-top: 16px;
        color: #fff;
        font-size: 12px;
    }

    .rb-lightbox-close,
    .rb-lightbox-arrow {
        position: absolute;
        z-index: 2;
        display: grid;
        width: 46px;
        height: 46px;
        padding: 0;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .32);
        border-radius: 50%;
        background: rgba(255, 255, 255, .12);
        color: #fff;
        cursor: pointer;
        font-size: 25px;
        transition: background .2s ease;
    }

    .rb-lightbox-close:hover,
    .rb-lightbox-arrow:hover {
        background: rgba(255, 255, 255, .28);
    }

    .rb-lightbox-close {
        top: 20px;
        right: 22px;
    }

    .rb-lightbox-arrow {
        top: 50%;
        transform: translateY(-50%);
        font-size: 18px;
    }

    .rb-lightbox-prev {
        left: 22px;
    }

    .rb-lightbox-next {
        right: 22px;
    }

    /* Testimonials */
    .rb-reviews-section {
    background: #f7f6f1;
}

.rb-reviews-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 32px;
}

.rb-reviews-heading h2 {
    margin: 0;
    color: var(--rb-green, #164b36);
    font-family: 'El Messiri', Georgia, serif;
    font-size: clamp(34px, 4.2vw, 48px);
    font-weight: 600;
    letter-spacing: -.025em;
    line-height: 1.12;
}

.rb-reviews-summary {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--rb-muted, #6c726b);
    font-size: 11px;
}

.rb-reviews-summary strong {
    color: var(--rb-green, #164b36);
    font-size: 20px;
}

.rb-reviews-summary strong span {
    color: #b28b45;
}

.rb-reviews-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.rb-review-card {
    min-width: 0;
    padding: 24px;
    border: 1px solid #e8e5dc;
    border-top: 3px solid #0F9948;
    border-radius: 6px;
    background: #fff;
    transition: transform .2s ease, box-shadow .2s ease;
}

.rb-review-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(27, 54, 39, .08);
}

.rb-review-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.rb-review-person {
    display: flex;
    min-width: 0;
    align-items: center;
    gap: 11px;
}

.rb-review-avatar {
    position: relative;
    display: grid;
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    overflow: hidden;
    place-items: center;
    border-radius: 50%;
    background: #e8efe6;
    color: var(--rb-green, #164b36);
}

.rb-review-avatar img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.rb-review-initials {
    font-size: 12px;
    font-weight: 700;
}

.rb-review-person-details {
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: 3px;
}

.rb-review-person-details strong {
    overflow: hidden;
    color: var(--rb-green, #164b36);
    font-size: 12px;
    font-weight: 600;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.rb-review-person-details > span {
    overflow: hidden;
    color: var(--rb-muted, #6c726b);
    font-size: 9px;
    letter-spacing: .08em;
    text-overflow: ellipsis;
    text-transform: uppercase;
    white-space: nowrap;
}

.rb-review-stars {
    display: inline-flex;
    flex: 0 0 auto;
    gap: 1px;
}

.rb-review-star {
    position: relative;
    display: inline-block;
    color: #e4e0d6;
    font-size: 13px;
    line-height: 1;
}

.rb-review-star-base {
    display: block;
}

.rb-review-star-fill {
    position: absolute;
    top: 0;
    left: 0;
    overflow: hidden;
    color: #b28b45;
    white-space: nowrap;
}

.rb-review-quote {
    display: grid;
    grid-template-columns: 20px minmax(0, 1fr);
    gap: 7px;
    margin: 22px 0 0;
}

.rb-review-quote-mark {
    color: #c6ad7d;
    font-family: Georgia, serif;
    font-size: 34px;
    line-height: 1;
}

.rb-review-quote p {
    margin: 3px 0 0;
    color: #454b45;
    font-family: 'El Messiri', Georgia, serif;
    font-size: 18px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

@media (max-width: 900px) {
    .rb-reviews-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 900px) {
    .rb-hero-slide {
        height: clamp(var(--hero-min-height, 420px), var(--hero-height-tablet, 680px), 1400px);
    }

    .rb-hero-content {
        align-items: var(--hero-align-tablet, center);
        justify-content: var(--hero-justify-tablet, flex-start);
        padding: var(--hero-content-padding-top-tablet, 72px) var(--hero-content-padding-right-tablet, 0) var(--hero-content-padding-bottom-tablet, 88px) var(--hero-content-padding-left-tablet, 0);
    }

    .rb-hero-copy {
        width: var(--hero-content-width-tablet, 75%);
        text-align: var(--hero-text-align-tablet, left);
    }

    .rb-hero-copy h1,
    .rb-hero-copy h2 {
        font-size: var(--hero-title-size-tablet, 58px);
    }

    .rb-hero-image,
    .rb-hero-video {
        object-position: var(--hero-bg-position-tablet, center center);
    }
}

@media (max-width: 620px) {
    .rb-reviews-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 14px;
    }

    .rb-reviews-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .rb-review-card {
        padding: 20px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .rb-review-card {
        transition: none;
    }
}

    /* Visit */
    .rb-visit-section {
        background: #fff;
    }

    .rb-visit-panel {
        display: grid;
        grid-template-columns: minmax(0, .92fr) minmax(0, 1.08fr);
        overflow: hidden;
        border-radius: 6px;
    }

    .rb-visit-copy {
        padding: clamp(34px, 5vw, 66px);
        color: #fff;
    }

    .rb-visit-copy .rb-eyebrow {
        color: #d6c18e;
    }

    .rb-visit-copy h2 {
        max-width: 470px;
        color: #fff;
    }

    .rb-visit-description {
        max-width: 440px;
        margin: 18px 0 28px;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.8;
    }

    .rb-visit-details {
        display: grid;
        gap: 16px;
        margin-bottom: 30px;
    }

    .rb-detail-label {
        display: block;
        margin-bottom: 4px;
        color: #d6c18e;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .rb-visit-details p {
        margin: 0;
        color: rgba(255, 255, 255, .9);
        font-size: 12px;
        line-height: 1.7;
    }

    .rb-visit-details a {
        color: inherit;
        text-decoration: none;
    }

    .rb-visit-details a:hover {
        text-decoration: underline;
    }

    .rb-map-card {
        position: relative;
        min-height: 520px;
        overflow: hidden;
        background: #d8ded4;
    }

    .rb-map-card::after {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(16, 47, 36, .02), rgba(16, 47, 36, .28));
        content: "";
        pointer-events: none;
    }

    .rb-map-card > img {
        width: 100%;
        height: 100%;
        min-height: 520px;
        object-fit: cover;
    }

    .rb-map-label,
    .rb-directions-link {
        position: absolute;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        border-radius: 4px;
        background: rgba(255, 255, 255, .94);
        color: var(--rb-green);
        box-shadow: 0 7px 22px rgba(20, 40, 29, .15);
    }

    .rb-map-label {
        top: 50%;
        left: 50%;
        padding: 12px 16px;
        transform: translate(-50%, -50%);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .06em;
        white-space: nowrap;
    }

    .rb-map-pin {
        color: #0f9948;
        font-size: 22px;
    }

    .rb-directions-link {
        right: 20px;
        bottom: 20px;
        padding: 13px 16px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .1em;
        text-decoration: none;
        text-transform: uppercase;
    }

    .rb-directions-link:hover {
        background: var(--rb-green);
        color: #fff;
    }

    @media (max-width: 900px) {
        .rb-welcome-grid {
            grid-template-columns: 1fr;
            gap: 38px;
        }

        .rb-welcome-photo {
            max-height: 560px;
            aspect-ratio: 1.2;
            border-top-right-radius: 8px;
        }

        .rb-services-layout {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .rb-services-intro {
            grid-column: 1 / -1;
            max-width: 560px;
        }

        .rb-experience-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .rb-experience-intro {
            max-width: 480px;
        }

        .rb-experience-points {
            gap: 20px;
        }

        .rb-products-panel,
        .rb-visit-panel {
            grid-template-columns: 1fr;
        }

        .rb-products-showcase {
            min-height: 340px;
        }

        .rb-testimonials-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .rb-map-card,
        .rb-map-card > img {
            min-height: 390px;
        }
    }

    @media (max-width: 620px) {
        .rb-container {
            width: min(calc(100% - 34px), 1220px);
        }

        .rb-container.rb-hero-content {
            width: min(calc(100% - 34px), var(--hero-max-content-width, 1220px));
        }

        .rb-experience-points {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .rb-experience-point {
            padding-top: 20px;
        }

        .rb-section {
            padding: 58px 0;
        }

        .rb-section-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 25px;
        }

        .rb-section-heading h2,
        .rb-welcome-copy h2,
        .rb-products-copy h2,
        .rb-visit-copy h2 {
            font-size: 37px;
        }

        .rb-hero-slide {
            height: clamp(var(--hero-min-height, 420px), var(--hero-height-mobile, 620px), 1200px);
        }

        .rb-hero-content {
            align-items: var(--hero-align-mobile, center);
            justify-content: var(--hero-justify-mobile, flex-start);
            padding: var(--hero-content-padding-top-mobile, 62px) var(--hero-content-padding-right-mobile, 0) var(--hero-content-padding-bottom-mobile, 76px) var(--hero-content-padding-left-mobile, 0);
        }

        .rb-hero-copy {
            width: var(--hero-content-width-mobile, 100%);
            text-align: var(--hero-text-align-mobile, left);
        }

        .rb-hero-copy h1,
        .rb-hero-copy h2 {
            font-size: var(--hero-title-size-mobile, 46px);
        }

        .rb-hero-shade {
            background: rgba(var(--hero-overlay-rgb, 10,30,21), var(--hero-overlay-opacity, 0));
        }

        .rb-hero-actions {
            align-items: stretch;
            flex-direction: var(--hero-mobile-button-layout, column);
            max-width: none;
        }

        .rb-hero-slide[data-hero-layout="split"] .rb-hero-media,
        .rb-hero-slide[data-hero-layout="split"] .rb-hero-shade {
            left: 0;
            width: 100%;
        }

        .rb-hero-slide[data-hero-layout="split"] .rb-hero-content {
            width: min(calc(100% - 34px), var(--hero-max-content-width, 1220px));
            margin-left: auto;
        }

        .rb-hero-arrow {
            top: auto;
            bottom: 22px;
            width: 38px;
            height: 38px;
            transform: none;
        }

        .rb-hero-arrow--prev {
            right: 68px;
            left: auto;
        }

        .rb-hero-arrow--next {
            right: 20px;
        }

        .rb-hero-dots {
            right: auto;
            bottom: 36px;
            left: 20px;
        }

        .rb-services-layout {
            gap: 12px;
        }

        .rb-service-card {
            aspect-ratio: 1.05;
        }

        .rb-service-card-content {
            padding: 12px;
        }

        .rb-service-title {
            font-size: clamp(14px, 4vw, 18px);
        }

        .rb-services-intro h2 {
            font-size: clamp(32px, 9vw, 42px) !important;
        }

        .rb-products-showcase {
            min-height: 310px;
            padding: 28px 16px;
        }

        .rb-products-scene-label {
            top: 22px;
            left: 20px;
        }

        .rb-product-lineup {
            gap: 7px;
        }

        .rb-product-image {
            height: 180px;
        }

        .rb-product-name {
            font-size: 9px;
        }

        .rb-products-copy {
            padding: 34px 26px;
        }

        .rb-gallery-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-auto-rows: 140px;
            gap: 10px;
        }

        .rb-gallery-item:nth-child(6n + 1) { grid-column: span 2; grid-row: span 2; }
        .rb-gallery-item:nth-child(6n + 2),
        .rb-gallery-item:nth-child(6n + 3),
        .rb-gallery-item:nth-child(6n + 5),
        .rb-gallery-item:nth-child(6n + 6) { grid-column: span 1; grid-row: span 2; }
        .rb-gallery-item:nth-child(6n + 4) { grid-column: span 2; grid-row: span 2; }

        .rb-gallery-overlay {
            padding: 12px;
            opacity: 1;
        }

        .rb-testimonials-grid {
            grid-template-columns: 1fr;
        }

        .rb-testimonial-card {
            min-height: 230px;
            padding: 24px;
        }

        .rb-testimonials-intro {
            margin-top: -4px;
        }

        .rb-visit-copy {
            padding: 34px 25px;
        }

        .rb-map-card,
        .rb-map-card > img {
            min-height: 310px;
        }

        .rb-lightbox {
            padding: 58px 18px;
        }

        .rb-lightbox-arrow {
            top: auto;
            bottom: 18px;
            transform: none;
        }

        .rb-lightbox-prev {
            left: 18px;
        }

        .rb-lightbox-next {
            right: 18px;
        }

        .rb-lightbox-figure img {
            max-height: 72vh;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .rb-home *,
        .rb-home *::before,
        .rb-home *::after {
            scroll-behavior: auto !important;
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<script>
(function () {
    var slider = document.getElementById('home-hero-slider');
    if (!slider) return;

    var slides = Array.prototype.slice.call(slider.querySelectorAll('[data-hero-slide]'));
    var dots = Array.prototype.slice.call(slider.querySelectorAll('[data-hero-dot]'));
    var previousButton = slider.querySelector('.rb-hero-arrow--prev');
    var nextButton = slider.querySelector('.rb-hero-arrow--next');

    if (!slides.length) return;

    var activeIndex = 0;
    var timer = null;
    var reduceMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function showSlide(index) {
        activeIndex = (index + slides.length) % slides.length;

        slides.forEach(function (slide, slideIndex) {
            var isActive = slideIndex === activeIndex;
            slide.classList.toggle('is-active', isActive);
            slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');

            var video = slide.querySelector('video');
            if (!video) return;

            if (isActive) {
                var playPromise = video.play();
                if (playPromise && playPromise.catch) {
                    playPromise.catch(function () {});
                }
            } else {
                try {
                    video.pause();
                    video.currentTime = 0;
                } catch (error) {}
            }
        });

        dots.forEach(function (dot, dotIndex) {
            var isActive = dotIndex === activeIndex;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-current', isActive ? 'true' : 'false');
        });
    }

    function stopSlider() {
        if (timer) {
            window.clearInterval(timer);
            timer = null;
        }
    }

    function startSlider() {
        stopSlider();

        if (slides.length < 2 || reduceMotion || document.hidden) return;

        timer = window.setInterval(function () {
            showSlide(activeIndex + 1);
        }, 6000);
    }

    if (previousButton) {
        previousButton.addEventListener('click', function () {
            showSlide(activeIndex - 1);
            startSlider();
        });
    }

    if (nextButton) {
        nextButton.addEventListener('click', function () {
            showSlide(activeIndex + 1);
            startSlider();
        });
    }

    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            var index = parseInt(dot.getAttribute('data-hero-dot'), 10);
            if (!isNaN(index)) {
                showSlide(index);
                startSlider();
            }
        });
    });

    slider.addEventListener('mouseenter', stopSlider);
    slider.addEventListener('mouseleave', startSlider);
    slider.addEventListener('focusin', stopSlider);
    slider.addEventListener('focusout', startSlider);

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopSlider();
        } else {
            startSlider();
        }
    });

    showSlide(0);
    startSlider();
})();

(function () {
    var lightbox = document.getElementById('rb-gallery-lightbox');
    var image = document.getElementById('rb-lightbox-image');
    var title = document.getElementById('rb-lightbox-title');
    var counter = document.getElementById('rb-lightbox-counter');
    var closeButton = document.getElementById('rb-lightbox-close');
    var previousButton = document.getElementById('rb-lightbox-prev');
    var nextButton = document.getElementById('rb-lightbox-next');
    var backdrop = document.getElementById('rb-lightbox-backdrop');
    var items = Array.prototype.slice.call(document.querySelectorAll('[data-rb-gallery]'));

    if (!lightbox || !image || !items.length) return;

    var currentIndex = 0;
    var lastFocusedElement = null;
    var previousBodyOverflow = '';

    function openAt(index) {
        currentIndex = (index + items.length) % items.length;
        var item = items[currentIndex];

        if (lightbox.hidden) {
            lastFocusedElement = document.activeElement;
            previousBodyOverflow = document.body.style.overflow;
        }

        image.src = item.getAttribute('data-full') || '';
        image.alt = item.getAttribute('data-title') || '';

        if (title) {
            title.textContent = item.getAttribute('data-title') || '';
        }

        if (counter) {
            counter.textContent = (currentIndex + 1) + ' / ' + items.length;
        }

        lightbox.hidden = false;
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        window.requestAnimationFrame(function () {
            lightbox.classList.add('is-open');
        });

        if (closeButton) {
            closeButton.focus();
        }
    }

    function closeLightbox() {
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = previousBodyOverflow;

        window.setTimeout(function () {
            if (!lightbox.classList.contains('is-open')) {
                lightbox.hidden = true;
                image.src = '';

                if (lastFocusedElement && lastFocusedElement.focus) {
                    lastFocusedElement.focus();
                }
            }
        }, 250);
    }

    function move(step) {
        openAt(currentIndex + step);
    }

    function handleKeydown(event) {
        if (lightbox.hidden) return;

        if (event.key === 'Escape') closeLightbox();
        if (event.key === 'ArrowLeft') move(-1);
        if (event.key === 'ArrowRight') move(1);
    }

    items.forEach(function (item, index) {
        item.addEventListener('click', function () {
            openAt(index);
        });
    });

    if (closeButton) closeButton.addEventListener('click', closeLightbox);
    if (backdrop) backdrop.addEventListener('click', closeLightbox);
    if (previousButton) previousButton.addEventListener('click', function () { move(-1); });
    if (nextButton) nextButton.addEventListener('click', function () { move(1); });

    document.addEventListener('keydown', handleKeydown);
})();
</script>
@endsection