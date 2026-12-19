
@php
    $videoPaginator = ($videos ?? null) instanceof \Illuminate\Pagination\LengthAwarePaginator ? $videos : null;
    $videoList = $videoPaginator
        ? $videoPaginator->getCollection()->values()
        : collect($videos ?? [])->values();
@endphp

@if($videoList->isNotEmpty())
@php
    $initialLimit = max(1, (int) ($videoSectionInitialLimit ?? ($videoPaginator ? $videoList->count() : 4)));
    $hasExtraVideos = $videoList->count() > $initialLimit;
    $gridCountClass = $videoList->count() < 4 ? 'is-count-' . $videoList->count() : '';
    $showVideoSectionAction = $videoSectionShowAction ?? true;

    // Always link to the frontend videos on the albums page. Do NOT resolve
    // this by route name: names like "video.index" belong to the admin panel
    // (super-admin/video) and sent visitors to the dashboard/login.
    $moreVideosUrl = $videoSectionMoreUrl ?? (url('albums') . '#videos');

    $site = $site_data ?? null;
    $fallbackSocialUrl = !empty($site->instagram)
        ? $site->instagram
        : (!empty($site->youtube)
            ? $site->youtube
            : (!empty($site->facebook) ? $site->facebook : null));

    $hasSocialLinks = !empty($site->instagram) || !empty($site->facebook) || !empty($site->youtube);

    $socialIcons = [
        'instagram' => '<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.25"/><circle cx="17.4" cy="6.6" r="0.7" fill="currentColor" stroke="none"/></svg>',
        'facebook' => '<svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>',
        'youtube' => '<svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136C19.505 20.495 12 20.495 12 20.495s7.505 0 9.377-.505A3.017 3.017 0 0023.498 12c0-1.782-.145-3.53-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
    ];
@endphp

