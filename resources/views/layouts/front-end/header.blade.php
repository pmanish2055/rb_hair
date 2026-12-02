<body class="">
    <div class="preloader">
        <div class="loader">
           <img class="rounded mx-auto d-block" src="https://images.assetsdelivery.com/compings_v2/bignoze/bignoze1610/bignoze161000004.jpg">
        </div>
    </div>
    <div id="main-wrapper">
        <div class="topbar">
            <div class="header11 po-relative">
                <div class="container">
                    <!-- Header 1 code -->
                    <nav class="navbar navbar-expand-lg h11-nav">
                        <a class="navbar-brand" href="{{route('home.index')}}"><img src="{{asset('uploads/Settings/thumbnail/'.$site_data->header_logo)}}" alt="RB" class="img-fluid logo-img" /></a>
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#header11" aria-expanded="false" aria-label="Toggle navigation"><span class="ti-menu"></span></button>
                        <div class="collapse navbar-collapse hover-dropdown flex-column" id="header11">
                            @if($site_data->tel_no)
                            <div class="ml-auto h11-topbar">
                                <ul class="list-inline ">
                                    <li><a  class="m-r-10 call"><b><i class="icon-Phone-2"></i> {{$site_data->tel_no}}</b></a></li>
                                </ul>
                            </div>
                            @endif
                            <?php
                                \App\Helpers\TreeHelper::$level = 0;
                                \App\Helpers\TreeHelper::$result = null;
                            ?>
                        {!! \App\Helpers\TreeHelper::mainMenu(1,'','navbar-nav ml-auto font-14','nav-item','nav-link')!!}
                        </div>
                    </nav>
                </div>
            </div>
        </div>
        <div class="page-wrapper">
            <div class="container-fluid">
