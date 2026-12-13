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
                                        <h5 class="m-b-10">Hero Section</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Hero Section</a></li>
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
                                            <h5>Hero Section Slides</h5>
                                        </div>
                                        <div class="button-card text-right ">
                                            <a href="{{route('banner.create')}}"><button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Add Slide</button></a>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover todo-list ui-sortable">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Title</th>
                                                            <th>Image</th>
                                                            <th>Show On</th>
                                                            <th>Created</th>
                                                            <th>Updated</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $orders =''; $table='banners'; ?>
                                                    @foreach($banners as $k=>$banner)
                                                        <?php $orders .= $banner->order . ',';
                                                        ?>
                                                    <tr id="{{$banner->id}}">
                                                        <td>{{$k+1}}</td>
                                                        <td>
                                                            <h6 class="mb-1">{{$banner->title}}</h6>
                                                        </td>
                                                        <td>
                                                            @if(($banner->media_type ?? 'image') === 'video' && !empty($banner->video))
                                                                <div style="width:96px;">
                                                                    <div style="position:relative; width:96px; height:58px; border-radius:6px; overflow:hidden; background:#111;">
                                                                        @if(!empty($banner->image))
                                                                            <img src="{{asset('uploads/Banner/thumbnail/'.$banner->image)}}" alt="Poster" style="width:100%;height:100%;object-fit:cover;opacity:.85;">
                                                                        @endif
                                                                        <span style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;">
                                                                            <i class="fas fa-play-circle"></i>
                                                                        </span>
                                                                    </div>
                                                                    <span class="badge badge-primary mt-1">Video</span>
                                                                </div>
                                                            @else
                                                                <div class="image-trap">
                                                                    @if(!empty($banner->image))
                                                                        <a href="{{asset('uploads/Banner/thumbnail/'.$banner->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                            <img class="" style="width:70px;" src="{{asset('uploads/Banner/thumbnail/'.$banner->image)}}" alt="Banner image">
                                                                            <div class="g-title">
                                                                                <i class="fa fa-search"></i>
                                                                            </div>
                                                                        </a>
                                                                    @else
                                                                        <span class="text-muted small">No image</span>
                                                                    @endif
                                                                </div>
                                                                <span class="badge badge-light mt-1">Image</span>
                                                            @endif
                                                        </td>
                                                        <td><span class="label theme-bg2 text-white f-12">{{ $banner->display_location_text }}</span></td>
                                                        <td>
                                                            <h6 class="text-muted">{{date('d M Y', strtotime($banner->created_at))}}</h6>
                                                        </td>
                                                        <td>
                                                            <h6 class="text-muted">{{date('d M Y', strtotime($banner->updated_at))}}</h6>
                                                        </td>
                                                        <td>@if($banner->status=='active')<a href="#!" class="label theme-bg text-white f-12">Active</a>@else<a href="#!" class="label theme-bg2 text-white f-12">Inactive</a>@endif</td>
                                                        <td><a href="{{route('banner.edit',$banner->id)}}" ><i class="fas fa-edit"></i></a> <i class="fas fa-trash" data-toggle="modal" data-target="#deleteModal-{{$k}}"></i>
                                                            <!-- delete -->
                                                            <div class="modal fade" id="deleteModal-{{$k}}" tabindex="-1" role="dialog">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            Are you sure you want to delete <b>{{$banner->name}}</b>?</div>
                                                                        <div class="modal-footer">
                                                                            <a href="{{route('banner.destroy',$banner->id)}}" class="btn btn-danger">Delete</a>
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
                                                        {!! $banners->render() !!}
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