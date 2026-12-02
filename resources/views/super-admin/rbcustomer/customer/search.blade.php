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
                                <h5 class="m-b-10">Client Search</h5>
                            </div>
                            <div class="button-card text-right">
                                <a href="{{ route('clients.create') }}" class="btn btn-success">
                                    <i class="fas fa-user-plus"></i> Add New Client
                                </a>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}"><i class="feather icon-home"></i></a></li>
                                <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('list.clients') }}">Clients</a></li>
                                <li class="breadcrumb-item active">Client Search</li>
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
                                                value="{{ $keyword }}"
                                                placeholder="Search by name or phone..." autofocus required>
                                        </div>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-search"></i> Search
                                        </button>
                                    </form>
                                </div>
                            </div>

                            @if($keyword !== null && $keyword !== '')
                                @if($search_result->count() > 0)
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Results for &ldquo;{{ $keyword }}&rdquo;</h5>
                                            <span class="search-group-count">{{ $search_result->count() }} found</span>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Client Name</th>
                                                            <th>Last Received Service</th>
                                                            <th>Last Received Date</th>
                                                            <th>History</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($search_result as $k => $result)
                                                        <tr id="{{ $result->id }}">
                                                            <td>{{ $k + 1 }}</td>
                                                            <td>
                                                                <span class="client-search-name">{{ $result->name }}</span>
                                                                @if($result->phone)
                                                                    <small class="d-block text-muted">{{ $result->phone }}</small>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($result->service_sub_categories)
                                                                    @foreach(explode(';', $result->service_sub_categories) as $sub_cat_info)
                                                                        @if(trim($sub_cat_info) !== '')
                                                                            <span class="label theme-bg2 text-white f-12 d-inline-block mb-1">{{ trim($sub_cat_info) }}</span>
                                                                        @endif
                                                                    @endforeach
                                                                @else
                                                                    <span class="text-muted">—</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($result->received_date)
                                                                    <span class="text-muted">{{ date('d M, Y', strtotime($result->received_date)) }}</span>
                                                                @else
                                                                    <span class="text-muted">—</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('clients.search.history', $result->id) }}" class="btn btn-sm btn-outline-primary">
                                                                    <i class="fas fa-history"></i> See All
                                                                </a>
                                                            </td>
                                                            <td>
                                                                <div class="table-actions">
                                                                    <a href="{{ route('reservation.edit', $result->id) }}" class="btn btn-sm btn-warning" title="Book Appointment">
                                                                        <i class="fas fa-calendar-plus"></i> Book
                                                                    </a>
                                                                    <a href="{{ route('clients.edit', $result->id) }}" class="btn btn-sm btn-info" title="Get Service">
                                                                        <i class="fas fa-wifi"></i> Service
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="card">
                                        <div class="card-body client-search-empty">
                                            <span class="client-search-empty-icon"><i class="fas fa-user-slash"></i></span>
                                            <h5>No client found for &ldquo;{{ $keyword }}&rdquo;</h5>
                                            <p>Try a different name or phone number, or add a new client.</p>
                                            <a href="{{ route('clients.create') }}" class="btn btn-success">
                                                <i class="fas fa-user-plus"></i> Add New Client
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            @endif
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
