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
                                        <h5 class="m-b-10">Notices</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Notices</a></li>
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
                                            <h5>Notice Ribbon Items</h5>
                                            <small class="text-muted d-block mt-1">These notices appear in the ribbon above the website navigation bar and rotate automatically.</small>
                                        </div>
                                        <div class="button-card text-right ">
                                            <a href="{{route('notice.create')}}"><button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Add Notice</button></a>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover todo-list ui-sortable">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Notice</th>
                                                            <th>Link</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $orders =''; $table='notices'; ?>
                                                    @forelse($notices as $k=>$notice)
                                                        <?php $orders .= $notice->order . ','; ?>
                                                    <tr id="{{$notice->id}}">
                                                        <td>{{$k+1}}</td>
                                                        <td><h6 class="mb-1">{{ $notice->title }}</h6></td>
                                                        <td>@if($notice->link)<a href="{{ $notice->link }}" target="_blank">{{ \Illuminate\Support\Str::limit($notice->link, 40) }}</a>@else<span class="text-muted">—</span>@endif</td>
                                                        <td>@if($notice->status=='active')<a href="#!" class="label theme-bg text-white f-12">Active</a>@else<a href="#!" class="label theme-bg2 text-white f-12">Inactive</a>@endif</td>
                                                        <td>
                                                            <a href="{{route('notice.edit',$notice->id)}}" ><i class="fas fa-edit"></i></a>
                                                            <i class="fas fa-trash" data-toggle="modal" data-target="#deleteNoticeModal-{{$k}}" style="cursor:pointer;"></i>
                                                            <div class="modal fade" id="deleteNoticeModal-{{$k}}" tabindex="-1" role="dialog">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title">Confirm Delete</h4>
                                                                        </div>
                                                                        <div class="modal-body">Are you sure you want to delete this notice?</div>
                                                                        <div class="modal-footer">
                                                                            <a href="{{route('notice.destroy',$notice->id)}}" class="btn btn-danger">Delete</a>
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr><td colspan="5" class="text-center text-muted">No notices yet. Add one to show in the top ribbon.</td></tr>
                                                    @endforelse
                                                    </tbody>
                                                </table>
                                                <div class="mt-3 d-flex justify-content-end">
                                                    <ul class="pagination">
                                                        {!! $notices->render() !!}
                                                    </ul>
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
        </div>
    </section>
@stop
@section('page-specific-scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#sortable').tableDnD({
                onDrop: function (table, row) {
                    $.ajax({method:'POST',url:'{{route('ajax.sortable')}}',data:{ids_order: $.tableDnD.serialize(), orders: '<?php echo $orders; ?>', table: '<?php echo $table; ?>', _token: '{!! csrf_token() !!}'}});
                }
            });
        });
    </script>
@endsection
