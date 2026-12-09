<body class="bg-surface font-body text-on-surface overflow-x-hidden">
    <div class="preloader fixed inset-0 bg-white z-[10000] flex items-center justify-center" aria-hidden="true">
        <div class="text-center">
            <div class="rb-preloader-mark mx-auto" style="width:54px;height:54px;border-radius:50%;border:2px solid #dbe8e1;border-top-color:#0f764e;animation:rbspin .9s linear infinite;"></div>
            <div style="margin-top:14px;font-size:12px;letter-spacing:.18em;text-transform:uppercase;color:#6f7a71;font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;">RB Hair &amp; Beauty</div>
        </div>
    </div>
    <style>@keyframes rbspin{to{transform:rotate(360deg)}}</style>

    @php $globalNotices = isset($globalNotices) ? $globalNotices : collect(); @endphp
    @if($globalNotices->count() > 0)
    <div id="site-notice-ribbon" class="fixed top-0 left-0 w-full z-[60] bg-[#0a291e] text-white border-b border-white/10">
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
      $navLinkBase = 'nav-link-anim group relative inline-flex items-center py-1.5 text-[12px] xl:text-[13px] tracking-[0.14em] font-medium uppercase transition-colors duration-300';
      $navLinkOn = 'text-primary font-semibold';
      $navLinkOff = 'text-on-surface-variant hover:text-primary';
      $navClass = function($active) use ($navLinkBase,$navLinkOn,$navLinkOff){ return $navLinkBase . ' ' . ($active ? $navLinkOn : $navLinkOff); };
    @endphp
    <header id="site-header" class="fixed {{ $globalNotices->count() > 0 ? 'top-11' : 'top-0' }} left-0 w-full z-50 border-b border-surface-container-highest/60 transition-all duration-300" style="background-color: #ffffff; -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 1px 10px rgba(15,23,42,0.06);">
      <div class="h-16 lg:h-[72px] flex justify-between items-center w-full px-4 sm:px-5 lg:px-10 max-w-7xl mx-auto gap-4 lg:gap-6">
        <a class="flex items-center shrink-0 min-w-0 transition-transform duration-300 hover:scale-[1.01]" href="{{ route('home.index') }}" aria-label="RB Hair &amp; Beauty Lounge home">
          <img src="{{ asset('uploads/Settings/thumbnail/'.$site_data->header_logo) }}" alt="RB Hair &amp; Beauty Lounge" class="h-9 sm:h-10 lg:h-11 w-auto max-w-[150px] sm:max-w-[190px] lg:max-w-[210px] object-contain"/>
        </a>
        <nav class="hidden lg:flex items-center gap-5 xl:gap-7" aria-label="Primary navigation">
          @php $on = request()->routeIs('home.index'); @endphp
          <a class="{{ $navClass($on) }}" href="{{ route('home.index') }}" @if($on) aria-current="page" @endif><span>Home</span><span class="absolute left-0 -bottom-0.5 h-[1.5px] rounded-full bg-primary transition-all duration-300 ease-out {{ $on ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span></a>
          @php $on = request()->routeIs('about.index'); @endphp
          <a class="{{ $navClass($on) }}" href="{{ route('about.index') }}" @if($on) aria-current="page" @endif><span>About</span><span class="absolute left-0 -bottom-0.5 h-[1.5px] rounded-full bg-primary transition-all duration-300 ease-out {{ $on ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span></a>
          @php $on = request()->routeIs('services') || request()->routeIs('service*'); @endphp
          <a class="{{ $navClass($on) }}" href="{{ route('services') }}" @if($on) aria-current="page" @endif><span>Services</span><span class="absolute left-0 -bottom-0.5 h-[1.5px] rounded-full bg-primary transition-all duration-300 ease-out {{ $on ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span></a>
          @php $on = request()->routeIs('productList'); @endphp
          <a class="{{ $navClass($on) }}" href="{{ route('productList') }}" @if($on) aria-current="page" @endif><span>Products</span><span class="absolute left-0 -bottom-0.5 h-[1.5px] rounded-full bg-primary transition-all duration-300 ease-out {{ $on ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span></a>
          @php $on = request()->routeIs('gallery'); @endphp
          <a class="{{ $navClass($on) }}" href="{{ route('gallery') }}" @if($on) aria-current="page" @endif><span>Gallery</span><span class="absolute left-0 -bottom-0.5 h-[1.5px] rounded-full bg-primary transition-all duration-300 ease-out {{ $on ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span></a>
          @php $on = request()->routeIs('careers*'); @endphp
          <a class="{{ $navClass($on) }}" href="{{ route('careers.index') }}" @if($on) aria-current="page" @endif><span>Careers</span><span class="absolute left-0 -bottom-0.5 h-[1.5px] rounded-full bg-primary transition-all duration-300 ease-out {{ $on ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span></a>
          @php $on = request()->routeIs('contact-us*'); @endphp
          <a class="{{ $navClass($on) }}" href="{{ route('contact-us.index') }}" @if($on) aria-current="page" @endif><span>Contact</span><span class="absolute left-0 -bottom-0.5 h-[1.5px] rounded-full bg-primary transition-all duration-300 ease-out {{ $on ? 'w-full opacity-100' : 'w-0 opacity-0 group-hover:w-full group-hover:opacity-70' }}"></span></a>
        </nav>
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
          <a class="hidden md:inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-container px-4 lg:px-5 py-2.5 min-h-[40px] text-[11px] lg:text-[12px] tracking-[0.14em] font-semibold uppercase transition-all duration-300 rounded-md shadow-sm hover:shadow-md hover:-translate-y-px" href="{{ route('appointment') }}">Book Appointment</a>
          <button id="stitch-mobile-btn" class="lg:hidden w-10 h-10 inline-flex items-center justify-center text-primary rounded-md border border-surface-container-highest/80 bg-white hover:bg-surface-container-low hover:border-primary/20 transition-all duration-300" aria-label="Open menu" aria-expanded="false" aria-controls="stitch-mobile-nav"><span class="material-symbols-outlined text-[22px]" id="stitch-mobile-icon">menu</span></button>
        </div>
      </div>
      <div id="stitch-mobile-nav" class="hidden lg:hidden border-t border-surface-container-highest/70 origin-top" style="background-color:#ffffff; -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px);">
        <div class="max-w-7xl mx-auto px-4 sm:px-5 py-4">
          <nav class="flex flex-col" aria-label="Mobile navigation">
            @php $m='mobile-nav-link flex items-center justify-between py-3 text-[12px] tracking-[0.12em] font-medium uppercase border-b border-surface-container-high/50 transition-all duration-200'; @endphp
            <a class="{{ $m }} {{ request()->routeIs('home.index') ? 'text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:pl-1' }}" href="{{ route('home.index') }}"><span>Home</span><span class="material-symbols-outlined text-[15px] opacity-50">arrow_forward</span></a>
            <a class="{{ $m }} {{ request()->routeIs('about.index') ? 'text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:pl-1' }}" href="{{ route('about.index') }}"><span>About</span><span class="material-symbols-outlined text-[15px] opacity-50">arrow_forward</span></a>
            <a class="{{ $m }} {{ (request()->routeIs('services') || request()->routeIs('service*')) ? 'text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:pl-1' }}" href="{{ route('services') }}"><span>Services</span><span class="material-symbols-outlined text-[15px] opacity-50">arrow_forward</span></a>
            <a class="{{ $m }} {{ request()->routeIs('productList') ? 'text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:pl-1' }}" href="{{ route('productList') }}"><span>Products</span><span class="material-symbols-outlined text-[15px] opacity-50">arrow_forward</span></a>
            <a class="{{ $m }} {{ request()->routeIs('gallery') ? 'text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:pl-1' }}" href="{{ route('gallery') }}"><span>Gallery</span><span class="material-symbols-outlined text-[15px] opacity-50">arrow_forward</span></a>
            <a class="{{ $m }} {{ request()->routeIs('careers*') ? 'text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:pl-1' }}" href="{{ route('careers.index') }}"><span>Careers</span><span class="material-symbols-outlined text-[15px] opacity-50">arrow_forward</span></a>
            <a class="{{ $m }} {{ request()->routeIs('contact-us*') ? 'text-primary font-semibold' : 'text-on-surface-variant hover:text-primary hover:pl-1' }}" style="border-bottom-width:0;" href="{{ route('contact-us.index') }}"><span>Contact</span><span class="material-symbols-outlined text-[15px] opacity-50">arrow_forward</span></a>
          </nav>
          <div class="mt-4 pt-1">
            <a class="inline-flex w-full items-center justify-center bg-primary text-on-primary hover:bg-primary-container px-5 py-3 min-h-[46px] text-[12px] tracking-[0.14em] font-semibold uppercase rounded-md shadow-sm transition-all duration-300" href="{{ route('appointment') }}">Book Appointment</a>
          </div>
        </div>
      </div>
    </header>
    <div class="page-wrapper">
      <main class="{{ $globalNotices->count() > 0 ? 'pt-[108px] lg:pt-[116px]' : 'pt-16 lg:pt-[72px]' }}">
