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
                                    <h5 class="m-b-10">Add Client</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('clients.home')}}"><i class="feather icon-home"></i></a>Home</li>
                                    <li class="breadcrumb-item"><a href="{{route('list.clients')}}">Clients</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:">Add Client</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <form method="post" action="{{route('clients.store')}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate novalidate>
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
                                                <h5>Client Information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label>Name</label>
                                                            <input type="text" class="form-control" name="name" id="title" value="{{ old('name', isset($client->name) ? $client->name: '')}}" placeholder="Enter Client Name" parsley-trigger="change" required>
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                                        <div class="form-group">
                                                            <label>Address</label>
                                                            <input type="text" class="form-control" name="address" id="address" value="{{ old('address', isset($client->address) ? $client->address: '')}}" placeholder="Enter Client Address" parsley-trigger="change" required>
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('address') }}</span>
                                                        <div class="form-group">
                                                            <label>Phone Number</label>
                                                            <input type="text" class="form-control" name="phone" id="phone" value="{{ old('phone', isset($client->phone) ? $client->phone: '')}}" placeholder="Enter Client Number" parsley-trigger="change" required>
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('phone') }}</span>
                                                        <div class="form-group">
                                                            <label>Email</label>
                                                            <input type="text" class="form-control" name="email" id="email" value="{{ old('email', isset($client->email) ? $client->email: '')}}" placeholder="Enter Client Email" parsley-trigger="change">
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                                        
                                                        <div class="form-group">
                                                            <label>Date of Birth</label>
                                                            <input id="d_auto" class="form-control" data-provide="datepicker" name="dob" placeholder="Date of Birth"value="{{ old('dob', isset($client->dob) ? $client->dob: '')}}">
                                                            <span class="text-danger">{{ $errors->first('dob') }}</span>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="content">Comments or Message</label>
                                                            <textarea name="comments" rows="4" class="form-control" placeholder="Enter comments here.">{{ old('comments', isset($client->comments) ? $client->comments: '')}}</textarea>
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
                                    <!-- [ form-element ] start -->
                                    <div class="col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Price & Product Information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label>Cash Paid</label>
                                                            <input type="text" class="form-control" name="cash_paid" id="cash_paid" placeholder="Enter Cash Paid Price" parsley-trigger="change">
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('cash_paid') }}</span>
                                                        <div class="form-group">
                                                            <label class="form-check-label">Card Paid</label>
                                                            <input class="form-control" type="text" name="card_paid" id="card_paid" placeholder="Enter Card Paid Price"></div>
                                                            <span class="text-danger">{{ $errors->first('card_paid') }}</span>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Does He/She bought product?</label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="buy_product" id="yes" value="Yes">
                                                                    <label for="yes">Yes</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="buy_product" id="no" value="No">
                                                                    <label for="no">No</label>
                                                                </div>
                                                            </div>
                                                            <span class="text-danger">{{ $errors->first('buy_product') }}</span>
                                                            <div class="form-group">
                                                                <label>Formula</label>
                                                                <input type="text" class="form-control" name="formula" id="formula" placeholder="Enter Formula" parsley-trigger="change">
                                                                <span class="text-danger">{{ $errors->first('formula') }}</span>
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
                                                    <h5>Service Information</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div  class="form-group">
                                                                <label>Date</label>
                                                                <input id="d_today" class="form-control" data-provide="datepicker" name="received_date" value="{{old('date_created', Carbon\Carbon::today()->format('m/d/Y'))}}">
                                                            </div>
                                                            <div  class="form-group">
                                                                <label>Time</label>
                                                                <input type="text" class="form-control" name="received_time" id="received_time" value="" placeholder="Enter Time">
                                                                <span class="text-danger">{{ $errors->first('received_time') }}</span>
                                                            </div>
                                                            <label>Choose Services</label>
                                                            <div class="custom-control custom-checkbox">
                                                                {!! \App\Helpers\TreeHelper::mainCat($name = 'categories[]', $subname = 'sub_categories[]', $table = 'service_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h5>Get Service for New Client?</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i>Get Service Now</button>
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