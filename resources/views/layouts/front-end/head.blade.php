<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="title" content="{!! isset($meta_title) ? $meta_title : SITE_META_TITLE !!}">
<meta name="description" content="{!! isset($meta_description) ? $meta_description : SITE_META_DESCRIPTION !!}">
<meta name="keywords" content="{!! isset($meta_keywords) ? $meta_keywords : SITE_META_KEYWORDS !!}">
<meta name="author" content="">
<meta http-equiv="Permissions-Policy" content="geolocation=(self), microphone=(), camera=()">
<link rel="icon" type="image/png" href="{{asset('uploads/Settings/thumbnail/'.$site_data->fav_icon)}}">
<title>@isset($pagetitle) {{ $pagetitle }} : {{ SITE_TITLE }} @else {{ SITE_TITLE }} @endisset</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&amp;family=Manrope:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          "surface-tint": "#005b3a","primary-fixed": "#9af4c8","on-primary-fixed": "#002113","primary": "#005b3a","primary-container": "#0f764e","on-primary-container": "#ebfff3","secondary": "#4e6357","secondary-container": "#cfe8d8","on-secondary-container": "#52675b","surface": "#fbf9f6","surface-container-lowest": "#ffffff","surface-container-low": "#f6f4f1","surface-container": "#f0eeeb","surface-container-high": "#eae8e5","surface-container-highest": "#e4e2e0","on-surface": "#1b1c1a","on-surface-variant": "#3f4942","outline": "#6f7a71","outline-variant": "#bec9c0","error": "#ba1a1a"
        },
        fontFamily: {"headline":["'Cormorant Garamond'","serif"],"body":["'Brandon Text'","'Helvetica Neue'","Arial","sans-serif"],"label":["'Brandon Text'","'Helvetica Neue'","Arial","sans-serif"]},
        borderRadius: {"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","2xl":"1rem","full":"9999px"},
        spacing: {"margin":"2rem","space-xs":"0.5rem","space-sm":"1rem","space-md":"1.5rem","space-lg":"2.5rem","space-xl":"4rem"}
      },
    },
  }
</script>
<style>
@font-face{font-family:'Brandon Text';src:url('/fonts/BrandonText-Regular.woff2') format('woff2'),url('/fonts/BrandonText-Regular.woff') format('woff'),url('/fonts/BrandonText-Regular.ttf') format('truetype');font-weight:400;font-style:normal;font-display:swap;}
@font-face{font-family:'Brandon Text';src:url('/fonts/BrandonText-Medium.woff2') format('woff2'),url('/fonts/BrandonText-Medium.woff') format('woff'),url('/fonts/BrandonText-Medium.ttf') format('truetype');font-weight:500;font-style:normal;font-display:swap;}
@font-face{font-family:'Brandon Text';src:url('/fonts/BrandonText-Bold.woff2') format('woff2'),url('/fonts/BrandonText-Bold.woff') format('woff'),url('/fonts/BrandonText-Bold.ttf') format('truetype');font-weight:700;font-style:normal;font-display:swap;}
html,body{margin:0;padding:0;overflow-x:hidden;font-family:'Brandon Text','Helvetica Neue',Arial,sans-serif;background:#fff;color:#1b1c1a;}
.material-symbols-outlined{font-family:'Material Symbols Outlined'!important;font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24;line-height:1;vertical-align:middle;}
html{scroll-behavior:smooth;}
img,video{max-width:100%;height:auto;}
a,button{transition:color .25s ease,background-color .25s ease,border-color .25s ease,box-shadow .25s ease,transform .25s ease,opacity .25s ease;}
.btn-primary{display:inline-flex;align-items:center;justify-content:center;background:#005b3a;color:#fff;padding:.875rem 1.75rem;border-radius:.5rem;font-size:13px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;}
.btn-primary:hover{background:#0f764e;transform:translateY(-1px);}
.btn-outline{display:inline-flex;align-items:center;justify-content:center;border:1px solid #bec9c0;color:#005b3a;padding:.875rem 1.75rem;border-radius:.5rem;font-size:13px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;background:#fff;}
.btn-outline:hover{background:#f6f4f1;}
.form-control,.form-input{width:100%;min-height:48px;background:#f6f4f1;border:1px solid #bec9c0;border-radius:.5rem;padding:.75rem 1rem;font-size:15px;color:#1b1c1a;}
.form-control:focus,.form-input:focus{outline:none;border-color:#005b3a;box-shadow:0 0 0 3px rgba(0,91,58,.08);}
label{display:block;font-size:13px;font-weight:600;color:#1b1c1a;margin-bottom:.5rem;}
/* reveal */
.js-anim .reveal{opacity:0;transform:translateY(28px);transition:opacity .75s cubic-bezier(.22,1,.36,1),transform .75s cubic-bezier(.22,1,.36,1);will-change:opacity,transform;}
.js-anim .reveal.is-visible{opacity:1;transform:translateY(0);}
.js-anim .hero-anim{opacity:0;animation:rbFadeUp .9s cubic-bezier(.22,1,.36,1) forwards;}
.hero-anim-d1{animation-delay:.08s}.hero-anim-d2{animation-delay:.2s}.hero-anim-d3{animation-delay:.34s}.hero-anim-d4{animation-delay:.48s}
@keyframes rbFadeUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)} }
@keyframes rbFadeIn{from{opacity:0}to{opacity:1} }
@media (prefers-reduced-motion: reduce){.js-anim .reveal,.js-anim .hero-anim{opacity:1!important;transform:none!important;transition:none!important;animation:none!important;} }
</style>
</head>
