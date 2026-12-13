<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta name="title" content="{!! isset($meta_title) ? $meta_title : SITE_META_TITLE !!}">
<meta name="description" content="{!! isset($meta_description) ? $meta_description : SITE_META_DESCRIPTION !!}">
<meta name="keywords" content="{!! isset($meta_keywords) ? $meta_keywords : SITE_META_KEYWORDS !!}">
<link rel="icon" type="image/png" href="{{asset('uploads/Settings/thumbnail/'.$site_data->fav_icon)}}">
<title>@isset($pagetitle) {{ $pagetitle }} : {{ SITE_TITLE }} @else {{ SITE_TITLE }} @endisset</title>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,300,0,0" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
@layer base{html,body{margin:0;padding:0;}html{scroll-behavior:smooth;overflow-x:clip;}body{overscroll-behavior-x:none;overflow-x:clip;font-family:'Poppins',sans-serif !important;background:#F7F4EC;color:#292D29;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;}html,body,button,input,select,textarea{font-family:'Poppins',sans-serif !important;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}img,video{max-width:100%;height:auto;}a,button{ -webkit-tap-highlight-color: transparent; }
}
::-webkit-scrollbar{display:none;}
body, .font-body-sm, .font-body-md, .font-body-lg, .font-label-sm, .font-label-md, .font-label-lg,
.font-headline-sm, .font-headline-md, .font-headline-lg, .font-headline-xl, .font-headline-lg-mobile, .font-headline-xl-mobile,
h1,h2,h3,h4,h5,h6,p,a,span,li,button,input,textarea,select,label,div { font-family: 'El Messiri', sans-serif !important; }
.material-symbols-outlined { font-family: 'Material Symbols Outlined' !important; font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; line-height:1; vertical-align:middle; }
::selection{background:#EDE80B;color:#292D29;}
:focus-visible{outline:2px solid #0F9948;outline-offset:3px;}
/* Form consistency */
input[type="text"],input[type="email"],input[type="tel"],input[type="url"],input[type="date"],input[type="number"],select,textarea{min-height:48px;}
textarea{min-height:120px;}
/* Avoid horizontal scroll from long words */
p,h1,h2,h3,h4,h5,h6,li,a,span{overflow-wrap:break-word;word-wrap:break-word;}

  /* Description alignment */
  main p, main .prose, main .prose p, main .prose li, main .text-on-surface-variant { text-align: justify; }
  main p.text-left, main .prose.text-left { text-align: left !important; }
  #home-hero-slider .hero-copy p, #home-hero-slider .hero-copy .hero-title, #home-hero-slider .hero-copy { text-align: center !important; }
</style>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          "on-tertiary": "#292D29","surface-container-lowest": "#ffffff","error-container": "#ffdad6","surface-container-low": "#FBF8F1","primary-container": "#0F9948","on-secondary-fixed": "#292D29","surface": "#F7F4EC","surface-dim": "#F1EBDF","primary-fixed-dim": "#7FD8A8","secondary-container": "#D6C5A5","on-tertiary-fixed": "#145C39","tertiary": "#0F9948","on-secondary-container": "#292D29","on-primary-container": "#ffffff","surface-tint": "#0F9948","outline": "#D6C5A5","on-tertiary-fixed-variant": "#145C39","outline-variant": "#E4D9C2","on-error": "#ffffff","on-surface-variant": "#655D53","inverse-surface": "#292D29","tertiary-fixed": "#EDE80B","primary": "#145C39","surface-container-highest": "#D6C5A5","on-primary-fixed": "#ffffff","on-surface": "#292D29","surface-variant": "#ffffff","on-tertiary-container": "#ffffff","surface-container-high": "#EAE2D2","error": "#ba1a1a","secondary-fixed-dim": "#D6C5A5","tertiary-container": "#0F9948","background": "#F7F4EC","surface-bright": "#ffffff","on-secondary": "#ffffff","inverse-primary": "#D6C5A5","tertiary-fixed-dim": "#EDE80B","on-secondary-fixed-variant": "#145C39","surface-container": "#F1EBDF","inverse-on-surface": "#F7F4EC","on-background": "#292D29","secondary-fixed": "#D6C5A5","on-error-container": "#93000a","secondary": "#145C39","primary-fixed": "#D6C5A5","on-primary-fixed-variant": "#145C39","on-primary": "#ffffff"
        },
        borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
        spacing: { "margin": "2.5rem", "space-xl": "2.5rem", "gutter": "1.5rem", "space-sm": "0.5rem", "space-lg": "1.5rem", "gutter-mobile": "1rem", "margin-mobile": "1.25rem", "space-xs": "0.25rem", "space-md": "1rem" },
        fontFamily: { "body-sm":["El Messiri","Helvetica Neue","Arial","sans-serif"],"body-md":["El Messiri","Helvetica Neue","Arial","sans-serif"],"label-md":["El Messiri","Helvetica Neue","Arial","sans-serif"],"headline-md":["El Messiri","Helvetica Neue","Arial","sans-serif"],"headline-xl":["El Messiri","Helvetica Neue","Arial","sans-serif"],"headline-lg-mobile":["El Messiri","Helvetica Neue","Arial","sans-serif"],"headline-sm":["El Messiri","Helvetica Neue","Arial","sans-serif"],"label-lg":["El Messiri","Helvetica Neue","Arial","sans-serif"],"label-sm":["El Messiri","Helvetica Neue","Arial","sans-serif"],"headline-xl-mobile":["El Messiri","Helvetica Neue","Arial","sans-serif"],"body-lg":["El Messiri","Helvetica Neue","Arial","sans-serif"],"headline-lg":["El Messiri","Helvetica Neue","Arial","sans-serif"] },
        fontSize: {
          "body-sm":["13px",{"lineHeight":"20px","fontWeight":"400"}],"body-md":["15px",{"lineHeight":"24px","fontWeight":"400"}],"label-md":["12px",{"lineHeight":"16px","letterSpacing":"0.06em","fontWeight":"600"}],"headline-md":["28px",{"lineHeight":"36px","fontWeight":"500"}],"headline-xl":["52px",{"lineHeight":"60px","letterSpacing":"-0.02em","fontWeight":"600"}],"headline-lg-mobile":["28px",{"lineHeight":"34px","fontWeight":"600"}],"headline-sm":["22px",{"lineHeight":"28px","fontWeight":"500"}],"label-lg":["14px",{"lineHeight":"20px","letterSpacing":"0.04em","fontWeight":"600"}],"label-sm":["11px",{"lineHeight":"14px","letterSpacing":"0.08em","fontWeight":"600"}],"headline-xl-mobile":["36px",{"lineHeight":"42px","letterSpacing":"-0.01em","fontWeight":"600"}],"body-lg":["18px",{"lineHeight":"28px","fontWeight":"400"}],"headline-lg":["40px",{"lineHeight":"48px","letterSpacing":"-0.015em","fontWeight":"600"}]
        }
      }
    }
  }
