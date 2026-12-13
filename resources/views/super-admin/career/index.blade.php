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
                                        <h5 class="m-b-10"></h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Careers</a></li>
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
                                <!-- [ configuration table ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Career List</h5>
                                        </div>
                                        <div class="button-card text-right ">
                                            <a href="{{route('career-cat.index')}}"><button type="button" class="btn btn-success">Career Category</button></a>
                                            <a href="{{route('career-applications.index')}}"><button type="button" class="btn btn-outline-primary"><i class="fas fa-user-check"></i> Applications</button></a>
                                            <a href="{{route('career.create')}}"><button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Add Career</button></a>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover todo-list ui-sortable">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Title</th>
                                                            <th>Type</th>
                                                            <th>Deadline</th>
                                                            {{-- <th>Updated</th> --}}
                                                            {{-- <th>Image</th> --}}
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $orders =''; $table='careers'; ?>
                                                    @foreach($careers as $k=>$career)
                                                        <?php $orders .= $career->order . ','; ?>
                                                    <tr class="unread" id="{{$career->id}}">
                                                        <td>{{$k+1}}</td>
                                                        <td>
                                                            <h6 class="mb-1">{{$career->title}}</h6>
                                                        </td>
                                                        <td>{{$career->career_category->title}}</td>
                                                        <td>
                                                            <h6 class="text-muted">{{date('d M Y', strtotime($career->deadline))}}</h6>
                                                        </td>
                                                        {{-- <td>
                                                            <h6 class="text-muted">{{date('d M Y', strtotime($career->updated_at))}}</h6>
                                                        </td>
                                                        <td>
                                                            <div class="image-trap">
                                                                <a href="{{asset('uploads/Career/thumbnail/'.$career->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                    <img class="" style="width:70px;" src="{{asset('uploads/Career/thumbnail/'.$career->image)}}" alt="activity-user">
                                                                    <div class="g-title">
                                                                        <i class="fa fa-search"></i>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </td> --}}
                                                        <td>@if($career->status=='active')<a href="#!" class="label theme-bg text-white f-12">Active</a>@else<a href="#!" class="label theme-bg2 text-white f-12">Inactive</a>@endif</td>
                                                        <td><a href="{{route('career.edit',$career->id)}}" ><i class="fas fa-edit"></i></a> <i class="fas fa-trash" data-toggle="modal" data-target="#deleteModal-{{$k}}"></i>
                                                            <!-- delete -->
                                                            <div class="modal fade" id="deleteModal-{{$k}}" tabindex="-1" role="dialog">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            Are you sure you want to delete <b>{{$career->title}}</b>?</div>
                                                                        <div class="modal-footer">
                                                                            <a href="{{route('career.destroy',$career->id)}}" class="btn btn-danger">Delete</a>
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                   </tbody>
                                                </table>
                                                <div class="mt-3 d-flex justify-content-end">
                                                    <ul class="pagination">
                                                        {!! $careers->render() !!}
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- [ configuration table ] end -->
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
//            alert($.tableDnD.serialize());
                    $.ajax({method:'POST',url:'{{route('ajax.sortable')}}',data:{ids_order: $.tableDnD.serialize(), orders: '<?php echo $orders; ?>', table: '<?php echo $table; ?>', _token: '{!! csrf_token() !!}'}});
                }
            });
        });
    </script>
@endsection