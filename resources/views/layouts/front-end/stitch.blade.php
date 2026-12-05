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
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,300,0,0" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
@font-face {
  font-family: 'Lavish';
  src: url('/fonts/Lavish-Regular.woff2') format('woff2'),
       url('/fonts/Lavish-Regular.woff') format('woff'),
       url('/fonts/Lavish-Regular.ttf') format('truetype'),
       url('/fonts/Lavish Regular.woff2') format('woff2'),
       url('/fonts/Lavish Regular.woff') format('woff'),
       url('/fonts/Lavish Regular.ttf') format('truetype');
  font-weight: 400;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Lavish';
  src: url('/fonts/Lavish-Medium.woff2') format('woff2'),
       url('/fonts/Lavish-Medium.woff') format('woff'),
       url('/fonts/Lavish-Medium.ttf') format('truetype');
  font-weight: 500;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Lavish';
  src: url('/fonts/Lavish-Semibold.woff2') format('woff2'),
       url('/fonts/Lavish-Semibold.woff') format('woff'),
       url('/fonts/Lavish-Semibold.ttf') format('truetype');
  font-weight: 600;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Lavish';
  src: url('/fonts/Lavish-Bold.woff2') format('woff2'),
       url('/fonts/Lavish-Bold.woff') format('woff'),
       url('/fonts/Lavish-Bold.ttf') format('truetype');
  font-weight: 700;
  font-style: normal;
  font-display: swap;
}
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;font-family:'Lavish',sans-serif;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}
::-webkit-scrollbar{display:none;}
body, .font-body-sm, .font-body-md, .font-body-lg, .font-label-sm, .font-label-md, .font-label-lg,
.font-headline-sm, .font-headline-md, .font-headline-lg, .font-headline-xl, .font-headline-lg-mobile, .font-headline-xl-mobile,
h1,h2,h3,h4,h5,h6,p,a,span,li,button,input,textarea,select,label,div { font-family: 'Lavish', sans-serif !important; }
.material-symbols-outlined { font-family: 'Material Symbols Outlined' !important; }
</style>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          "on-tertiary": "#ffffff","surface-container-lowest": "#ffffff","error-container": "#ffdad6","surface-container-low": "#e5f8eb","primary-container": "#0f764e","on-secondary-fixed": "#281800","surface": "#ebfef1","surface-dim": "#ccdfd2","primary-fixed-dim": "#7fd8a8","secondary-container": "#feb63c","on-tertiary-fixed": "#00210d","tertiary": "#1d5a33","on-secondary-container": "#6e4900","on-primary-container": "#9ffac7","surface-tint": "#006c46","outline": "#6f7a71","on-tertiary-fixed-variant": "#12512c","outline-variant": "#bec9c0","on-error": "#ffffff","on-surface-variant": "#3f4942","inverse-surface": "#24342b","tertiary-fixed": "#b1f2be","primary": "#005b3a","surface-container-highest": "#d4e7da","on-primary-fixed": "#002112","on-surface": "#0f1f17","surface-variant": "#d4e7da","on-tertiary-container": "#b5f6c2","surface-container-high": "#daede0","error": "#ba1a1a","secondary-fixed-dim": "#ffba46","tertiary-container": "#37734a","background": "#ebfef1","surface-bright": "#ebfef1","on-secondary": "#ffffff","inverse-primary": "#7fd8a8","tertiary-fixed-dim": "#96d5a3","on-secondary-fixed-variant": "#614000","surface-container": "#dff3e6","inverse-on-surface": "#e2f5e9","on-background": "#0f1f17","secondary-fixed": "#ffddb0","on-error-container": "#93000a","secondary": "#805600","primary-fixed": "#9af5c3","on-primary-fixed-variant": "#005234","on-primary": "#ffffff"
        },
        borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
        spacing: { "margin": "2.5rem", "space-xl": "2.5rem", "gutter": "1.5rem", "space-sm": "0.5rem", "space-lg": "1.5rem", "gutter-mobile": "1rem", "margin-mobile": "1.25rem", "space-xs": "0.25rem", "space-md": "1rem" },
        fontFamily: { "body-sm":["Lavish","sans-serif"],"body-md":["Lavish","sans-serif"],"label-md":["Lavish","sans-serif"],"headline-md":["Lavish","sans-serif"],"headline-xl":["Lavish","sans-serif"],"headline-lg-mobile":["Lavish","sans-serif"],"headline-sm":["Lavish","sans-serif"],"label-lg":["Lavish","sans-serif"],"label-sm":["Lavish","sans-serif"],"headline-xl-mobile":["Lavish","sans-serif"],"body-lg":["Lavish","sans-serif"],"headline-lg":["Lavish","sans-serif"] },
        fontSize: {
          "body-sm":["13px",{"lineHeight":"20px","fontWeight":"400"}],"body-md":["15px",{"lineHeight":"24px","fontWeight":"400"}],"label-md":["12px",{"lineHeight":"16px","letterSpacing":"0.06em","fontWeight":"600"}],"headline-md":["28px",{"lineHeight":"36px","fontWeight":"500"}],"headline-xl":["52px",{"lineHeight":"60px","letterSpacing":"-0.02em","fontWeight":"600"}],"headline-lg-mobile":["28px",{"lineHeight":"34px","fontWeight":"600"}],"headline-sm":["22px",{"lineHeight":"28px","fontWeight":"500"}],"label-lg":["14px",{"lineHeight":"20px","letterSpacing":"0.04em","fontWeight":"600"}],"label-sm":["11px",{"lineHeight":"14px","letterSpacing":"0.08em","fontWeight":"600"}],"headline-xl-mobile":["36px",{"lineHeight":"42px","letterSpacing":"-0.01em","fontWeight":"600"}],"body-lg":["18px",{"lineHeight":"28px","fontWeight":"400"}],"headline-lg":["40px",{"lineHeight":"48px","letterSpacing":"-0.015em","fontWeight":"600"}]
        }
      }
    }
  }
