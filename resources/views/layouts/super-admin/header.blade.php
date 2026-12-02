<!-- [ Header ] start -->
<header class="navbar pcoded-header navbar-expand-lg admin-topbar">
    <div class="m-header">
        <a class="mobile-menu" id="mobile-collapse1" href="javascript:"><span></span></a>
        <a href="{{route('superadmin.dashboard')}}" class="b-brand">
            <div class="b-bg"><i class="fas fa-user-shield"></i></div>
            <span class="b-title">RB Admin</span>
        </a>
    </div>

    <div class="admin-topbar-left">
        <a href="javascript:" class="topbar-icon-btn desktop-only" id="desktop-sidebar-toggle" title="Toggle sidebar" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </a>
        <a class="mobile-menu topbar-icon-btn" id="mobile-header" href="javascript:">
            <i class="fas fa-ellipsis-h"></i>
        </a>
        <div class="topbar-context d-none d-md-flex">
            <span class="topbar-context-title">Admin Dashboard</span>
            <span class="topbar-context-sub">Manage your workspace</span>
        </div>
    </div>

    <div class="collapse navbar-collapse admin-topbar-collapse">
        <ul class="navbar-nav ml-auto align-items-center topbar-right">
            @php
                $searchSegment = Request::segment(2);
                $moduleSearchRoute = $searchSegment && \Illuminate\Support\Facades\Route::has($searchSegment . '.search') ? $searchSegment . '.search' : null;
                $searchAction = $moduleSearchRoute ? route($moduleSearchRoute) : route('superadmin.search');
                $searchPlaceholder = $moduleSearchRoute ? 'Search this module...' : 'Search everything...';
            @endphp
            <li class="nav-item topbar-search-item">
                <form method="get" action="{{ $searchAction }}" autocomplete="off" class="topbar-search">
                    <i class="fas fa-search topbar-search-icon"></i>
                    <input type="text" name="key" class="form-control" placeholder="{{ $searchPlaceholder }}" value="{{request('key')}}" required>
                    <button type="submit" class="topbar-search-submit" aria-label="Search"><i class="fas fa-arrow-right"></i></button>
                </form>
            </li>

            <li class="nav-item dropdown drp-user topbar-user-item">
                <a href="javascript:" class="topbar-user-toggle dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="topbar-avatar">
                        @if(Auth::user()->role=='superadmin')
                            <img src="{{asset('resources/super-admin/images/user/avatar-1.jpg')}}" alt="User">
                        @else
                            <img src="{{asset('uploads/User/thumbnail/'.Auth::user()->image)}}" alt="User">
                        @endif
                    </span>
                    <span class="topbar-user-meta d-none d-lg-flex">
                        <span class="topbar-user-name">{{Auth::user()->name}}</span>
                        <span class="topbar-user-role">{{ucfirst(Auth::user()->role)}}</span>
                    </span>
                    <i class="fas fa-chevron-down topbar-user-caret"></i>
                </a>

                <div class="dropdown-menu dropdown-menu-right topbar-user-dropdown">
                    <div class="topbar-user-card">
                        <span class="topbar-user-card-avatar">
                            @if(Auth::user()->role=='superadmin')
                                <img src="{{asset('resources/super-admin/images/user/avatar-1.jpg')}}" alt="User">
                            @else
                                <img src="{{asset('uploads/User/thumbnail/'.Auth::user()->image)}}" alt="User">
                            @endif
                        </span>
                        <div class="topbar-user-card-info">
                            <div class="topbar-user-card-name">{{Auth::user()->name}}</div>
                            <div class="topbar-user-card-role">{{ucfirst(Auth::user()->role)}}@if(Auth::user()->role=='others' && !empty(Auth::user()->branch)) · {{Auth::user()->branch}}@endif</div>
                        </div>
                    </div>
                    <div class="topbar-user-menu">
                        @if(Auth::user()->role=='superadmin' || Auth::user()->role=='moderator')
                        <a href="{{route('site-setting.edit',1)}}" class="topbar-user-menu-item"><i class="fas fa-sliders-h"></i><span>Site Settings</span></a>
                        @endif
                        <a href="{{route('user.change-password-form')}}" class="topbar-user-menu-item"><i class="fas fa-key"></i><span>Change Password</span></a>
                        <a href="{{route('home.index')}}" target="_blank" class="topbar-user-menu-item"><i class="fas fa-external-link-alt"></i><span>Visit Site</span></a>
                        <div class="topbar-user-menu-divider"></div>
                        <a href="{{route('superadmin.logout')}}" class="topbar-user-menu-item is-danger"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</header>
<!-- [ Header ] end -->
