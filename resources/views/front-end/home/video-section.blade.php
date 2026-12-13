@if(($videos ?? collect())->count())
@php
  $socialIcons = [
    'facebook' => '<svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>',
    'instagram' => '<svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.25"/><circle cx="17.4" cy="6.6" r="0.6" fill="currentColor" stroke="none"/></svg>',
    'youtube' => '<svg class="w-[18px] h-[18px]" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136C19.505 20.495 12 20.495 12 20.495s7.505 0 9.377-.505A3.017 3.017 0 0023.498 12c0-1.782-.145-3.53-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
  ];
@endphp

<!-- 4a. Videos -->
<section class="w-full py-12 lg:py-16 relative overflow-hidden" style="background:#F2EEE3;">

  <div class="relative max-w-7xl mx-auto px-6 md:px-10">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8 lg:mb-10">
      <div class="max-w-2xl">
        <span class="inline-flex items-center gap-3 text-[11px] uppercase tracking-[0.24em] font-semibold text-[#145C39] mb-4">
          <span class="h-px w-9 bg-[#D6C5A5]"></span>
          Watch · Learn · Be Inspired
        </span>
        <h2 class="font-headline-lg text-[36px] lg:text-[44px] leading-[1.15] text-primary font-semibold mb-3">Inside the Lounge, In Motion</h2>
              </div>

      <div class="flex flex-wrap items-center gap-3 shrink-0">
        @if(!empty($site_data->instagram))
          <a href="{{ $site_data->instagram }}" target="_blank" rel="noopener" class="rb-social-btn rb-social-instagram">
            {!! $socialIcons['instagram'] !!} <span>Instagram</span>
          </a>
        @endif
        @if(!empty($site_data->facebook))
          <a href="{{ $site_data->facebook }}" target="_blank" rel="noopener" class="rb-social-btn rb-social-facebook">
            {!! $socialIcons['facebook'] !!} <span>Facebook</span>
          </a>
        @endif
        @if(!empty($site_data->youtube))
          <a href="{{ $site_data->youtube }}" target="_blank" rel="noopener" class="rb-social-btn rb-social-youtube">
            {!! $socialIcons['youtube'] !!} <span>YouTube</span>
          </a>
        @endif

        <div class="hidden md:flex items-center gap-2 ml-1">
          <button type="button" id="rb-video-prev" aria-label="Scroll videos left" class="neu-btn w-12 h-12 rounded-full flex items-center justify-center disabled:opacity-40" style="color:#145C39 !important;">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_back</span>
          </button>
          <button type="button" id="rb-video-next" aria-label="Scroll videos right" class="neu-btn w-12 h-12 rounded-full flex items-center justify-center disabled:opacity-40" style="color:#145C39 !important;">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">arrow_forward</span>
          </button>
        </div>
      </div>
    </div>

    <div class="relative">
      <div id="rb-video-scroller" class="rb-video-scroller flex gap-5 overflow-x-auto snap-x snap-mandatory pb-8 pt-6 px-3 -mx-3 cursor-grab select-none">
        @foreach($videos as $videoItem)
          @php
            $vThumb = $videoItem->thumbnailUrl();
            $vThumbFallback = !empty($videoItem->thumbnail) ? asset('uploads/Video/'.$videoItem->thumbnail) : null;
            $vEmbed = $videoItem->embedUrl();
            $vPlayable = $videoItem->playable_url;
            $vExternal = $videoItem->externalUrl();
            $vVertical = $videoItem->is_vertical ? '1' : '0';
            $vWatchLabel = ($vEmbed || $vPlayable) ? 'Watch Video' : 'Watch on ' . $videoItem->platform_label;
          @endphp
          <button
            type="button"
            class="rb-video-card neu-card group relative shrink-0 snap-start w-[212px] sm:w-[228px] lg:w-[242px] text-left rounded-[24px] focus:outline-none"
            data-rb-video-card
            data-title="{{ $videoItem->title }}"
            data-platform="{{ $videoItem->platform_label }}"
            data-source-type="{{ $videoItem->source_type }}"
            data-embed-url="{{ $vEmbed ?: '' }}"
            data-playable-url="{{ $vPlayable ?: '' }}"
            data-external-url="{{ $vExternal ?: '' }}"
            data-vertical="{{ $vVertical }}"
            aria-label="Play video: {{ $videoItem->title }}"
          >
            <span class="block p-3 pb-0">
              <span class="relative block aspect-[1/1] overflow-hidden rounded-[16px]" style="background:#E9E3D3;">
                <span class="absolute inset-0 flex flex-col items-center justify-center gap-2 px-6 text-center" style="background:linear-gradient(160deg,#E9EAE0 0%,#F2EEE3 100%);">
                  <span class="material-symbols-outlined" style="font-size:52px;color:rgba(20,92,57,0.25);font-variation-settings:'FILL' 1;" aria-hidden="true">play_circle</span>
                  <span class="text-[10px] uppercase tracking-[0.18em] font-semibold" style="color:rgba(20,92,57,0.5);">{{ $videoItem->platform_label }}</span>
                </span>

                @if($vThumb)
                  <img
                    src="{{ $vThumb }}"
                    alt="{{ $videoItem->title }}"
                    loading="lazy"
                    draggable="false"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]"
                    onerror="this.onerror=null;{{ $vThumbFallback ? "this.src='" . $vThumbFallback . "';" : "this.remove();" }}"
                  >
                @endif

                <span class="absolute inset-0 bg-[#145C39]/0 transition-colors duration-300 group-hover:bg-[#145C39]/10"></span>
                <span class="neu-well absolute inset-0 rounded-[16px] pointer-events-none z-[5]" aria-hidden="true"></span>

                <span class="neu-badge absolute top-3 left-3 z-20 inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-[10px] uppercase tracking-[0.12em] font-bold" style="color:#145C39 !important;">
                  <span class="w-1.5 h-1.5 rounded-full bg-[#0F9948]"></span>
                  {{ $videoItem->platform_label }}
                </span>

                <span class="neu-play absolute bottom-3 right-3 z-20 w-11 h-11 rounded-full flex items-center justify-center">
                  <span class="material-symbols-outlined text-[22px] translate-x-[1px]" style="font-variation-settings:'FILL' 1;" aria-hidden="true">play_arrow</span>
                </span>
              </span>
            </span>

            <span class="block px-5 pt-4 pb-5">
              <span class="block text-[10px] uppercase tracking-[0.16em] font-bold mb-1" style="color:#0F9948 !important;">{{ $videoItem->platform_label }}</span>
              <span class="block text-[15px] font-semibold leading-snug line-clamp-2 min-h-[42px]" style="color:#292D29 !important;">{{ $videoItem->title }}</span>
              @if($videoItem->description)
                <span class="block text-[12.5px] leading-relaxed line-clamp-2 min-h-[38px] mt-1" style="color:#655D53 !important;">{{ $videoItem->description }}</span>
              @else
                <span class="block min-h-[38px] mt-1" aria-hidden="true"></span>
              @endif
              <span class="neu-groove block mt-3.5 mb-3" aria-hidden="true"></span>
              <span class="flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-[0.14em] font-bold" style="color:#145C39 !important;">
                  {{ $vWatchLabel }}
                  <span class="material-symbols-outlined text-[16px] transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </span>
                <span class="material-symbols-outlined text-[20px]" style="color:#B7A67F !important;font-variation-settings:'FILL' 1;" aria-hidden="true">play_circle</span>
              </span>
            </span>
          </button>
        @endforeach
      </div>

      <div class="hidden md:block absolute inset-y-0 left-0 w-10 pointer-events-none" style="background:linear-gradient(90deg,#F2EEE3 0%,rgba(242,238,227,0) 100%);"></div>
      <div class="hidden md:block absolute inset-y-0 right-0 w-10 pointer-events-none" style="background:linear-gradient(-90deg,#F2EEE3 0%,rgba(242,238,227,0) 100%);"></div>
    </div>

    <div class="flex items-center gap-4 mt-1">
      <div class="flex-1 h-1.5 rounded-full overflow-hidden" style="background:#E7E0CC;box-shadow:inset 2px 2px 4px rgba(173,164,146,0.45), inset -2px -2px 4px rgba(255,255,255,0.75);">
        <div id="rb-video-progress" class="h-full rounded-full bg-[#0F9948] transition-all duration-200" style="width:18%;"></div>
      </div>
          </div>
  </div>
