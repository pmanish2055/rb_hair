@extends('layouts.super-admin.layouts')
@section('content')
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
                                        <h5 class="m-b-10">List Of Clients</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('clients.home') }}">Home</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">All Clients</a></li>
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
                                 <!-- [ HTML5 Export button ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                                            <h5>All Clients</h5>
                                            <form method="get" action="{{ route('list.clients') }}" class="form-inline ml-auto" role="search">
                                                <input type="text" name="key" class="form-control mr-2" placeholder="Search name, phone or email..." value="{{ $keyword ?? '' }}" style="min-width:260px;">
                                                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Search</button>
                                                @if(!empty($keyword))
                                                    <a href="{{ route('list.clients') }}" class="btn btn-secondary btn-sm ml-2"><i class="fas fa-times"></i> Clear</a>
                                                @endif
                                            </form>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table class="table table-hover" style="width:100%">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Client Name</th>
                                                            <th>Phone Number</th>
                                                            <th>Email Address</th>
                                                            <th>Latest <br>Received Date</th>
                                                            <th>Information</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($teams as $k => $team)
                                                            <tr>
                                                                <td>{{ (method_exists($teams, 'currentPage') ? ($teams->currentPage() - 1) * $teams->perPage() : 0) + $k + 1 }}</td>
                                                                <td>
                                                                    <h6 class="mb-1">{{ $team->name }}</h6>
                                                                </td>
                                                                <td><h6 class="text-muted">{{ $team->phone }}</h6></td>
                                                                <td><h6 class="text-muted">{{ $team->email }}</h6></td>
                                                                <td>
                                                                    <h6 class="text-muted">{{ date('d M, Y', strtotime($team->received_date)) }}</h6>
                                                                </td>
                                                                
                                                                <td><a href="{{ route('clients.search.history', $team->id) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i> View Details</a></td>
                                                                <td>
                                                                    <a href="{{ route('clients.edit', $team->id) }}" class="btn btn-primary btn-sm">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                    </a>

                                                                <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal-{{$k}}">
                                                                    <i class="fas fa-trash"></i> Delete
                                                                </button>                                                                    <!-- delete -->
                                                                    <div class="modal fade" id="deleteModal-{{ $k }}" tabindex="-1" role="dialog">
                                                                        <div class="modal-dialog" role="document">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                                </div>
                                                                                <div class="modal-body">
                                                                                    Are you sure you want to delete <b>{{ $team->name }}</b>?
                                                                                </div>
                                                                                <div class="modal-footer">
                                                                                    <a href="{{ route('clients.destroy', $team->id) }}" class="btn btn-danger">Delete</a>
                                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td colspan="7" class="text-center text-muted py-4">No clients found{{ !empty($keyword) ? ' for "' . $keyword . '"' : '' }}.</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                            @if(method_exists($teams, 'hasPages') && $teams->hasPages())
                                                <div class="mt-3 d-flex justify-content-end">
                                                    {{ $teams->links() }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <!-- [ HTML5 Export button ] end -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@stop
