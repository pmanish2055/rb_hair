@extends('layouts.super-admin.layouts')
@section('content')

<!-- [ Main Content ] start -->
<section class="pcoded-main-container">
<div class="pcoded-wrapper">
    <div class="pcoded-content">
        <div class="pcoded-inner-content">
            <!-- [ breadcrumb ] start -->
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h5 class="m-b-10">Search Clients</h5>
                            </div>
                            <div class="button-card text-right">
                                <a href="{{ route('reservation.create') }}" class="btn btn-warning">
                                    <i class="fas fa-book"></i> Add New Booking
                                </a>
                                <a href="{{ route('clients.create') }}" class="btn btn-success">
                                    <i class="fas fa-user-plus"></i> Add New Client
                                </a>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}"><i class="feather icon-home"></i></a></li>
                                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('list.clients') }}">Clients</a></li>
                                <li class="breadcrumb-item active">Search Clients</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ breadcrumb ] end -->
            <div class="main-body">
                <div class="page-wrapper">
                    <!-- [ Main Content ] start -->
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card client-search-panel">
                                <div class="card-header">
                                    <h5>Find a Client</h5>
                                </div>
                                <div class="card-body">
                                    <form method="post" action="{{ route('clients.search') }}" class="client-search-form no-form-actions">
                                        {!! csrf_field() !!}
                                        <div class="client-search-field">
                                            <i class="fas fa-search"></i>
                                            <input type="text" class="form-control" name="keywords"
                                                placeholder="Search by name or phone..." autofocus required>
                                        </div>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-search"></i> Search
                                        </button>
                                    </form>
                                    <p class="client-search-help">
                                        Search an existing client to view their appointment history, book a new appointment, or add a service.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Main Content ] end -->
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@stop
