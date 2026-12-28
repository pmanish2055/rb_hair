<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="title" content="{{ isset($meta_title) ? $meta_title : SITE_META_TITLE }}">
    <meta name="description" content="{{ isset($meta_description) ? $meta_description : SITE_META_DESCRIPTION }}">
    <meta name="keywords" content="{{ isset($meta_keywords) ? $meta_keywords : SITE_META_KEYWORDS }}">
    <meta name="author" content="">
    <meta http-equiv="Permissions-Policy" content="geolocation=(self), microphone=(), camera=()">

    @if(isset($site_data) && !empty($site_data->fav_icon))
        <link rel="icon" type="image/png" href="{{ asset('uploads/Settings/thumbnail/' . $site_data->fav_icon) }}">
    @endif

    <title>@isset($pagetitle) {{ $pagetitle }} : {{ SITE_TITLE }} @else {{ SITE_TITLE }} @endisset</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;500;600;700&amp;family=Playfair+Display:wght@400;500;600;700&amp;family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">

    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "surface-tint": "#0F9948",
                        "primary-fixed": "#D6C5A5",
                        "on-primary-fixed": "#292D29",
                        "primary": "#145C39",
                        "primary-container": "#0F9948",
                        "on-primary-container": "#ffffff",
                        "secondary": "#145C39",
                        "secondary-container": "#D6C5A5",
                        "on-secondary-container": "#292D29",
                        "surface": "#F7F4EC",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#FBF8F1",
                        "surface-container": "#F1EBDF",
                        "surface-container-high": "#EAE2D2",
                        "surface-container-highest": "#D6C5A5",
                        "on-surface": "#292D29",
                        "on-surface-variant": "#655D53",
                        "outline": "#D6C5A5",
                        "outline-variant": "#E4D9C2",
                        "error": "#ba1a1a",
                        "on-primary": "#ffffff",
                        "on-secondary": "#ffffff",
                        "background": "#F7F4EC",
                        "on-background": "#292D29"
                    },
                    fontFamily: {
                        "headline": ["'El Messiri'", "sans-serif"],
                        "body": ["'DM Sans'", "sans-serif"],
                        "label": ["'DM Sans'", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "2xl": "1rem",
                        "full": "9999px"
                    },
                    spacing: {
                        "margin": "2rem",
                        "space-xs": "0.5rem",
                        "space-sm": "1rem",
                        "space-md": "1.5rem",
                        "space-lg": "2.5rem",
                        "space-xl": "4rem"
                    }
                }
            }
        };
    </script>

    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            font-family: 'DM Sans', sans-serif;
            background: #F7F4EC;
            color: #292D29;
        }

        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined' !important;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            line-height: 1;
            vertical-align: middle;
        }

        html {
            scroll-behavior: smooth;
        }

        img,
        video {
            max-width: 100%;
            height: auto;
        }

        a,
        button {
            transition:
                color .25s ease,
                background-color .25s ease,
                border-color .25s ease,
                box-shadow .25s ease,
                transform .25s ease,
                opacity .25s ease;
        }

        [id] {
            scroll-margin-top: 120px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .875rem 1.75rem;
            border-radius: .5rem;
            background: #0F9948;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            background: #145C39;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .875rem 1.75rem;
            border: 1px solid #D6C5A5;
            border-radius: .5rem;
            background: #ffffff;
            color: #145C39;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .btn-outline:hover {
            background: #D6C5A5;
            color: #292D29;
        }

        .form-control,
        .form-input {
            width: 100%;
            min-height: 48px;
            padding: .75rem 1rem;
            border: 1px solid #D6C5A5;
            border-radius: .5rem;
            background: #FBF8F1;
            color: #292D29;
            font-size: 15px;
        }

        .form-control:focus,
        .form-input:focus {
            border-color: #0F9948;
            outline: none;
            box-shadow: 0 0 0 3px rgba(15, 153, 72, .12);
        }

        label {
            display: block;
            margin-bottom: .5rem;
            color: #292D29;
            font-size: 13px;
            font-weight: 600;
        }

        /* Reveal animations */
        .js-anim .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .75s cubic-bezier(.22, 1, .36, 1), transform .75s cubic-bezier(.22, 1, .36, 1);
            will-change: opacity, transform;
        }

        .js-anim .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .js-anim .hero-anim {
            opacity: 0;
            animation: rbFadeUp .9s cubic-bezier(.22, 1, .36, 1) forwards;
        }

        .hero-anim-d1 { animation-delay: .08s; }
        .hero-anim-d2 { animation-delay: .2s; }
        .hero-anim-d3 { animation-delay: .34s; }
        .hero-anim-d4 { animation-delay: .48s; }

        @keyframes rbFadeUp {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes rbspin {
            to { transform: rotate(360deg); }
        }

        /* Typography */
        main h1,
        .rb-hero-title,
        h1.hero-title {
            font-size: 55px !important;
            font-weight: 500 !important;
            line-height: 1.1 !important;
            letter-spacing: -0.02em !important;
        }

        @media (max-width: 767px) {
            main h1,
            .rb-hero-title,
            h1.hero-title {
                font-size: 40px !important;
                line-height: 1.1 !important;
            }
        }

        @media (min-width: 768px) and (max-width: 1023px) {
            main h1,
            .rb-hero-title,
            h1.hero-title {
                font-size: 48px !important;
            }
        }

        h1, h2, h3, h4, h5, h6,
        .font-headline-xl,
        .font-headline-lg,
        .font-headline-md,
        .font-headline-sm {
            font-family: 'El Messiri', sans-serif !important;
        }

        body, p, li, small, label, input, select, textarea,
        .text-on-surface-variant,
        .prose,
        .prose p,
        .prose li,
        .prose span {
            font-family: 'DM Sans', sans-serif !important;
        }

        h1 *, h2 *, h3 *, h4 *, h5 *, h6 * {
            font-family: 'El Messiri', sans-serif !important;
        }

        header nav a,
        header nav a span:not(.material-symbols-outlined),
        #stitch-mobile-nav a,
        #stitch-mobile-nav a span:not(.material-symbols-outlined) {
            font-family: 'DM Sans', sans-serif !important;
        }

        main p,
        main .prose,
        main .prose p,
        main .prose li,
        main .text-on-surface-variant {
            text-align: justify;
        }

        #home-hero-slider .hero-copy p,
        #home-hero-slider .hero-copy .hero-title,
        #home-hero-slider .hero-copy {
            text-align: center !important;
        }

        /* ============================
           Preloader
        ============================ */
        .preloader {
            transition: opacity .35s ease, visibility .35s ease;
        }

        .preloader.is-hidden {
            visibility: hidden;
            opacity: 0;
            pointer-events: none;
        }

        .rb-preloader-mark {
            width: 54px;
            height: 54px;
            border: 2px solid #dbe8e1;
            border-top-color: #0F9948;
            border-radius: 50%;
            animation: rbspin .9s linear infinite;
        }

        .rb-preloader-text {
            margin-top: 14px;
            color: #6f7a71;
            font-family: 'El Messiri', sans-serif;
            font-size: 12px;
            letter-spacing: .18em;
            text-transform: uppercase;
        }

        /* ============================
           Sticky header stack
           (topbar + notice + nav)
           The whole stack sticks to the
           top; the topbar and notice
           collapse on scroll-down.
        ============================ */
        .rb-sticky-stack {
            position: sticky;
            top: 0;
            z-index: 50;
        }

        /* Top info bar (address + phone) */
        .rb-topbar {
            overflow: hidden;
            background: #145C39;
            color: #fff;
            max-height: 60px;
            opacity: 1;
            transition:
                max-height .38s cubic-bezier(.22, 1, .36, 1),
                opacity .22s ease,
                padding .38s cubic-bezier(.22, 1, .36, 1);
        }

        body.rb-topbar-hidden .rb-topbar {
            max-height: 0;
            padding-top: 0;
            padding-bottom: 0;
            opacity: 0;
            pointer-events: none;
        }

        .rb-topbar-inner {
            display: flex;
            width: min(calc(100% - 34px), 1280px);
            min-height: 38px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-inline: auto;
            padding: 8px 0;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: .02em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .rb-topbar-inner a {
            color: #fff;
            text-decoration: none;
            white-space: nowrap;
        }

        .rb-topbar-inner a:hover {
            text-decoration: underline;
        }

        .rb-topbar-sep {
            opacity: .55;
            user-select: none;
        }

        /* Notice ribbon */
        .rb-notice-ribbon {
            overflow: hidden;
            background: #102f24;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
            max-height: 48px;
            opacity: 1;
            transition:
                max-height .38s cubic-bezier(.22, 1, .36, 1),
                opacity .22s ease;
        }

        body.rb-topbar-hidden .rb-notice-ribbon {
            max-height: 0;
            opacity: 0;
            border-bottom-width: 0;
            pointer-events: none;
        }

        body.rb-notice-hidden .rb-notice-ribbon {
            max-height: 0;
            opacity: 0;
            border-bottom-width: 0;
            pointer-events: none;
        }

        /* Navigation header */
        .rb-site-header {
            isolation: isolate;
            border-bottom: 1px solid rgba(22, 75, 54, .09);
            background: rgba(255, 255, 255, .96);
            box-shadow: 0 4px 20px rgba(22, 45, 32, .07);
            -webkit-backdrop-filter: blur(16px);
            backdrop-filter: blur(16px);
        }

        .rb-header-inner {
            display: grid;
            width: min(calc(100% - 34px), 1280px);
            height: 64px;
            grid-template-columns: minmax(0, 1fr) auto;
            align-items: center;
            gap: 14px;
            margin-inline: auto;
        }

        .rb-brand {
            display: inline-flex;
            min-width: 0;
            align-items: center;
            gap: 10px;
            color: #164b36;
            text-decoration: none;
        }

        .rb-brand-image {
            display: block;
            width: auto;
            max-width: min(190px, 48vw);
            height: 38px;
            object-fit: contain;
            object-position: left center;
        }

        .rb-brand-monogram {
            display: grid;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            place-items: center;
            border-radius: 50%;
            background: #164b36;
            color: #ffffff;
            font-family: 'El Messiri', Georgia, serif;
            font-size: 17px;
            font-weight: 600;
        }

        .rb-brand-fallback {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .rb-brand-fallback strong {
            font-family: 'El Messiri', Georgia, serif;
            font-size: 17px;
        }

        .rb-brand-fallback span {
            margin-top: 3px;
            color: #737b73;
            font-size: 8px;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .rb-primary-nav {
            align-items: center;
            justify-content: center;
            gap: clamp(13px, 1.45vw, 22px);
        }

        .rb-nav-link {
            position: relative;
            padding: 8px 0;
            color: #5f675f;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .095em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color .2s ease;
        }

        .rb-nav-link::after {
            position: absolute;
            right: 0;
            bottom: 1px;
            left: 0;
            height: 2px;
            transform: scaleX(0);
            transform-origin: left;
            border-radius: 2px;
            background: #0F9948;
            content: "";
            transition: transform .2s ease;
        }

        .rb-nav-link:hover,
        .rb-nav-link.is-active {
            color: #164b36;
            font-weight: 700;
        }

        .rb-nav-link:hover::after,
        .rb-nav-link.is-active::after {
            transform: scaleX(1);
        }

        .rb-nav-link.rb-nav-home::after,
        .rb-nav-link.rb-nav-home.is-active::after,
        .rb-nav-link.rb-nav-home:hover::after {
            transform: scaleX(0);
        }

        .rb-header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .rb-header-booking {
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 13px;
            padding: 0 17px;
            border: 1px solid #164b36;
            border-radius: 4px;
            background: #164b36;
            color: #ffffff !important;
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .08em;
            text-decoration: none;
            text-transform: uppercase;
            transition: background .2s ease, transform .2s ease;
        }

        .rb-header-booking:hover {
            transform: translateY(-1px);
            background: #0F7046;
        }

        .rb-booking-arrow {
            font-size: 15px;
            line-height: 1;
        }

        .rb-mobile-toggle {
            display: inline-grid;
            width: 42px;
            height: 42px;
            padding: 0;
            place-items: center;
            border: 1px solid #e4e9e3;
            border-radius: 5px;
            background: #ffffff;
            color: #164b36;
            cursor: pointer;
            transition: background .2s ease, border-color .2s ease;
        }

        .rb-mobile-toggle:hover {
            border-color: #c9d8ce;
            background: #f5f8f4;
        }

        .rb-mobile-toggle .material-symbols-outlined {
            font-size: 22px;
        }

        .rb-mobile-panel {
            position: absolute;
            top: 100%;
            right: 0;
            left: 0;
            max-height: calc(100vh - 72px);
            overflow-y: auto;
            border-top: 1px solid #edf0eb;
            background: rgba(255, 255, 255, .98);
            box-shadow: 0 18px 30px rgba(22, 45, 32, .12);
            -webkit-backdrop-filter: blur(16px);
            backdrop-filter: blur(16px);
        }

        .rb-mobile-panel-inner {
            width: min(calc(100% - 34px), 700px);
            margin-inline: auto;
            padding: 24px 0 28px;
            min-height: 60vh;
        }

        .rb-mobile-navigation {
            display: flex;
            flex-direction: column;
        }

        .rb-mobile-nav-link {
            display: flex;
            min-height: 52px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid #edf0eb;
            color: #535e55;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .06em;
            text-decoration: none;
            text-transform: uppercase;
            transition: color .2s ease, padding .2s ease;
        }

        .rb-mobile-nav-link > span:last-child {
            color: #98a398;
            font-size: 15px;
        }

        .rb-mobile-nav-link:hover,
        .rb-mobile-nav-link.is-active {
            padding-left: 4px;
            color: #164b36;
            font-weight: 700;
        }

        .rb-mobile-nav-link.is-active > span:last-child {
            color: #0F9948;
        }

        .rb-mobile-booking {
            display: flex;
            min-height: 46px;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 16px;
            padding: 0 16px;
            border-radius: 4px;
            background: #164b36;
            color: #ffffff !important;
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .06em;
            text-decoration: none;
            text-transform: uppercase;
        }

        .rb-mobile-booking:hover {
            background: #0F7046;
        }

        .rb-skip-link {
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 11000;
            padding: 10px 14px;
            transform: translateY(-150%);
            border-radius: 4px;
            background: #164b36;
            color: #ffffff;
            font-size: 12px;
            transition: transform .25s ease;
        }

        .rb-skip-link:focus {
            transform: translateY(0);
        }

        @media (min-width: 1024px) {
            .rb-header-inner {
                height: 72px;
                grid-template-columns: minmax(170px, 1fr) auto minmax(170px, 1fr);
                gap: 20px;
            }

            .rb-brand-image {
                height: 42px;
            }
        }

        @media (max-width: 640px) {
            .rb-topbar-inner {
                font-size: 10px;
                text-align: center;
                flex-wrap: wrap;
                gap: 4px 8px;
                white-space: normal;
            }
        }

        @media (max-width: 380px) {
            .rb-header-inner {
                width: calc(100% - 24px);
            }

            .rb-brand-image {
                max-width: 155px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .rb-topbar,
            .rb-notice-ribbon,
            .rb-site-header,
            .rb-site-header *,
            .js-anim .reveal,
            .js-anim .hero-anim {
                animation: none !important;
                transition-duration: .01ms !important;
            }

            .js-anim .reveal,
            .js-anim .hero-anim {
                opacity: 1 !important;
                transform: none !important;
            }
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

    @stack('styles')
</head>

<body class="bg-surface font-body text-on-surface overflow-x-hidden">

    <a class="rb-skip-link" href="#main-content">Skip to content</a>

    {{-- Preloader --}}
    <div class="preloader fixed inset-0 bg-white z-[10000] flex items-center justify-center" aria-hidden="true">
        <div class="text-center">
            <div class="rb-preloader-mark mx-auto"></div>
            <div class="rb-preloader-text">RB Hair &amp; Beauty</div>
        </div>
    </div>

    <noscript>
        <style>
            .preloader { display: none !important; }
        </style>
    </noscript>

    @php
        $globalNotices = isset($globalNotices) ? collect($globalNotices) : collect();
        $hasNotices = $globalNotices->count() > 0;

        $headerLogo = isset($site_data) && !empty($site_data->header_logo)
            ? asset('uploads/Settings/thumbnail/' . $site_data->header_logo)
            : null;

        $topbarAddress = isset($site_data) && !empty($site_data->address)
            ? $site_data->address
            : 'Shop 3/46 Morts Road, Mortdale, Infront of IGA Car Park, NSW 2223, Sydney Australia';

        $topbarPhone = isset($site_data) && !empty($site_data->tel_no)
            ? $site_data->tel_no
            : '+61 2 8065 4661';

        $topbarPhoneHref = 'tel:' . preg_replace('/[^0-9+]/', '', $topbarPhone);

        $navigationItems = [
            ['label' => 'Home',      'url' => route('home.index'),       'active' => request()->routeIs('home.index')],
            ['label' => 'About',     'url' => route('about.index'),      'active' => request()->routeIs('about.index')],
            ['label' => 'Services',  'url' => route('services'),         'active' => request()->routeIs('services') || request()->routeIs('service*')],
            ['label' => 'Products',  'url' => route('productList'),      'active' => request()->routeIs('productList')],
            ['label' => 'Gallery',   'url' => route('gallery'),          'active' => request()->routeIs('gallery')],
            ['label' => 'Careers',   'url' => route('careers.index'),    'active' => request()->routeIs('careers*')],
            ['label' => 'Contact',   'url' => route('contact-us.index'), 'active' => request()->routeIs('contact-us*')],
        ];
    @endphp

    {{-- ============================================================
         STICKY HEADER STACK
         - Top bar (address + phone) hides on scroll-down
         - Notice ribbon hides with the top bar
         - Navigation header always stays visible
    ============================================================= --}}
    <div class="rb-sticky-stack">

        {{-- Top info bar --}}
        <div class="rb-topbar">
            <div class="rb-topbar-inner">
                <span class="tracking-tight">{{ $topbarAddress }}</span>
                <span class="rb-topbar-sep">|</span>
                <a href="{{ $topbarPhoneHref }}">{{ $topbarPhone }}</a>
            </div>
        </div>

        {{-- Notice ribbon --}}
        @if($hasNotices)
            <div id="site-notice-ribbon" class="rb-notice-ribbon">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 h-11 flex items-center gap-3">
                    @if($globalNotices->count() > 1)
                        <button type="button" id="notice-prev"
                            class="w-9 h-9 flex items-center justify-center rounded hover:bg-white/10 transition-colors flex-shrink-0"
                            aria-label="Previous notice">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_left</span>
                        </button>
                    @endif

                    <div class="relative flex-1 min-w-0 h-6 overflow-hidden">
                        @foreach($globalNotices->values() as $ni => $notice)
                            <div class="notice-slide absolute inset-0 flex items-center justify-center text-center transition-all duration-500 {{ $ni === 0 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-2 pointer-events-none' }}"
                                data-notice-slide="{{ $ni }}">
                                @if(!empty($notice->link))
                                    <a href="{{ $notice->link }}" class="text-[12px] sm:text-[13px] tracking-wide text-white/95 hover:text-white underline decoration-white/30 hover:decoration-white truncate max-w-full">{{ $notice->title }}</a>
                                @else
                                    <span class="text-[12px] sm:text-[13px] tracking-wide text-white/95 truncate max-w-full">{{ $notice->title }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if($globalNotices->count() > 1)
                        <button type="button" id="notice-next"
                            class="w-9 h-9 flex items-center justify-center rounded hover:bg-white/10 transition-colors flex-shrink-0"
                            aria-label="Next notice">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                        </button>
                    @endif
                </div>
            </div>
        @endif

        {{-- Navigation header --}}
        <header id="site-header" class="rb-site-header">
            <div class="rb-header-inner">

                <a class="rb-brand" href="{{ route('home.index') }}" aria-label="RB Hair &amp; Beauty Lounge home">
                    @if($headerLogo)
                        <img class="rb-brand-image" src="{{ $headerLogo }}" alt="RB Hair &amp; Beauty Lounge">
                    @else
                        <span class="rb-brand-monogram" aria-hidden="true">RB</span>
                        <span class="rb-brand-fallback">
                            <strong>RB</strong>
                            <span>Hair &amp; Beauty Lounge</span>
                        </span>
                    @endif
                </a>

                <nav class="rb-primary-nav hidden lg:flex" aria-label="Primary navigation">
                    @foreach($navigationItems as $item)
                        <a class="rb-nav-link {{ $item['active'] ? 'is-active' : '' }} {{ $item['label'] === 'Home' ? 'rb-nav-home' : '' }}"
                           href="{{ $item['url'] }}"
                           @if($item['active']) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="rb-header-actions">
                    <a class="rb-header-booking hidden lg:inline-flex" href="{{ route('appointment') }}">
                        <span>Book an appointment</span>
                        <span class="rb-booking-arrow" aria-hidden="true">↗</span>
                    </a>

                    <button type="button" id="stitch-mobile-btn"
                        class="rb-mobile-toggle lg:hidden"
                        aria-label="Open menu"
                        aria-expanded="false"
                        aria-controls="stitch-mobile-nav">
                        <span class="material-symbols-outlined" id="stitch-mobile-icon" aria-hidden="true">menu</span>
                    </button>
                </div>
            </div>

            <div id="stitch-mobile-nav" class="rb-mobile-panel hidden lg:hidden">
                <div class="rb-mobile-panel-inner">
                    <nav class="rb-mobile-navigation" aria-label="Mobile navigation">
                        @foreach($navigationItems as $item)
                            <a class="rb-mobile-nav-link {{ $item['active'] ? 'is-active' : '' }}"
                               href="{{ $item['url'] }}"
                               @if($item['active']) aria-current="page" @endif>
                                <span>{{ $item['label'] }}</span>
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                            </a>
                        @endforeach
                    </nav>

                    <a class="rb-mobile-booking" href="{{ route('appointment') }}">
                        <span>Book an appointment</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </header>

    </div>{{-- end .rb-sticky-stack --}}

    <div id="main-wrapper">
        <div class="page-wrapper">
            <main id="main-content" class="pt-0">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- ============================
         Scripts
    ============================= --}}

    {{-- Preloader --}}
    <script>
        (function () {
            function hidePreloader() {
                var el = document.querySelector('.preloader');
                if (!el || el.classList.contains('is-hidden')) return;
                el.classList.add('is-hidden');
                window.setTimeout(function () {
                    if (el.parentNode) el.parentNode.removeChild(el);
                }, 400);
            }

            window.addEventListener('load', function () {
                window.setTimeout(hidePreloader, 150);
            });
            window.setTimeout(hidePreloader, 4000);
        })();
    </script>

    {{-- Mobile menu --}}
    <script>
        (function () {
            var button = document.getElementById('stitch-mobile-btn');
            var menu = document.getElementById('stitch-mobile-nav');
            var icon = document.getElementById('stitch-mobile-icon');

            if (!button || !menu) return;

            function setOpen(open) {
                menu.classList.toggle('hidden', !open);
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
                button.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
                if (icon) icon.textContent = open ? 'close' : 'menu';

                // Keep topbar visible while the mobile menu is open.
                if (open) {
                    document.body.classList.remove('rb-topbar-hidden');
                }
            }

            button.addEventListener('click', function () {
                setOpen(button.getAttribute('aria-expanded') !== 'true');
            });

            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () { setOpen(false); });
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setOpen(false);
            });

            document.addEventListener('click', function (e) {
                if (
                    button.getAttribute('aria-expanded') === 'true' &&
                    !menu.contains(e.target) &&
                    !button.contains(e.target)
                ) {
                    setOpen(false);
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) setOpen(false);
            });
        })();
    </script>

    {{-- Notice rotation --}}
    <script>
        (function () {
            var ribbon = document.getElementById('site-notice-ribbon');
            if (!ribbon) return;

            var slides = Array.prototype.slice.call(ribbon.querySelectorAll('[data-notice-slide]'));
            if (slides.length < 2) return;

            var prev = document.getElementById('notice-prev');
            var next = document.getElementById('notice-next');
            var idx = 0, timer = null;

            function show(i) {
                idx = (i + slides.length) % slides.length;
                slides.forEach(function (s, j) {
                    var a = j === idx;
                    s.classList.toggle('opacity-100', a);
                    s.classList.toggle('translate-y-0', a);
                    s.classList.toggle('opacity-0', !a);
                    s.classList.toggle('translate-y-2', !a);
                    s.classList.toggle('pointer-events-none', !a);
                });
            }

            function stop() { if (timer) { clearInterval(timer); timer = null; } }
            function start() {
                stop();
                if (!document.hidden) {
                    timer = setInterval(function () { show(idx + 1); }, 6000);
                }
            }

            if (prev) prev.addEventListener('click', function () { show(idx - 1); start(); });
            if (next) next.addEventListener('click', function () { show(idx + 1); start(); });

            ribbon.addEventListener('mouseenter', stop);
            ribbon.addEventListener('mouseleave', start);
            ribbon.addEventListener('focusin', stop);
            ribbon.addEventListener('focusout', start);
            document.addEventListener('visibilitychange', function () {
                if (document.hidden) stop(); else start();
            });

            start();
        })();
    </script>

    {{-- Hide top bar on scroll-down, show on scroll-up --}}
    <script>
        (function () {
            var topbar = document.querySelector('.rb-topbar');
            if (!topbar) return;

            var lastY = window.scrollY || window.pageYOffset || 0;
            var ticking = false;
            var threshold = 60;

            function showBar() { document.body.classList.remove('rb-topbar-hidden'); }
            function hideBar() { document.body.classList.add('rb-topbar-hidden'); }
            function showNotice() { document.body.classList.remove('rb-notice-hidden'); }
            function hideNotice() { document.body.classList.add('rb-notice-hidden'); }

            function onScroll() {
                ticking = false;

                var y = window.scrollY || window.pageYOffset || 0;
                var menuOpen = (function () {
                    var m = document.getElementById('stitch-mobile-nav');
                    return m && !m.classList.contains('hidden');
                })();

                // At the very top of the page, always show.
                if (y <= 10) {
                    showBar();
                    showNotice();
                    lastY = y;
                    return;
                }

                hideNotice();

                if (menuOpen) {
                    showBar();
                    lastY = y;
                    return;
                }

                // Scrolling down
                if (y > lastY && y > threshold) {
                    hideBar();
                }
                // Scrolling up
                else if (y < lastY) {
                    showBar();
                }

                lastY = y;
            }

            if (lastY > 10) hideNotice();
            if (lastY > threshold) hideBar();

            window.addEventListener('scroll', function () {
                if (!ticking) {
                    window.requestAnimationFrame(onScroll);
                    ticking = true;
                }
            }, { passive: true });

            window.addEventListener('resize', function () {
                showBar();
                lastY = window.scrollY || window.pageYOffset || 0;
            }, { passive: true });
        })();
    </script>

    @stack('scripts')
</body>
</html>