<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
    <title>{{SITE_META_TITLE}}</title>
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Datta Able Bootstrap admin template made using Bootstrap 4 and it has huge amount of ready made feature, UI components, pages which completely fulfills any dashboard needs."/>
    <meta name="keywords" content="admin templates, bootstrap admin templates, bootstrap 4, dashboard, dashboard templets, sass admin templets, html admin templates, responsive, bootstrap admin templates free download,premium bootstrap admin templates, datta able, datta able bootstrap admin template">
    <meta name="author" content="Codedthemes" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon icon -->
    {{--<link rel="icon" href="http://html.codedthemes.com/datta-able/bootstrap/assets/images/favicon.ico" type="image/x-icon">--}}
    <link rel="icon" href="{{asset('uploads/Settings/thumbnail/'.$site_data->fav_icon)}}" type="image/gif" sizes="16x16">
    <!-- fontawesome icon -->

    <link rel="stylesheet" href="{{asset('resources/super-admin/fonts/fontawesome-5.6.3/css/all.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- animation css -->
    <link rel="stylesheet" href="{{asset('resources/super-admin/plugins/animation/css/animate.min.css')}}">
    <!-- notification css -->
    <link rel="stylesheet" href="{{asset('resources/super-admin/plugins/notification/css/notification.min.css')}}">
    <!-- vendor css -->
    <link rel="stylesheet" href="{{asset('resources/super-admin/css/style.css')}}">
    <!-- Tags Inputs -->
    <link href="{{asset('resources/super-admin/plugins/tagsinput/jquery.tagsinput.css')}}" rel="stylesheet">
    <link href="{{asset('resources/super-admin/plugins/parsley/parsley.css')}}" rel="stylesheet">
    <link href="{{asset('resources/super-admin/css/ekko-lightbox.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('resources/super-admin/plugins/bootstrap-datetimepicker/css/bootstrap-datepicker3.min.css')}}">
    <!-- data tables css -->
    <link rel="stylesheet" href="{{asset('resources/super-admin/plugins/data-tables/css/datatables.min.css')}}">
    <link rel="stylesheet" href="{{asset('resources/super-admin/css/layout-fix.css')}}">
    <link rel="stylesheet" href="{{asset('resources/super-admin/css/ui-polish.css')}}">
    <script>
        (function () {
            try {
                var collapsed = localStorage.getItem('rb_sidebar_collapsed');
                if (collapsed === '1') {
                    document.documentElement.classList.add('rb-sidebar-collapsed-init');
                }
            } catch (e) {}
        })();
    </script>

</head>
