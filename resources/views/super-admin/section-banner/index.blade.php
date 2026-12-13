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
                                        <h5 class="m-b-10">Banners</h5>
                                    </div>
                                    <div class="button-card text-right">
                                        <a href="{{ route('section-banner.create') }}" class="btn btn-success">
                                            <i class="fas fa-plus"></i> Add Banner
                                        </a>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Banners</a></li>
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
                                            <h5>Banner List</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover todo-list ui-sortable">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Image</th>
                                                            <th>Title</th>
                                                            <th>Placement</th>
                                                            <th>Layout</th>
                                                            <th>Schedule</th>
                                                            <th>Button</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $orders = ''; $table = 'section_banners'; ?>
                                                    @forelse($banners as $k => $banner)
                                                        <?php $orders .= $banner->order . ','; ?>
                                                    <tr id="{{$banner->id}}">
                                                        <td>{{$k+1}}</td>
                                                        <td>
                                                            @if($banner->image)
                                                            <div class="image-trap">
                                                                <a href="{{asset('uploads/SectionBanner/thumbnail/'.$banner->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                    <img class="" style="width:96px;border-radius:8px;" src="{{asset('uploads/SectionBanner/thumbnail/'.$banner->image)}}" alt="{{ $banner->title }}" onerror="this.onerror=null;this.src='{{asset('uploads/SectionBanner/'.$banner->image)}}';">
                                                                    <div class="g-title">
                                                                        <i class="fa fa-search"></i>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                            @else
                                                                <span class="text-muted">No image</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <h6 class="mb-1">{{$banner->title}}</h6>
                                                            @if($banner->subtitle)
                                                                <small class="text-muted">{{ $banner->subtitle }}</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="label theme-bg2 text-white f-12">{{ $banner->placement_text }}</span>
                                                            @if($banner->zone)<div><small class="text-muted">{{ ucwords($banner->zone) }} of page</small></div>@endif
                                                        </td>
                                                        <td>
                                                            <span class="text-muted">{{ $banner->layout_text }}</span>
                                                            @if($banner->banner_width)<div><small class="text-muted">{{ ucwords(str_replace('_', ' ', $banner->banner_width)) }} width</small></div>@endif
                                                        </td>
                                                        <td>
                                                            @if($banner->start_date || $banner->end_date)
                                                                <small class="text-muted">
                                                                    {{ $banner->start_date ? \Illuminate\Support\Carbon::parse($banner->start_date)->format('d M Y') : 'Any time' }}
                                                                    &rarr;
                                                                    {{ $banner->end_date ? \Illuminate\Support\Carbon::parse($banner->end_date)->format('d M Y') : 'No end' }}
                                                                </small>
                                                                @if(!$banner->isCurrentlyLive())
                                                                    <div><span class="badge badge-warning">Scheduled</span></div>
                                                                @endif
                                                            @else
                                                                <span class="text-muted">Always</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($banner->button_text)
                                                                <span class="text-muted">{{ $banner->button_text }}</span>
                                                            @else
                                                                <span class="text-muted">—</span>
                                                            @endif
                                                        </td>
                                                        <td>@if($banner->status=='active')<a href="#!" class="label theme-bg text-white f-12">Active</a>@else<a href="#!" class="label theme-bg2 text-white f-12">Inactive</a>@endif</td>
                                                        <td>
                                                            <a href="{{route('section-banner.edit',$banner->id)}}" title="Edit"><i class="fas fa-edit"></i></a>
                                                            <i class="fas fa-trash" data-toggle="modal" data-target="#deleteModal-{{$k}}" title="Delete"></i>
                                                            <!-- delete -->
                                                            <div class="modal fade" id="deleteModal-{{$k}}" tabindex="-1" role="dialog">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            Are you sure you want to delete <b>{{$banner->title}}</b>?</div>
                                                                        <div class="modal-footer">
                                                                            <a href="{{route('section-banner.destroy',$banner->id)}}" class="btn btn-danger">Delete</a>
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="7" class="text-center text-muted py-4">No banners yet. Add your first banner.</td>
                                                        </tr>
                                                    @endforelse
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
                    $.ajax({method:'POST',url:'{{route('ajax.sortable')}}',data:{ids_order: $.tableDnD.serialize(), orders: '<?php echo $orders; ?>', table: '<?php echo $table; ?>', _token: '{!! csrf_token() !!}'}});
                }
            });
        });
    </script>
@endsection
