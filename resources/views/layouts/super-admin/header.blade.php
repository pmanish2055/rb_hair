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

            @php
                $bellBookings = collect();
                $bellApplications = collect();
                try {
                    if (\Illuminate\Support\Facades\Schema::hasTable('reservations')) {
                        $bellBookings = \App\Models\Model\SuperAdmin\Reservation\Reservation::where('is_approved', '!=', 'yes')
                            ->orderByDesc('created_at')->limit(10)->get();
                    }
                } catch (\Throwable $e) {
                    $bellBookings = collect();
                }
                try {
                    if (\Illuminate\Support\Facades\Schema::hasTable('career_applications')) {
                        $bellApplications = \App\Models\Model\SuperAdmin\Career\CareerApplication::orderByDesc('created_at')->limit(10)->get();
                    }
                } catch (\Throwable $e) {
                    $bellApplications = collect();
                }
                $bellCount = $bellBookings->count() + $bellApplications->count();
            @endphp
            <li class="nav-item dropdown">
                <a href="javascript:" class="topbar-icon-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Notifications">
                    <i class="fas fa-bell"></i>
                    @if($bellCount > 0)
                        <span class="badge badge-danger" style="position:absolute;top:2px;right:2px;font-size:10px;padding:2px 6px;border-radius:10px;">{{ $bellCount > 99 ? '99+' : $bellCount }}</span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-right" style="min-width:340px;max-width:92vw;">
                    <h6 class="dropdown-header">Notifications</h6>
                    @if($bellBookings->isNotEmpty())
                        <h6 class="dropdown-header text-muted" style="font-size:10px;text-transform:uppercase;letter-spacing:.08em;">Pending bookings</h6>
                        @foreach($bellBookings as $bellBooking)
                            <a class="dropdown-item" href="{{ route('staff-reservation') }}#{{ $bellBooking->id ? 'booking-' . $bellBooking->id : '' }}" title="Open booking calendar">
                                <i class="fas fa-calendar-check text-primary mr-2"></i>
                                <strong>{{ $bellBooking->name ?: ('Booking #' . $bellBooking->id) }}</strong>
                                <span class="d-block text-muted" style="font-size:12px;">{{ $bellBooking->booking_date ? date('d M Y', strtotime($bellBooking->booking_date)) : '' }}{{ $bellBooking->booking_time ? ' · ' . date('g:i A', strtotime($bellBooking->booking_time)) : '' }}{{ $bellBooking->categories ? ' · ' . \Illuminate\Support\Str::limit($bellBooking->categories, 40) : '' }}</span>
                                <span class="d-block text-muted" style="font-size:11px;">{{ $bellBooking->created_at ? $bellBooking->created_at->diffForHumans() : '' }} · Payment: {{ ($bellBooking->payment_status ?? '') === 'paid' ? 'Paid' : 'Unpaid' }}</span>
                            </a>
                        @endforeach
                        <div class="dropdown-divider"></div>
                    @endif
                    @if($bellApplications->isNotEmpty())
                        <h6 class="dropdown-header text-muted" style="font-size:10px;text-transform:uppercase;letter-spacing:.08em;">Career applications</h6>
                        @foreach($bellApplications as $bellApp)
                            <a class="dropdown-item" href="{{ route('career-applications.index') }}" title="Open career applications">
                                <i class="fas fa-briefcase text-success mr-2"></i>
                                <strong>{{ $bellApp->name ?: 'Applicant' }}</strong>
                                <span class="d-block text-muted" style="font-size:12px;">New application{{ $bellApp->created_at ? ' · ' . $bellApp->created_at->diffForHumans() : '' }}</span>
                            </a>
                        @endforeach
                        <div class="dropdown-divider"></div>
                    @endif
                    @if($bellCount === 0)
                        <span class="dropdown-item-text text-muted">No new notifications</span>
                    @else
                        <a class="dropdown-item text-center" href="{{ route('staff-reservation') }}">View booking calendar</a>
                        <a class="dropdown-item text-center" href="{{ route('career-applications.index') }}">View career applications</a>
                    @endif
                </div>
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
