<body class="box-layout">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->

    <!-- [ navigation menu ] start -->
    <nav class="pcoded-navbar navbar-collapsed">
        <div class="navbar-wrapper">
            <div class="navbar-brand header-logo">
                <a href="{{route('superadmin.main')}}" class="b-brand">
                    <div class="b-bg">
                        <i class="fas fa-user"></i>
                    </div>
                    <span class="b-title">{{Auth::user()->name}}</span>
                </a>
                <a class="mobile-menu" id="mobile-collapse" href="javascript:"><span></span></a>
            </div>
            <div class="navbar-content scroll-div">
                <ul class="nav pcoded-inner-navbar">
                    <li class="nav-item pcoded-menu-caption">
                        <label>Navigation</label>
                    </li>

                {{--WEBSITE NAVIGATION--}}
                @if(Auth::user()->role=='superadmin' || Auth::user()->role=='moderator')    
                    <li data-username="Gallery Grid Masonry Advance" class="nav-item pcoded-hasmenu">
                        <a href="javascript:" class="nav-link"><span class="pcoded-micon"><i class="fa fa-globe"></i></span><span class="pcoded-mtext">Website</span></a>
                            <ul class="pcoded-submenu">
                                {{-- <li data-username="dashboard " class="nav-item pcoded-trigger">
                                    <a href="{{route('superadmin.dashboard')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-tachometer-alt"></i></span><span class="pcoded-mtext">Dashboard</span></a>

                                </li> --}}
                                
                                
                             
                                <li data-username="widget Statistic Data Table User card Chart" class="nav-item ">
                                    <a href="{{route('banner.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-stream"></i></span><span class="pcoded-mtext">Banners</span></a>

                                </li>
                                <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                                    <a href="{{route('albums.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-images"></i></span><span class="pcoded-mtext">Albums</span></a>
                                </li>
                                <li data-username="Gallery Grid Masonry Advance" class="nav-item pcoded-hasmenu">
                                    <a href="javascript:" class="nav-link"><span class="pcoded-micon"><i class="fa fa-star"></i></span><span class="pcoded-mtext">Services</span></a>
                                    <ul class="pcoded-submenu">
                                        <li class=""><a href="{{route('service.index')}}" class="">All Services</a></li>
                                        <li class=""><a href="{{route('service-category.index')}}" class="">Categories</a></li>
                                        {{-- <li class=""><a href="{{route('destination.index')}}" class="">Destinations</a></li> --}}
                                        {{--<li class=""><a href="{{route('book-date.index')}}" class="">Booking Date</a></li>--}}
                                    </ul>
                                </li>
                                
                                <li data-username="Gallery Grid Masonry Advance" class="nav-item pcoded-hasmenu">
                                    <a href="javascript:" class="nav-link"><span class="pcoded-micon"><i class="fa fa-check-square"></i></span><span class="pcoded-mtext">Products</span></a>
                                    <ul class="pcoded-submenu">
                                        <li class=""><a href="{{route('product.index')}}" class="">All Products</a></li>
                                        <li class=""><a href="{{route('product-category.index')}}" class="">Categories</a></li>
                                    </ul>
                                </li>
                                
                                <li data-username="Animations" class="nav-item"><a href="{{route('nav.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fa fa-list-ul"></i></span><span class="pcoded-mtext">Menus</span></a>
                                </li>
                                <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                                    <a href="{{route('career.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fa fa-asterisk"></i></span><span class="pcoded-mtext">Careers</span></a>
                                </li>
                                <!--<li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">-->
                                <!--    <a href="{{route('page.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-file"></i></span><span class="pcoded-mtext">Pages</span></a>-->

                                <!--</li>-->
                                <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                                    <a href="{{route('team.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-users"></i></span><span class="pcoded-mtext">Team / Staffs</span></a>

                                </li>
                                <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                                    <a href="{{route('testimonial.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-comments"></i></span><span class="pcoded-mtext">Testimonials</span></a>

                                </li>
                                <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                                    <a href="{{route('subscriber.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-comment-dots"></i></span><span class="pcoded-mtext">Subscribers</span></a>
                                </li>
                                <li data-username="File Upload" class="nav-item"><a href="{{route('seo.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fa fa-search"></i></span><span class="pcoded-mtext">SEO</span></a>
                                </li>
                                <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                                    <a href="{{route('site-setting.edit',1)}}" class="nav-link"><span class="pcoded-micon"><i class="icon fas fa-cogs"></i></span><span class="pcoded-mtext">Site Settings</span></a>
                                </li>
                            </ul>
                    </li>
                
                {{--SYSTEM NAVIGATION--}}

                    <li data-username="Gallery Grid Masonry Advance" class="nav-item pcoded-hasmenu">
                        <a href="javascript:" class="nav-link"><span class="pcoded-micon"><i class="fas fa-tablet-alt"></i></span><span class="pcoded-mtext">System</span></a>
                            <ul class="pcoded-submenu">
                                <li data-username="Vertical Horizontal Box Layout RTL fixed static Collapse menu color icon dark" class="nav-item ">
                                    <a href="{{route('user.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-users-cog"></i></span><span class="pcoded-mtext">Admin / Staff</span></a>
                                </li>
                                <li data-username="Vertical Horizontal Box Layout RTL fixed static Collapse menu color icon dark" class="nav-item ">
                                    <a href="{{route('superadmin.rbsystem.staff')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-users-cog"></i></span><span class="pcoded-mtext">Staff Details</span></a>
                                </li>
                              
                                <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                                <a href="{{route('superadmin.rbsystem.infography')}}" class="nav-link"><span class="pcoded-micon"><i class="icon fas fa-chart-line"></i></span><span class="pcoded-mtext">System Infography</span></a>
                                </li>
                            </ul>
                    </li>

                @endif  
                    {{--Customer NAVIGATION--}}

                    <!--<li data-username="Gallery Grid Masonry Advance" class="nav-item pcoded-hasmenu">
                        <a href="javascript:" class="nav-link"><span class="pcoded-micon"><i class="fas fa-users"></i></span><span class="pcoded-mtext">Clients</span></a>
                        <ul class="pcoded-submenu">-->
                            <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                                <a href="{{route('clients.home')}}" class="nav-link"><span class="pcoded-micon"><i class="icon fas fa-burn"></i></span><span class="pcoded-mtext">Search Clients</span></a>
                            </li>
                            {{-- <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                                <a href="{{route('offer.index')}}" class="nav-link"><span class="pcoded-micon"><i class="icon fas fa-envelope"></i></span><span class="pcoded-mtext">Offers Mail</span></a>
                            </li> --}}
                            
                            
                            <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                                <a href="{{route('list.clients')}}" class="nav-link"><span class="pcoded-micon"><i class="icon fas fa-list-alt"></i></span><span class="pcoded-mtext">List Of Clients</span></a>
                            </li>
                    <!--    </ul>-->
                    <!--</li>-->
                    <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                        <a href="{{route('reservation.index')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-newspaper"></i></span><span class="pcoded-mtext">Booking List</span><span class="pcoded-badge label label-info">{{\App\Helpers\TreeHelper::booking_count()}}</span></a>
                    </li>
                    <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                        <a href="{{route('staff-reservation')}}" class="nav-link"><span class="pcoded-micon"><i class="fas fa-user"></i></span><span class="pcoded-mtext">Staff Panel (Booking List)</span></a>
                    </li>
                     

                    <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                        <a href="{{route('superadmin.rbsystem.pickup')}}" class="nav-link"><span class="pcoded-micon"><i class="icon fas fa-hand-holding-usd"></i></span><span class="pcoded-mtext">Pick Up Data</span></a>
                    </li>
                    <li data-username="icons Feather Fontawsome flag material simple line themify" class="nav-item ">
                        <a href="{{route('time.index')}}" class="nav-link"><span class="pcoded-micon"><i class="icon fas fa-ban"></i></span><span class="pcoded-mtext">Disable Time</span></a>
                    </li> 
                    
    </ul>
</div>
</div>
</nav>
<!-- [ navigation menu ] end -->