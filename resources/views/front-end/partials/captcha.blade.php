@php
  $captchaSrc = captcha_src();
@endphp
<div class="flex flex-wrap items-center gap-3">
  <img src="{{ $captchaSrc }}" alt="Verification code" width="120" height="36"
       class="h-11 w-auto rounded-md border border-outline-variant bg-white cursor-pointer"
       title="Click to refresh the code"
       onclick="this.src='{{ $captchaSrc }}?t=' + Date.now()">
  <button type="button" class="inline-flex items-center gap-1 text-[12px] font-semibold uppercase tracking-[0.08em] text-secondary hover:text-primary transition-colors"
          onclick="var i=this.previousElementSibling;i.src='{{ $captchaSrc }}?t=' + Date.now()">
    <span class="material-symbols-outlined text-[16px]">refresh</span> New code
  </button>
</div>