</script>
@yield('page-specific-css')
</head>
<body class="bg-surface font-body-md text-body-md text-on-surface" style="font-family:'Lavish',sans-serif;">
@php
  $site_data = isset($site_data) ? $site_data : (isset($siteSettings) ? $siteSettings : \App\Models\Model\SuperAdmin\SiteSetting\SiteSetting::find(1));
  $navActive = function($name){ return request()->routeIs($name) ? 'text-primary font-semibold border-b-2 border-primary pb-0.5' : 'text-on-surface-variant hover:text-primary transition-colors'; };
@endphp
<header class="fixed top-0 w-full z-50 bg-surface/90 backdrop-blur-xl border-b border-surface-container-highest/60 shadow-[0_1px_8px_rgba(0,0,0,0.03)]">
  <div class="h-20 max-w-7xl mx-auto px-5 lg:px-margin flex items-center justify-between gap-gutter">
    <a class="flex items-center gap-space-sm shrink-0" href="{{ route('home.index') }}">
      @if(!empty($site_data->header_logo))
        <img alt="RB Hair &amp; Beauty Lounge" class="h-10 w-auto object-contain drop-shadow-sm" src="{{asset('uploads/Settings/thumbnail/'.$site_data->header_logo)}}"/>
      @endif

    </a>
    <nav class="hidden lg:flex items-center gap-gutter">
      <a class="font-label-lg text-label-lg uppercase transition-colors {{ $navActive('home.index') }}" href="{{ route('home.index') }}">Home</a>
      <a class="font-label-lg text-label-lg uppercase transition-colors {{ $navActive('about.index') }}" href="{{ route('about.index') }}">About</a>
      <a class="font-label-lg text-label-lg uppercase transition-colors {{ $navActive('services') }}" href="{{ route('services') }}">Services</a>
      <a class="font-label-lg text-label-lg uppercase transition-colors {{ $navActive('productList') }}" href="{{ route('productList') }}">Products</a>
      <a class="font-label-lg text-label-lg uppercase transition-colors {{ request()->is('albums*') ? 'text-primary font-semibold border-b-2 border-primary pb-0.5' : 'text-on-surface-variant hover:text-primary transition-colors' }}" href="{{ url('albums') }}">Gallery</a>
      <a class="font-label-lg text-label-lg uppercase transition-colors {{ $navActive('careers.index') }}" href="{{ route('careers.index') }}">Careers</a>
      <a class="font-label-lg text-label-lg uppercase transition-colors {{ $navActive('contact-us.index') }}" href="{{ route('contact-us.index') }}">Contact</a>
    </nav>
    <div class="flex items-center gap-space-md shrink-0">
      <a class="hidden sm:inline-flex bg-primary text-on-primary hover:bg-primary-container shadow-sm px-space-md py-space-sm font-label-lg text-label-lg uppercase transition-all duration-300 rounded" href="{{ route('appointment') }}">Book Appointment</a>
      <button id="stitch-mobile-btn" class="lg:hidden w-10 h-10 flex items-center justify-center text-primary"><span class="material-symbols-outlined">menu</span></button>
    </div>
  </div>
  <div id="stitch-mobile-nav" class="hidden lg:hidden border-t border-surface-container-highest bg-surface px-5 py-4">
    <div class="flex flex-col gap-3">
      <a class="font-label-lg uppercase {{ request()->routeIs('home.index') ? 'text-primary font-semibold' : 'text-on-surface-variant' }}" href="{{ route('home.index') }}">Home</a>
      <a class="font-label-lg uppercase {{ request()->routeIs('about.index') ? 'text-primary font-semibold' : 'text-on-surface-variant' }}" href="{{ route('about.index') }}">About</a>
      <a class="font-label-lg uppercase {{ request()->routeIs('services') ? 'text-primary font-semibold' : 'text-on-surface-variant' }}" href="{{ route('services') }}">Services</a>
      <a class="font-label-lg uppercase {{ request()->routeIs('productList') ? 'text-primary font-semibold' : 'text-on-surface-variant' }}" href="{{ route('productList') }}">Products</a>
      <a class="font-label-lg uppercase {{ request()->is('albums*') ? 'text-primary font-semibold' : 'text-on-surface-variant' }}" href="{{ url('albums') }}">Gallery</a>
      <a class="font-label-lg uppercase {{ request()->routeIs('careers.index') ? 'text-primary font-semibold' : 'text-on-surface-variant' }}" href="{{ route('careers.index') }}">Careers</a>
      <a class="font-label-lg uppercase {{ request()->routeIs('contact-us.index') ? 'text-primary font-semibold' : 'text-on-surface-variant' }}" href="{{ route('contact-us.index') }}">Contact</a>
      <a class="mt-2 inline-flex justify-center bg-primary text-on-primary px-space-md py-space-sm font-label-lg uppercase rounded" href="{{ route('appointment') }}">Book Appointment</a>
    </div>
  </div>
