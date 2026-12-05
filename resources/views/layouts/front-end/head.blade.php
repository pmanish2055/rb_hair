<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!-- Tell the browser to be responsive to screen width -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="title" content="{!! isset($meta_title) ? $meta_title : SITE_META_TITLE !!}">
<meta name="description" content="{!! isset($meta_description) ? $meta_description : SITE_META_DESCRIPTION !!}">
<meta name="keywords" content="{!! isset($meta_keywords) ? $meta_keywords : SITE_META_KEYWORDS !!}">
<meta name="author" content="">
    <meta http-equiv="Permissions-Policy" content="geolocation=(self), microphone=(), camera=()">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Fira+Sans+Condensed:400">
<!-- Favicon icon -->
<link rel="icon" type="image/png" href="{{asset('uploads/Settings/thumbnail/'.$site_data->fav_icon)}}">
<title> @isset($pagetitle) {{ $pagetitle }} : {{ SITE_TITLE }} @else {{ SITE_TITLE }} @endisset </title>
<!-- Bootstrap Core CSS -->
<link href="{{asset('resources/front-end/assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
<!-- This is for the animation CSS -->
<link href="{{asset('resources/front-end/assets/vendor/aos/dist/aos.css')}}" rel="stylesheet">
<!-- This page plugin css -->
<link href="{{asset('resources/front-end/assets/vendor/bootstrap-touch-slider/bootstrap-touch-slider.css')}}" rel="stylesheet" media="all">
<link href="{{asset('resources/front-end/assets/vendor/owl.carousel/dist/assets/owl.theme.green.css')}}" rel="stylesheet">
    <!-- This css we made it from our predefine componenet 
        we just copy that css and paste here you can also do that -->
        <!-- Common style CSS -->
        <link href="{{asset('resources/front-end/css/style.css')}}" rel="stylesheet">
        <link href="{{asset('resources/front-end/css/demo.css')}}" rel="stylesheet">
        <link href="{{asset('resources/front-end/css/yourstyle.css')}}" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Fira+Sans+Condensed:400" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.10.0/css/lightbox.min.css">
        <link rel="stylesheet" href="{{asset('resources/super-admin/plugins/bootstrap-datetimepicker/css/bootstrap-datepicker3.min.css')}}">
<style>
@font-face{font-family:'Lavish';src:url('/fonts/Lavish-Regular.woff2') format('woff2'),url('/fonts/Lavish-Regular.woff') format('woff'),url('/fonts/Lavish-Regular.ttf') format('truetype'),url('/fonts/Lavish Regular.woff2') format('woff2'),url('/fonts/Lavish Regular.ttf') format('truetype');font-weight:400;font-style:normal;font-display:swap;}
@font-face{font-family:'Lavish';src:url('/fonts/Lavish-Medium.woff2') format('woff2'),url('/fonts/Lavish-Medium.woff') format('woff'),url('/fonts/Lavish-Medium.ttf') format('truetype');font-weight:500;font-style:normal;font-display:swap;}
@font-face{font-family:'Lavish';src:url('/fonts/Lavish-Semibold.woff2') format('woff2'),url('/fonts/Lavish-Semibold.woff') format('woff'),url('/fonts/Lavish-Semibold.ttf') format('truetype');font-weight:600;font-style:normal;font-display:swap;}
body,h1,h2,h3,h4,h5,h6,p,a,span,li,button,input,textarea,select,label,div{font-family:'Lavish',sans-serif !important;}
</style>
</head>