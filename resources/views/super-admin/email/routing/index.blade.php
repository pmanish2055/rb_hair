@extends('layouts.super-admin.layouts')
@section('content')
    <section class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10">Email Service Routing</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('site-setting.edit',1)}}">Site Settings</a></li>
                                        <li class="breadcrumb-item"><a href="{{route('email-account.index')}}">Email Settings</a></li>
                                        <li class="breadcrumb-item active">Service Routing</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="main-body">
                        <div class="page-wrapper">
                            <div class="row">
                                <div class="col-sm-12">
                                    <form method="post" action="{{route('email-routing.update')}}" autocomplete="off">
                                        {!! csrf_field() !!}
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Which Account Sends Which Email?</h5>
                                                <small class="text-muted d-block mt-1">Assign an account per service, or leave “Default account” to use the default sender (or .env settings when no account exists). The same account can serve many services.</small>
                                            </div>
                                            <div class="card-block">
                                                @if($accounts->isEmpty())
                                                    <div class="alert alert-warning mb-0">
                                                        No email accounts configured yet — all services currently fall back to the .env mail settings.
                                                        <a href="{{route('email-account.create')}}">Add your first account</a>.
                                                    </div>
                                                @endif
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:38%;">Email Service</th>
                                                                <th>Send Using Account</th>
                                                                <th>Template</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($services as $serviceKey => $service)
                                                            <tr>
                                                                <td>
                                                                    <strong>{{ $service['label'] ?? $serviceKey }}</strong>
                                                                    @if(!empty($service['description']))
                                                                        <div><small class="text-muted">{{ $service['description'] }}</small></div>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <select class="form-control" name="routes[{{ $serviceKey }}]">
                                                                        <option value="">Default account</option>
                                                                        @foreach($accounts as $acc)
                                                                            <option value="{{ $acc->id }}" {{ (int) ($routes[$serviceKey] ?? 0) === (int) $acc->id ? 'selected' : '' }}>
                                                                                {{ $acc->label }} ({{ $acc->email_address }}){{ $acc->status !== 'active' ? ' — Inactive' : '' }}{{ $acc->is_default ? ' — Default' : '' }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                    <span class="text-danger">{{ $errors->first('routes.' . $serviceKey) }}</span>
                                                                </td>
                                                                <td>
                                                                    @if(array_key_exists($serviceKey, $templates))
                                                                        @if($templates[$serviceKey])
                                                                            <span class="badge badge-success">Template enabled</span>
                                                                        @else
                                                                            <span class="badge badge-secondary">Template off — standard email</span>
                                                                        @endif
                                                                    @else
                                                                        <span class="text-muted">Standard email</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Save Routing</button>
                                                <a href="{{route('email-account.index')}}" class="btn btn-outline-secondary">Back to Accounts</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@stop
