
</main>
    </div>

    {{-- ============================================================
         FOOTER
    ============================================================= --}}
    <style>
        .rb-footer {
            background: #102f24;
            color: #fff;
            font-family: 'Poppins', sans-serif;
        }

        .rb-footer * {
            box-sizing: border-box;
        }

        .rb-footer-top {
            width: min(calc(100% - 34px), 1220px);
            margin-inline: auto;
            padding: clamp(52px, 7vw, 86px) 0 clamp(32px, 4vw, 52px);
        }

        .rb-footer-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr 1fr 1.15fr;
            gap: clamp(32px, 5vw, 60px);
        }

        /* Brand column */
        .rb-footer-brand-image {
            display: block;
            width: auto;
            height: 48px;
            max-width: 180px;
            margin-bottom: 20px;
            object-fit: contain;
            filter: brightness(0) invert(1);
            opacity: .92;
        }

        .rb-footer-tagline {
            max-width: 310px;
            margin: 0 0 24px;
            color: rgba(255, 255, 255, .65);
            font-size: 13px;
            line-height: 1.8;
        }

        .rb-footer-hours {
            margin-bottom: 22px;
        }

        .rb-footer-hours-label {
            display: block;
            margin-bottom: 6px;
            color: #a4c4b2;
            font-family: 'El Messiri', Georgia, serif;
            font-size: 14px;
            font-weight: 600;
        }

        .rb-footer-hours-value {
            margin: 0;
            color: rgba(255, 255, 255, .72);
            font-size: 12px;
            line-height: 1.75;
        }

        .rb-footer-socials {
            display: flex;
            gap: 10px;
        }

        .rb-footer-social-link {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
            color: rgba(255, 255, 255, .78);
            text-decoration: none;
            transition: background .2s ease, border-color .2s ease, color .2s ease;
        }

        .rb-footer-social-link:hover {
            border-color: rgba(255, 255, 255, .3);
            background: rgba(255, 255, 255, .14);
            color: #fff;
        }

        .rb-footer-social-link svg {
            width: 15px;
            height: 15px;
        }

        /* Column headings */
        .rb-footer-heading {
            display: block;
            margin-bottom: 18px;
            color: #fff;
            font-family: 'El Messiri', Georgia, serif;
            font-size: 17px;
            font-weight: 600;
        }

        /* Contact */
        .rb-footer-contact {
            display: flex;
            flex-direction: column;
            gap: 14px;
            color: rgba(255, 255, 255, .65);
            font-size: 13px;
            line-height: 1.75;
        }

        .rb-footer-contact p {
            margin: 0;
        }

        .rb-footer-contact a {
            color: rgba(255, 255, 255, .78);
            text-decoration: none;
            transition: color .2s ease;
            overflow-wrap: anywhere;
        }

        .rb-footer-contact a:hover {
            color: #a4c4b2;
        }

        /* Links */
        .rb-footer-links {
            display: flex;
            flex-direction: column;
            gap: 11px;
        }

        .rb-footer-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, .62);
            font-size: 13px;
            text-decoration: none;
            transition: color .2s ease, transform .2s ease;
        }

        .rb-footer-link::before {
            width: 0;
            height: 1.5px;
            background: #a4c4b2;
            content: "";
            transition: width .2s ease;
        }

        .rb-footer-link:hover {
            color: #fff;
            transform: translateX(4px);
        }

        .rb-footer-link:hover::before {
            width: 14px;
        }

        /* Newsletter */
        .rb-footer-newsletter-text {
            margin: 0 0 18px;
            color: rgba(255, 255, 255, .62);
            font-size: 13px;
            line-height: 1.75;
        }

        .rb-footer-newsletter-form {
            display: flex;
            gap: 8px;
        }

        .rb-footer-newsletter-input {
            flex: 1;
            min-width: 0;
            min-height: 44px;
            padding: 0 14px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 5px;
            background: rgba(255, 255, 255, .08);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            transition: border-color .2s ease, background .2s ease;
        }

        .rb-footer-newsletter-input::placeholder {
            color: rgba(255, 255, 255, .35);
        }

        .rb-footer-newsletter-input:focus {
            border-color: #a4c4b2;
            outline: none;
            background: rgba(255, 255, 255, .12);
        }

        .rb-footer-newsletter-btn {
            flex-shrink: 0;
            min-height: 44px;
            padding: 0 20px;
            border: 0;
            border-radius: 5px;
            background: #0F9948;
            color: #ffffff;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            transition: background .2s ease, transform .2s ease;
        }

        .rb-footer-newsletter-btn:hover {
            transform: translateY(-1px);
            background: #0c7d3a;
        }

        .rb-footer-error {
            display: block;
            min-height: 18px;
            margin-top: 8px;
            color: #e08b8b;
            font-size: 11px;
        }

        .rb-footer-success {
            display: block;
            min-height: 18px;
            margin-top: 8px;
            color: #8fd4a0;
            font-size: 11px;
        }

        /* Bottom bar */
        .rb-footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .rb-footer-bottom-inner {
            display: flex;
            width: min(calc(100% - 34px), 1220px);
            min-height: 52px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-inline: auto;
            padding: 14px 0;
            color: rgba(255, 255, 255, .42);
            font-size: 11px;
        }

        .rb-footer-bottom-inner a {
            color: rgba(255, 255, 255, .58);
            text-decoration: none;
            transition: color .2s ease;
        }

        .rb-footer-bottom-inner a:hover {
            color: #fff;
        }

        /* Back to top */
        .rb-back-to-top {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 60;
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 50%;
            background: #102f24;
            color: #fff;
            cursor: pointer;
            opacity: 0;
            pointer-events: none;
            transform: translateY(10px);
            box-shadow: 0 8px 22px rgba(16, 47, 36, .3);
            transition: opacity .25s ease, transform .25s ease, background .2s ease;
        }

        .rb-back-to-top.is-visible {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }

        .rb-back-to-top:hover {
            background: #0F9948;
        }

        .rb-back-to-top .material-symbols-outlined {
            font-size: 20px;
        }

        @media (max-width: 1023px) {
            .rb-footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 620px) {
            .rb-footer-grid {
                grid-template-columns: 1fr;
                gap: 34px;
            }

            .rb-footer-brand-image {
                height: 42px;
            }

            .rb-footer-newsletter-form {
                flex-direction: column;
            }

            .rb-footer-bottom-inner {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .rb-footer *,
            .rb-footer *::before,
            .rb-footer *::after,
            .rb-back-to-top {
                transition-duration: .01ms !important;
            }
        }
    </style>

    <footer class="rb-footer">
        <div class="rb-footer-top">
            <div class="rb-footer-grid">

                {{-- Brand --}}
                <div>
                    @if(!empty($site_data->footer_logo))
                        <img
                            class="rb-footer-brand-image"
                            src="{{ asset('uploads/Settings/thumbnail/' . $site_data->footer_logo) }}"
                            alt="RB Hair &amp; Beauty Lounge"
                        >
                    @endif

                    <p class="rb-footer-tagline">
                        Personalised beauty, premium care, and effortless elegance — helping you look and feel your best.
                    </p>

                    @if(!empty($site_data->open_hours))
                        <div class="rb-footer-hours">
                            <span class="rb-footer-hours-label">Opening Hours</span>
                            <p class="rb-footer-hours-value">{{ $site_data->open_hours }}</p>
                        </div>
                    @endif

                    <div class="rb-footer-socials">
                        @if(!empty($site_data->facebook))
                            <a class="rb-footer-social-link" href="{{ $site_data->facebook }}" aria-label="Facebook" target="_blank" rel="noopener">
                                <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
                            </a>
                        @endif

                        @if(!empty($site_data->instagram))
                            <a class="rb-footer-social-link" href="{{ $site_data->instagram }}" aria-label="Instagram" target="_blank" rel="noopener">
                                <svg fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.25"/><circle cx="17.4" cy="6.6" r="0.7" fill="currentColor" stroke="none"/></svg>
                            </a>
                        @endif

                        @if(!empty($site_data->youtube))
                            <a class="rb-footer-social-link" href="{{ $site_data->youtube }}" aria-label="YouTube" target="_blank" rel="noopener">
                                <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136C19.505 20.495 12 20.495 12 20.495s7.505 0 9.377-.505A3.017 3.017 0 0023.498 12c0-1.782-.145-3.53-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Contact --}}
                <div>
                    <span class="rb-footer-heading">Contact</span>

                    <div class="rb-footer-contact">
                        @if(!empty($site_data->address))
                            <p>{{ $site_data->address }}</p>
                        @endif

                        @if(!empty($site_data->tel_no))
                            <p>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site_data->tel_no) }}">
                                    {{ $site_data->tel_no }}
                                </a>
                            </p>
                        @endif

                        @if(!empty($site_data->email))
                            <p>
                                <a href="mailto:{{ $site_data->email }}">
                                    {{ $site_data->email }}
                                </a>
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Links --}}
                <div>
                    <span class="rb-footer-heading">Quick Links</span>

                    <nav class="rb-footer-links">
                        <a class="rb-footer-link" href="{{ route('services') }}">Services</a>
                        <a class="rb-footer-link" href="{{ route('productList') }}">Products</a>
                        <a class="rb-footer-link" href="{{ route('gallery') }}">Gallery</a>
                        <a class="rb-footer-link" href="{{ route('about.index') }}">About Us</a>
                        <a class="rb-footer-link" href="{{ route('contact-us.index') }}">Contact</a>
                    </nav>
                </div>

                {{-- Newsletter --}}
                <div>
                    <span class="rb-footer-heading">Stay in Touch</span>

                    <p class="rb-footer-newsletter-text">
                        Subscribe for offers, news, and beauty tips.
                    </p>

                    <div class="rb-footer-newsletter-form">
                        <input
                            class="rb-footer-newsletter-input"
                            id="footer-email"
                            name="email"
                            type="email"
                            placeholder="Your email"
                            autocomplete="email"
                        >

                        <button
                            class="rb-footer-newsletter-btn"
                            id="submit-newsletter_2"
                            type="button"
                        >Join</button>
                    </div>

                    <span class="rb-footer-error" id="error-message"></span>
                    <span class="rb-footer-success" id="error-success"></span>
                </div>

            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="rb-footer-bottom">
            <div class="rb-footer-bottom-inner">
                <span>
                    &copy; {{ date('Y') }} RB Hair &amp; Beauty Lounge. All rights reserved.
                </span>

                <span>
                    Developed by
                    <a href="https://www.maptechnepal.com" target="_blank" rel="noopener">M.A.P. Tech</a>
                </span>
            </div>
        </div>
    </footer>

    {{-- Back to top --}}
    <button type="button" class="rb-back-to-top" id="rb-back-to-top" aria-label="Back to top">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_upward</span>
    </button>

    {{-- ============================
         Scripts
    ============================= --}}

    <script>
    (function () {
        document.documentElement.classList.add('js-anim');

        /* ---------- Preloader ---------- */
        window.addEventListener('load', function () {
            var p = document.querySelector('.preloader');
            if (p) {
                p.style.opacity = '0';
                p.style.pointerEvents = 'none';
                setTimeout(function () { p.style.display = 'none'; }, 300);
            }
        });

        /* ---------- Mobile menu ---------- */
        var btn = document.getElementById('stitch-mobile-btn');
        var nav = document.getElementById('stitch-mobile-nav');
        var icon = document.getElementById('stitch-mobile-icon');

        if (btn && nav) {
            function setOpen(open) {
                nav.classList.toggle('hidden', !open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
                if (icon) icon.textContent = open ? 'close' : 'menu';
                if (open) document.body.classList.remove('rb-topbar-hidden');
            }

            btn.addEventListener('click', function () {
                setOpen(btn.getAttribute('aria-expanded') !== 'true');
            });

            nav.querySelectorAll('a').forEach(function (a) {
                a.addEventListener('click', function () { setOpen(false); });
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setOpen(false);
            });

            document.addEventListener('click', function (e) {
                if (
                    btn.getAttribute('aria-expanded') === 'true' &&
                    !nav.contains(e.target) &&
                    !btn.contains(e.target)
                ) {
                    setOpen(false);
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) setOpen(false);
            });
        }

        /* ---------- Header scroll polish ---------- */
        var header = document.getElementById('site-header');
        if (header) {
            window.addEventListener('scroll', function () {
                header.classList.toggle('nav-scrolled', window.scrollY > 8);
            }, { passive: true });
        }

        /* ---------- Notice ribbon ---------- */
        (function () {
            var ribbon = document.getElementById('site-notice-ribbon');
            if (!ribbon) return;

            var slides = [].slice.call(ribbon.querySelectorAll('[data-notice-slide]'));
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

            function start() {
                stop();
                if (!document.hidden) timer = setInterval(function () { show(idx + 1); }, 6000);
            }

            function stop() { if (timer) { clearInterval(timer); timer = null; } }

            if (prev) prev.addEventListener('click', function () { show(idx - 1); start(); });
            if (next) next.addEventListener('click', function () { show(idx + 1); start(); });

            ribbon.addEventListener('mouseenter', stop);
            ribbon.addEventListener('mouseleave', start);
            ribbon.addEventListener('focusin', stop);
            ribbon.addEventListener('focusout', start);
            document.addEventListener('visibilitychange', function () {
                if (document.hidden) stop(); else start();
            });

            show(0); start();
        })();

        /* ---------- Hide top bar on scroll ---------- */
        (function () {
            var topbar = document.querySelector('.rb-topbar');
            if (!topbar) return;

            var lastY = window.scrollY || window.pageYOffset || 0;
            var ticking = false;
            var threshold = 60;

            function showBar() { document.body.classList.remove('rb-topbar-hidden'); }
            function hideBar() { document.body.classList.add('rb-topbar-hidden'); }

            function onScroll() {
                ticking = false;

                var y = window.scrollY || window.pageYOffset || 0;
                var menuOpen = (function () {
                    var m = document.getElementById('stitch-mobile-nav');
                    return m && !m.classList.contains('hidden');
                })();

                if (y <= 10 || menuOpen) {
                    showBar();
                    lastY = y;
                    return;
                }

                if (y > lastY && y > threshold) {
                    hideBar();
                } else if (y < lastY) {
                    showBar();
                }

                lastY = y;
            }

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

        /* ---------- Scroll reveals ---------- */
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        var nodes = [].slice.call(document.querySelectorAll('main section, main .rb-section, main .content-block'));
        nodes.forEach(function (el, idx) {
            if (el.classList.contains('no-reveal')) return;
            if (idx === 0 && el.tagName === 'SECTION') { el.classList.add('is-visible'); return; }
            if (!el.classList.contains('reveal')) el.classList.add('reveal');
        });

        document.querySelectorAll('main .grid, main .flex.flex-wrap').forEach(function (group) {
            if (group.closest('.no-reveal')) return;
            [].slice.call(group.children).filter(function (c) { return c.nodeType === 1; }).forEach(function (k, idx) {
                if (k.closest('.no-reveal') || k.classList.contains('hero-anim') || k.classList.contains('hero-media-anim')) return;
                if (!k.classList.contains('reveal') && !k.classList.contains('reveal-left') && !k.classList.contains('reveal-right')) k.classList.add('reveal');
                k.style.transitionDelay = ((idx % 5) * 0.06) + 's';
            });
        });

        var firstSection = document.querySelector('main section');
        if (firstSection && !firstSection.querySelector('.hero-anim')) {
            var heroBits = firstSection.querySelectorAll('span.inline-block, h1, p, .flex.flex-wrap.items-center.gap-4, .flex.flex-wrap.gap-4, form');
            var count = 0;
            [].slice.call(heroBits).forEach(function (el) {
                if (el.closest('nav') || el.closest('.grid .grid') || count > 5) return;
                if (el.tagName === 'SPAN' && !/uppercase|tracking-widest/.test(el.className || '')) return;
                el.classList.add('hero-anim');
                el.style.animationDelay = (0.08 + count * 0.12) + 's';
                count++;
            });
            var firstMedia = firstSection.querySelector('img,video');
            if (firstMedia) {
                var mb = firstMedia.closest('[class*="lg:col-span-"], .rounded-2xl, .aspect-\\[4\\/5\\], .aspect-\\[4\\/3\\]') || firstMedia;
                if (!mb.classList.contains('hero-anim')) {
                    mb.classList.add('hero-anim');
                    mb.style.animationDelay = '.12s';
                }
            }
        }

        if (reduce) {
            document.querySelectorAll('.reveal,.hero-anim').forEach(function (el) {
                el.classList.add('is-visible');
                el.style.opacity = '1';
                el.style.transform = 'none';
                el.style.animation = 'none';
            });
        } else if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

            document.querySelectorAll('.reveal').forEach(function (el) {
                var r = el.getBoundingClientRect();
                if (r.top < window.innerHeight && r.bottom > 0) {
                    el.classList.add('is-visible');
                } else {
                    io.observe(el);
                }
            });
        } else {
            document.querySelectorAll('.reveal').forEach(function (el) {
                el.classList.add('is-visible');
            });
        }

        /* ---------- Back to top ---------- */
        var topBtn = document.getElementById('rb-back-to-top');

        if (topBtn) {
            window.addEventListener('scroll', function () {
                topBtn.classList.toggle('is-visible', window.scrollY > 500);
            }, { passive: true });

            topBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
            });
        }

        /* ---------- Newsletter ---------- */
        var subBtn = document.getElementById('submit-newsletter_2');

        if (subBtn) {
            subBtn.addEventListener('click', function (e) {
                e.preventDefault();

                var emailEl = document.getElementById('footer-email') || document.getElementById('email');
                var email = emailEl ? emailEl.value : '';
                var err = document.getElementById('error-message');
                var ok = document.getElementById('error-success');

                if (err) err.textContent = '';
                if (ok) ok.textContent = '';

                fetch("{{ route('newsletter.subscriber') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email: email })
                })
                    .then(function (r) { return r.json().catch(function () { return {}; }); })
                    .then(function (data) {
                        if (data && data.success) {
                            if (ok) ok.textContent = data.success;
                            if (emailEl) emailEl.value = '';
                        } else if (err) {
                            err.textContent = (data && (data.error || data.message)) || 'Please enter a valid email.';
                        }
                    })
                    .catch(function () {
                        if (err) err.textContent = 'Could not subscribe right now.';
                    });
            });
        }
    })();
    </script>

    @yield('page-specific-scripts')
</body>
</html>
