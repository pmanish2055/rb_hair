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
                                <h5 class="m-b-10">Roles & Permissions</h5>
                            </div>
                            <div class="button-card text-right">
                                <a href="{{ route('role.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add Role
                                </a>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}"><i class="feather icon-home"></i></a></li>
                                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">Roles & Permissions</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="main-body">
                <div class="page-wrapper">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>All Roles</h5>
                                </div>
                                <div class="card-block">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.N.</th>
                                                    <th>Name</th>
                                                    <th>Slug</th>
                                                    <th>Users</th>
                                                    <th>Description</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($roles as $k => $role)
                                                <tr>
                                                    <td>{{ $k + 1 }}</td>
                                                    <td><strong>{{ $role->name }}</strong></td>
                                                    <td><span class="label theme-bg text-white f-12">{{ $role->slug }}</span></td>
                                                    <td>{{ $role->users_count }}</td>
                                                    <td>{{ $role->description }}</td>
                                                    <td>
                                                        <div class="table-actions">
                                                            <a href="{{ route('role.edit', $role->id) }}" class="btn btn-sm btn-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                                            @if(!in_array($role->slug, ['superadmin','moderator','others']))
                                                            <a href="{{ route('role.destroy', $role->id) }}" class="btn btn-sm btn-danger confirm-delete" title="Delete"><i class="fas fa-trash-alt"></i></a>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@stop
