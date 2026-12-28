<body class="bg-surface font-body text-on-surface overflow-x-hidden">
    <div class="preloader fixed inset-0 bg-white z-[10000] flex items-center justify-center" aria-hidden="true">
        <div class="text-center">
            <div class="rb-preloader-mark mx-auto" style="width:54px;height:54px;border-radius:50%;border:2px solid #dbe8e1;border-top-color:#0F9948;animation:rbspin .9s linear infinite;"></div>
            <div style="margin-top:14px;font-size:12px;letter-spacing:.18em;text-transform:uppercase;color:#6f7a71;font-family:'El Messiri',sans-serif;">RB Hair &amp; Beauty</div>
        </div>
    </div>
    <style>@keyframes rbspin{to{transform:rotate(360deg)}}</style>


    @php $globalNotices = isset($globalNotices) ? $globalNotices : collect(); @endphp
    @if($globalNotices->count() > 0)
    <div id="site-notice-ribbon" class="fixed top-0 left-0 w-full z-[60] bg-[#145C39] text-white border-b border-white/10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 h-11 flex items-center gap-3">
        <button type="button" id="notice-prev" class="w-9 h-9 flex items-center justify-center rounded hover:bg-white/10 transition-colors flex-shrink-0" aria-label="Previous notice">
          <span class="material-symbols-outlined text-[18px]">chevron_left</span>
        </button>
        <div class="relative flex-1 min-w-0 h-6 overflow-hidden">
          @foreach($globalNotices->values() as $ni => $notice)
            <div class="notice-slide absolute inset-0 flex items-center justify-center text-center transition-all duration-500 {{ $ni === 0 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-2 pointer-events-none' }}" data-notice-slide="{{ $ni }}">
              @if(!empty($notice->link))
                <a href="{{ $notice->link }}" class="text-[12px] sm:text-[13px] tracking-wide text-white/95 hover:text-white underline decoration-white/30 hover:decoration-white truncate max-w-full">{{ $notice->title }}</a>
              @else
                <span class="text-[12px] sm:text-[13px] tracking-wide text-white/95 truncate max-w-full">{{ $notice->title }}</span>
              @endif
            </div>
          @endforeach
        </div>
        <button type="button" id="notice-next" class="w-9 h-9 flex items-center justify-center rounded hover:bg-white/10 transition-colors flex-shrink-0" aria-label="Next notice">
          <span class="material-symbols-outlined text-[18px]">chevron_right</span>
        </button>
      </div>
    </div>
    @endif


    <div id="main-wrapper">
    @php
        $hasNotices = $globalNotices->count() > 0;

        $headerLogo = isset($site_data) && !empty($site_data->header_logo)
            ? asset('uploads/Settings/thumbnail/' . $site_data->header_logo)
            : null;

        $navigationItems = [
            ['label' => 'Home',     'url' => route('home.index'),       'active' => request()->routeIs('home.index')],
            ['label' => 'About',    'url' => route('about.index'),      'active' => request()->routeIs('about.index')],
            ['label' => 'Services', 'url' => route('services'),         'active' => request()->routeIs('services') || request()->routeIs('service*')],
            ['label' => 'Products', 'url' => route('productList'),      'active' => request()->routeIs('productList')],
            ['label' => 'Gallery',  'url' => route('gallery'),          'active' => request()->routeIs('gallery')],
            ['label' => 'Careers',  'url' => route('careers.index'),    'active' => request()->routeIs('careers*')],
            ['label' => 'Contact',  'url' => route('contact-us.index'), 'active' => request()->routeIs('contact-us*')],
        ];
    @endphp

    <style>
        .rb-site-header{isolation:isolate;border-bottom:1px solid rgba(22,75,54,.09);background:rgba(255,255,255,.94);box-shadow:0 8px 26px rgba(22,45,32,.045);-webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px);}
        .rb-header-inner{display:grid;width:min(calc(100% - 34px),1280px);height:64px;grid-template-columns:minmax(0,1fr) auto;align-items:center;gap:14px;margin-inline:auto;}
        .rb-brand{display:inline-flex;min-width:0;align-items:center;gap:10px;color:#164b36;text-decoration:none;}
        .rb-brand-image{display:block;width:auto;max-width:min(190px,48vw);height:38px;object-fit:contain;object-position:left center;}
        .rb-brand-monogram{display:grid;width:38px;height:38px;flex:0 0 38px;place-items:center;border-radius:50%;background:#164b36;color:#fff;font-family:'El Messiri',Georgia,serif;font-size:17px;font-weight:600;}
        .rb-brand-fallback{display:flex;flex-direction:column;line-height:1.1;}
        .rb-brand-fallback strong{font-family:'El Messiri',Georgia,serif;font-size:17px;}
        .rb-brand-fallback span{margin-top:3px;color:#737b73;font-size:8px;letter-spacing:.12em;text-transform:uppercase;}
        .rb-primary-nav{align-items:center;justify-content:center;gap:clamp(13px,1.45vw,22px);}
        .rb-nav-link{position:relative;padding:8px 0;color:#5f675f;font-family:'DM Sans',sans-serif;font-size:10px;font-weight:600;letter-spacing:.095em;text-decoration:none;text-transform:uppercase;transition:color .2s ease;}
        .rb-nav-link::after{position:absolute;right:0;bottom:1px;left:0;height:2px;transform:scaleX(0);transform-origin:left;border-radius:2px;background:#0F9948;content:"";transition:transform .2s ease;}
        .rb-nav-link:hover,.rb-nav-link.is-active{color:#164b36;}
        .rb-nav-link:hover::after,.rb-nav-link.is-active::after{transform:scaleX(1);}
        .rb-header-actions{display:flex;align-items:center;justify-content:flex-end;gap:10px;}
        .rb-header-booking{min-height:42px;align-items:center;justify-content:center;gap:13px;padding:0 17px;border:1px solid #164b36;border-radius:4px;background:#164b36;color:#fff !important;font-family:'DM Sans',sans-serif;font-size:10px;font-weight:600;letter-spacing:.08em;text-decoration:none;text-transform:uppercase;transition:background .2s ease,transform .2s ease;}
        .rb-header-booking:hover{transform:translateY(-1px);background:#0F9948;}
        .rb-booking-arrow{font-size:15px;line-height:1;}
        .rb-mobile-toggle{display:inline-grid;width:42px;height:42px;padding:0;place-items:center;border:1px solid #e4e9e3;border-radius:5px;background:#fff;color:#164b36;cursor:pointer;transition:background .2s ease,border-color .2s ease;}
        .rb-mobile-toggle:hover{border-color:#c9d8ce;background:#f5f8f4;}
        .rb-mobile-toggle .material-symbols-outlined{font-size:22px;}
        .rb-mobile-panel{position:absolute;top:100%;right:0;left:0;border-top:1px solid #edf0eb;background:rgba(255,255,255,.98);box-shadow:0 18px 30px rgba(22,45,32,.12);-webkit-backdrop-filter:blur(16px);backdrop-filter:blur(16px);}
        .rb-mobile-panel-inner{width:min(calc(100% - 34px),700px);margin-inline:auto;padding:10px 0 20px;}
        .rb-mobile-navigation{display:flex;flex-direction:column;}
        .rb-mobile-nav-link{display:flex;min-height:48px;align-items:center;justify-content:space-between;gap:16px;border-bottom:1px solid #edf0eb;color:#535e55;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;letter-spacing:.06em;text-decoration:none;text-transform:uppercase;transition:color .2s ease,padding .2s ease;}
        .rb-mobile-nav-link > span:last-child{color:#98a398;font-size:15px;}
        .rb-mobile-nav-link:hover,.rb-mobile-nav-link.is-active{padding-left:4px;color:#164b36;}
        .rb-mobile-nav-link.is-active > span:last-child{color:#0F9948;}
        .rb-mobile-booking{display:flex;min-height:46px;align-items:center;justify-content:space-between;gap:12px;margin-top:16px;padding:0 16px;border-radius:4px;background:#164b36;color:#fff !important;font-family:'DM Sans',sans-serif;font-size:10px;font-weight:600;letter-spacing:.1em;text-decoration:none;text-transform:uppercase;}
        .rb-mobile-booking:hover{background:#0F9948;}
        @media (min-width:1024px){
            .rb-header-inner{height:72px;grid-template-columns:minmax(170px,1fr) auto minmax(170px,1fr);gap:20px;}
            .rb-brand-image{height:42px;}
        }
        @media (max-width:380px){
            .rb-header-inner{width:calc(100% - 24px);}
            .rb-brand-image{max-width:155px;}
        }
        @media (prefers-reduced-motion:reduce){
            .rb-site-header *,.rb-site-header *::before,.rb-site-header *::after{transition-duration:.01ms !important;}
        }
    </style>

    <header id="site-header" class="rb-site-header fixed {{ $hasNotices ? 'top-11' : 'top-0' }} left-0 z-50 w-full">
      <div class="rb-header-inner">
        <a class="rb-brand" href="{{ route('home.index') }}" aria-label="RB Hair &amp; Beauty Lounge home">
          @if($headerLogo)
            <img class="rb-brand-image" src="{{ $headerLogo }}" alt="RB Hair &amp; Beauty Lounge">
          @else
            <span class="rb-brand-monogram" aria-hidden="true">RB</span>
            <span class="rb-brand-fallback"><strong>RB</strong><span>Hair &amp; Beauty Lounge</span></span>
          @endif
        </a>

        <nav class="rb-primary-nav hidden lg:flex" aria-label="Primary navigation">
          @foreach($navigationItems as $item)
            <a class="rb-nav-link {{ $item['active'] ? 'is-active' : '' }}" href="{{ $item['url'] }}" @if($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
          @endforeach
        </nav>

        <div class="rb-header-actions">
          <a class="rb-header-booking hidden lg:inline-flex" href="{{ route('appointment') }}">
            <span>Book an appointment</span>
            <span class="rb-booking-arrow" aria-hidden="true">↗</span>
          </a>
          <button id="stitch-mobile-btn" type="button" class="rb-mobile-toggle lg:hidden" aria-label="Open menu" aria-expanded="false" aria-controls="stitch-mobile-nav">
            <span class="material-symbols-outlined" id="stitch-mobile-icon" aria-hidden="true">menu</span>
          </button>
        </div>
      </div>

      <div id="stitch-mobile-nav" class="rb-mobile-panel hidden lg:hidden">
        <div class="rb-mobile-panel-inner">
          <nav class="rb-mobile-navigation" aria-label="Mobile navigation">
            @foreach($navigationItems as $item)
              <a class="rb-mobile-nav-link {{ $item['active'] ? 'is-active' : '' }}" href="{{ $item['url'] }}" @if($item['active']) aria-current="page" @endif>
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

    <script>
    (function () {
        var button = document.getElementById('stitch-mobile-btn');
        var menu = document.getElementById('stitch-mobile-nav');
        var icon = document.getElementById('stitch-mobile-icon');
        if (!button || !menu) return;

        function setMenuOpen(isOpen) {
            menu.classList.toggle('hidden', !isOpen);
            button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            button.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
            if (icon) icon.textContent = isOpen ? 'close' : 'menu';
        }

        button.addEventListener('click', function () {
            setMenuOpen(button.getAttribute('aria-expanded') !== 'true');
        });
        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () { setMenuOpen(false); });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') setMenuOpen(false);
        });
        document.addEventListener('click', function (event) {
            if (button.getAttribute('aria-expanded') === 'true' && !menu.contains(event.target) && !button.contains(event.target)) {
                setMenuOpen(false);
            }
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) setMenuOpen(false);
        });
    })();
    </script>

    <div class="page-wrapper">
      <main class="{{ $hasNotices ? 'pt-[108px] lg:pt-[116px]' : 'pt-16 lg:pt-[72px]' }}">