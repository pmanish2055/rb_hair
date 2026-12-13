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
                                        <li class="breadcrumb-item"><a href="javascript:">Administrator</a></li>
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
                                            <h5>Administrator List</h5>
                                        </div>
                                        <div class="button-card text-right ">
                                            <a href="{{route('user.create')}}"><button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Add Admin</button></a>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                    <tr>
                                                        <th>S.N.</th>
                                                        <th>Image</th>
                                                        <th>Name</th>
                                                        <th>Created</th>
                                                        <th>Updated</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($users as $k=>$user)
                                                    <tr class="unread">
                                                        <td>{{$k+1}}</td>
                                                        <td>
                                                            <div class="image-trap">
                                                                <a href="{{asset('uploads/User/thumbnail/'.$user->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                                    <img class="rounded-circle" style="width:70px;" src="{{asset('uploads/User/thumbnail/'.$user->image)}}" alt="activity-user">
                                                                    <div class="g-title">
                                                                        <i class="fa fa-search"></i>
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <h6 class="mb-1">{{$user->name}}</h6>
                                                            @if($user->role == "moderator")
                                                            <p class="m-0"> Admin</p>
                                                            @elseif($user->role == "others")
                                                            <p class="m-0"> Staff</p>
                                                            <p class="m-0"> Branch: {{$user->branch}}</p>
                                                            @else
                                                            <p class="m-0">None</p>
                                                            @endif

                                                        </td>
                                                        <td>
                                                            <h6 class="text-muted">{{date('d M Y', strtotime($user->created_at))}}</h6>
                                                        </td>
                                                        <td>
                                                            <h6 class="text-muted">{{date('d M Y', strtotime($user->updated_at))}}</h6>
                                                        </td>
                                                        <td>@if($user->status=='active')<a href="#!" class="label theme-bg text-white f-12">Active</a>@else<a href="#!" class="label theme-bg2 text-white f-12">Inactive</a>@endif</td>
                                                        <td><a href="{{route('user.edit',$user->id)}}" ><i class="fas fa-edit"></i></a> <i class="fas fa-trash" data-toggle="modal" data-target="#deleteModal-{{$k}}"></i>
                                                            <!-- delete -->
                                                            <div class="modal fade" id="deleteModal-{{$k}}" tabindex="-1" role="dialog">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            Are you sure you want to delete <b>{{$user->name}}</b>?</div>
                                                                        <div class="modal-footer">
                                                                            <a href="{{route('user.destroy',$user->id)}}" class="btn btn-danger">Delete</a>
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
                                                        {!! $users->render() !!}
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
    </script>
@endsection