</script>
@yield('page-specific-css')
<style>
  /* Smooth reveal animations (only when JS is active) */
  .js-anim .reveal { opacity: 0; transform: translateY(28px); transition: opacity .75s cubic-bezier(.22,1,.36,1), transform .75s cubic-bezier(.22,1,.36,1); will-change: opacity, transform; }
  .js-anim .reveal.is-visible { opacity: 1; transform: translateY(0); }
  .js-anim .reveal-left { opacity: 0; transform: translateX(-32px); transition: opacity .75s cubic-bezier(.22,1,.36,1), transform .75s cubic-bezier(.22,1,.36,1); will-change: opacity, transform; }
  .js-anim .reveal-left.is-visible { opacity: 1; transform: translateX(0); }
  .js-anim .reveal-right { opacity: 0; transform: translateX(32px); transition: opacity .75s cubic-bezier(.22,1,.36,1), transform .75s cubic-bezier(.22,1,.36,1); will-change: opacity, transform; }
  .js-anim .reveal-right.is-visible { opacity: 1; transform: translateX(0); }
  .js-anim .reveal-scale { opacity: 0; transform: scale(.96); transition: opacity .75s cubic-bezier(.22,1,.36,1), transform .75s cubic-bezier(.22,1,.36,1); will-change: opacity, transform; }
  .js-anim .reveal-scale.is-visible { opacity: 1; transform: scale(1); }
  .stagger-1 { transition-delay: .05s; } .stagger-2 { transition-delay: .12s; } .stagger-3 { transition-delay: .2s; } .stagger-4 { transition-delay: .28s; } .stagger-5 { transition-delay: .36s; }
  /* Above-the-fold hero entrance */
  @keyframes rbFadeUp { from { opacity:0; transform: translateY(24px); } to { opacity:1; transform: translateY(0); } }
  @keyframes rbFadeIn { from { opacity:0; } to { opacity:1; } }
  .js-anim .hero-anim { opacity:0; animation: rbFadeUp .9s cubic-bezier(.22,1,.36,1) forwards; will-change: opacity, transform; }
  .js-anim .hero-anim.is-visible { opacity:1; }
  .hero-anim-d1 { animation-delay: .08s; } .hero-anim-d2 { animation-delay: .2s; } .hero-anim-d3 { animation-delay: .34s; } .hero-anim-d4 { animation-delay: .48s; } .hero-anim-d5 { animation-delay: .62s; }
  .js-anim .hero-media-anim { opacity:0; animation: rbFadeIn 1.1s ease forwards; animation-delay: .05s; }
  /* Smooth hover transitions for interactive elements */
  a, button, .transition-all, img { transition-property: color, background-color, border-color, box-shadow, transform, opacity, filter; transition-duration: .28s; transition-timing-function: ease; }
  main img { transition: transform .7s cubic-bezier(.22,1,.36,1), filter .45s ease; }
  main .group:hover img, main a:hover img { transform: scale(1.03); }
  /* Buttons/links polish */
  a[class~="bg-primary"], a[class~="bg-surface"], button[class~="bg-primary"] { will-change: transform; }
  a[class~="bg-primary"]:hover, button[class~="bg-primary"]:hover { transform: translateY(-1px); }
  a[class~="bg-primary"]:active, button[class~="bg-primary"]:active { transform: translateY(0); }
  /* Card consistency */
  .rb-card, [class*="rounded-2xl"][class*="border"][class*="shadow"] { transition: box-shadow .35s ease, transform .35s ease, border-color .35s ease; }
  .rb-card:hover { transform: translateY(-3px); box-shadow: 0 18px 40px rgba(10,41,30,.08); }
  /* Prose/content defaults */
  .prose p { margin-bottom: 1em; line-height: 1.75; }
  .prose ul { list-style: disc; padding-left: 1.25rem; margin: 0 0 1em; }
  .prose ol { list-style: decimal; padding-left: 1.25rem; margin: 0 0 1em; }
  .prose h2, .prose h3, .prose h4 { color:#145C39; margin: 1.2em 0 .5em; line-height:1.25; }
  .prose img { border-radius: 12px; }
  .prose table { width:100%; border-collapse: collapse; margin: 1rem 0; }
  .prose th,.prose td { border:1px solid #D6C5A5; padding:.75rem; text-align:left; }
  .pagination { display:flex; flex-wrap:wrap; gap:8px; list-style:none; padding:0; margin:0; }
  .page-link, .pagination li a, .pagination li span { display:inline-flex; align-items:center; justify-content:center; min-width:40px; min-height:40px; padding:0 12px; border:1px solid #D6C5A5; border-radius:8px; color:#145C39; background:#fff; }
  .pagination li.active span, .pagination li.active a { background:#0F9948; color:#fff; border-color:#0F9948; }
  /* Make legacy injected images responsive */
  .prose iframe, .prose video { max-width:100%; }
  /* Subtle ambient detail for section labels */
  .section-kicker { position: relative; }
  /* Mobile spacing */
  @media (max-width: 767px){
    .font-headline-lg{font-size:32px !important; line-height:1.15 !important;}
    .font-headline-md{font-size:28px !important; line-height:1.2 !important;}
    /* Portrait crops can lose the subject and leave pale space behind white copy */
    .hero-readability-scrim{background:linear-gradient(180deg, rgba(15,42,28,0.14) 0%, rgba(15,42,28,0.44) 26%, rgba(15,42,28,0.82) 46%, rgba(15,42,28,0.94) 66%, rgba(15,42,28,0.97) 100%) !important;}
  }
  /* Sticky header safe anchor offset */
  section[id] { scroll-margin-top: 140px; }
  /* Better mobile tap targets for notice/header controls */
  #site-notice-ribbon button, #stitch-mobile-btn { min-width:44px; min-height:44px; }
  @media (max-width: 640px){
    .font-headline-xl{font-size:40px !important; line-height:1.1 !important;}
  }
  /* Navbar polish */
  .nav-link-anim { position: relative; }
  .nav-link-anim::after { content:''; position:absolute; left:50%; bottom:-6px; width:3px; height:3px; border-radius:999px; background:#0F9948; opacity:0; transform:translateX(-50%) scale(.5); transition:opacity .25s ease, transform .25s ease; }
  .nav-link-anim:hover::after { opacity:.35; transform:translateX(-50%) scale(1); }
  .nav-link-anim[aria-current="page"]::after { opacity:0; }
  #site-header { animation: navDrop .55s cubic-bezier(.22,1,.36,1) both; }
  @keyframes navDrop { from { opacity:0; transform:translateY(-10px); } to { opacity:1; transform:translateY(0); } }
  #stitch-mobile-nav { transform-origin: top; }
  #stitch-mobile-nav.mobile-nav-open { display:block !important; animation: mobileMenuIn .28s cubic-bezier(.22,1,.36,1) both; }
  #stitch-mobile-nav.mobile-nav-closing { display:block !important; animation: mobileMenuOut .2s ease-in both; }
  @keyframes mobileMenuIn { from { opacity:0; transform:translateY(-8px) scaleY(.98); } to { opacity:1; transform:translateY(0) scaleY(1); } }
  @keyframes mobileMenuOut { from { opacity:1; transform:translateY(0) scaleY(1); } to { opacity:0; transform:translateY(-6px) scaleY(.98); } }
  #stitch-mobile-nav.mobile-nav-open .mobile-nav-link { animation: navItemIn .35s ease both; }
  #stitch-mobile-nav.mobile-nav-open .mobile-nav-link:nth-child(2){ animation-delay:.03s; }
  #stitch-mobile-nav.mobile-nav-open .mobile-nav-link:nth-child(3){ animation-delay:.06s; }
  #stitch-mobile-nav.mobile-nav-open .mobile-nav-link:nth-child(4){ animation-delay:.09s; }
  #stitch-mobile-nav.mobile-nav-open .mobile-nav-link:nth-child(5){ animation-delay:.12s; }
  #stitch-mobile-nav.mobile-nav-open .mobile-nav-link:nth-child(6){ animation-delay:.15s; }
  #stitch-mobile-nav.mobile-nav-open .mobile-nav-link:nth-child(7){ animation-delay:.18s; }
  @keyframes navItemIn { from { opacity:0; transform:translateX(-6px); } to { opacity:1; transform:translateX(0); } }
  /* Buttons: brand green with deep green hover (brand palette) */
  main a[class~="bg-primary"], main button[class~="bg-primary"],
  header a[class~="bg-primary"], header button[class~="bg-primary"],
  #stitch-mobile-nav a[class~="bg-primary"],
  .btn-primary, a.btn-primary, button.btn-primary,
  main a[class~="bg-[#0F9948]"], main button[class~="bg-[#0F9948]"] {
    background-color: #0F9948 !important;
    border-color: #0F9948 !important;
    color: #ffffff !important;
  }
  main a[class~="bg-primary"]:hover, main button[class~="bg-primary"]:hover,
  header a[class~="bg-primary"]:hover, header button[class~="bg-primary"]:hover,
  #stitch-mobile-nav a[class~="bg-primary"]:hover,
  .btn-primary:hover, a.btn-primary:hover, button.btn-primary:hover,
  main a[class~="bg-[#0F9948]"]:hover, main button[class~="bg-[#0F9948]"]:hover {
    background-color: #145C39 !important;
    border-color: #145C39 !important;
    color: #ffffff !important;
  }

  /* H1 size (user request) */
  main h1, .font-headline-xl, h1.hero-title { font-size: 55px !important; line-height: 1.08 !important; }
  @media (max-width: 767px) { main h1, .font-headline-xl, h1.hero-title { font-size: 40px !important; line-height: 1.1 !important; } }
  @media (min-width: 768px) and (max-width: 1023px) { main h1, .font-headline-xl, h1.hero-title { font-size: 48px !important; } }

  /* Fonts: El Messiri for headings, Poppins for descriptions (user request) */
  h1, h2, h3, h4, h5, h6,
  .font-headline-xl, .font-headline-lg, .font-headline-md, .font-headline-sm {
    font-family: 'El Messiri', sans-serif !important;
  }
  body, p, li, small, label, input, select, textarea,
  .font-body-lg, .font-body-md, .text-on-surface-variant, .prose, .prose p, .prose li, .prose span {
    font-family: 'Poppins', sans-serif !important;
  }
  /* Keep heading descendants on El Messiri */
  h1 *, h2 *, h3 *, h4 *, h5 *, h6 * { font-family: 'El Messiri', sans-serif !important; }
  /* Navbar links use Poppins */
  header nav a, header nav a span, #stitch-mobile-nav a, #stitch-mobile-nav a span { font-family: 'Poppins', sans-serif !important; }

  /* Brand palette: deep green headings, warm body copy */
  main h1, main h2, main h3, main h4, main h5, main h6,
  main .font-headline-xl, main .font-headline-lg, main .font-headline-md, main .font-headline-sm {
    color: #145C39 !important;
  }
  main p, main .text-on-surface-variant, main .prose, main .prose p, main .prose li, main .prose span,
  main .font-body-lg, main .font-body-md {
    color: #655D53 !important;
  }
  /* Authored light text always wins (overlays, image captions, dark panels) */
  main [class^="text-white"], main [class^="text-white"] *,
  main [class*=" text-white"], main [class*=" text-white"] * { color: #ffffff !important; }
  main [class~="text-on-primary"], main [class~="text-on-primary"] * { color: #ffffff !important; }
  /* Keep links/buttons styled (not forced dark) */
  main a, main a p, main button, main button span { color: inherit; }
  main a.text-primary, main a .text-primary { color: #145C39 !important; }

  /* Dark-background sections inside main keep light text */
  main [class*="bg-[#145C39]"] h1, main [class*="bg-[#145C39]"] h2, main [class*="bg-[#145C39]"] h3, main [class*="bg-[#145C39]"] h4,
  main [class*="bg-[#145C39]"] p, main [class*="bg-[#145C39]"] span, main [class*="bg-[#145C39]"] a,
  main [class*="bg-[#292D29]"] h1, main [class*="bg-[#292D29]"] h2, main [class*="bg-[#292D29]"] h3, main [class*="bg-[#292D29]"] h4,
  main [class*="bg-[#292D29]"] p, main [class*="bg-[#292D29]"] span, main [class*="bg-[#292D29]"] a,
  main [class*="bg-[#0a462e]"] h1, main [class*="bg-[#0a462e]"] h2, main [class*="bg-[#0a462e]"] h3, main [class*="bg-[#0a462e]"] h4,
  main [class*="bg-[#0a462e]"] p, main [class*="bg-[#0a462e]"] span, main [class*="bg-[#0a462e]"] a,
  main .bg-primary h1, main .bg-primary h2, main .bg-primary h3, main .bg-primary h4,
  main .bg-primary p, main .bg-primary span, main .bg-primary a { color: #ffffff !important; }
  main [class*="bg-[#145C39]"] a.bg-white, main [class*="bg-[#145C39]"] a.bg-white span,
  main [class*="bg-[#0a462e]"] a.bg-white, main [class*="bg-[#0a462e]"] a.bg-white span { color: #145C39 !important; }

  /* Image-backed banners keep light text */
  main .rb-on-media h1, main .rb-on-media h2, main .rb-on-media h3, main .rb-on-media h4,
  main .rb-on-media p, main .rb-on-media span, main .rb-on-media li, main .rb-on-media div { color: #ffffff !important; }
  main .rb-on-media p { color: rgba(255,255,255,0.92) !important; }
  main .rb-on-media a.bg-white, main .rb-on-media a.bg-white span { color: #145C39 !important; }

  /* Hero text safety (prevent dark/inherited colors over media) */
  #home-hero-slider .hero-copy { color: #ffffff !important; }
  #home-hero-slider .hero-copy h1,
  #home-hero-slider .hero-copy h2,
  #home-hero-slider .hero-copy h3,
  #home-hero-slider .hero-copy p,
  #home-hero-slider .hero-copy span,
  #home-hero-slider .hero-copy div,
  #home-hero-slider .hero-copy a,
  #home-hero-slider .hero-copy li,
  #home-hero-slider .hero-copy strong,
  #home-hero-slider .hero-copy em { color: #ffffff !important; }
  #home-hero-slider .hero-copy p { color: rgba(255,255,255,0.94) !important; }
  #home-hero-slider .hero-copy .hero-kicker { color: rgba(255,255,255,0.84) !important; }
  #home-hero-slider .hero-copy a:hover { color: #ffffff !important; }
  #home-hero-slider .hero-copy a.hero-btn-primary,
  #home-hero-slider .hero-copy a.hero-btn-primary span { color: #ffffff !important; background-color: #0F9948 !important; border-color: #0F9948 !important; }
  #home-hero-slider .hero-copy a.hero-btn-primary:hover,
  #home-hero-slider .hero-copy a.hero-btn-primary:hover span { color: #ffffff !important; background-color: #145C39 !important; border-color: #145C39 !important; }
  #home-hero-slider .hero-copy a.hero-btn-secondary,
  #home-hero-slider .hero-copy a.hero-btn-secondary span { color: #ffffff !important; }
  #home-hero-slider .hero-copy a.hero-btn-secondary:hover,
  #home-hero-slider .hero-copy a.hero-btn-secondary:hover span { color: #292D29 !important; background-color: #D6C5A5 !important; border-color: #D6C5A5 !important; }
  #site-header.nav-scrolled { box-shadow: 0 6px 20px rgba(15,23,42,0.08) !important; }

  @media (prefers-reduced-motion: reduce) {
    .reveal, .reveal-left, .reveal-right, .reveal-scale, .hero-anim, .hero-media-anim { opacity: 1 !important; transform: none !important; transition: none !important; animation: none !important; }
    main img, a, button, #site-header, #stitch-mobile-nav, .mobile-nav-link { transition: none !important; animation: none !important; }
  }
</style>
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface" style="font-family:'Poppins',sans-serif;background:#F7F4EC;color:#292D29;">
@php $globalNotices = isset($globalNotices) ? $globalNotices : collect(); @endphp
@if($globalNotices->count() > 0)
<div id="site-notice-ribbon" class="fixed top-0 left-0 w-full z-[60] bg-[#145C39] text-white border-b border-white/10" style="height:44px;">
  <div class="max-w-7xl mx-auto px-4 lg:px-margin h-full flex items-center gap-3">
    <button type="button" id="notice-prev" class="w-9 h-9 flex items-center justify-center rounded hover:bg-white/10 transition-colors flex-shrink-0" aria-label="Previous notice">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
    </button>
    <div class="flex-1 min-w-0 overflow-hidden">
      <div class="relative h-[24px]">
        @foreach($globalNotices->values() as $ni => $notice)
          <div class="notice-slide absolute inset-0 flex items-center justify-center text-center transition-all duration-500 {{ $ni === 0 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-2 pointer-events-none' }}" data-notice-slide="{{ $ni }}">
            @if(!empty($notice->link))
              <a href="{{ $notice->link }}" class="text-[12px] sm:text-[13px] tracking-[0.04em] text-white/95 hover:text-secondary-fixed-dim transition-colors truncate block w-full" style="font-family:'El Messiri',sans-serif;">{{ $notice->title }}</a>
            @else
              <span class="text-[12px] sm:text-[13px] tracking-[0.04em] text-white/95 truncate block w-full" style="font-family:'El Messiri',sans-serif;">{{ $notice->title }}</span>
            @endif
          </div>
        @endforeach
      </div>
    </div>
    <button type="button" id="notice-next" class="w-9 h-9 flex items-center justify-center rounded hover:bg-white/10 transition-colors flex-shrink-0" aria-label="Next notice">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
    </button>
  </div>
</div>
@endif
@php
  $site_data = isset($site_data) ? $site_data : (isset($siteSettings) ? $siteSettings : \App\Models\Model\SuperAdmin\SiteSetting\SiteSetting::find(1));
  $navBase = 'nav-link-anim group relative inline-flex items-center py-1 text-[11px] xl:text-[12px] uppercase tracking-[0.16em] transition-colors duration-300';
  $navIdle = 'text-[#292D29]/75 hover:text-primary';
  $navOn = 'text-primary font-semibold';
  $navActive = function($name) use ($navBase,$navIdle,$navOn){ return $navBase . ' ' . (request()->routeIs($name) ? $navOn : $navIdle); };
  $galleryActive = $navBase . ' ' . (request()->is('albums*') ? $navOn : $navIdle);
@endphp
<header id="site-header" class="fixed left-0 w-full z-50 border-b border-surface-container-highest/60 transition-all duration-300" style="top: {{ (isset($globalNotices) && $globalNotices->count() > 0) ? '44px' : '0' }}; background-color: #ffffff; -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 1px 10px rgba(15,23,42,0.06);">
  <div id="site-header-inner" class="h-14 lg:h-16 max-w-7xl mx-auto px-4 sm:px-5 lg:px-8 flex items-center justify-between gap-3 lg:gap-5 transition-all duration-300">
    <a class="flex items-center shrink-0 min-w-0 transition-transform duration-300 hover:opacity-90" href="{{ route('home.index') }}" aria-label="RB Hair &amp; Beauty Lounge home">
      @if(!empty($site_data->header_logo))
        <img alt="RB Hair &amp; Beauty Lounge" class="h-8 sm:h-9 lg:h-10 w-auto max-w-[132px] sm:max-w-[170px] lg:max-w-[200px] object-contain" src="{{asset('uploads/Settings/thumbnail/'.$site_data->header_logo)}}"/>
      @else
        <span class="font-headline-sm text-primary text-[18px] leading-none tracking-wide">RB Hair &amp; Beauty</span>
      @endif
    </a>

    <nav class="hidden lg:flex items-center gap-4 xl:gap-6" aria-label="Primary navigation">
      <a class="{{ $navActive('home.index') }}" href="{{ route('home.index') }}" @if(request()->routeIs('home.index')) aria-current="page" @endif>
        <span>Home</span>
        <span class="absolute left-0 -bottom-1 h-[1.5px] rounded-full bg-primary/80 transition-all duration-300 ease-out {{ request()->routeIs('home.index') ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span>
      </a>
      <a class="{{ $navActive('about.index') }}" href="{{ route('about.index') }}" @if(request()->routeIs('about.index')) aria-current="page" @endif>
        <span>About</span>
        <span class="absolute left-0 -bottom-1 h-[1.5px] rounded-full bg-primary/80 transition-all duration-300 ease-out {{ request()->routeIs('about.index') ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span>
      </a>
      <a class="{{ $navActive('services') }}" href="{{ route('services') }}" @if(request()->routeIs('services')) aria-current="page" @endif>
        <span>Services</span>
        <span class="absolute left-0 -bottom-1 h-[1.5px] rounded-full bg-primary/80 transition-all duration-300 ease-out {{ request()->routeIs('services') ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span>
      </a>
      <a class="{{ $navActive('productList') }}" href="{{ route('productList') }}" @if(request()->routeIs('productList')) aria-current="page" @endif>
        <span>Products</span>
        <span class="absolute left-0 -bottom-1 h-[1.5px] rounded-full bg-primary/80 transition-all duration-300 ease-out {{ request()->routeIs('productList') ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span>
      </a>
      <a class="{{ $galleryActive }}" href="{{ url('albums') }}" @if(request()->is('albums*')) aria-current="page" @endif>
        <span>Gallery</span>
        <span class="absolute left-0 -bottom-1 h-[1.5px] rounded-full bg-primary/80 transition-all duration-300 ease-out {{ request()->is('albums*') ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span>
      </a>
      <a class="{{ $navActive('careers.index') }}" href="{{ route('careers.index') }}" @if(request()->routeIs('careers.index')) aria-current="page" @endif>
        <span>Careers</span>
        <span class="absolute left-0 -bottom-1 h-[1.5px] rounded-full bg-primary/80 transition-all duration-300 ease-out {{ request()->routeIs('careers.index') ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span>
      </a>
      <a class="{{ $navActive('contact-us.index') }}" href="{{ route('contact-us.index') }}" @if(request()->routeIs('contact-us.index')) aria-current="page" @endif>
        <span>Contact</span>
        <span class="absolute left-0 -bottom-1 h-[1.5px] rounded-full bg-primary/80 transition-all duration-300 ease-out {{ request()->routeIs('contact-us.index') ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span>
      </a>
    </nav>

    <div class="flex items-center gap-2 shrink-0">
      <a class="hidden lg:inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-container px-4 xl:px-5 py-2 min-h-[38px] text-[11px] uppercase tracking-[0.16em] font-semibold transition-all duration-300 rounded-[4px] shadow-sm hover:shadow-md hover:-translate-y-px active:translate-y-0" href="{{ route('appointment') }}">
        Book Appointment
      </a>
      <button id="stitch-mobile-btn" class="lg:hidden w-10 h-10 inline-flex items-center justify-center text-primary/90 rounded-md hover:bg-surface-container-low transition-all duration-300" aria-label="Open menu" aria-expanded="false" aria-controls="stitch-mobile-nav">
        <span class="material-symbols-outlined text-[22px] transition-transform duration-300" id="stitch-mobile-icon">menu</span>
      </button>
    </div>
  </div>

  <div id="stitch-mobile-nav" class="hidden lg:hidden border-t border-surface-container-highest/60 origin-top" style="background-color:#ffffff; -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px);">
    <div class="max-w-7xl mx-auto px-4 sm:px-5 py-3">
      <nav class="flex flex-col" aria-label="Mobile navigation">
        @php
          $mBase = 'mobile-nav-link flex items-center justify-between py-3 text-[11px] uppercase tracking-[0.14em] border-b border-surface-container-high/40 transition-all duration-200';
          $mOn = 'text-primary font-semibold';
          $mOff = 'text-[#292D29]/80 hover:text-primary';
        @endphp
        <a class="{{ $mBase }} {{ request()->routeIs('home.index') ? $mOn : $mOff }}" href="{{ route('home.index') }}"><span>Home</span><span class="material-symbols-outlined text-[14px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->routeIs('about.index') ? $mOn : $mOff }}" href="{{ route('about.index') }}"><span>About</span><span class="material-symbols-outlined text-[14px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->routeIs('services') ? $mOn : $mOff }}" href="{{ route('services') }}"><span>Services</span><span class="material-symbols-outlined text-[14px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->routeIs('productList') ? $mOn : $mOff }}" href="{{ route('productList') }}"><span>Products</span><span class="material-symbols-outlined text-[14px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->is('albums*') ? $mOn : $mOff }}" href="{{ url('albums') }}"><span>Gallery</span><span class="material-symbols-outlined text-[14px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->routeIs('careers.index') ? $mOn : $mOff }}" href="{{ route('careers.index') }}"><span>Careers</span><span class="material-symbols-outlined text-[14px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->routeIs('contact-us.index') ? $mOn : $mOff }}" href="{{ route('contact-us.index') }}" style="border-bottom-width:0;"><span>Contact</span><span class="material-symbols-outlined text-[14px] opacity-40">chevron_right</span></a>
      </nav>
      <div class="mt-3 pt-1 pb-1">
        <a class="inline-flex w-full items-center justify-center bg-primary text-on-primary hover:bg-primary-container px-5 py-3 min-h-[44px] text-[11px] uppercase tracking-[0.16em] font-semibold rounded-[4px] shadow-sm transition-all duration-300" href="{{ route('appointment') }}">Book Appointment</a>
      </div>
    </div>
  </div>
</header>
<main class="w-full bg-surface {{ (isset($globalNotices) && $globalNotices->count() > 0) ? 'pt-[100px] lg:pt-[108px]' : 'pt-14 lg:pt-16' }}">
@yield('content')
</main>
<footer class="w-full bg-[#292D29] text-[#E8E3D8] py-space-xl border-t border-primary/30">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-lg">
    <div class="lg:col-span-1">
      <h3 class="font-headline-sm text-headline-sm text-surface mb-space-md">RB Hair &amp; Beauty Lounge</h3>
      <p class="font-body-md text-body-md text-surface/80 mb-space-md leading-relaxed">Personalised beauty, premium care, and effortless elegance — helping you look and feel your best.</p>
      <h4 class="font-label-sm text-label-sm uppercase text-secondary-fixed-dim font-semibold tracking-wider mb-space-sm">Opening Hours</h4>
      <p class="font-body-md text-surface/80 mb-space-md">{!! nl2br(e($site_data->open_hours ?? '9:30 AM – 6:30 PM (Mon – Sun)')) !!}</p>
      <div class="flex items-center gap-space-sm">
        @if(!empty($site_data->facebook))<a aria-label="Facebook" class="w-9 h-9 rounded bg-surface/10 text-surface hover:bg-primary-container hover:text-on-primary flex items-center justify-center transition-colors" href="{{$site_data->facebook}}" target="_blank"><span class="material-symbols-outlined text-[18px]">public</span></a>@endif
        @if(!empty($site_data->instagram))<a aria-label="Instagram" class="w-9 h-9 rounded bg-surface/10 text-surface hover:bg-primary-container hover:text-on-primary flex items-center justify-center transition-colors" href="{{$site_data->instagram}}" target="_blank"><span class="material-symbols-outlined text-[18px]">photo_camera</span></a>@endif
        @if(!empty($site_data->youtube))<a aria-label="YouTube" class="w-9 h-9 rounded bg-surface/10 text-surface hover:bg-primary-container hover:text-on-primary flex items-center justify-center transition-colors" href="{{$site_data->youtube}}" target="_blank"><span class="material-symbols-outlined text-[18px]">play_circle</span></a>@endif
      </div>
    </div>
    <div>
      <h4 class="font-label-sm text-label-sm uppercase text-secondary-fixed-dim font-semibold tracking-wider mb-space-md">Policies</h4>
      <ul class="space-y-space-sm">
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ route('page', 'privacy-policy') }}">Privacy Policy</a></li>
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ route('page', 'terms-and-conditions') }}">Terms &amp; Conditions</a></li>
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ route('page', 'refund-policy') }}">Refund Policy</a></li>
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ route('page', 'cancellation-policy') }}">Cancellation Policy</a></li>
      </ul>
    </div>
    <div>
      <h4 class="font-label-sm text-label-sm uppercase text-secondary-fixed-dim font-semibold tracking-wider mb-space-md">Visit Us</h4>
      <p class="font-body-md text-surface/80 mb-space-sm">{!! nl2br(e($site_data->address ?? '')) !!}</p>
      @if(!empty($site_data->tel_no))<p class="font-body-md text-surface/80 mb-space-xs"><a class="hover:text-secondary-fixed transition-colors" href="tel:{{ preg_replace('/[^0-9+]/','',$site_data->tel_no) }}">{{ $site_data->tel_no }}</a></p>@endif
      @if(!empty($site_data->email))<p class="font-body-md text-surface/80"><a class="hover:text-secondary-fixed transition-colors" href="mailto:{{ $site_data->email }}">{{ $site_data->email }}</a></p>@endif
    </div>
    <div>
      <h4 class="font-label-sm text-label-sm uppercase text-secondary-fixed-dim font-semibold tracking-wider mb-space-md">Book Your Visit</h4>
      <p class="font-body-md text-surface/80 mb-space-md">Ready for a refresh? Reserve your appointment and let our team take care of the rest.</p>
      <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-space-md py-space-sm font-label-lg text-label-lg uppercase transition-colors rounded shadow-sm" href="{{ route('appointment') }}">Book Appointment</a>
    </div>
  </div>
  <div class="max-w-7xl mx-auto px-5 lg:px-margin mt-space-lg pt-space-md flex flex-col sm:flex-row items-center justify-between gap-space-sm text-surface/60 font-label-sm text-label-sm uppercase border-t border-surface/10">
    <span>© {{ date('Y') }} RB Hair &amp; Beauty Lounge. All rights reserved.</span>
    <span>Developed by <a href="https://maptechnepal.com" target="_blank" rel="noopener noreferrer" class="text-surface/80 hover:text-secondary-fixed transition-colors">Mapttech</a></span>
  </div>
</footer>
<script>
document.documentElement.classList.add('js-anim');
document.addEventListener('DOMContentLoaded', function(){
  var btn = document.getElementById('stitch-mobile-btn');
  var nav = document.getElementById('stitch-mobile-nav');
  var icon = document.getElementById('stitch-mobile-icon');
  if(btn && nav){
    var closeMenu = function(immediate){
      btn.setAttribute('aria-expanded','false');
      if(icon) icon.textContent = 'menu';
      if(immediate || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)){
        nav.classList.add('hidden'); nav.classList.remove('mobile-nav-open','mobile-nav-closing'); return;
      }
      if(nav.classList.contains('hidden')) return;
      nav.classList.remove('mobile-nav-open');
      nav.classList.add('mobile-nav-closing');
      var done = function(){ nav.classList.add('hidden'); nav.classList.remove('mobile-nav-closing'); nav.removeEventListener('animationend', done); };
      nav.addEventListener('animationend', done);
      setTimeout(done, 220);
    };
    var openMenu = function(){
      nav.classList.remove('hidden','mobile-nav-closing');
      // restart animation
      nav.classList.remove('mobile-nav-open'); void nav.offsetWidth; nav.classList.add('mobile-nav-open');
      btn.setAttribute('aria-expanded','true');
      if(icon) icon.textContent = 'close';
    };
    btn.addEventListener('click', function(){
      var isOpen = btn.getAttribute('aria-expanded') === 'true';
      if(isOpen) closeMenu(false); else openMenu();
    });
    nav.querySelectorAll('a').forEach(function(a){ a.addEventListener('click', function(){ closeMenu(true); }); });
    window.addEventListener('resize', function(){ if(window.innerWidth >= 1024) closeMenu(true); });
  }

  // Header scroll polish (keeps solid background, adds subtle depth on scroll)
  (function(){
    var header = document.getElementById('site-header');
    if(!header) return;
    var onScroll = function(){
      if(window.scrollY > 8) header.classList.add('nav-scrolled');
      else header.classList.remove('nav-scrolled');
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  })();

  // Notice ribbon slider
  (function(){
    var ribbon = document.getElementById('site-notice-ribbon');
    if(!ribbon) return;
    var slides = Array.prototype.slice.call(ribbon.querySelectorAll('[data-notice-slide]'));
    var prev = document.getElementById('notice-prev');
    var next = document.getElementById('notice-next');
    if(slides.length === 0) return;
    var idx = 0, timer = null;
    function show(i){
      idx = (i + slides.length) % slides.length;
      slides.forEach(function(s, si){
        var active = si === idx;
        s.classList.toggle('opacity-100', active);
        s.classList.toggle('translate-y-0', active);
        s.classList.toggle('opacity-0', !active);
        s.classList.toggle('translate-y-2', !active);
        s.classList.toggle('pointer-events-none', !active);
      });
    }
    function start(){ stop(); if(slides.length > 1) timer = setInterval(function(){ show(idx+1); }, 5000); }
    function stop(){ if(timer){ clearInterval(timer); timer = null; } }
    if(prev) prev.addEventListener('click', function(){ show(idx-1); start(); });
    if(next) next.addEventListener('click', function(){ show(idx+1); start(); });
    ribbon.addEventListener('mouseenter', stop);
    ribbon.addEventListener('mouseleave', start);
    // hide arrows when only one notice
    if(slides.length <= 1){ if(prev) prev.style.visibility='hidden'; if(next) next.style.visibility='hidden'; }
    show(0); start();
  })();

  // Auto-mark main sections for reveal (keeps markup clean across pages)
  var selectors = 'main section, main .rb-section, main .page-hero, main .content-block';
  var nodes = Array.prototype.slice.call(document.querySelectorAll(selectors));
  nodes.forEach(function(el, idx){
    if (el.classList.contains('no-reveal')) return;
    // Skip the first above-the-fold section so hero entrance animations feel clean (it will still be visible).
    if (idx === 0 && el.tagName === 'SECTION') { el.classList.add('is-visible'); return; }
    if (!el.classList.contains('reveal') && !el.classList.contains('reveal-left') && !el.classList.contains('reveal-right') && !el.classList.contains('reveal-scale')) {
      el.classList.add('reveal');
    }
  });
  // Stagger direct children in grids/cards for a nicer effect
  document.querySelectorAll('main .grid, main .flex.flex-wrap').forEach(function(group){
    if (group.closest('.no-reveal')) return;
    var kids = Array.prototype.slice.call(group.children).filter(function(c){ return c.nodeType===1; });
    kids.forEach(function(k, idx){
      if (k.closest('.no-reveal')) return;
      if (k.classList.contains('hero-anim') || k.classList.contains('hero-media-anim')) return;
      if (!k.classList.contains('reveal') && !k.classList.contains('reveal-left') && !k.classList.contains('reveal-right') && !k.classList.contains('reveal-scale')) {
        k.classList.add('reveal');
      }
      k.classList.add('stagger-' + ((idx % 5) + 1));
    });
  });
  // Gentle alternating reveal for split editorial rows
  document.querySelectorAll('main .lg\\:grid-cols-12').forEach(function(row){
    if (row.closest('.no-reveal')) return;
    var cols = Array.prototype.slice.call(row.children).filter(function(c){ return c.nodeType===1 && /lg:col-span-/.test(c.className || ''); });
    if (cols.length === 2) {
      cols[0].classList.remove('reveal'); cols[0].classList.add('reveal-left');
      cols[1].classList.remove('reveal'); cols[1].classList.add('reveal-right');
    }
  });

  // Auto hero entrance for first section content (covers all stitch pages; home already has hero-anim classes)
  var firstSection = document.querySelector('main section');
  if (firstSection && !firstSection.querySelector('.hero-anim')) {
    var heroBits = firstSection.querySelectorAll('span.inline-block, h1, p, .flex.flex-wrap.items-center.gap-4, .flex.flex-wrap.gap-4, form, .grid');
    var count = 0;
    Array.prototype.slice.call(heroBits).forEach(function(el){
      if (el.closest('.no-reveal')) return;
      if (el.closest('nav')) return;
      if (el.classList.contains('hero-anim') || el.classList.contains('hero-media-anim')) return;
      if (count > 5) return;
      if (el.tagName === 'SPAN' && !/uppercase|tracking-widest/.test(el.className || '')) return;
      // avoid animating elements inside nested cards/grids deep down
      if (el.closest('.grid .grid')) return;
      el.classList.add('hero-anim', 'hero-anim-d' + Math.min(count + 1, 5));
      count++;
    });
    var firstMedia = firstSection.querySelector('img, video');
    if (firstMedia) {
      var mediaBlock = firstMedia.closest('[class*="lg:col-span-"], .aspect-\\[4\\/5\\], .aspect-\\[4\\/3\\], .aspect-\\[3\\/4\\], .rounded-2xl') || firstMedia;
      if (!mediaBlock.classList.contains('hero-media-anim') && !mediaBlock.classList.contains('hero-anim')) {
        mediaBlock.classList.add('hero-media-anim');
      }
    }
  }

  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce) {
    document.querySelectorAll('.reveal,.reveal-left,.reveal-right,.reveal-scale,.hero-anim,.hero-media-anim').forEach(function(el){ el.classList.add('is-visible'); el.style.opacity='1'; el.style.transform='none'; el.style.animation='none'; });
    return;
  }
  var io = new IntersectionObserver(function(entries){
    entries.forEach(function(entry){
      if(entry.isIntersecting){
        entry.target.classList.add('is-visible');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.reveal,.reveal-left,.reveal-right,.reveal-scale').forEach(function(el){
    // reveal elements already in viewport immediately
    var r = el.getBoundingClientRect();
    if (r.top < window.innerHeight && r.bottom > 0) { el.classList.add('is-visible'); }
    else { io.observe(el); }
  });
});
</script>
@yield('page-specific-scripts')
<script>
document.querySelectorAll('form[data-csrf-refresh]').forEach(function (form) {
  form.addEventListener('submit', function (event) {
    if (form.dataset.submitting === '1') {
      event.preventDefault();
      return;
    }
    event.preventDefault();
    form.dataset.submitting = '1';
    var btn = form.querySelector('button[type="submit"]');
    var originalText = btn ? btn.textContent : '';
    if (btn) {
      btn.disabled = true;
      if (originalText.trim()) btn.textContent = 'Sending...';
    }
    var tokenInput = form.querySelector('input[name="_token"]');
    fetch('/csrf-token', { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(function (response) { return response.json().catch(function () { return {}; }); })
      .then(function (data) { if (tokenInput && data && data.token) tokenInput.value = data.token; })
      .catch(function () { /* fall back to the token rendered in the page */ })
      .then(function () { form.submit(); });
  });
});
</script>
</body>
</html>
