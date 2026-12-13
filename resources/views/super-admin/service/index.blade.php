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
                                        <li class="breadcrumb-item"><a href="javascript:">Services</a></li>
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
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Service List</h5>
                                        </div>
                                        <div class="button-card text-right ">
                                            <a href="{{route('service.create')}}">
                                                <button type="button" class="btn btn-success">
                                                    <i class="fas fa-plus"></i> Add Service
                                                </button>
                                            </a>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover todo-list ui-sortable">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Title</th>
                                                            <th>Categories</th>
                                                            <th>Created</th>
                                                            <th>Updated</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php $orders =''; $table='services'; ?>
                                                    @foreach($services as $k=>$service)
                                                        <?php $orders .= $service->order . ','; ?>
                                                        <tr class="unread" id="{{$service->id}}">
                                                            <td>{{$k+1}}</td>
                                                            <td>
                                                                @php
                                                                $title=wordwrap($service->title,25,"<br />\n", false);
                                                                @endphp
                                                                <h6 class="mb-1">@php echo "$title"@endphp</h6>
                                                            </td>
                                                            <td>
                                                                @foreach (explode(',',$service->category) as $dest)
                                                                    {{\App\Helpers\TreeHelper::getCheckboxValue('service_categories',$dest)->title}},
                                                                @endforeach
                                                            </td>
                                                            <td>
                                                                <h6 class="text-muted">{{date('d M Y', strtotime($service->created_at))}}</h6>
                                                            </td>
                                                            <td>
                                                                <h6 class="text-muted">{{date('d M Y', strtotime($service->updated_at))}}</h6>
                                                            </td>
                                                            <td>
                                                                @if($service->status=='active')
                                                                    <a href="#!" class="label theme-bg text-white f-12">Active</a>
                                                                @else
                                                                    <a href="#!" class="label theme-bg2 text-white f-12">Inactive</a>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <a href="{{route('service.edit',$service->id)}}" class="btn btn-primary btn-sm">
                                                                    <i class="fas fa-edit"></i> Edit
                                                                </a>
                                                                <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal-{{$k}}">
                                                                    <i class="fas fa-trash"></i> Delete
                                                                </button>
                                                                <!-- Delete Modal -->
                                                                <div class="modal fade" id="deleteModal-{{$k}}" tabindex="-1" role="dialog">
                                                                    <div class="modal-dialog" role="document">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                Are you sure you want to delete <b>{{$service->title}}</b>?
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <a href="{{route('service.destroy',$service->id)}}" class="btn btn-danger">Delete</a>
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
                                                        {!! $services->render() !!}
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
