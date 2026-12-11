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
          "surface-tint": "#0F9948","primary-fixed": "#D6C5A5","on-primary-fixed": "#292D29","primary": "#145C39","primary-container": "#0F9948","on-primary-container": "#ffffff","secondary": "#145C39","secondary-container": "#D6C5A5","on-secondary-container": "#292D29","surface": "#F7F4EC","surface-container-lowest": "#ffffff","surface-container-low": "#FBF8F1","surface-container": "#F1EBDF","surface-container-high": "#EAE2D2","surface-container-highest": "#D6C5A5","on-surface": "#292D29","on-surface-variant": "#655D53","outline": "#D6C5A5","outline-variant": "#E4D9C2","error": "#ba1a1a","on-primary": "#ffffff","on-secondary": "#ffffff","background": "#F7F4EC","on-background": "#292D29"
        },
        fontFamily: {"headline":["'El Messiri'","sans-serif"],"body":["'Poppins'","sans-serif"],"label":["'Poppins'","sans-serif"]},
        borderRadius: {"DEFAULT":"0.25rem","lg":"0.5rem","xl":"0.75rem","2xl":"1rem","full":"9999px"},
        spacing: {"margin":"2rem","space-xs":"0.5rem","space-sm":"1rem","space-md":"1.5rem","space-lg":"2.5rem","space-xl":"4rem"}
      },
    },
  }
</script>
<style>
html,body{margin:0;padding:0;overflow-x:hidden;font-family:'Poppins',sans-serif;background:#F7F4EC;color:#292D29;}
.material-symbols-outlined{font-family:'Material Symbols Outlined'!important;font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24;line-height:1;vertical-align:middle;}
html{scroll-behavior:smooth;}
img,video{max-width:100%;height:auto;}
a,button{transition:color .25s ease,background-color .25s ease,border-color .25s ease,box-shadow .25s ease,transform .25s ease,opacity .25s ease;}
.btn-primary{display:inline-flex;align-items:center;justify-content:center;background:#0F9948;color:#fff;padding:.875rem 1.75rem;border-radius:.5rem;font-size:13px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;}
.btn-primary:hover{background:#145C39;transform:translateY(-1px);}
.btn-outline{display:inline-flex;align-items:center;justify-content:center;border:1px solid #D6C5A5;color:#145C39;padding:.875rem 1.75rem;border-radius:.5rem;font-size:13px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;background:#fff;}
.btn-outline:hover{background:#D6C5A5;color:#292D29;}
.form-control,.form-input{width:100%;min-height:48px;background:#FBF8F1;border:1px solid #D6C5A5;border-radius:.5rem;padding:.75rem 1rem;font-size:15px;color:#292D29;}
.form-control:focus,.form-input:focus{outline:none;border-color:#0F9948;box-shadow:0 0 0 3px rgba(15,153,72,.12);}
label{display:block;font-size:13px;font-weight:600;color:#292D29;margin-bottom:.5rem;}
/* reveal */
.js-anim .reveal{opacity:0;transform:translateY(28px);transition:opacity .75s cubic-bezier(.22,1,.36,1),transform .75s cubic-bezier(.22,1,.36,1);will-change:opacity,transform;}
.js-anim .reveal.is-visible{opacity:1;transform:translateY(0);}
.js-anim .hero-anim{opacity:0;animation:rbFadeUp .9s cubic-bezier(.22,1,.36,1) forwards;}
.hero-anim-d1{animation-delay:.08s}.hero-anim-d2{animation-delay:.2s}.hero-anim-d3{animation-delay:.34s}.hero-anim-d4{animation-delay:.48s}
@keyframes rbFadeUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)} }
@keyframes rbFadeIn{from{opacity:0}to{opacity:1} }
@media (prefers-reduced-motion: reduce){.js-anim .reveal,.js-anim .hero-anim{opacity:1!important;transform:none!important;transition:none!important;animation:none!important;} }
  main h1, .font-headline-xl, h1.hero-title { font-size:55px !important; line-height:1.08 !important; }
  @media (max-width: 767px) { main h1, .font-headline-xl, h1.hero-title { font-size:40px !important; line-height:1.1 !important; } }
  @media (min-width: 768px) and (max-width: 1023px) { main h1, .font-headline-xl, h1.hero-title { font-size:48px !important; } }
  h1,h2,h3,h4,h5,h6,.font-headline-xl,.font-headline-lg,.font-headline-md,.font-headline-sm{font-family:'El Messiri',sans-serif !important;}
  body,p,li,small,label,input,select,textarea,.text-on-surface-variant,.prose,.prose p,.prose li,.prose span{font-family:'Poppins',sans-serif !important;}
  h1 *,h2 *,h3 *,h4 *,h5 *,h6 *{font-family:'El Messiri',sans-serif !important;}
  header nav a, header nav a span, #stitch-mobile-nav a, #stitch-mobile-nav a span { font-family:'Poppins',sans-serif !important; }

  /* Description alignment */
  main p, main .prose, main .prose p, main .prose li, main .text-on-surface-variant { text-align: justify; }
  #home-hero-slider .hero-copy p, #home-hero-slider .hero-copy .hero-title, #home-hero-slider .hero-copy { text-align: center !important; }
</style>
</head>