</header>
<main class="w-full pt-20 bg-surface">
@yield('content')
</main>
<footer class="w-full bg-[#0a291e] text-on-primary py-space-xl border-t border-primary/30">
  <div class="max-w-7xl mx-auto px-5 lg:px-margin grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-space-lg">
    <div>
      <h3 class="font-headline-sm text-headline-sm text-surface mb-space-md">RB Hair &amp; Beauty Lounge</h3>
      <div class="font-body-md text-body-md text-surface/80 mb-space-md">{!! $site_data->footer_content ?? '' !!}</div>
      <div class="flex items-center gap-space-sm">
        @if(!empty($site_data->facebook))<a aria-label="Facebook" class="w-9 h-9 rounded bg-surface/10 text-surface hover:bg-primary-container hover:text-on-primary flex items-center justify-center transition-colors" href="{{$site_data->facebook}}" target="_blank"><span class="material-symbols-outlined text-[18px]">public</span></a>@endif
        @if(!empty($site_data->instagram))<a aria-label="Instagram" class="w-9 h-9 rounded bg-surface/10 text-surface hover:bg-primary-container hover:text-on-primary flex items-center justify-center transition-colors" href="{{$site_data->instagram}}" target="_blank"><span class="material-symbols-outlined text-[18px]">photo_camera</span></a>@endif
        @if(!empty($site_data->youtube))<a aria-label="YouTube" class="w-9 h-9 rounded bg-surface/10 text-surface hover:bg-primary-container hover:text-on-primary flex items-center justify-center transition-colors" href="{{$site_data->youtube}}" target="_blank"><span class="material-symbols-outlined text-[18px]">play_circle</span></a>@endif
      </div>
    </div>
    <div>
      <h4 class="font-label-sm text-label-sm uppercase text-secondary-fixed-dim font-semibold tracking-wider mb-space-md">Navigation</h4>
      <ul class="space-y-space-sm">
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ route('home.index') }}">Home</a></li>
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ route('about.index') }}">About</a></li>
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ route('services') }}">Services</a></li>
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ route('productList') }}">Products</a></li>
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ url('albums') }}">Gallery</a></li>
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ route('careers.index') }}">Careers</a></li>
        <li><a class="font-body-md text-surface/80 hover:text-surface transition-colors" href="{{ route('contact-us.index') }}">Contact</a></li>
      </ul>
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
      <h4 class="font-label-sm text-label-sm uppercase text-secondary-fixed-dim font-semibold tracking-wider mb-space-md">Opening Hours</h4>
      <p class="font-body-md text-surface/80 mb-space-md">{!! nl2br(e($site_data->open_hours ?? '9:30 AM – 6:30 PM (Mon – Sun)')) !!}</p>
      <a class="inline-block bg-primary text-on-primary hover:bg-primary-container px-space-md py-space-sm font-label-lg text-label-lg uppercase transition-colors rounded shadow-sm" href="{{ route('appointment') }}">Book Appointment</a>
    </div>
  </div>
  <div class="max-w-7xl mx-auto px-5 lg:px-margin mt-space-lg pt-space-md flex flex-col sm:flex-row items-center justify-between gap-space-sm text-surface/60 font-label-sm text-label-sm uppercase border-t border-surface/10">
    <span>© {{ date('Y') }} RB Hair &amp; Beauty Lounge. All rights reserved.</span>
    <span>Mortdale, Sydney</span>
  </div>
</footer>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var btn = document.getElementById('stitch-mobile-btn');
  var nav = document.getElementById('stitch-mobile-nav');
  if(btn && nav){ btn.addEventListener('click', function(){ nav.classList.toggle('hidden'); }); }
});
</script>
@yield('page-specific-scripts')
</body>
</html>
