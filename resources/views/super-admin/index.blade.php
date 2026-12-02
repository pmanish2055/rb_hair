@extends('layouts.super-admin.layouts')
@section('content')
<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="page-header">
                    <div class="page-block">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <div class="page-header-title">
                                    <h5 class="m-b-10">Dashboard</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                    <li class="breadcrumb-item"><a href="javascript:">Dashboard</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="main-body">
                    <div class="page-wrapper">
                        <div class="row">
                            <div class="col-sm-6 col-xl-4 mb-4">
                                <div class="card dash-stat-card mb-0">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <div class="stat-label">Banners</div>
                                                <div class="stat-value">{{$banners}}</div>
                                                <a href="{{route('banner.index')}}" class="stat-link mt-2">View details <i class="fas fa-arrow-right"></i></a>
                                            </div>
                                            <div class="stat-icon" style="background:#eff6ff;color:#2563eb;"><i class="fas fa-stream"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-4 mb-4">
                                <div class="card dash-stat-card mb-0">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <div class="stat-label">Our Team</div>
                                                <div class="stat-value">{{$team}}</div>
                                                <a href="{{route('team.index')}}" class="stat-link mt-2">View details <i class="fas fa-arrow-right"></i></a>
                                            </div>
                                            <div class="stat-icon" style="background:#ecfdf5;color:#16a34a;"><i class="fas fa-users"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-xl-4 mb-4">
                                <div class="card dash-stat-card mb-0">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <div class="stat-label">Testimonials</div>
                                                <div class="stat-value">{{$testimonials}}</div>
                                                <a href="{{route('testimonial.index')}}" class="stat-link mt-2">View details <i class="fas fa-arrow-right"></i></a>
                                            </div>
                                            <div class="stat-icon" style="background:#fff7ed;color:#d97706;"><i class="fas fa-comments"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if(Auth::user()->role=='superadmin')
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div>
                                            <h5 class="mb-1">Recent Users</h5>
                                            <small class="text-muted">Latest registered users and their status</small>
                                        </div>
                                        <a href="{{route('user.index')}}" class="btn btn-sm btn-primary"><i class="fas fa-users-cog"></i> Manage Users</a>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-hover mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>User</th>
                                                        <th>Role</th>
                                                        <th>Updated</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($users as $user)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <img class="rounded-circle mr-3" style="width:38px;height:38px;object-fit:cover;border:1px solid #e5e9f2;" src="{{asset('uploads/User/thumbnail/'.$user->image)}}" alt="{{$user->name}}">
                                                                <div><h6 class="mb-0">{{$user->name}}</h6></div>
                                                            </div>
                                                        </td>
                                                        <td class="text-muted">{{ucfirst($user->role)}}</td>
                                                        <td class="text-muted">{{date('d M Y', strtotime($user->updated_at))}}</td>
                                                        <td>
                                                            @if($user->status=='active')
                                                                <span class="label theme-bg">Active</span>
                                                            @else
                                                                <span class="label theme-bg2">Inactive</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr><td colspan="4" class="text-center text-muted py-4">No users found.</td></tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
