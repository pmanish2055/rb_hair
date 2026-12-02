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
                                    <li class="breadcrumb-item"><a href="{{route('list.clients')}}">All Clients</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:">Offer List</a></li>
                                </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ breadcrumb ] end -->
                    <div class="main-body">
                        <div class="page-wrapper">
                            <form method="post" action="{{route('offers.mail')}}" enctype="multipart/form-data" autocomplete="off">
                                @csrf<input type="submit" class="btn btn-success" value="Send Mail">
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <!-- [ configuration table ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Booking List</h5>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover todo-list ui-sortable">
                                                    <thead>
                                                    <tr>
                                                        <th>S.N.</th>
                                                        <th>Code No</th>
                                                        <th>Client Name</th>
                                                        <th>Email Address</th>
                                                        <th>Phone Number</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($offers as $k=>$clients)
                                                        <tr id="{{$clients->id}}">
                                                            <td>{{$k+1}}</td>
                                                            <td>
                                                                <h6 class="mb-1">{{$clients->booking_id}}</h6>
                                                            </td>
                                                            <td>
                                                               {{$clients->name}}
                                                            </td>
                                                            <td>
                                                                {{$clients->email}}
                                                            </td>
                                                            <td>
                                                                {{$clients->phone}}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@stop