</section>

<!-- Video player modal -->
<div id="rb-video-modal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true" aria-label="Video player">
  <div class="absolute inset-0 bg-[#0B2418]/92 backdrop-blur-sm" data-rb-video-close style="background:rgba(11,36,24,0.92);"></div>
  <div id="rb-video-panel" class="relative w-full max-w-4xl">
    <div class="flex items-center justify-between gap-4 mb-3 px-1">
      <div class="min-w-0">
        <p id="rb-video-modal-title" class="text-white font-semibold text-[16px] sm:text-[18px] truncate"></p>
        <p class="text-white/60 text-[11px] uppercase tracking-[0.16em] font-semibold mt-0.5"><span id="rb-video-modal-platform"></span> · RB Hair &amp; Beauty Lounge</p>
      </div>
      <button type="button" id="rb-video-close" aria-label="Close video" class="shrink-0 w-11 h-11 rounded-full bg-white/15 hover:bg-white text-white hover:text-[#145C39] border border-white/30 flex items-center justify-center transition-colors">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">close</span>
      </button>
    </div>

    <div class="rounded-2xl overflow-hidden bg-black shadow-[0_30px_80px_rgba(0,0,0,0.45)] border border-white/10">
      <div id="rb-video-frame-wrap" class="relative w-full aspect-video bg-black">
        <div id="rb-video-frame" class="absolute inset-0 flex items-center justify-center text-white/70 text-sm px-6 text-center"></div>
      </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 mt-3 px-1">
      <a id="rb-video-external" href="#" target="_blank" rel="noopener" class="hidden items-center gap-2 rounded-full bg-white px-5 py-2.5 min-h-[42px] text-[11px] uppercase tracking-[0.12em] font-semibold text-[#145C39] hover:bg-[#EDE80B] transition-colors">
        <span id="rb-video-external-label">Watch on platform</span>
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
      </a>
      <p class="text-white/55 text-[12px]">Tap outside or press Esc to close</p>
    </div>
  </div>
