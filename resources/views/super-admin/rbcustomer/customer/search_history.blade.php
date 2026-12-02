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
                                        <h5 class="m-b-10">Service History</h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('clients.home')}}">Search Clients</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Client Received Service History</a></li>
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
                                <!-- [ Invoice ] start -->
                                        <div class="card col-md-12">
                                            
                                            <div class="card-block">
                                                <div class="row invoive-info">
                                                    <div class="col-md-6">
                                                        <h6>Client Information :</h6>
                                                        <table class="table table-responsive invoice-table invoice-order table-borderless">
                                                        <tbody>
                                                            <tr>
                                                                <th>Name :</th>
                                                                <td>{{$c_Id->name}}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Email :</th>
                                                                <td>
                                                                    @if($c_Id->email) {{$c_Id->email}} @else Not Mentioned @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Phone No :</th>
                                                                <td>
                                                                    @if($c_Id->phone) {{$c_Id->phone}} @else Not Given @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Address :</th>
                                                                <td>
                                                                    @if($c_Id->address) {{$c_Id->address}}
                                                                    @else Not Mentioned @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Date of Birth : </th>
                                                                <td>
                                                                    @if($c_Id->dob) {{$c_Id->dob}} @else
                                                                    Not Given @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Comments :</th>
                                                                <td>
                                                                    @if($c_Id->content) {{$c_Id->content}} @else No Commetnts @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Recommended By : &nbsp;</th>
                                                                <td>
                                                                    @if($c_Id->inform_via) {{$c_Id->inform_via}} @else No One @endif
                                                                </td>
                                                            </tr>
                                                            <tr class="text-uppercase text-primary">
                                                                <th>Total Received Service : &nbsp; </th>
                                                                <td> {{$c_Id->total_service}} Times</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                  
                                                    </div>
                                                      <div class="col-md-6 text-right ">
                                            <a href="{{route('reservation.edit',$c_h_id)}}"><button type="button" class="btn btn-warning"><i class="fas fa-edit"></i> Book Appointment</button></a>
                                                    <a href="{{route('clients.edit',$c_h_id)}}"><button type="button" class="btn btn-info"><i class="fas fa-wifi"></i> Get Service</button></a>
                                        </div>
                                                </div>
                                                <div class="row">
                                                    <div class="card-header">
                                            <h5>Previous Received Service History</h5>
                                        </div>
                                                    <div class="col-sm-12">
                                                        <div class="table-responsive">
                                                            <table class="table invoice-detail-table">
                                                                <thead>
                                                                    <tr class="thead-default">
                                                                        <th>S.N.</th>
                                                                        <th>Received Date</th>
                                                                        <th>Received Time</th>
                                                                        <th>Received Service <br>Category</th>
                                                                        <th>Received Service <br>Name</th>
                                                                        <th>Formula</th>
                                                                        <th>Product</th>
                                                             <th>Price Paid</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($client_history as $k=>$ch)
                                                                    <tr>
                                                            <td>{{$k+1}}</td>

                                                            <td>
                                                                <h6 class="text-muted">{{date('d M, Y', strtotime($ch->received_date))}}</h6>
                                                            </td>
                                                            <td>
                                                                <h6 class="text-muted">@if($ch->received_time) {{$ch->received_time}} @else Not Mentioned @endif</h6>
                                                            </td>
                                                            <td>
                                                                @if($ch->service_categories)
                                                                  @foreach(explode(';', $ch->service_categories) as $cat_info) 
                                                                    <h6 class="text-muted">{{$cat_info}}</h6>
                                                                  @endforeach
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($ch->service_sub_categories)
                                                                  @foreach(explode(';', $ch->service_sub_categories) as $sub_cat_info) 
                                                                    <h6 class="text-muted">{{$sub_cat_info}}</h6>
                                                                  @endforeach
                                                                  @endif
                                                            </td>
                                                            <td>
                                                                <h6 class="text-muted">@if($ch->formula)
                                                                    {{$ch->formula}}@else Not Mentioned @endif
                                                                </h6>
                                                            </td>
                                                            <td>
                                                                <h6 class="text-muted">
                                                                    {{$ch->buy_product}}
                                                                </h6>
                                                            </td>
                                                            <td>
                                                                <h6 class="text-muted">
                                                                    $ {{$ch->price}}
                                                                </h6>
                                                            </td>
                                                                    </tr>
                                                                    @endforeach
                                                                   
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <table class="table table-responsive invoice-table invoice-total">
                                                            <tbody>
                                                                <tr class="text-info">
                                                                    <td>
                                                                        <hr />
                                                                        <h5 class="text-primary m-r-10">Grand Total :</h5>
                                                                    </td>
                                                                    <td>
                                                                        <hr />
                                                                        <h5 class="text-primary">$ {{$grandTotal}}</h5>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                <!-- [ Invoice ] end -->
                            </div>
                            <!-- [ Main Content ] end -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@stop
