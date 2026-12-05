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
                                    <h5 class="m-b-10">Phorest API Setup</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                    <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:">Phorest API</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                @if(session()->has('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif

                <form method="post" action="{{ route('phorest-setting.update') }}" autocomplete="off">
                    {!! csrf_field() !!}
                    <div class="main-body">
                        <div class="page-wrapper">
                            <div class="row">
                                <div class="col-sm-8">
                                    <div class="card">
                                        <div class="card-header"><h5>Phorest API Credentials</h5></div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label><input type="checkbox" name="enabled" value="1" {{ $setting->enabled ? 'checked' : '' }}> Enable Phorest booking sync</label>
                                                <small class="form-text text-muted">When enabled, new website bookings will attempt to sync client/booking to Phorest.</small>
                                            </div>
                                            <div class="form-group">
                                                <label>Phorest API Base URL</label>
                                                <input type="text" class="form-control" name="base_url" value="{{ old('base_url', $setting->base_url ?: config('phorest.base_url')) }}" placeholder="https://api-gateway-eu.phorest.com/third-party-api-server/api">
                                            </div>
                                            <div class="form-group">
                                                <label>Business ID</label>
                                                <input type="text" class="form-control" name="business_id" value="{{ old('business_id', $setting->business_id) }}" placeholder="Phorest Business ID">
                                            </div>
                                            <div class="form-group">
                                                <label>Branch ID</label>
                                                <input type="text" class="form-control" name="branch_id" value="{{ old('branch_id', $setting->branch_id) }}" placeholder="Phorest Branch ID">
                                            </div>
                                            <div class="form-group">
                                                <label>Username</label>
                                                <input type="text" class="form-control" name="username" value="{{ old('username', $setting->username) }}" placeholder="Phorest API Username">
                                            </div>
                                            <div class="form-group">
                                                <label>Password</label>
                                                <input type="password" class="form-control" name="password" value="{{ old('password', $setting->password) }}" placeholder="Phorest API Password">
                                            </div>
                                            <div class="form-group">
                                                <label><input type="checkbox" name="fail_open" value="1" {{ $setting->fail_open ? 'checked' : '' }}> Fail open</label>
                                                <small class="form-text text-muted">If Phorest sync fails, keep the local website booking and log the error (recommended).</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="card">
                                        <div class="card-header"><h5>Actions</h5></div>
                                        <div class="card-body">
                                            <button type="submit" class="btn btn-primary">Save Settings</button>
                                            <a href="{{ route('phorest-setting.test') }}" class="btn btn-outline-primary ml-2">Test Connection</a>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header"><h5>Status</h5></div>
                                        <div class="card-body">
                                            <p><strong>Enabled:</strong> {{ $setting->enabled ? 'Yes' : 'No' }}</p>
                                            <p><strong>Last test:</strong> {{ $setting->last_tested_at ?: 'Never' }}</p>
                                            <p><strong>Message:</strong><br>{{ $setting->last_test_message ?: '—' }}</p>
                                            <hr>
                                            <p class="mb-1"><strong>Booking sync behavior</strong></p>
                                            <p class="text-muted small mb-0">On each website booking, the system saves the local booking first. If Phorest is enabled and configured, it then tries to find/create the client in Phorest and create a booking. If Phorest staff/service IDs are not mapped, the client is synced and the booking sync is logged as partial (no local booking is lost).</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
