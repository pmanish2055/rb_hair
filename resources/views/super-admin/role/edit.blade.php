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
                            <div class="page-header-title"><h5 class="m-b-10">Edit Role</h5></div>
                            <div class="button-card text-right">
                                <a href="{{ route('role.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Role List</a>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}"><i class="feather icon-home"></i></a></li>
                                <li class="breadcrumb-item"><a href="{{ route('role.index') }}">Roles</a></li>
                                <li class="breadcrumb-item active">Edit Role</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <form method="post" action="{{ route('role.update', $role->id) }}">
                {!! csrf_field() !!}
                @include('super-admin.role.form')
                <div class="ui-form-actions">
                    <button type="submit" class="btn btn-primary"><i class="feather icon-save"></i> Update Role</button>
                    <a href="{{ route('role.index') }}" class="btn btn-secondary ui-cancel-btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
</section>
@stop
