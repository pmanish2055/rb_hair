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
                                    <h5 class="m-b-10">Edit Staff Working Details</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('superadmin.rbsystem.staff')}}">All Staff</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:">Edit Details</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <form method="post" action="{{route('staff.update',$staff_detail->id)}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate novalidate>
                    {!! csrf_field() !!}

                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <div class="col-sm-6">
                                    <!-- [ form-element ] start -->
                                    <div class="col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Edit Staff Work Details</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label>Staff Name</label>
                                                            <input type="text" class="form-control" name="staff_name" id="name" value="{{ old('staff_name', isset($staff_detail->staff_name) ? $staff_detail->staff_name: '')}}" readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="status">Select Work Day</label>
                                                            <select class="form-control" id="work_day" name="work_day">
                                                                <option value="Sunday">Sunday</option>
                                                                <option value="Monday">Monday</option>
                                                                <option value="Tuesday">Tuesday</option>
                                                                <option value="Wednesday">Wednesday</option>
                                                                <option value="Thursday">Thursday</option>
                                                                <option value="Friday">Friday</option>
                                                                <option value="Saturday">Saturday</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="date">Choose Work Date</label>

                                                            <input type="text" class="form-control" id="dob" placeholder="Choose Date" name="work_date" value="{{ old('date_created', Carbon\Carbon::today()->format('Y-m-d'))}}" >
                                                        </div>     
                                                        <br>
                                                        <span class="text text-info"> Time is in 24 hr format & write value only. Example:- 14:00 for 2:00</span>
                                                        <br>
                                                        <br>
                                                        <div class="form-group">
                                                            <label>Time In</label>
                                                            <input type="text" class="form-control" name="time_in" id="time_in"  placeholder="hh:mm" parsley-trigger="change">
                                                            {{-- <select class="form-control" name="time_in_form">
                                                                <option value="AM">AM</option>
                                                                <option value="PM">PM</option>
                                                            </select> --}}
                                                        </div>

                                                        <div class="form-group">
                                                            <label>Time Out</label>
                                                            <input type="text" class="form-control" name="time_out" id="time_out" placeholder="hh:mm" parsley-trigger="change">
                                                           {{--  <select class="form-control" name="time_out_form">
                                                                <option value="AM">AM</option>
                                                                <option value="PM">PM</option>
                                                            </select> --}}
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <!-- [ form-element ] start -->
                                    <div class="col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Action</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">

                                                        <div class="form-group">
                                                            <label for="status">Status</label>
                                                            <select class="form-control" id="status" name="status" required>
                                                            <option value="active" {{ old('status', isset($staff_detail->status) ? $staff_detail->status : '')=='active'?'selected="selected"':''}}>Active</option>
                                                            <option value="in_active" {{ old('status', isset($staff_detail->status) ? $staff_detail->status : '')=='in_active'?'selected="selected"':''}}>Inactive</option>
                                                            </select>
                                                        </div>
                                                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div >
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

