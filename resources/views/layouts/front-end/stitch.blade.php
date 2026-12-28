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
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;1,400;1,500&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,300,0,0" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
@layer base{html,body{margin:0;padding:0;}html{scroll-behavior:smooth;overflow-x:clip;}body{overscroll-behavior-x:none;overflow-x:clip;font-family:'Inter',Arial,sans-serif !important;background:var(--white);color:var(--ink);-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;}html,body,button,input,select,textarea{font-family:'Inter',Arial,sans-serif !important;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}img,video{max-width:100%;height:auto;}a,button{ -webkit-tap-highlight-color: transparent; }
}
:root{--green:#087a3c;--deep:#064e2e;--yellow:#e7df00;--ink:#202522;--muted:#66716a;--cream:#f8f8f2;--line:#e5e9e4;--white:#fff;--radius:18px;--shadow:0 12px 34px rgba(10,50,28,.08);}
::-webkit-scrollbar{display:auto;}
body, .font-body-sm, .font-body-md, .font-body-lg, .font-label-sm, .font-label-md, .font-label-lg,
.font-headline-sm, .font-headline-md, .font-headline-lg, .font-headline-xl, .font-headline-lg-mobile, .font-headline-xl-mobile,
h1,h2,h3,h4,h5,h6,p,a,span,li,button,input,textarea,select,label,div { font-family: 'Inter', Arial, sans-serif !important; }
.material-symbols-outlined { font-family: 'Material Symbols Outlined' !important; font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; line-height:1; vertical-align:middle; }
::selection{background:var(--yellow);color:var(--ink);}
:focus-visible{outline:2px solid var(--green);outline-offset:3px;}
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
        fontFamily: { "body-sm":["Inter","Arial","sans-serif"],"body-md":["Inter","Arial","sans-serif"],"label-md":["Inter","Arial","sans-serif"],"headline-md":["Georgia","serif"],"headline-xl":["Georgia","serif"],"headline-lg-mobile":["Georgia","serif"],"headline-sm":["Georgia","serif"],"label-lg":["Inter","Arial","sans-serif"],"label-sm":["Inter","Arial","sans-serif"],"headline-xl-mobile":["Georgia","serif"],"body-lg":["Inter","Arial","sans-serif"],"headline-lg":["Georgia","serif"] },
        fontSize: {
          "body-sm":["13px",{"lineHeight":"20px","fontWeight":"400"}],"body-md":["15px",{"lineHeight":"24px","fontWeight":"400"}],"label-md":["12px",{"lineHeight":"16px","letterSpacing":"0.06em","fontWeight":"600"}],"headline-md":["28px",{"lineHeight":"36px","fontWeight":"500"}],"headline-xl":["52px",{"lineHeight":"60px","letterSpacing":"-0.02em","fontWeight":"600"}],"headline-lg-mobile":["28px",{"lineHeight":"34px","fontWeight":"600"}],"headline-sm":["22px",{"lineHeight":"28px","fontWeight":"500"}],"label-lg":["14px",{"lineHeight":"20px","letterSpacing":"0.04em","fontWeight":"600"}],"label-sm":["11px",{"lineHeight":"14px","letterSpacing":"0.08em","fontWeight":"600"}],"headline-xl-mobile":["36px",{"lineHeight":"42px","letterSpacing":"-0.01em","fontWeight":"600"}],"body-lg":["18px",{"lineHeight":"28px","fontWeight":"400"}],"headline-lg":["40px",{"lineHeight":"48px","letterSpacing":"-0.015em","fontWeight":"600"}]
        }
      }
    }
  };
  Object.assign(tailwind.config.theme.extend.colors, {
    "primary": "#087A3C","primary-container": "#064E2E","secondary": "#064E2E","secondary-container": "#F8F8F2",
    "tertiary": "#E7DF00","tertiary-container": "#E7DF00","tertiary-fixed": "#E7DF00","tertiary-fixed-dim": "#E7DF00",
    "surface": "#FFFFFF","surface-variant": "#FFFFFF","surface-bright": "#FFFFFF","surface-dim": "#F8F8F2",
    "surface-container-lowest": "#FFFFFF","surface-container-low": "#F8F8F2","surface-container": "#F8F8F2",
    "surface-container-high": "#E5E9E4","surface-container-highest": "#E5E9E4","background": "#FFFFFF",
    "on-surface": "#202522","on-background": "#202522","on-surface-variant": "#66716A",
    "on-primary": "#FFFFFF","on-primary-container": "#FFFFFF","on-primary-fixed": "#FFFFFF","on-tertiary-container": "#FFFFFF",
    "on-secondary": "#FFFFFF","on-secondary-container": "#202522","on-secondary-fixed": "#202522",
    "on-tertiary": "#202522","on-tertiary-fixed": "#202522","on-tertiary-fixed-variant": "#064E2E",
    "on-primary-fixed-variant": "#064E2E","on-secondary-fixed-variant": "#064E2E",
    "primary-fixed": "#F8F8F2","primary-fixed-dim": "#E5E9E4","secondary-fixed": "#F8F8F2","secondary-fixed-dim": "#E5E9E4",
    "outline": "#E5E9E4","outline-variant": "#E5E9E4",
    "surface-tint": "#087A3C","inverse-primary": "#E5E9E4","inverse-surface": "#064E2E","inverse-on-surface": "#FFFFFF"
  });
  Object.assign(tailwind.config.theme.extend.fontFamily, {
    "body-sm": ["Inter","Arial","sans-serif"],"body-md": ["Inter","Arial","sans-serif"],
    "body-lg": ["Inter","Arial","sans-serif"],"label-md": ["Inter","Arial","sans-serif"],
    "label-lg": ["Inter","Arial","sans-serif"],"label-sm": ["Inter","Arial","sans-serif"],
    "headline-md": ["Georgia","serif"],"headline-xl": ["Georgia","serif"],
    "headline-lg-mobile": ["Georgia","serif"],"headline-sm": ["Georgia","serif"],
    "headline-xl-mobile": ["Georgia","serif"],"headline-lg": ["Georgia","serif"]
  });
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
    background-color: var(--green) !important;
    border-color: var(--green) !important;
    color: #ffffff !important;
  }
  main a[class~="bg-primary"]:hover, main button[class~="bg-primary"]:hover,
  header a[class~="bg-primary"]:hover, header button[class~="bg-primary"]:hover,
  #stitch-mobile-nav a[class~="bg-primary"]:hover,
  .btn-primary:hover, a.btn-primary:hover, button.btn-primary:hover,
  main a[class~="bg-[#0F9948]"]:hover, main button[class~="bg-[#0F9948]"]:hover {
    background-color: var(--deep) !important;
    border-color: var(--deep) !important;
    color: #ffffff !important;
  }

  /* H1 size (user request) */
  main h1, .rb-hero-title, h1.hero-title {
    font-size: 55px !important;
    font-weight: 500 !important;
    line-height: 1.1 !important;
    letter-spacing: -0.02em !important;
  }
  @media (max-width: 767px) { main h1, .rb-hero-title, h1.hero-title { font-size: 40px !important; } }
  @media (min-width: 768px) and (max-width: 1023px) { main h1, .rb-hero-title, h1.hero-title { font-size: 48px !important; } }

  /* Shared theme typography */
  h1, h2, h3, h4, h5, h6,
  .font-headline-xl, .font-headline-lg, .font-headline-md, .font-headline-sm {
    font-family: Georgia, serif !important;
  }
  body, p, li, small, label, input, select, textarea,
  .font-body-lg, .font-body-md, .text-on-surface-variant, .prose, .prose p, .prose li, .prose span {
    font-family: 'Inter', Arial, sans-serif !important;
  }
  h1 *, h2 *, h3 *, h4 *, h5 *, h6 * { font-family: Georgia, serif !important; }
  header nav a, header nav a span:not(.material-symbols-outlined), #stitch-mobile-nav a, #stitch-mobile-nav a span:not(.material-symbols-outlined) { font-family: 'Inter', Arial, sans-serif !important; }

  /* Brand palette: deep green headings, warm body copy */
  main h1, main h2, main h3, main h4, main h5, main h6,
  main .font-headline-xl, main .font-headline-lg, main .font-headline-md, main .font-headline-sm {
    color: var(--ink) !important;
  }
  main p, main .text-on-surface-variant, main .prose, main .prose p, main .prose li, main .prose span,
  main .font-body-lg, main .font-body-md {
    color: var(--muted) !important;
  }
  /* Authored light text always wins (overlays, image captions, dark panels) */
  main [class^="text-white"], main [class^="text-white"] *,
  main [class*=" text-white"], main [class*=" text-white"] * { color: #ffffff !important; }
  main [class~="text-on-primary"], main [class~="text-on-primary"] * { color: #ffffff !important; }
  /* Keep links/buttons styled (not forced dark) */
  main a, main a p, main button, main button span { color: inherit; }
  main a.text-primary, main a .text-primary { color: var(--green) !important; }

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
  main [class*="bg-[#0a462e]"] a.bg-white, main [class*="bg-[#0a462e]"] a.bg-white span { color: var(--deep) !important; }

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
  #home-hero-slider .hero-copy a.hero-btn-primary span { color: #ffffff !important; background-color: var(--green) !important; border-color: var(--green) !important; }
  #home-hero-slider .hero-copy a.hero-btn-primary:hover,
  #home-hero-slider .hero-copy a.hero-btn-primary:hover span { color: #ffffff !important; background-color: var(--deep) !important; border-color: var(--deep) !important; }
  #home-hero-slider .hero-copy a.hero-btn-secondary,
  #home-hero-slider .hero-copy a.hero-btn-secondary span { color: #ffffff !important; }
  #home-hero-slider .hero-copy a.hero-btn-secondary:hover,
  #home-hero-slider .hero-copy a.hero-btn-secondary:hover span { color: var(--ink) !important; background-color: var(--line) !important; border-color: var(--line) !important; }
  #site-header.nav-scrolled { box-shadow: 0 6px 20px rgba(15,23,42,0.08) !important; }

  @media (prefers-reduced-motion: reduce) {
    .reveal, .reveal-left, .reveal-right, .reveal-scale, .hero-anim, .hero-media-anim { opacity: 1 !important; transform: none !important; transition: none !important; animation: none !important; }
    main img, a, button, #site-header, #stitch-mobile-nav, .mobile-nav-link { transition: none !important; animation: none !important; }
  }

  h2, h2 *:not(.material-symbols-outlined) {
    font-family: 'Playfair Display', 'Cormorant Garamond', Georgia, serif !important;
  }
  h2 {
    color: var(--ink) !important;
    font-size: clamp(1.75rem, 3.2vw, 2.5rem) !important;
    font-weight: 400 !important;
    line-height: 1.2 !important;
    letter-spacing: -0.02em !important;
  }
  h2[style*="color:#145C39" i], h2[style*="color: #145C39" i],
  h2[style*="color:#0F9948" i], h2[style*="color: #0F9948" i],
  h2[style*="color:#292D29" i], h2[style*="color: #292D29" i],
  h2[style*="color:#655D53" i], h2[style*="color: #655D53" i] {
    color: var(--ink) !important;
  }
  h2.text-white, h2.text-surface, h2.text-on-primary {
    color: #ffffff !important;
  }
  h2 .editorial-h2-accent {
    color: #087A3C !important;
    font-family: 'Playfair Display', 'Cormorant Garamond', Georgia, serif !important;
    font-style: italic !important;
    font-weight: 400 !important;
  }
  h2.text-white .editorial-h2-accent,
  h2.text-surface .editorial-h2-accent,
  h2.text-on-primary .editorial-h2-accent,
  main .rb-on-media h2 .editorial-h2-accent,
  #home-hero-slider .hero-copy h2 .editorial-h2-accent {
    color: #B8DFC7 !important;
  }
  .editorial-h2-kicker,
  h2[data-editorial-kicker]::before {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0 0 10px !important;
    color: var(--green) !important;
    font-family: 'Inter', Arial, sans-serif !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    letter-spacing: .18em !important;
    line-height: 1.5 !important;
    text-transform: uppercase;
  }
  .editorial-h2-kicker::before,
  .rb-eyebrow::before {
    content: "";
    display: block;
    width: 28px;
    height: 1px;
    flex: 0 0 28px;
    background: var(--green);
  }
  .rb-eyebrow { display: flex; align-items: center; gap: 12px; }
  .rb-eyebrow.no-line::before { display: none; }
  .rb-eyebrow.no-line { gap: 0; }
  h2[data-editorial-kicker]::before {
    content: attr(data-editorial-kicker);
    width: max-content;
    max-width: 100%;
    padding-left: 40px;
    background: linear-gradient(var(--green), var(--green)) left center / 28px 1px no-repeat;
  }
  .text-center .editorial-h2-kicker,
  .text-center h2[data-editorial-kicker]::before { justify-content: center; margin-inline: auto !important; }
  .text-right .editorial-h2-kicker,
  .text-right h2[data-editorial-kicker]::before { justify-content: flex-end; margin-left: auto !important; }
  h2.text-white[data-editorial-kicker]::before,
  h2.text-surface[data-editorial-kicker]::before,
  h2.text-on-primary[data-editorial-kicker]::before,
  .text-white .editorial-h2-kicker,
  .text-on-primary .editorial-h2-kicker,
  main .rb-on-media .editorial-h2-kicker,
  main [class*="bg-[#145C39]"] .editorial-h2-kicker,
  main [class*="bg-[#0a462e]"] .editorial-h2-kicker,
  main [class*="bg-[#292D29]"] .editorial-h2-kicker,
  main .bg-primary .editorial-h2-kicker {
    color: #B8DFC7 !important;
  }
  .text-white .editorial-h2-kicker::before,
  .text-on-primary .editorial-h2-kicker::before,
  main .rb-on-media .editorial-h2-kicker::before,
  main [class*="bg-[#145C39]"] .editorial-h2-kicker::before,
  main [class*="bg-[#0a462e]"] .editorial-h2-kicker::before,
  main [class*="bg-[#292D29]"] .editorial-h2-kicker::before,
  main .bg-primary .editorial-h2-kicker::before {
    background: #B8DFC7;
  }
  h2.text-white[data-editorial-kicker]::before,
  h2.text-surface[data-editorial-kicker]::before,
  h2.text-on-primary[data-editorial-kicker]::before {
    background-image: linear-gradient(#B8DFC7, #B8DFC7);
  }
  main .rb-on-media h2[data-editorial-kicker]::before,
  main [class*="bg-[#145C39]"] h2[data-editorial-kicker]::before,
  main [class*="bg-[#0a462e]"] h2[data-editorial-kicker]::before,
  main [class*="bg-[#292D29]"] h2[data-editorial-kicker]::before,
  main .bg-primary h2[data-editorial-kicker]::before {
    background-image: linear-gradient(#B8DFC7, #B8DFC7);
  }

  body, .font-body-sm, .font-body-md, .font-body-lg, .font-label-sm, .font-label-md, .font-label-lg,
  p, a, span, li, button, input, textarea, select, label, div,
  header nav a, header nav a span:not(.material-symbols-outlined), #stitch-mobile-nav a, #stitch-mobile-nav a span:not(.material-symbols-outlined) {
    font-family: 'Inter', Arial, sans-serif !important;
  }
  h1, h3, h4, h5, h6, .font-headline-xl, .font-headline-lg, .font-headline-md, .font-headline-sm {
    font-family: Georgia, serif !important;
  }
  h1 *, h3 *, h4 *, h5 *, h6 * { font-family: Georgia, serif !important; }
  html, body { background: var(--white) !important; color: var(--ink) !important; }
  main h1, main h2, main h3, main h4, main h5, main h6,
  main .font-headline-xl, main .font-headline-lg, main .font-headline-md, main .font-headline-sm {
    color: var(--ink) !important;
  }
  main p, main .text-on-surface-variant, main .prose, main .prose p, main .prose li, main .prose span,
  main .font-body-lg, main .font-body-md {
    color: var(--muted) !important;
  }
  [class~="bg-[#145C39]"] { background-color: var(--deep) !important; }
  [class~="bg-[#0a462e]"], [class~="bg-[#064e2e]"] { background-color: var(--deep) !important; }
  [class~="bg-[#0F9948]"] { background-color: var(--green) !important; }
  [class~="bg-[#EDE80B]"], [class~="bg-[#E7DF00]"] { background-color: var(--yellow) !important; }
  [class~="bg-[#292D29]"] { background-color: var(--ink) !important; }
  [class~="bg-[#F7F4EC]"] { background-color: var(--white) !important; }
  [class~="bg-[#FBF8F1]"] { background-color: var(--cream) !important; }
  [class~="text-[#145C39]"] { color: var(--deep) !important; }
  [class~="text-[#0F9948]"] { color: var(--green) !important; }
  [class~="text-[#292D29]"] { color: var(--ink) !important; }
  [class~="text-[#655D53]"] { color: var(--muted) !important; }
  [class~="border-[#D6C5A5]"], [class~="border-[#EAE2D2]"], [class~="border-[#E4D9C2]"] { border-color: var(--line) !important; }
  [class*="hover:bg-[#145C39]"]:hover { background-color: var(--deep) !important; }
  [class*="hover:bg-[#0F9948]"]:hover { background-color: var(--green) !important; }
  [class*="hover:text-[#145C39]"]:hover { color: var(--deep) !important; }
  [style*="color:#145C39" i], [style*="color: #145C39" i] { color: var(--deep) !important; }
  [style*="color:#0F9948" i], [style*="color: #0F9948" i] { color: var(--green) !important; }
  [style*="color:#292D29" i], [style*="color: #292D29" i] { color: var(--ink) !important; }
  [style*="color:#655D53" i], [style*="color: #655D53" i] { color: var(--muted) !important; }
  [style*="background:#145C39" i], [style*="background: #145C39" i],
  [style*="background-color:#145C39" i], [style*="background-color: #145C39" i] { background-color: var(--deep) !important; }
  [style*="background:#0F9948" i], [style*="background: #0F9948" i],
  [style*="background-color:#0F9948" i], [style*="background-color: #0F9948" i] { background-color: var(--green) !important; }
  [style*="background:#292D29" i], [style*="background: #292D29" i],
  [style*="background-color:#292D29" i], [style*="background-color: #292D29" i] { background-color: var(--ink) !important; }
  [style*="background:#F7F4EC" i], [style*="background: #F7F4EC" i],
  [style*="background-color:#F7F4EC" i], [style*="background-color: #F7F4EC" i] { background-color: var(--white) !important; }
  [style*="background:#FBF8F1" i], [style*="background: #FBF8F1" i],
  [style*="background-color:#FBF8F1" i], [style*="background-color: #FBF8F1" i] { background-color: var(--cream) !important; }
  [style*="background:#D6C5A5" i], [style*="background: #D6C5A5" i],
  [style*="background-color:#D6C5A5" i], [style*="background-color: #D6C5A5" i] { background-color: var(--line) !important; }
  [style*="background:#EDE80B" i], [style*="background: #EDE80B" i],
  [style*="background-color:#EDE80B" i], [style*="background-color: #EDE80B" i] { background-color: var(--yellow) !important; }
  [style*="border:#D6C5A5" i], [style*="border-color:#D6C5A5" i],
  [style*="border:#EAE2D2" i], [style*="border-color:#EAE2D2" i] { border-color: var(--line) !important; }
  .rb-card, main [class*="rounded-2xl"][class*="border"][class*="shadow"] {
    border-color: var(--line) !important;
    border-radius: var(--radius) !important;
    box-shadow: var(--shadow);
  }
  main a[class~="bg-primary"], main button[class~="bg-primary"],
  header a[class~="bg-primary"], header button[class~="bg-primary"],
  #stitch-mobile-nav a[class~="bg-primary"], .btn-primary, a.btn-primary, button.btn-primary {
    border-radius: 999px !important;
  }
  main input[type="text"], main input[type="email"], main input[type="tel"], main input[type="url"],
  main input[type="date"], main input[type="number"], main select, main textarea {
    min-height: 48px;
    color: var(--ink) !important;
    background: var(--white) !important;
    border: 1px solid var(--line) !important;
    border-radius: 10px !important;
    font-family: 'Inter', Arial, sans-serif !important;
  }
  main input:focus, main select:focus, main textarea:focus {
    border-color: var(--green) !important;
    box-shadow: 0 0 0 3px rgba(8,122,60,.12) !important;
    outline: none;
  }
  #site-notice-ribbon { transition: transform .3s ease, opacity .25s ease; }
  body.site-notice-hidden #site-notice-ribbon {
    transform: translateY(-100%);
    opacity: 0;
    pointer-events: none;
  }
  body.site-notice-hidden #site-header { top: 0 !important; }
  body.site-notice-hidden main { padding-top: 64px !important; }
  @media (min-width: 1024px) {
    body.site-notice-hidden main { padding-top: 72px !important; }
  }
  h1, h1 *:not(.material-symbols-outlined),
  h2, h2 *:not(.material-symbols-outlined),
  h3, h3 *:not(.material-symbols-outlined),
  h4, h4 *:not(.material-symbols-outlined),
  h5, h5 *:not(.material-symbols-outlined),
  h6, h6 *:not(.material-symbols-outlined),
  .font-headline-xl, .font-headline-lg, .font-headline-md, .font-headline-sm,
  .rb-hero-title, .rb-service-title, .rb-video-title, .rb-vmodal-title {
    font-family: 'Playfair Display', Georgia, serif !important;
  }
  main h1, .rb-hero-title, h1.hero-title {
    font-weight: 500 !important;
    line-height: 1.1 !important;
    letter-spacing: -0.02em !important;
  }
