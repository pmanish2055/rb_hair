      </main>
    </div>

    <footer class="w-full bg-[#0a291e] pt-16 pb-8">
      <div class="max-w-7xl mx-auto px-6 md:px-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
        <div class="flex flex-col gap-5">
          <img src="{{ asset('uploads/Settings/thumbnail/'.$site_data->footer_logo) }}" alt="RB Hair &amp; Beauty Lounge" class="h-16 w-auto object-contain self-start brightness-0 invert"/>
          <p class="text-[14px] leading-[1.7] text-white/75">Personalised beauty, premium care, and effortless elegance — helping you look and feel your best.</p>
          @if($site_data->open_hours)
          <div>
            <span class="text-[12px] uppercase tracking-[0.12em] font-semibold text-white/55 block mb-1">Opening Hours</span>
            <p class="text-[14px] text-white/85 leading-[1.7]">{{ $site_data->open_hours }}</p>
          </div>
          @endif
          <div class="flex items-center gap-3 mt-1">
            @if($site_data->facebook)<a href="{{ $site_data->facebook }}" aria-label="Facebook" class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white/80 hover:text-white transition-colors" target="_blank" rel="noopener"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg></a>@endif
            @if($site_data->instagram)<a href="{{ $site_data->instagram }}" aria-label="Instagram" class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white/80 hover:text-white transition-colors" target="_blank" rel="noopener"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.848 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg></a>@endif
            @if($site_data->youtube)<a href="{{ $site_data->youtube }}" aria-label="YouTube" class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white/80 hover:text-white transition-colors" target="_blank" rel="noopener"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>@endif
          </div>
        </div>

        <div>
          <span class="block font-semibold text-[15px] mb-5 text-white">Contact</span>
          <div class="space-y-4 text-[14px] text-white/75">
            @if($site_data->address)<p class="leading-[1.7]">{{ $site_data->address }}</p>@endif
            @if($site_data->tel_no)<p><a class="hover:text-white transition-colors" href="tel:{{ preg_replace('/[^0-9+]/', '', $site_data->tel_no) }}">{{ $site_data->tel_no }}</a></p>@endif
            @if($site_data->email)<p><a class="hover:text-white transition-colors break-words" href="mailto:{{ $site_data->email }}">{{ $site_data->email }}</a></p>@endif
          </div>
        </div>

        <div>
          <span class="block font-semibold text-[15px] mb-5 text-white">Quick Links</span>
          <div class="flex flex-col gap-3 text-[14px]">
            <a class="text-white/75 hover:text-white transition-colors" href="{{ route('services') }}">Services</a>
            <a class="text-white/75 hover:text-white transition-colors" href="{{ route('productList') }}">Products</a>
            <a class="text-white/75 hover:text-white transition-colors" href="{{ route('gallery') }}">Gallery</a>
            <a class="text-white/75 hover:text-white transition-colors" href="{{ route('about.index') }}">About Us</a>
            <a class="text-white/75 hover:text-white transition-colors" href="{{ route('contact-us.index') }}">Contact</a>
          </div>
        </div>

        <div>
          <span class="block font-semibold text-[15px] mb-5 text-white">Stay in Touch</span>
          <p class="text-[14px] leading-[1.7] text-white/75 mb-4">Subscribe for offers, news, and beauty tips.</p>
          <div class="flex gap-2">
            <input class="form-input !bg-white/10 !border-white/15 !text-white placeholder:!text-white/40 !min-h-[44px]" placeholder="Your email" id="footer-email" name="email" type="email">
            <button class="bg-white text-primary hover:bg-surface-container-low px-4 rounded-lg text-[13px] font-semibold uppercase tracking-wider transition-colors shrink-0" id="submit-newsletter_2" type="button">Join</button>
          </div>
          <span class="text-red-300 text-sm block mt-2" id="error-message"></span>
          <span class="text-green-200 text-sm block mt-2" id="error-success"></span>
        </div>
      </div>
      <div class="max-w-7xl mx-auto px-6 md:px-10 mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-[12px] text-white/55">
        <span>&copy; {{ date('Y') }} RB Hair &amp; Beauty Lounge. All rights reserved.</span>
        <span>Developed by <a href="https://www.maptechnepal.com" class="text-white/75 hover:text-white transition-colors" target="_blank" rel="noopener">M.A.P. Tech</a></span>
      </div>
    </footer>
    </div>

    <a class="fixed bottom-6 right-6 w-11 h-11 rounded-full bg-primary text-white shadow-lg flex items-center justify-center hover:bg-primary-container transition-colors z-40" href="#" aria-label="Back to top" id="rb-back-to-top" style="display:none;"><span class="material-symbols-outlined">arrow_upward</span></a>

    <script>
    (function(){
      document.documentElement.classList.add('js-anim');
      // preloader
      window.addEventListener('load', function(){ var p=document.querySelector('.preloader'); if(p){ p.style.opacity='0'; p.style.pointerEvents='none'; setTimeout(function(){ p.style.display='none'; }, 300); }});

      // mobile nav
      var btn=document.getElementById('stitch-mobile-btn'); var nav=document.getElementById('stitch-mobile-nav'); var icon=document.getElementById('stitch-mobile-icon');
      if(btn && nav){
        var closeMenu=function(immediate){
          btn.setAttribute('aria-expanded','false'); if(icon) icon.textContent='menu';
          if(immediate || (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)){ nav.classList.add('hidden'); nav.classList.remove('mobile-nav-open','mobile-nav-closing'); return; }
          if(nav.classList.contains('hidden')) return;
          nav.classList.remove('mobile-nav-open'); nav.classList.add('mobile-nav-closing');
          var done=function(){ nav.classList.add('hidden'); nav.classList.remove('mobile-nav-closing'); nav.removeEventListener('animationend', done); };
          nav.addEventListener('animationend', done); setTimeout(done,220);
        };
        var openMenu=function(){ nav.classList.remove('hidden','mobile-nav-closing'); nav.classList.remove('mobile-nav-open'); void nav.offsetWidth; nav.classList.add('mobile-nav-open'); btn.setAttribute('aria-expanded','true'); if(icon) icon.textContent='close'; };
        btn.addEventListener('click', function(){ (btn.getAttribute('aria-expanded')==='true') ? closeMenu(false) : openMenu(); });
        nav.querySelectorAll('a').forEach(function(a){ a.addEventListener('click', function(){ closeMenu(true); }); });
        window.addEventListener('resize', function(){ if(window.innerWidth>=1024) closeMenu(true); });
      }

      // header scroll polish
      (function(){ var header=document.getElementById('site-header'); if(!header) return; var onScroll=function(){ if(window.scrollY>8) header.classList.add('nav-scrolled'); else header.classList.remove('nav-scrolled'); }; onScroll(); window.addEventListener('scroll', onScroll, {passive:true}); })();

      // notice ribbon
      (function(){
        var ribbon=document.getElementById('site-notice-ribbon'); if(!ribbon) return;
        var slides=[].slice.call(ribbon.querySelectorAll('[data-notice-slide]')); var prev=document.getElementById('notice-prev'); var next=document.getElementById('notice-next');
        if(!slides.length) return; var idx=0,timer=null;
        function show(i){ idx=(i+slides.length)%slides.length; slides.forEach(function(s,si){ var active=si===idx; s.classList.toggle('opacity-100',active); s.classList.toggle('translate-y-0',active); s.classList.toggle('opacity-0',!active); s.classList.toggle('translate-y-2',!active); s.classList.toggle('pointer-events-none',!active); }); }
        function start(){ stop(); if(slides.length>1) timer=setInterval(function(){ show(idx+1); },5000); }
        function stop(){ if(timer){ clearInterval(timer); timer=null; } }
        if(prev) prev.addEventListener('click', function(){ show(idx-1); start(); });
        if(next) next.addEventListener('click', function(){ show(idx+1); start(); });
        ribbon.addEventListener('mouseenter', stop); ribbon.addEventListener('mouseleave', start);
        if(slides.length<=1){ if(prev) prev.style.visibility='hidden'; if(next) next.style.visibility='hidden'; }
        show(0); start();
      })();

      // reveals
      var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var selectors = 'main section, main .rb-section, main .content-block';
      var nodes = [].slice.call(document.querySelectorAll(selectors));
      nodes.forEach(function(el, idx){
        if(el.classList.contains('no-reveal')) return;
        if(idx===0 && el.tagName==='SECTION'){ el.classList.add('is-visible'); return; }
        if(!el.classList.contains('reveal')) el.classList.add('reveal');
      });
      document.querySelectorAll('main .grid, main .flex.flex-wrap').forEach(function(group){
        if(group.closest('.no-reveal')) return;
        [].slice.call(group.children).filter(function(c){return c.nodeType===1;}).forEach(function(k,idx){
          if(k.closest('.no-reveal')||k.classList.contains('hero-anim')||k.classList.contains('hero-media-anim')) return;
          if(!k.classList.contains('reveal') && !k.classList.contains('reveal-left') && !k.classList.contains('reveal-right')) k.classList.add('reveal');
          k.style.transitionDelay = ((idx % 5) * 0.06) + 's';
        });
      });

      // hero entrance for first section
      var firstSection=document.querySelector('main section');
      if(firstSection && !firstSection.querySelector('.hero-anim')){
        var heroBits=firstSection.querySelectorAll('span.inline-block, h1, p, .flex.flex-wrap.items-center.gap-4, .flex.flex-wrap.gap-4, form');
        var count=0;
        [].slice.call(heroBits).forEach(function(el){
          if(el.closest('nav')||el.closest('.grid .grid')||count>5) return;
          if(el.tagName==='SPAN' && !/uppercase|tracking-widest/.test(el.className||'')) return;
          el.classList.add('hero-anim'); el.style.animationDelay=(0.08 + count*0.12)+'s'; count++;
        });
        var firstMedia=firstSection.querySelector('img,video');
        if(firstMedia){ var mb=firstMedia.closest('[class*="lg:col-span-"], .rounded-2xl, .aspect-\\[4\\/5\\], .aspect-\\[4\\/3\\]')||firstMedia; if(!mb.classList.contains('hero-anim')){ mb.classList.add('hero-anim'); mb.style.animationDelay='.12s'; } }
      }

      if(reduce){ document.querySelectorAll('.reveal,.hero-anim').forEach(function(el){ el.classList.add('is-visible'); el.style.opacity='1'; el.style.transform='none'; el.style.animation='none'; }); }
      else if('IntersectionObserver' in window){
        var io=new IntersectionObserver(function(entries){ entries.forEach(function(entry){ if(entry.isIntersecting){ entry.target.classList.add('is-visible'); io.unobserve(entry.target);} }); }, {threshold:0.1, rootMargin:'0px 0px -40px 0px'});
        document.querySelectorAll('.reveal').forEach(function(el){ var r=el.getBoundingClientRect(); if(r.top < window.innerHeight && r.bottom>0){ el.classList.add('is-visible'); } else { io.observe(el); } });
      } else { document.querySelectorAll('.reveal').forEach(function(el){ el.classList.add('is-visible'); }); }

      // back to top
      var topBtn=document.getElementById('rb-back-to-top');
      if(topBtn){ window.addEventListener('scroll', function(){ topBtn.style.display = window.scrollY > 500 ? 'flex' : 'none'; }); topBtn.addEventListener('click', function(e){ e.preventDefault(); window.scrollTo({top:0, behavior: reduce?'auto':'smooth'}); }); }

      // newsletter
      var subBtn=document.getElementById('submit-newsletter_2');
      if(subBtn){
        subBtn.addEventListener('click', function(e){
          e.preventDefault();
          var emailEl=document.getElementById('footer-email')||document.getElementById('email');
          var email=emailEl?emailEl.value:'';
          var err=document.getElementById('error-message'); var ok=document.getElementById('error-success');
          if(err) err.textContent=''; if(ok) ok.textContent='';
          fetch("{{ route('newsletter.subscriber') }}", {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'}, body: JSON.stringify({email:email})})
            .then(function(r){ return r.json().catch(function(){ return {}; }); })
            .then(function(data){ if(data && data.success){ if(ok) ok.textContent=data.success; if(emailEl) emailEl.value=''; } else if(err){ err.textContent=(data && (data.error||data.message)) || 'Please enter a valid email.'; } })
            .catch(function(){ if(err) err.textContent='Could not subscribe right now.'; });
        });
      }
    })();
    </script>
    @yield('page-specific-scripts')
</body>
</html>
