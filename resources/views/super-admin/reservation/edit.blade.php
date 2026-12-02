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
                                    <h5 class="m-b-10">Book Appointment</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('list.clients')}}">Booking List</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:">Update Booking</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <form method="post" action="{{route('reservation.send.mail')}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate novalidate>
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
                                                <h5>Update Booking Infromation</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="date">Choose Date For Booking</label>
                                                            <input id="d_today" class="form-control" data-provide="datepicker" name="booking_date" placeholder="Choose Date" onchange="getBTime(this.value)">
                                                            <span class="text-danger">{{ $errors->first('booking_date') }}</span>
                                                        </div>
                                                        <div class="form-group" id="date-fixed" style="display: none;">
                                                            <label>Available Time</label>
                                                            <div class="button-group" id="date-fixed-button">
                                                            </div>
                                                            <br>
                                                            <label>Selected Time</label>
                                                            <input type="text"  id="result" class="form-control" name="booking_time" readonly>
                                                            <script>
                                                            function moveNumbers(num) {
                                                            var txt=document.getElementById("result").value;
                                                            txt=num;
                                                            document.getElementById("result").value=txt;
                                                            }
                                                            </script>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- [ form-element ] start -->
                                    <div class="col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Client Information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label>Name</label>
                                                            <input type="text" class="form-control" name="name" id="name" placeholder="Enter Full Name"  value="{{old('name', isset($client->name) ? $client->name: '')}}" parsley-trigger="change">
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                                        <div class="form-group">
                                                            <label>Address</label>
                                                            <input type="text" class="form-control" name="address" id="address" placeholder="Enter Client Address" parsley-trigger="change" value="{{ old('address', isset($client->address) ? $client->address: '')}}">
                                                            <span class="text-danger">{{ $errors->first('address') }}</span>
                                                        </div>
                                                        
                                                        <div class="form-group">
                                                            <label>Date of Birth</label>
                                                            <input id="dob" class="form-control" data-provide="datepicker" name="dob" placeholder="Date of Birth" value="{{ old('dob', isset($client->dob) ? $client->dob: '')}}">
                                                            <span class="text-danger">{{ $errors->first('dob') }}</span>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Phone Number</label>
                                                            <input type="text" class="form-control" name="phone" id="phone"placeholder="Enter Client Number" parsley-trigger="change" value="{{ old('phone', isset($client->phone) ? $client->phone: '')}}">
                                                            <span class="text-danger">{{ $errors->first('phone') }}</span>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Email</label>
                                                            <input type="text" class="form-control" name="email" id="email" placeholder="Enter Client Email" parsley-trigger="change" value="{{ old('email', isset($client->email) ? $client->email: '')}}">
                                                            <span class="text-danger">{{ $errors->first('email') }}</span>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="content">Comments or Message (If Any)</label>
                                                            <textarea name="body_message" rows="4" class="form-control" placeholder="Enter Message here." >{{ old('comments', isset($client->comments) ? $client->comments: '')}}</textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="status">How Do You Know About Us?</label>
                                                            <select class="form-control" id="inform_via" name="inform_via">
                                                                <option value="Walk in">Walk In</option>
                                                                <option value="Friends">Friends</option>
                                                                <option value="Relatives">Relatives</option>
                                                                <option value="Facebook">Facebook</option>
                                                                <option value="Website">Website</option>
                                                                <option value="Brochure and Pamplet">Brochure and Pamplet</option>
                                                                <option value="Other">Others</option>
                                                            </select>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Service Information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label>Choose Services</label>
                                                        <div class="custom-control custom-checkbox">
                                                            {!! \App\Helpers\TreeHelper::mainCat($name = 'categories[]', $subname = 'sub_categories[]', $table = 'service_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                                                        </div>
                                                    </div>
                                                    <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Book Appointment</button>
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