</style>
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface" style="font-family:'Inter',Arial,sans-serif;background:var(--white);color:var(--ink);">
@php $globalNotices = isset($globalNotices) ? $globalNotices : collect(); @endphp
@if($globalNotices->count() > 0)
<div id="site-notice-ribbon" class="fixed top-0 left-0 w-full z-[60] bg-[#145C39] text-white border-b border-white/10" style="height:44px;">
  <div class="max-w-7xl mx-auto px-4 lg:px-margin h-full flex items-center gap-3">

    <div class="flex-1 min-w-0 overflow-hidden">
      <div class="relative h-[24px]">
        @foreach($globalNotices->values() as $ni => $notice)
          <div class="notice-slide absolute inset-0 flex items-center justify-center text-center transition-all duration-500 {{ $ni === 0 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-2 pointer-events-none' }}" data-notice-slide="{{ $ni }}">
            @if(!empty($notice->link))
              <a href="{{ $notice->link }}" class="text-[12px] sm:text-[13px] tracking-[0.04em] text-white/95 hover:text-secondary-fixed-dim transition-colors truncate block w-full" style="font-family:'Inter',Arial,sans-serif;">{{ $notice->title }}</a>
            @else
              <span class="text-[12px] sm:text-[13px] tracking-[0.04em] text-white/95 truncate block w-full" style="font-family:'Inter',Arial,sans-serif;">{{ $notice->title }}</span>
            @endif
          </div>
        @endforeach
      </div>
    </div>

  </div>
