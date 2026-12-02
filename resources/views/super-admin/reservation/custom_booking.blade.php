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
                <form method="post" action="{{route('booking.update',$client->id)}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate novalidate>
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
                                                            <input id="date" class="form-control" data-provide="datepicker" name="booking_date" placeholder="Choose Date" onchange="getBTime(this.value)">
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
                                                            <label>Code No</label>
                                                            <input type="text" class="form-control" name="id_client" id="id_client" placeholder="Client Code No"  value="{{old('id_client', isset($client->id_client) ? $client->id_client: '')}}" parsley-trigger="change">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Name</label>
                                                            <input type="text" class="form-control" name="name" id="name" placeholder="Enter Full Name"  value="{{old('name', isset($client->name) ? $client->name: '')}}" parsley-trigger="change">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Address</label>
                                                            <input type="text" class="form-control" name="address" id="address" placeholder="Client Address" parsley-trigger="change" value="{{ old('address', isset($client->address) ? $client->address: '')}}">
                                                        </div>
                                        <div class="form-group">
                                            <label>Date of Birth</label>
                                            <input id="dob" class="form-control" data-provide="datepicker" name="dob" placeholder="Date of Birth" value="{{ old('dob', isset($client->dob) ? $client->dob: '')}}">
                                        </div>
                                        <div class="form-group">
                                            <label>Phone Number</label>
                                                            <input type="text" class="form-control" name="number" id="number"placeholder=" Client Number" parsley-trigger="change" value="{{ old('number', isset($client->number) ? $client->number: '')}}">
                                                        </div>
                                        <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" class="form-control" name="email" id="email" placeholder="Client Email" parsley-trigger="change" value="{{ old('email', isset($client->email) ? $client->email: '')}}">
                                        </div>
                                                        <div class="form-group">
                                                            <label for="content">Comments or Message (If Any)</label>
                                                            <textarea name="body_message" rows="4" class="form-control" placeholder="Enter Message here." >{{ old('comments', isset($client->comments) ? $client->comments: '')}}</textarea>
                                                        </div>
                                        <div class="form-group">
                                        <label>How Do You Know About Us?</label>
                                        <input type="text" class="form-control" name="inform_via" id="inform_via" parsley-trigger="change" value="{{ old('inform_via', isset($client->inform_via) ? $client->inform_via: '')}}" readonly>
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
                                        @php $checkedCat=[]; @endphp 
                                        @php $checkedsubCat=[]; @endphp
                                        @if(isset($client->serv_cat_id))
                                            @foreach (explode(';',$client->serv_cat_id) as $cat)
                                                @php $checkedCat[]=$cat; @endphp
                                                
                                            @endforeach
                                            
                                            @foreach (explode(';',$client->serv_id) as $subcat)
                                                @php $checkedsubCat[]=$subcat; @endphp
                                            @endforeach
                                            {!! \App\Helpers\TreeHelper::maincheckedCat($name = 'categories[]', $checkeds=$checkedCat, $subname = 'sub_categories[]', $checksub = $checkedsubCat,  $table = 'service_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                                        @else
                                            {!! \App\Helpers\TreeHelper::maincheckedCat($name = 'categories[]', $checkeds=$checkedCat, $subname = 'sub_categories[]', $table = 'service_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                                        @endif                    
                                                            
                                                           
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