</div>

<style>
  .rb-video-scroller{ scrollbar-width:none; -ms-overflow-style:none; -webkit-overflow-scrolling:touch; }
  .rb-video-card.neu-card{ background:#F2EEE3; box-shadow:7px 7px 15px rgba(173,164,146,0.45), -7px -7px 15px rgba(255,255,255,0.85); transition:transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s cubic-bezier(.22,1,.36,1); }
  .rb-video-card.neu-card:hover{ transform:translateY(-3px); box-shadow:10px 12px 24px rgba(173,164,146,0.5), -7px -7px 15px rgba(255,255,255,0.9); }
  .rb-video-card:focus-visible{ outline:2px solid #0F9948; outline-offset:4px; }
  .neu-well{ box-shadow:inset 3px 3px 8px rgba(41,45,41,0.20), inset -3px -3px 8px rgba(255,255,255,0.55); }
  .neu-badge{ background:rgba(242,238,227,0.96); box-shadow:inset 2px 2px 4px rgba(173,164,146,0.45), inset -2px -2px 4px rgba(255,255,255,0.75); }
  .neu-play{ background:#F2EEE3; color:#145C39; box-shadow:4px 4px 9px rgba(173,164,146,0.55), -4px -4px 9px rgba(255,255,255,0.9); transition:box-shadow .3s ease, transform .3s ease, color .3s ease; }
  .rb-video-card:hover .neu-play{ box-shadow:inset 3px 3px 7px rgba(173,164,146,0.55), inset -3px -3px 7px rgba(255,255,255,0.85); color:#0F9948; transform:scale(0.96); }
  .neu-btn{ background:#F2EEE3; box-shadow:4px 4px 9px rgba(173,164,146,0.55), -4px -4px 9px rgba(255,255,255,0.9); transition:box-shadow .3s ease, background-color .3s ease, color .3s ease; }
  .neu-btn:hover{ box-shadow:inset 3px 3px 7px rgba(173,164,146,0.55), inset -3px -3px 7px rgba(255,255,255,0.85); }
  .neu-groove{ height:1px; background:rgba(173,164,146,0.38); box-shadow:0 1px 0 rgba(255,255,255,0.75); }
  .rb-social-btn{ display:inline-flex; align-items:center; justify-content:center; gap:10px; min-height:46px; padding:10px 20px; border-radius:999px; color:#FFFFFF !important; font-family:'Poppins',sans-serif; font-size:11px; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; text-decoration:none; transition:transform .3s ease, box-shadow .3s ease, filter .3s ease; }
  .rb-social-btn svg{ width:18px; height:18px; flex-shrink:0; }
  .rb-social-btn:hover{ transform:translateY(-2px); filter:brightness(1.07); color:#FFFFFF !important; }
  .rb-social-instagram{ background:linear-gradient(45deg,#F58529 0%,#DD2A7B 55%,#8134AF 100%); box-shadow:0 10px 22px rgba(221,42,123,0.28); }
  .rb-social-instagram:hover{ box-shadow:0 14px 28px rgba(221,42,123,0.38); }
  .rb-social-facebook{ background:#1877F2; box-shadow:0 10px 22px rgba(24,119,242,0.30); }
  .rb-social-facebook:hover{ box-shadow:0 14px 28px rgba(24,119,242,0.40); }
  .rb-social-youtube{ background:#FF0000; box-shadow:0 10px 22px rgba(255,0,0,0.26); }
  .rb-social-youtube:hover{ box-shadow:0 14px 28px rgba(255,0,0,0.36); }
  @media (prefers-reduced-motion: reduce){ .rb-social-btn{ transition:none; } .rb-social-btn:hover{ transform:none; } }
  @media (prefers-reduced-motion: reduce){ .rb-video-card.neu-card, .neu-play, .neu-btn{ transition:none; } .rb-video-card.neu-card:hover{ transform:none; } }
  .rb-video-scroller::-webkit-scrollbar{ display:none; width:0; height:0; }
  .rb-video-scroller.rb-dragging{ cursor:grabbing !important; scroll-snap-type:none !important; }
</style>

<script>
(function () {
  var scroller = document.getElementById('rb-video-scroller');
  var modal = document.getElementById('rb-video-modal');
  var panel = document.getElementById('rb-video-panel');
  var frameWrap = document.getElementById('rb-video-frame-wrap');
  var frame = document.getElementById('rb-video-frame');
  var titleEl = document.getElementById('rb-video-modal-title');
  var platformEl = document.getElementById('rb-video-modal-platform');
  var externalLink = document.getElementById('rb-video-external');
  var externalLabel = document.getElementById('rb-video-external-label');
  var closeBtn = document.getElementById('rb-video-close');
  var prevBtn = document.getElementById('rb-video-prev');
  var nextBtn = document.getElementById('rb-video-next');
  var progress = document.getElementById('rb-video-progress');
  var lastOpener = null;
  var suppressClickUntil = 0;

  if (!scroller || !modal || !frame) return;

  function stepSize() {
    var card = scroller.querySelector('[data-rb-video-card]');
    return card ? (card.offsetWidth + 20) : 320;
  }

  function updateChrome() {
    var max = scroller.scrollWidth - scroller.clientWidth;
    var pct = max > 0 ? (scroller.scrollLeft / max) : 0;
    if (progress) progress.style.width = (18 + pct * 82) + '%';
    if (prevBtn) prevBtn.disabled = scroller.scrollLeft <= 4;
    if (nextBtn) nextBtn.disabled = scroller.scrollLeft >= max - 4;
  }

  if (prevBtn) prevBtn.addEventListener('click', function () {
    scroller.scrollBy({ left: -stepSize(), behavior: 'smooth' });
  });
  if (nextBtn) nextBtn.addEventListener('click', function () {
    scroller.scrollBy({ left: stepSize(), behavior: 'smooth' });
  });

  scroller.addEventListener('scroll', function () { window.requestAnimationFrame(updateChrome); }, { passive: true });
  window.addEventListener('resize', updateChrome);
  updateChrome();
  window.setTimeout(updateChrome, 300);

  // Desktop drag-to-scroll (mouse only); a real drag suppresses the card click.
  var dragging = false, startX = 0, startScroll = 0, moved = false;
  scroller.addEventListener('pointerdown', function (event) {
    if (event.pointerType !== 'mouse' || event.button !== 0) return;
    dragging = true; moved = false;
    startX = event.clientX; startScroll = scroller.scrollLeft;
  });
  scroller.addEventListener('pointermove', function (event) {
    if (!dragging) return;
    var dx = event.clientX - startX;
    if (Math.abs(dx) > 6) {
      moved = true;
      scroller.classList.add('rb-dragging');
      scroller.scrollLeft = startScroll - dx;
    }
  });
  function endDrag() {
    if (!dragging) return;
    dragging = false;
    scroller.classList.remove('rb-dragging');
    if (moved) suppressClickUntil = Date.now() + 250;
  }
  scroller.addEventListener('pointerup', endDrag);
  scroller.addEventListener('pointercancel', endDrag);
  scroller.addEventListener('pointerleave', endDrag);

  function mediaTypeFor(url) {
    var clean = (url || '').split('?')[0].toLowerCase();
    if (clean.indexOf('.webm') !== -1) return 'video/webm';
    if (clean.indexOf('.ogg') !== -1 || clean.indexOf('.ogv') !== -1) return 'video/ogg';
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

    lastOpener = card;
    if (titleEl) titleEl.textContent = card.getAttribute('data-title') || '';
    if (platformEl) platformEl.textContent = platform;

    frame.innerHTML = '';
    frameWrap.style.aspectRatio = '';
    frameWrap.style.height = '';
    panel.style.maxWidth = '';

    if (embedUrl) {
      var iframe = document.createElement('iframe');
      iframe.src = embedUrl;
      iframe.title = card.getAttribute('data-title') || 'Video';
      iframe.setAttribute('frameborder', '0');
      iframe.setAttribute('allow', 'autoplay; fullscreen; picture-in-picture; encrypted-media');
      iframe.setAttribute('allowfullscreen', '');
      iframe.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border:0;';
      frame.appendChild(iframe);

      if (vertical) {
        panel.style.maxWidth = '400px';
        frameWrap.style.aspectRatio = '9 / 16';
        frameWrap.style.height = 'min(74vh, 640px)';
      }
    } else {
      var video = document.createElement('video');
      video.controls = true;
      video.autoplay = true;
      video.playsInline = true;
      video.preload = 'metadata';
      video.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border:0;background:#000;';
      var source = document.createElement('source');
      source.src = playableUrl;
      source.type = mediaTypeFor(playableUrl);
      video.appendChild(source);
      video.innerHTML += 'Your browser does not support video playback.';
      frame.appendChild(video);

      if (vertical) {
        panel.style.maxWidth = '400px';
        frameWrap.style.aspectRatio = '9 / 16';
        frameWrap.style.height = 'min(74vh, 640px)';
      }
    }

    if (externalUrl) {
      externalLink.href = externalUrl;
      externalLabel.textContent = 'Watch on ' + platform;
      externalLink.classList.remove('hidden');
      externalLink.classList.add('inline-flex');
    } else {
      externalLink.classList.add('hidden');
      externalLink.classList.remove('inline-flex');
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
    if (closeBtn) closeBtn.focus({ preventScroll: true });
  }

  function closeVideo() {
    var video = frame.querySelector('video');
    if (video) { try { video.pause(); } catch (e) {} }
    frame.innerHTML = '';
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
    if (lastOpener && lastOpener.focus) lastOpener.focus({ preventScroll: true });
  }

  scroller.addEventListener('click', function (event) {
    if (Date.now() < suppressClickUntil) return;
    var card = event.target.closest ? event.target.closest('[data-rb-video-card]') : null;
    if (!card) return;
    event.preventDefault();
    openVideo(card);
  });

  if (closeBtn) closeBtn.addEventListener('click', closeVideo);
  var backdrop = modal.querySelector('[data-rb-video-close]');
  if (backdrop) backdrop.addEventListener('click', closeVideo);
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !modal.classList.contains('hidden')) closeVideo();
  });
})();
</script>
@endif