</div>
@endif
@php
    $site_data = $site_data ?? $siteSettings ?? \App\Models\Model\SuperAdmin\SiteSetting\SiteSetting::find(1);

    $navBase = 'rb-nav-link group relative inline-flex items-center h-full text-[15px] font-medium tracking-[0.04em] transition-colors duration-300';

    $navActive = function ($name) use ($navBase) {
        return $navBase . ' ' . (
            request()->routeIs($name)
                ? 'text-[#087A3C] is-active !font-bold'
                : 'text-[#343A35] hover:text-[#087A3C]'
        );
    };

    $galleryActive = $navBase . ' ' . (
        request()->is('albums*')
            ? 'text-[#087A3C] is-active !font-bold'
            : 'text-[#343A35] hover:text-[#087A3C]'
    );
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
        <span class="absolute left-0 -bottom-1 h-[1.5px] rounded-full bg-primary/80 transition-all duration-300 ease-out w-0 opacity-0 group-hover:w-full group-hover:opacity-70"></span>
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

  <div id="stitch-mobile-nav" class="hidden lg:hidden border-t border-surface-container-highest/60 origin-top" style="background-color:#ffffff; -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); min-height: 60vh;">
    <div class="max-w-7xl mx-auto px-4 sm:px-5 py-6">
      <nav class="flex flex-col" aria-label="Mobile navigation">
        @php
          $mBase = 'mobile-nav-link flex items-center justify-between py-3 text-[13px] font-semibold uppercase tracking-[0.08em] border-b border-surface-container-high/40 transition-all duration-200';
          $mOn = 'text-primary font-bold';
          $mOff = 'text-[#292D29]/80 hover:text-primary';
        @endphp
        <a class="{{ $mBase }} {{ request()->routeIs('home.index') ? $mOn : $mOff }}" href="{{ route('home.index') }}"><span>Home</span><span class="material-symbols-outlined text-[20px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->routeIs('about.index') ? $mOn : $mOff }}" href="{{ route('about.index') }}"><span>About</span><span class="material-symbols-outlined text-[20px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->routeIs('services') ? $mOn : $mOff }}" href="{{ route('services') }}"><span>Services</span><span class="material-symbols-outlined text-[20px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->routeIs('productList') ? $mOn : $mOff }}" href="{{ route('productList') }}"><span>Products</span><span class="material-symbols-outlined text-[20px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->is('albums*') ? $mOn : $mOff }}" href="{{ url('albums') }}"><span>Gallery</span><span class="material-symbols-outlined text-[20px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->routeIs('careers.index') ? $mOn : $mOff }}" href="{{ route('careers.index') }}"><span>Careers</span><span class="material-symbols-outlined text-[20px] opacity-40">chevron_right</span></a>
        <a class="{{ $mBase }} {{ request()->routeIs('contact-us.index') ? $mOn : $mOff }}" href="{{ route('contact-us.index') }}" style="border-bottom-width:0;"><span>Contact</span><span class="material-symbols-outlined text-[20px] opacity-40">chevron_right</span></a>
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


