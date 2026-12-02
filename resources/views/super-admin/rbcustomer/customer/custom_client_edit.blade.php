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
                                    <h5 class="m-b-10">Edit Client</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('clients.home')}}"><i class="feather icon-home"></i></a>Home</li>
                                    <li class="breadcrumb-item"><a href="{{route('list.clients')}}">Clients</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:">Update Client Service Information</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <form method="post" action="{{route('custom.clients.update', $client->id)}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate novalidate>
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
                                                            <input type="text" class="form-control" name="name" id="title" value="{{ old('name', isset($client->name) ? $client->name: '')}}" placeholder="Enter Client Name" parsley-trigger="change">
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                                        <div class="form-group">
                                                            <label>Address</label>
                                                            <input type="text" class="form-control" name="address" id="address" value="{{ old('address', isset($client->address) ? $client->address: '')}}" placeholder="Enter Client Address" parsley-trigger="change">
                                                        </div>
                                                        
                                                        <div class="form-group">
                                                            <label>Phone Number</label>
                                                            <input type="text" class="form-control" name="phone" id="phone" value="{{ old('phone', isset($client->phone) ? $client->phone: '')}}" placeholder="Enter Client Number" parsley-trigger="change">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Email</label>
                                                            <input type="text" class="form-control" name="email" id="email" value="{{ old('email', isset($client->email) ? $client->email: '')}}" placeholder="Enter Client Email" parsley-trigger="change">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Date of Birth</label>
                                                            <input id="d_auto" class="form-control" data-provide="datepicker" name="dob" placeholder="Date of Birth" value="{{ old('dob', isset($client->dob) ? $client->dob: '')}}" >
                                                            
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="content">Comments or Message</label>
                                                            <textarea name="comments" rows="4" class="form-control" placeholder="Enter comments here.">{{ old('comments', isset($client->comments) ? $client->comments: '')}}</textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="status">How Do You Know About Us?</label>
                                                            <select class="form-control" id="inform_via" name="inform_via">
                                                                @if($client->inform_via)
                                                                <option value="{{ old('inform_via', isset($client->inform_via) ? $client->inform_via: '')}}">{{$client->inform_via}}</option>
                                                                @else
                                                                <option value="Walk in">Walk In</option>
                                                                <option value="Friends">Friends</option>
                                                                <option value="Relatives">Relatives</option>
                                                                <option value="Facebook">Facebook</option>
                                                                <option value="Website">Website</option>
                                                                <option value="Brochure and Pamplet">Brochure and Pamplet</option>
                                                                <option value="Other">Others</option>
                                                                @endif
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
                                                <h5>Price Information</h5>
                                                <br><span  class="text-info">*Price will be in $. So write price value only. for example:- 200</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label>Cash Paid</label>
                                                            <input type="text" class="form-control" name="cash_paid" id="cash_paid" placeholder="Enter Cash Paid Price" parsley-trigger="change" value="{{ old('cash_paid', isset($client->cash_paid) ? $client->cash_paid: '')}}">
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('cash_paid') }}</span>
                                                        <div class="form-group">
                                                            <label class="form-check-label">Card Paid</label>
                                                            <input class="form-control" type="text" name="card_paid" id="card_paid" placeholder="Enter Card Paid Price" value="{{ old('card_paid', isset($client->card_paid) ? $client->card_paid: '')}}">
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('card_paid') }}</span>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label>Does He/She bought product?</label>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="buy_product" id="yes" value="Yes" {{ old('buy_product', isset($client->buy_product) ? $client->buy_product : '')=='Yes'?'checked="checked"':''}}>
                                                                <label for="yes">Yes</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="buy_product" id="no" value="No" {{ old('buy_product', isset($client->buy_product) ? $client->buy_product : '')=='No'?'checked="checked"':''}}>
                                                                <label for="no">No</label>
                                                            </div>
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('buy_product') }}</span>
                                                        <div class="form-group">
                                                            <label>Formula</label>
                                                            <input type="text" class="form-control" name="formula" id="formula" placeholder="Enter Formula" parsley-trigger="change"  value="{{ old('formula', isset($client->formula) ? $client->formula: '')}}">
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('formula') }}</span>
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
                                                        <div class="form-group">
                                                            <label>Date</label>
                                                            <input id="d_today" class="form-control" data-provide="datepicker" name="received_date" value="@if($client->received_date){{\Carbon\Carbon::parse($client->received_date)->format('m/d/Y')}} @else '' @endif">
                                                            <span class="text-danger">{{ $errors->first('received_date') }}</span>
                                                        </div>
                                                        <div class="form-group">
                                                            <label >Time</label>
                                                            <input type="text" class="form-control" name="received_time" id="received_time" placeholder="Enter Time" value="{{ old('received_time', isset($client->received_time) ? $client->received_time: '')}}">
                                                            <span class="text-danger">{{ $errors->first('received_time') }}</span>
                                                        </div>
                                                        <label>Choose Services</label>
                                                        @if($client->serv_cat_id == NULL && $client->serv_id == NULL)
                                                        <div class="custom-control custom-checkbox">
                                                            @php $checkedCat=[]; @endphp
                                                            @php $checkedsubCat=[]; @endphp
                                                            
                                                            {!! \App\Helpers\TreeHelper::mainCat($name = 'categories[]', $subname = 'sub_categories[]', $table = 'service_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                                                        </div>
                                                        @else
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
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Update Information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <button type="submit" class="btn btn-warning"><i class="fas fa-paper-plane"></i> Update Client Details</button>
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