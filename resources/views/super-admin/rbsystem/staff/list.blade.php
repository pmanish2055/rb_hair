@extends('layouts.super-admin.layouts')
@section('page-specific-css')
<!-- Bootstrap Select Css -->
@stop
@section('content')
<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <!-- [ breadcrumb ] start -->
                <div class="page-header">
                    <div class="page-block">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <div class="page-header-title">
                                    <h5 class="m-b-10">Staff Working Details</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('superadmin.rbsystem.staff')}}">All Staff</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:">Staff Details</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                @if($staff_detail->count()>0)
                <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                 <!-- [ configuration table ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Total Working Hour Details of {{$staff->staff_name}}</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                    <tr>
                                                        <th>S.N.</th>
                                                        <th>Work Date</th>
                                                        <th>Day</th>
                                                        <th>Time In</th>
                                                        <th>Time Out</th>
                                                        <th>Total Time</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($staff_detail as $k=>$user)
                                                    
                                                    <tr class="unread">
                                                        <td>{{$k+1}}</td>
                                                        <td>{{date('d M, Y', strtotime($user->work_date))}}</td>
                                                        <td>{{$user->work_day}}</td>
                                                        <td>{{date('g:i A',strtotime($user->time_in))}} </td>
                                                        <td>{{date('g:i A',strtotime($user->time_out))}} </td>
                                                        <td>{{$user->work_hour}}</td>
                                                    </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- [ configuration table ] end -->
                            </div>
                        </div>
                    </div >
                    @else
                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                 <!-- [ configuration table ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h3>You Haven't Add Staff Work Details. Please Add First!!</h3>
                                            <br>
                                            <a type = "button" class = "btn btn-info" href = "{{route('superadmin.rbsystem.staff')}}"><i class = "fas fa-backward"></i> Go Back</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
            </div>
        </div>
    </div>
</div>
@endsection