@php
    $fAddress = !empty($site_data->address) ? $site_data->address : '';
    $fPhone   = !empty($site_data->tel_no) ? $site_data->tel_no : '';
    $fEmail   = !empty($site_data->email) ? $site_data->email : '';
    $fHours   = !empty($site_data->open_hours) ? $site_data->open_hours : '9:30 AM – 6:30 PM (Mon – Sun)';
    $fPhoneHref = $fPhone !== '' ? 'tel:' . preg_replace('/[^0-9+]/', '', $fPhone) : '';
    $fMapUrl = $fAddress !== ''
        ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($fAddress)
        : null;

    $fPolicies = [
        ['label' => 'Privacy Policy',      'slug' => 'privacy-policy'],
        ['label' => 'Terms & Conditions',  'slug' => 'terms-and-conditions'],
        ['label' => 'Refund Policy',       'slug' => 'refund-policy'],
        ['label' => 'Cancellation Policy', 'slug' => 'cancellation-policy'],
    ];

    $fHasSocial = !empty($site_data->facebook) || !empty($site_data->instagram) || !empty($site_data->youtube);

    // Reusable inline style strings
    $sLabel   = "display:block;margin:0 0 6px;color:#d6c18e;font-family:'DM Sans',sans-serif;font-size:10px;font-weight:600;letter-spacing:.2em;text-transform:uppercase;";
    $sHeading = "margin:0 0 22px;color:#ffffff;font-family:'El Messiri',Georgia,serif;font-size:20px;font-weight:600;line-height:1.2;";
    $sText    = "margin:0;color:rgba(255,255,255,.72);font-family:'DM Sans',sans-serif;font-size:13px;line-height:1.75;text-align:left;";
    $sLink    = "color:rgba(255,255,255,.72);text-decoration:none;transition:color .2s ease;overflow-wrap:anywhere;";
    $sSocial  = "display:flex;width:40px;height:40px;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,.14);border-radius:50%;color:rgba(255,255,255,.85);text-decoration:none;transition:all .2s ease;";

    $hoverWhite   = "onmouseover=\"this.style.color='#ffffff'\" onmouseout=\"this.style.color='rgba(255,255,255,.72)'\"";
    $hoverSocial  = "onmouseover=\"this.style.background='#eef1df';this.style.color='#102f24';this.style.borderColor='#eef1df';this.style.transform='translateY(-2px)'\" onmouseout=\"this.style.background='transparent';this.style.color='rgba(255,255,255,.85)';this.style.borderColor='rgba(255,255,255,.14)';this.style.transform='none'\"";
