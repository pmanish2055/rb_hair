
<div class="flex items-center gap-3">

    <img
        id="captcha-image"
        src="{{ captcha_src('default') }}"
        alt="Four digit verification code"
        width="140"
        height="44"
        class="h-11 w-[140px] rounded border border-gray-200 bg-white cursor-pointer"
        onclick="refreshCaptcha()"
    >

    <button
        type="button"
        onclick="refreshCaptcha()"
        class="inline-flex items-center gap-1 text-sm font-semibold text-primary"
    >
        <span class="material-symbols-outlined text-lg">refresh</span>
        Refresh
    </button>

</div>

<script>
    function refreshCaptcha() {
        document.getElementById('captcha-image').src =
            "{{ captcha_src('default') }}" + "?t=" + Date.now();
    }
</script>
