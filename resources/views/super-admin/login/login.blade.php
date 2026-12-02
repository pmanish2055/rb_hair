<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from html.codedthemes.com/datta-able/bootstrap/box/auth-signin.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 24 Dec 2018 06:31:39 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
<head>
    <title>Admin - {{SITE_META_TITLE}}</title>
    <!-- HTML5 Shim and Respond.js IE10 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 10]>
		<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
		<script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
		<![endif]-->
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Datta Able Bootstrap admin template made using Bootstrap 4 and it has huge amount of ready made feature, UI components, pages which completely fulfills any dashboard needs." />
    <meta name="keywords" content="admin templates, bootstrap admin templates, bootstrap 4, dashboard, dashboard templets, sass admin templets, html admin templates, responsive, bootstrap admin templates free download,premium bootstrap admin templates, datta able, datta able bootstrap admin template">
    <meta name="author" content="Codedthemes" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon icon -->
    {{--<link rel="icon" href="http://html.codedthemes.com/datta-able/bootstrap/assets/images/favicon.ico" type="image/x-icon">--}}
    <link rel="icon" href="{{asset('resources/front-end/images/logo.png')}}" type="image/gif" sizes="16x16">
    <!-- fontawesome icon -->
    <link rel="stylesheet" href="{{asset('resources/super-admin/fonts/fontawesome/css/fontawesome-all.min.css')}}">
    <!-- animation css -->
    <link rel="stylesheet" href="{{asset('resources/super-admin/plugins/animation/css/animate.min.css')}}">
    <!-- vendor css -->
    <link rel="stylesheet" href="{{asset('resources/super-admin/css/style.css')}}">

</head>

<body class="container box-layout">
    <div class="auth-wrapper">
        <div class="auth-content">
            <div class="auth-bg">
                <span class="r"></span>
                <span class="r s"></span>
                <span class="r s"></span>
                <span class="r"></span>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="feather icon-unlock auth-icon"></i>
                    </div>
                    <form id="sign_in" method="POST" action="{{route('superadmin.login')}}">

                        {!! csrf_field() !!}
                    <h3 class="mb-4">Login</h3>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Username" name="username" id="username" value="{{old('username')}}" autofocus>
                    </div>
                        @if ($errors->has('username'))
                            <span class="help-block">
                            <p style="color:red">{{ $errors->first('username') }}</p>
                        </span>
                        @endif
                    <div class="input-group mb-4">
                        <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                    </div>
                        @if ($errors->has('password'))
                            <span class="help-block">
                            <p style="color:red">{{ $errors->first('password') }}</p>
                        </span>
                        @endif
                    <div class="form-group text-left">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="remember">Remember Me</label>
                        </div>
                    </div>
                   <button class="btn btn-primary shadow-2 mb-4" type="submit">Login</button>
                    {{--<p class="mb-2 text-muted">Forgot password? <a href="auth-reset-password.html">Reset</a></p>--}}
                    {{--<p class="mb-0 text-muted">Don’t have an account? <a href="auth-signup.html">Signup</a></p>--}}
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Required Js -->
    <script src="{{asset('resources/super-admin/js/vendor-all.min.js')}}"></script>
    <script src="{{asset('resources/super-admin/plugins/bootstrap/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('resources/super-admin/js/pcoded.min.js')}}"></script>

</body>

<!-- Mirrored from html.codedthemes.com/datta-able/bootstrap/box/auth-signin.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 24 Dec 2018 06:31:39 GMT -->
</html>