@endphp

<footer class="no-reveal" style="position:relative;overflow:hidden;background:radial-gradient(ellipse 60% 55% at 90% 0%, rgba(15,153,72,.16), transparent 70%), radial-gradient(ellipse 45% 40% at 0% 100%, rgba(214,193,142,.08), transparent 70%), #0f2a1f;color:rgba(255,255,255,.72);font-family:'DM Sans',sans-serif;">
    <div style="width:min(calc(100% - 40px),1220px);margin:0 auto;">

        {{-- Main grid --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:clamp(16px,2.5vw,28px);padding:clamp(28px,4vw,42px) 0 clamp(24px,3.5vw,32px);">

            {{-- Brand --}}
            <div>
                <img alt="RB Hair &amp; Beauty Lounge" class="h-8 sm:h-9 lg:h-10 w-auto max-w-[132px] sm:max-w-[170px] lg:max-w-[200px] object-contain" src="{{asset('uploads/Settings/thumbnail/'.$site_data->header_logo)}}"/>

                <p style="{{ $sText }}max-width:340px;margin:16px 0 26px;line-height:1.85;">
                    Personalised beauty, premium care, and effortless elegance — helping you look and feel your best.
                </p>

                <span style="{{ $sLabel }}">Opening hours</span>
                <p style="{{ $sText }}margin:0 0 26px;color:rgba(255,255,255,.88);">{!! nl2br(e($fHours)) !!}</p>

                @if($fHasSocial)
                    <div style="display:flex;gap:10px;">
                        @if(!empty($site_data->instagram))
                            <a href="{{ $site_data->instagram }}" aria-label="Instagram" target="_blank" rel="noopener noreferrer" style="{{ $sSocial }}" {!! $hoverSocial !!}>
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.25"/><circle cx="17.4" cy="6.6" r="0.7" fill="currentColor" stroke="none"/></svg>
                            </a>
                        @endif
                        @if(!empty($site_data->facebook))
                            <a href="{{ $site_data->facebook }}" aria-label="Facebook" target="_blank" rel="noopener noreferrer" style="{{ $sSocial }}" {!! $hoverSocial !!}>
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                            </a>
                        @endif
                        @if(!empty($site_data->youtube))
                            <a href="{{ $site_data->youtube }}" aria-label="YouTube" target="_blank" rel="noopener noreferrer" style="{{ $sSocial }}" {!! $hoverSocial !!}>
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Policies --}}
            <div>
                <h4 style="{{ $sHeading }}">Policies</h4>
                <ul style="display:grid;gap:13px;margin:0;padding:0;list-style:none;">
                    @foreach($fPolicies as $policy)
                        <li>
                            <a href="{{ route('page', $policy['slug']) }}"
                               style="{{ $sLink }}display:inline-block;font-size:13px;transition:color .2s ease,padding .2s ease;"
                               onmouseover="this.style.color='#ffffff';this.style.paddingLeft='8px'"
                               onmouseout="this.style.color='rgba(255,255,255,.72)';this.style.paddingLeft='0'">
                                {{ $policy['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Visit us --}}
            <div>
                <h4 style="{{ $sHeading }}">Visit us</h4>
                <div style="display:grid;gap:18px;">
                    @if($fAddress !== '')
                        <div>
                            <span style="{{ $sLabel }}">Address</span>
                            <p style="{{ $sText }}">{!! nl2br(e($fAddress)) !!}</p>
                            @if($fMapUrl)
                                <a href="{{ $fMapUrl }}" target="_blank" rel="noopener noreferrer"
                                   style="display:inline-flex;align-items:center;gap:6px;margin-top:8px;color:#eef1df;font-size:10px;font-weight:600;letter-spacing:.12em;text-decoration:none;text-transform:uppercase;transition:color .2s ease;"
                                   onmouseover="this.style.color='#d6c18e'" onmouseout="this.style.color='#eef1df'">
                                    Get directions <span aria-hidden="true">↗</span>
                                </a>
                            @endif
                        </div>
                    @endif

                   

                    @if($fEmail !== '')
                        <div>
                            <span style="{{ $sLabel }}">Email</span>
                            <p style="{{ $sText }}"><a href="mailto:{{ $fEmail }}" style="{{ $sLink }}" {!! $hoverWhite !!}>{{ $fEmail }}</a></p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Book your visit --}}
            <div>
                <div style="padding:26px;border:1px solid rgba(255,255,255,.12);border-radius:8px;background:rgba(255,255,255,.05);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);">
                    <span style="{{ $sLabel }}">Book your visit</span>
                    <h4 style="{{ $sHeading }}margin-bottom:12px;">Ready for a refresh?</h4>
                    <p style="{{ $sText }}margin:0 0 22px;line-height:1.8;">
                        Reserve your appointment and let our team take care of the rest.
                    </p>

                    <a href="{{ route('appointment') }}"
                       style="display:flex;width:100%;min-height:48px;align-items:center;justify-content:space-between;gap:12px;padding:0 18px;border-radius:4px;background:#eef1df;color:#102f24;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:700;letter-spacing:.12em;text-decoration:none;text-transform:uppercase;transition:background .2s ease,transform .2s ease;box-sizing:border-box;"
                       onmouseover="this.style.background='#ffffff';this.style.transform='translateY(-2px)'"
                       onmouseout="this.style.background='#eef1df';this.style.transform='none'">
                        <span>Book appointment</span>
                        <span aria-hidden="true" style="font-size:16px;">→</span>
                    </a>

                    @if($fPhone !== '')
                        <a href="{{ $fPhoneHref }}"
                           style="display:inline-flex;align-items:center;gap:8px;margin-top:14px;color:rgba(255,255,255,.72);font-size:12px;text-decoration:none;transition:color .2s ease;"
                           {!! $hoverWhite !!}>
                            <span class="material-symbols-outlined" style="font-size:16px;" aria-hidden="true">call</span>
                            or call {{ $fPhone }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 24px;padding:22px 0 26px;border-top:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.5);font-family:'DM Sans',sans-serif;font-size:11px;letter-spacing:.03em; text-[12px]">
            <span>&copy; {{ date('Y') }} RB Hair &amp; Beauty Lounge. All rights reserved.</span>
            <span>
                Developed by
                <a href="https://maptechnepal.com" target="_blank" rel="noopener noreferrer"
                   style="color:rgba(255,255,255,.82);text-decoration:none;transition:color .2s ease;"
                   onmouseover="this.style.color='#d6c18e'" onmouseout="this.style.color='rgba(255,255,255,.82)'">MAP Tech</a>
            </span>
        </div>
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
    var ribbon = document.getElementById('site-notice-ribbon');
    var onScroll = function(){
      var scrollY = window.scrollY || window.pageYOffset || 0;
      if(header){
        if(scrollY > 8) header.classList.add('nav-scrolled');
        else header.classList.remove('nav-scrolled');
      }
      if(ribbon) document.body.classList.toggle('site-notice-hidden', scrollY > 10);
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
(function () {
  var stopWords = new Set([
    'a', 'an', 'and', 'as', 'at', 'be', 'been', 'being', 'but', 'by',
    'for', 'from', 'if', 'in', 'into', 'is', 'it', 'its', 'of', 'off',
    'on', 'or', 'our', 'the', 'their', 'these', 'this', 'those', 'to',
    'was', 'were', 'with', 'without', 'your'
  ]);
  var wordPattern = /[\p{L}\p{N}]+(?:['’\-][\p{L}\p{N}]+)*/gu;
  var contextRules = [
    { pattern: /\b(?:trip|trips|route|map)\b/, label: 'EXPLORE THE AREA' },
    { pattern: /\b(?:career|role|requirements?|responsibilit(?:y|ies)|application|positions?)\b/, label: 'CAREERS' },
    { pattern: /\bnot sure\b.*\bbook\b/, label: 'BOOKING HELP' },
    { pattern: /\b(?:product|hair days)\b/, label: 'OUR PRODUCTS' },
    { pattern: /\b(?:payment|card|paid|unavailable|all set|booking|appointment)\b/, label: 'YOUR APPOINTMENT' },
    { pattern: /\bstylist\b/, label: 'MEET YOUR STYLIST' },
    { pattern: /\b(?:day|date|time)\b/, label: 'CHOOSE YOUR TIME' },
    { pattern: /\b(?:contact details|customer information)\b/, label: 'YOUR DETAILS' },
    { pattern: /\b(?:service|hair artistry|beauty|dermal)\b/, label: 'OUR SERVICES' },
    { pattern: /\b(?:gallery|glimpse|work|motion)\b/, label: 'OUR WORK' },
    { pattern: /\b(?:message|conversation|contact)\b/, label: 'GET IN TOUCH' },
    { pattern: /\bteam\b/, label: 'MEET THE TEAM' },
    { pattern: /\b(?:about|founder|promise|guest)\b/, label: 'ABOUT THE LOUNGE' },
    { pattern: /\b(?:community|loved|kind words|testimonial)\b/, label: 'KIND WORDS' },
    { pattern: /\b(?:blog|posts?|tags?)\b/, label: 'FROM THE JOURNAL' }
  ];

  function applyEditorialKicker(heading) {
    var previous = heading.previousElementSibling;
    var previousClasses = previous && typeof previous.className === 'string' ? previous.className : '';
    var isExistingKicker = previous && (
      previous.classList.contains('rb-eyebrow') ||
      previous.classList.contains('section-kicker') ||
      (previous.tagName === 'SPAN' && /\buppercase\b/.test(previousClasses) && /\btracking-/.test(previousClasses))
    );

    if (isExistingKicker) {
      previous.classList.add('editorial-h2-kicker');
      return;
    }

    var headingText = heading.textContent.replace(/\s+/g, ' ').trim().toLowerCase();
    for (var i = 0; i < contextRules.length; i++) {
      if (contextRules[i].pattern.test(headingText)) {
        heading.dataset.editorialKicker = contextRules[i].label;
        return;
      }
    }

    var path = window.location.pathname.toLowerCase();
    if (/\b(?:search|results?|found)\b/.test(headingText)) {
      heading.dataset.editorialKicker = /blog|article/.test(path) ? 'FROM THE JOURNAL' : 'SEARCH RESULTS';
    } else if (/trip|activity/.test(path)) {
      heading.dataset.editorialKicker = 'EXPLORE THE AREA';
    } else if (/blog|article/.test(path)) {
      heading.dataset.editorialKicker = 'FROM THE JOURNAL';
    } else if (/career/.test(path)) {
      heading.dataset.editorialKicker = 'CAREERS';
    } else if (/payment|booking|appointment/.test(path)) {
      heading.dataset.editorialKicker = 'YOUR APPOINTMENT';
    } else if (/service/.test(path)) {
      heading.dataset.editorialKicker = 'OUR SERVICES';
    } else if (/product/.test(path)) {
      heading.dataset.editorialKicker = 'OUR PRODUCTS';
    } else if (/gallery|album/.test(path)) {
      heading.dataset.editorialKicker = 'OUR WORK';
    } else if (/contact/.test(path)) {
      heading.dataset.editorialKicker = 'GET IN TOUCH';
    } else if (/team/.test(path)) {
      heading.dataset.editorialKicker = 'MEET THE TEAM';
    } else if (/about/.test(path)) {
      heading.dataset.editorialKicker = 'ABOUT THE LOUNGE';
    } 
  }

  document.querySelectorAll('h2').forEach(function (heading) {
    if (heading.dataset.editorialHeadingEnhanced === 'true') return;
    heading.dataset.editorialHeadingEnhanced = 'true';
    applyEditorialKicker(heading);

    var walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
    var nodes = [];
    var node;
    while ((node = walker.nextNode())) nodes.push(node);

    var finalWord = null;
    var fallbackWord = null;
    nodes.forEach(function (textNode) {
      wordPattern.lastIndex = 0;
      var match;
      while ((match = wordPattern.exec(textNode.nodeValue))) {
        if (!/\p{L}/u.test(match[0])) continue;
        var candidate = {
          node: textNode,
          start: match.index,
          end: match.index + match[0].length
        };
        fallbackWord = candidate;
        if (!stopWords.has(match[0].toLowerCase())) finalWord = candidate;
      }
    });

    var target = finalWord || fallbackWord;
    if (!target || target.node.parentElement.closest('.editorial-h2-accent')) return;

    var accent = document.createElement('em');
    accent.className = 'editorial-h2-accent';
    var range = document.createRange();
    range.setStart(target.node, target.start);
    range.setEnd(target.node, target.end);
    range.surroundContents(accent);
  });
})();
</script>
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