<section class="rb-section rb-videos-section" id="videos">
    <div class="rb-container">
        <div class="rb-section-heading">
            <div>
                @php $hsVideos = (isset($homepageSections) && $homepageSections instanceof \Illuminate\Support\Collection) ? $homepageSections->get('videos') : null; @endphp
                <p class="rb-eyebrow">{{ $hsVideos->eyebrow ?? 'Watch · Learn · Be Inspired' }}</p>
                <h2>{{ $hsVideos->title ?? 'Inside the lounge, in motion' }}</h2>
            </div>

            @if($showVideoSectionAction)
                @if($moreVideosUrl)
                    <a class="rb-text-link" href="{{ $moreVideosUrl }}">
                        Explore more videos
                        <span class="rb-link-arrow" aria-hidden="true">→</span>
                    </a>
                @elseif($hasExtraVideos)
                    <button
                        type="button"
                        class="rb-text-link rb-video-toggle"
                        id="rb-video-toggle"
                        aria-expanded="false"
                        aria-controls="rb-video-grid"
                    >
                        <span data-rb-toggle-label>Explore more videos</span>
                        <span class="rb-link-arrow" data-rb-toggle-arrow aria-hidden="true">→</span>
                    </button>
                @else
                    <a
                        class="rb-text-link"
                        href="{{ $fallbackSocialUrl ?: url('albums') }}"
                        @if($fallbackSocialUrl) target="_blank" rel="noopener" @endif
                    >
                        Explore more videos
                        <span class="rb-link-arrow" aria-hidden="true">→</span>
                    </a>
                @endif
            @endif
        </div>

        <div id="rb-video-grid" class="rb-video-grid {{ $gridCountClass }}">
            @foreach($videoList as $idx => $videoItem)
                @php
                    $vEmbed = $videoItem->embedUrl();
                    $vPlayable = $videoItem->playable_url;
                    $vExternal = $videoItem->externalUrl();
                    $vVertical = $videoItem->is_vertical ? '1' : '0';
                    $isInitiallyHidden = $idx >= $initialLimit;

                    $vPlayablePath = strtolower((string) parse_url((string) $vPlayable, PHP_URL_PATH));
                    $isDirectVideo = !empty($vPlayable) && (
                        empty($vEmbed) || preg_match('/\.(mp4|webm|ogg|ogv|mov)$/', $vPlayablePath)
                    );

                    $vExt = pathinfo($vPlayablePath, PATHINFO_EXTENSION);
                    $vMime = $vExt === 'webm'
                        ? 'video/webm'
                        : (($vExt === 'ogg' || $vExt === 'ogv')
                            ? 'video/ogg'
                            : ($vExt === 'mov' ? 'video/quicktime' : 'video/mp4'));

                    $vPreviewSrc = $isDirectVideo
                        ? (strpos((string) $vPlayable, '#') === false ? $vPlayable . '#t=0.1' : $vPlayable)
                        : '';

                    $vThumb = null;
                    $vThumbFallback = null;

                    if (!$isDirectVideo) {
                        $vThumb = $videoItem->thumbnailUrl();
                        $vThumbFallback = !empty($videoItem->thumbnail)
                            ? asset('uploads/Video/' . $videoItem->thumbnail)
                            : null;

                        if (empty($vThumb)) {
                            $ytSource = $vEmbed ?: $vExternal;
                            if ($ytSource && preg_match('~(?:youtube(?:-nocookie)?\.com/(?:embed/|shorts/|watch\?v=)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $ytSource, $ytMatch)) {
                                $vThumb = 'https://i.ytimg.com/vi/' . $ytMatch[1] . '/hqdefault.jpg';
                            }
                        }
                    }
                @endphp

                <button
                    type="button"
                    class="rb-video-card"
                    data-rb-video-card
                    @if($isInitiallyHidden) data-rb-video-extra hidden @endif
                    data-title="{{ $videoItem->title }}"
                    data-platform="{{ $videoItem->platform_label }}"
                    data-source-type="{{ $videoItem->source_type }}"
                    data-embed-url="{{ $vEmbed ?: '' }}"
                    data-playable-url="{{ $vPlayable ?: '' }}"
                    data-external-url="{{ $vExternal ?: '' }}"
                    data-vertical="{{ $vVertical }}"
                    aria-label="Play video: {{ $videoItem->title }}"
                >
                    <span class="rb-video-frame">
                        @if($isDirectVideo)
                            <video
                                class="rb-video-preview"
                                data-rb-preview-video
                                muted
                                loop
                                playsinline
                                webkit-playsinline
                                preload="{{ $isInitiallyHidden ? 'none' : 'metadata' }}"
                                disablepictureinpicture
                                disableremoteplayback
                                aria-hidden="true"
                            >
                                <source src="{{ $vPreviewSrc }}" type="{{ $vMime }}">
                            </video>
                        @elseif($vThumb)
                            <img
                                src="{{ $vThumb }}"
                                alt="{{ $videoItem->title }}"
                                loading="lazy"
                                class="rb-video-thumb"
                                @if($vThumbFallback && $vThumbFallback !== $vThumb)
                                    data-fallback="{{ $vThumbFallback }}"
                                @endif
                                onerror="this.onerror=null;if(this.dataset.fallback){this.src=this.dataset.fallback;}else{this.remove();}"
                            >
                        @endif

                        <span class="rb-video-sheen" aria-hidden="true"></span>

                        <span class="rb-video-play" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <polygon points="7 4 20 12 7 20 7 4"></polygon>
                            </svg>
                        </span>

                        <span class="rb-video-watch" aria-hidden="true">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                <polygon points="7 4 20 12 7 20 7 4"></polygon>
                            </svg>
                        </span>
                    </span>

                </button>
            @endforeach
        </div>

        @if($videoPaginator && $videoPaginator->hasPages())
            <div class="rb-videos-pagination" aria-label="Video pages">
                {{ $videoPaginator->links() }}
            </div>
        @endif

        @if($hasSocialLinks)
            <div class="rb-videos-social">
                <span class="rb-videos-social-label">Follow along</span>
                <div class="rb-videos-social-links">
                    @if(!empty($site->instagram))
                        <a href="{{ $site->instagram }}" target="_blank" rel="noopener">
                            {!! $socialIcons['instagram'] !!}
                            <span>Instagram</span>
                        </a>
                    @endif
                    @if(!empty($site->facebook))
                        <a href="{{ $site->facebook }}" target="_blank" rel="noopener">
                            {!! $socialIcons['facebook'] !!}
                            <span>Facebook</span>
                        </a>
                    @endif
                    @if(!empty($site->youtube))
                        <a href="{{ $site->youtube }}" target="_blank" rel="noopener">
                            {!! $socialIcons['youtube'] !!}
                            <span>YouTube</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>

{{-- Video player modal --}}
<div
    id="rb-video-modal"
    class="rb-vmodal"
    role="dialog"
    aria-modal="true"
    aria-label="Video player"
    aria-hidden="true"
    hidden
>
    <div class="rb-vmodal-backdrop" data-rb-video-close></div>

    <div id="rb-video-panel" class="rb-vmodal-panel">
        <div class="rb-vmodal-header">
            <div class="rb-vmodal-heading">
                <p id="rb-video-modal-title" class="rb-vmodal-title"></p>
                <p class="rb-vmodal-meta">
                    <span id="rb-video-modal-platform"></span> · RB Hair &amp; Beauty Lounge
                </p>
            </div>

            <button type="button" id="rb-video-close" class="rb-vmodal-close" aria-label="Close video">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <div class="rb-vmodal-stage">
            <div id="rb-video-frame-wrap" class="rb-vmodal-frame-wrap">
                <div id="rb-video-frame" class="rb-vmodal-frame"></div>
            </div>
        </div>

        <div class="rb-vmodal-footer">
            <a
                id="rb-video-external"
                href="#"
                target="_blank"
                rel="noopener"
                class="rb-vmodal-external"
                hidden
            >
                <span id="rb-video-external-label">Watch on platform</span>
                <span aria-hidden="true">↗</span>
            </a>
            <p class="rb-vmodal-hint">Click outside or press Esc to close</p>
        </div>
    </div>
</div>

<style>
    .rb-videos-section {
        background: var(--rb-cream, #f6f4ee);
        color: var(--rb-ink, #242b25);
        font-family: 'Poppins', sans-serif;
        scroll-margin-top: 88px;
    }

    .rb-videos-section *,
    .rb-videos-section *::before,
    .rb-videos-section *::after,
    .rb-vmodal *,
    .rb-vmodal *::before,
    .rb-vmodal *::after {
        box-sizing: border-box;
    }

    .rb-videos-section.rb-section {
        padding: clamp(64px, 8vw, 104px) 0;
    }

    .rb-videos-section .rb-container {
        width: min(calc(100% - 44px), 1220px);
        margin-inline: auto;
    }

    .rb-videos-section .rb-section-heading {
        display: flex;
        align-items: end;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 34px;
    }

    .rb-videos-section .rb-eyebrow {
        margin: 0 0 14px;
        color: var(--rb-green, #164b36);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .22em;
        line-height: 1.5;
        text-transform: uppercase;
    }

    .rb-videos-section .rb-section-heading h2 {
        margin: 0;
        color: var(--rb-green, #164b36);
        font-family: 'El Messiri', Georgia, serif;
        font-size: clamp(34px, 4.2vw, 50px);
        font-weight: 600;
        letter-spacing: -.025em;
        line-height: 1.12;
    }

    .rb-videos-section .rb-text-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--rb-green, #164b36);
        cursor: pointer;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .12em;
        text-decoration: none;
        text-transform: uppercase;
        white-space: nowrap;
        appearance: none;
    }

    .rb-videos-section .rb-text-link .rb-link-arrow {
        font-size: 18px;
        line-height: 1;
        transition: transform .2s ease;
    }

    .rb-videos-section .rb-text-link:hover .rb-link-arrow {
        transform: translateX(4px);
    }

    .rb-videos-section .rb-video-toggle[aria-expanded="true"]:hover .rb-link-arrow {
        transform: translateY(-3px);
    }

    /* Grid */
    .rb-video-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .rb-video-grid.is-count-3 {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .rb-video-grid.is-count-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .rb-video-grid.is-count-1 {
        grid-template-columns: minmax(0, 1fr);
    }

    .rb-videos-pagination {
        display: flex;
        justify-content: center;
        margin-top: 32px;
    }

    .rb-videos-pagination svg {
        width: 20px;
        height: 20px;
    }

    /* Card */
    .rb-video-card {
        display: flex;
        min-width: 0;
        width: 100%;
        flex-direction: column;
        padding: 0;
        border: 0;
        background: transparent;
        color: inherit;
        cursor: pointer;
        font-family: inherit;
        text-align: left;
        appearance: none;
    }

    .rb-video-card[hidden] {
        display: none;
    }

    .rb-video-card.is-revealed {
        animation: rbVideoReveal .35s ease both;
    }

    .rb-video-card:focus-visible,
    .rb-videos-section .rb-text-link:focus-visible,
    .rb-videos-social-links a:focus-visible,
    .rb-vmodal-close:focus-visible,
    .rb-vmodal-external:focus-visible {
        outline: 2px solid #178449;
        outline-offset: 4px;
    }

    .rb-video-frame {
        position: relative;
        display: block;
        width: 100%;
        aspect-ratio: 3 / 4;
        overflow: hidden;
        border-radius: 6px;
        background: linear-gradient(160deg, #eae5d9 0%, #dcd5c5 100%);
    }

    .rb-video-grid.is-count-2 .rb-video-frame {
        aspect-ratio: 4 / 3;
    }

    .rb-video-grid.is-count-1 .rb-video-card[data-vertical="1"] {
        max-width: 380px;
    }

    .rb-video-grid.is-count-1 .rb-video-card[data-vertical="0"] .rb-video-frame {
        aspect-ratio: 16 / 9;
        max-height: 540px;
    }

    .rb-video-preview,
    .rb-video-thumb {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
        background: transparent;
        object-fit: cover;
        object-position: center;
        transition: transform .55s ease;
    }

    .rb-video-card:hover .rb-video-preview,
    .rb-video-card:hover .rb-video-thumb {
        transform: scale(1.035);
    }

    .rb-video-sheen {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 62%, rgba(10, 28, 19, .34) 100%);
        pointer-events: none;
    }

    .rb-video-play {
        position: absolute;
        top: 50%;
        left: 50%;
        display: grid;
        width: 48px;
        height: 48px;
        padding-left: 2px;
        place-items: center;
        transform: translate(-50%, -50%) scale(1);
        border: 1px solid rgba(255, 255, 255, .45);
        border-radius: 50%;
        background: rgba(16, 47, 36, .62);
        color: #fff;
        pointer-events: none;
        backdrop-filter: blur(8px);
        transition: opacity .25s ease, transform .25s ease, background .25s ease, color .25s ease;
    }

    .rb-video-card:hover .rb-video-play {
        transform: translate(-50%, -50%) scale(1.08);
        background: #fff;
        color: var(--rb-green-dark, #102f24);
    }

    .rb-video-card.is-playing .rb-video-play {
        opacity: 0;
        transform: translate(-50%, -50%) scale(.86);
    }

    .rb-video-watch {
        position: absolute;
        right: 12px;
        bottom: 12px;
        display: grid;
        width: 32px;
        height: 32px;
        padding-left: 2px;
        place-items: center;
        opacity: 0;
        transform: scale(.9);
        border: 1px solid rgba(255, 255, 255, .38);
        border-radius: 50%;
        background: rgba(16, 47, 36, .52);
        color: #fff;
        pointer-events: none;
        backdrop-filter: blur(8px);
        transition: opacity .25s ease, transform .25s ease, background .25s ease, color .25s ease;
    }

    .rb-video-card.is-playing .rb-video-watch {
        opacity: 1;
        transform: scale(1);
    }

    .rb-video-card.is-playing:hover .rb-video-watch {
        transform: scale(1.08);
        background: #fff;
        color: var(--rb-green-dark, #102f24);
    }

    .rb-video-meta {
        display: block;
        padding-top: 13px;
    }

    .rb-video-title {
        display: -webkit-box;
        overflow: hidden;
        color: var(--rb-ink, #242b25);
        font-family: 'El Messiri', Georgia, serif;
        font-size: clamp(18px, 1.5vw, 21px);
        font-weight: 400;
        line-height: 1.28;
        transition: color .2s ease;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .rb-video-card:hover .rb-video-title {
        color: var(--rb-green, #164b36);
    }

    /* Subtle social row */
    .rb-videos-social {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px 24px;
        margin-top: 34px;
        padding-top: 20px;
        border-top: 1px solid var(--rb-sand, #e9e2d4);
    }

    .rb-videos-social-label {
        color: var(--rb-muted, #6c726b);
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    .rb-videos-social-links {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px 24px;
    }

    .rb-videos-social-links a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--rb-green, #164b36);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .1em;
        text-decoration: none;
        text-transform: uppercase;
        transition: color .2s ease, opacity .2s ease;
    }

    .rb-videos-social-links a:hover {
        color: #0f7046;
    }

    /* Modal */
    .rb-vmodal[hidden] {
        display: none;
    }

    .rb-vmodal {
        position: fixed;
        z-index: 1000;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 24px;
        opacity: 0;
        font-family: 'Poppins', sans-serif;
        transition: opacity .25s ease;
    }

    .rb-vmodal.is-open {
        opacity: 1;
    }

    .rb-vmodal-backdrop {
        position: absolute;
        inset: 0;
        background: rgba(13, 22, 17, .94);
        backdrop-filter: blur(6px);
    }

    .rb-vmodal-panel {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 880px;
    }

    .rb-vmodal-panel.is-vertical {
        max-width: 390px;
    }

    .rb-vmodal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
    }

    .rb-vmodal-heading {
        min-width: 0;
    }

    .rb-vmodal-title {
        overflow: hidden;
        margin: 0;
        color: #fff;
        font-family: 'El Messiri', Georgia, serif;
        font-size: clamp(20px, 2vw, 25px);
        font-weight: 600;
        line-height: 1.2;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .rb-vmodal-meta {
        margin: 4px 0 0;
        color: rgba(255, 255, 255, .64);
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .16em;
        text-transform: uppercase;
    }

    .rb-vmodal-close {
        display: grid;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        padding: 0;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .32);
        border-radius: 50%;
        background: rgba(255, 255, 255, .1);
        color: #fff;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }

    .rb-vmodal-close:hover {
        background: #fff;
        color: var(--rb-green-dark, #102f24);
    }

    .rb-vmodal-stage {
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: 6px;
        background: #000;
        box-shadow: 0 28px 70px rgba(0, 0, 0, .45);
    }

    .rb-vmodal-frame-wrap {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 9;
        background: #000;
    }

    .rb-vmodal-frame-wrap.is-vertical {
        aspect-ratio: 9 / 16;
        height: min(74vh, 640px);
    }

    .rb-vmodal-frame {
        position: absolute;
        inset: 0;
    }

    .rb-vmodal-frame iframe,
    .rb-vmodal-frame video {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
        border: 0;
        background: #000;
    }

    .rb-vmodal-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 14px;
    }

    .rb-vmodal-external[hidden] {
        display: none;
    }

    .rb-vmodal-external {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 18px;
        border-radius: 4px;
        background: #eef1df;
        color: var(--rb-green-dark, #102f24) !important;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .12em;
        text-decoration: none;
        text-transform: uppercase;
        transition: background .2s ease;
    }

    .rb-vmodal-external:hover {
        background: #fff;
    }

    .rb-vmodal-hint {
        margin: 0;
        color: rgba(255, 255, 255, .56);
        font-size: 11px;
    }

    @keyframes rbVideoReveal {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: none;
        }
    }

    @media (max-width: 900px) {
        .rb-video-grid,
        .rb-video-grid.is-count-3,
        .rb-video-grid.is-count-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .rb-video-grid.is-count-2 .rb-video-frame {
            aspect-ratio: 3 / 4;
        }
    }

    @media (max-width: 620px) {
        .rb-videos-section.rb-section {
            padding: 58px 0;
        }

        .rb-videos-section .rb-container {
            width: min(calc(100% - 34px), 1220px);
        }

        .rb-videos-section .rb-section-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 25px;
        }

        .rb-videos-section .rb-section-heading h2 {
            font-size: 37px;
        }

        .rb-video-grid,
        .rb-video-grid.is-count-3,
        .rb-video-grid.is-count-2 {
            gap: 12px;
        }

        .rb-video-play {
            width: 42px;
            height: 42px;
        }

        .rb-video-watch {
            right: 9px;
            bottom: 9px;
            width: 28px;
            height: 28px;
        }

        .rb-video-meta {
            padding-top: 10px;
        }

        .rb-video-title {
            font-size: 16px;
        }

        .rb-videos-social {
            margin-top: 26px;
            padding-top: 16px;
        }

        .rb-vmodal {
            padding: 16px;
        }

        .rb-vmodal-frame-wrap.is-vertical {
            height: min(68vh, 560px);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .rb-videos-section *,
        .rb-vmodal * {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

<script>
(function () {
    var section = document.getElementById('videos');
    var grid = document.getElementById('rb-video-grid');
    var toggleBtn = document.getElementById('rb-video-toggle');
    var modal = document.getElementById('rb-video-modal');
    var panel = document.getElementById('rb-video-panel');
    var frameWrap = document.getElementById('rb-video-frame-wrap');
    var frame = document.getElementById('rb-video-frame');
    var titleEl = document.getElementById('rb-video-modal-title');
    var platformEl = document.getElementById('rb-video-modal-platform');
    var externalLink = document.getElementById('rb-video-external');
    var externalLabel = document.getElementById('rb-video-external-label');
    var closeBtn = document.getElementById('rb-video-close');

    if (!grid || !modal || !frame) return;

    var previewVideos = Array.prototype.slice.call(grid.querySelectorAll('[data-rb-preview-video]'));
    var extraCards = Array.prototype.slice.call(grid.querySelectorAll('[data-rb-video-extra]'));
    var reduceMotion = window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var modalOpen = false;
    var lastOpener = null;
    var previousOverflow = '';

    function playPreview(video) {
        var card = video.closest('[data-rb-video-card]');
        if (!card || card.hidden || reduceMotion || document.hidden || modalOpen) return;

        video.muted = true;
        video.defaultMuted = true;
        video.loop = true;
        video.playsInline = true;

        var promise = video.play();
        if (promise && typeof promise.catch === 'function') {
            promise.catch(function () {
                card.classList.remove('is-playing');
            });
        }
    }

    function pausePreview(video) {
        var card = video.closest('[data-rb-video-card]');
        if (!video.paused) {
            try { video.pause(); } catch (e) {}
        }
        if (card) card.classList.remove('is-playing');
    }

    function pauseAllPreviews() {
        previewVideos.forEach(pausePreview);
    }

    function syncVisiblePreviews() {
        if (document.hidden || modalOpen || reduceMotion) {
            pauseAllPreviews();
            return;
        }

        previewVideos.forEach(function (video) {
            var card = video.closest('[data-rb-video-card]');
            if (card && !card.hidden && card.getAttribute('data-in-view') === '1') {
                playPreview(video);
            } else {
                pausePreview(video);
            }
        });
    }

    previewVideos.forEach(function (video) {
        var card = video.closest('[data-rb-video-card]');

        video.addEventListener('loadedmetadata', function () {
            if (video.paused && video.currentTime < 0.05 && isFinite(video.duration) && video.duration > 0.2) {
                try { video.currentTime = 0.1; } catch (e) {}
            }
        });

        video.addEventListener('playing', function () {
            if (card) card.classList.add('is-playing');
        });

        video.addEventListener('pause', function () {
            if (card) card.classList.remove('is-playing');
        });

        video.addEventListener('ended', function () {
            if (video.loop) {
                try { video.currentTime = 0; } catch (e) {}
                playPreview(video);
            }
        });
    });

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                var card = entry.target;
                var video = card.querySelector('[data-rb-preview-video]');
                if (!video) return;

                if (!card.hidden && entry.isIntersecting && entry.intersectionRatio >= 0.25) {
                    card.setAttribute('data-in-view', '1');
                    playPreview(video);
                } else if (card.hidden || !entry.isIntersecting || entry.intersectionRatio < 0.1) {
                    card.setAttribute('data-in-view', '0');
                    pausePreview(video);
                }
            });
        }, { threshold: [0, 0.1, 0.25] });

        previewVideos.forEach(function (video) {
            var card = video.closest('[data-rb-video-card]');
            if (card) observer.observe(card);
        });
    } else {
        previewVideos.forEach(function (video) {
            var card = video.closest('[data-rb-video-card]');
            if (card && !card.hidden) {
                card.setAttribute('data-in-view', '1');
                playPreview(video);
            }
        });
    }

    if (toggleBtn && extraCards.length) {
        var toggleLabel = toggleBtn.querySelector('[data-rb-toggle-label]');
        var toggleArrow = toggleBtn.querySelector('[data-rb-toggle-arrow]');

        toggleBtn.addEventListener('click', function () {
            var expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
            var showMore = !expanded;

            toggleBtn.setAttribute('aria-expanded', showMore ? 'true' : 'false');
            if (toggleLabel) toggleLabel.textContent = showMore ? 'Show fewer videos' : 'Explore more videos';
            if (toggleArrow) toggleArrow.textContent = showMore ? '↑' : '→';

            extraCards.forEach(function (card) {
                var video = card.querySelector('[data-rb-preview-video]');
                if (showMore) {
                    card.hidden = false;
                    card.classList.add('is-revealed');
                    if (video && video.preload === 'none') {
                        video.preload = 'metadata';
                        if (video.readyState === 0) video.load();
                    }
                } else {
                    if (video) pausePreview(video);
                    card.setAttribute('data-in-view', '0');
                    card.classList.remove('is-revealed');
                    card.hidden = true;
                }
            });

            if (!showMore && section && section.getBoundingClientRect().top < 0) {
                section.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            }
        });
    }

    function mediaTypeFor(url) {
        var clean = (url || '').split('?')[0].split('#')[0].toLowerCase();
        if (clean.indexOf('.webm') !== -1) return 'video/webm';
        if (clean.indexOf('.ogg') !== -1 || clean.indexOf('.ogv') !== -1) return 'video/ogg';
        if (clean.indexOf('.mov') !== -1) return 'video/quicktime';
        return 'video/mp4';
    }

    function openVideo(card) {
        var embedUrl = card.getAttribute('data-embed-url') || '';
        var playableUrl = card.getAttribute('data-playable-url') || '';
        var externalUrl = card.getAttribute('data-external-url') || '';
        var platform = card.getAttribute('data-platform') || 'Video';
        var vertical = card.getAttribute('data-vertical') === '1';

        if (!embedUrl && !playableUrl) {
            if (externalUrl) window.open(externalUrl, '_blank', 'noopener');
            return;
        }

        if (modal.hidden) {
            lastOpener = card;
            previousOverflow = document.body.style.overflow;
        }

        modalOpen = true;
        pauseAllPreviews();

        if (titleEl) titleEl.textContent = card.getAttribute('data-title') || '';
        if (platformEl) platformEl.textContent = platform;

        frame.innerHTML = '';
        panel.classList.toggle('is-vertical', vertical);
        frameWrap.classList.toggle('is-vertical', vertical);

        if (embedUrl) {
            var iframe = document.createElement('iframe');
            iframe.src = embedUrl;
            iframe.title = card.getAttribute('data-title') || 'Video';
            iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture; encrypted-media');
            iframe.setAttribute('allowfullscreen', '');
            frame.appendChild(iframe);
        } else {
            var video = document.createElement('video');
            video.controls = true;
            video.autoplay = true;
            video.loop = true;
            video.playsInline = true;
            video.preload = 'metadata';

            video.addEventListener('loadedmetadata', function () {
                if (video.videoHeight > video.videoWidth) {
                    panel.classList.add('is-vertical');
                    frameWrap.classList.add('is-vertical');
                }
            });

            var source = document.createElement('source');
            source.src = playableUrl;
            source.type = mediaTypeFor(playableUrl);
            video.appendChild(source);
            video.appendChild(document.createTextNode('Your browser does not support video playback.'));
            frame.appendChild(video);
        }

        if (externalUrl && externalLink) {
            externalLink.href = externalUrl;
            if (externalLabel) externalLabel.textContent = 'Watch on ' + platform;
            externalLink.hidden = false;
        } else if (externalLink) {
            externalLink.hidden = true;
        }

        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        window.requestAnimationFrame(function () {
            modal.classList.add('is-open');
        });

        if (closeBtn) closeBtn.focus();
    }

    function closeVideo() {
        var activeVideo = frame.querySelector('video');
        if (activeVideo) {
            try { activeVideo.pause(); } catch (e) {}
        }

        frame.innerHTML = '';
        modalOpen = false;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = previousOverflow;

        window.setTimeout(function () {
            if (!modal.classList.contains('is-open')) {
                modal.hidden = true;
                if (lastOpener && lastOpener.focus) {
                    lastOpener.focus({ preventScroll: true });
                }
            }
        }, 250);

        syncVisiblePreviews();
    }

    grid.addEventListener('click', function (event) {
        var card = event.target.closest('[data-rb-video-card]');
        if (!card) return;
        event.preventDefault();
        openVideo(card);
    });

    if (closeBtn) closeBtn.addEventListener('click', closeVideo);

    var backdrop = modal.querySelector('[data-rb-video-close]');
    if (backdrop) backdrop.addEventListener('click', closeVideo);

    document.addEventListener('keydown', function (event) {
        if (modalOpen && event.key === 'Escape') closeVideo();
    });

    document.addEventListener('visibilitychange', syncVisiblePreviews);
})();
</script>
@endif
