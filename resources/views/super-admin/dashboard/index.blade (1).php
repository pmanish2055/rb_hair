@extends('layouts.super-admin.layouts')
@section('content')
	@if(Auth::user()->role=='superadmin')
		<div class="pcoded-main-container">
	        <div class="pcoded-wrapper">
	            <div class="pcoded-content">
	                <div class="pcoded-inner-content">
	                    <!-- [ breadcrumb ] start -->
	                    <!-- [ breadcrumb ] end -->
	                    <div class="main-body">
	                        <div class="page-wrapper">
	                            <!-- [ Main Content ] start -->
	                            <div class="row">
	                                <!-- [ Monthly  sales section ] start -->
	                                 <div class="col-md-12 role_panel">
	                                        <img src="{{asset('resources/super-admin/images/logo.png')}}" class="img-responsive rb_logo">
	                                        <br>
	                                        <p style="font-size: 50px;">!! WELCOME !!</p>
	                                        <br>
	                                        <h3>SUPERADMIN PANEL</h3>
	                                </div>

	                                @if($newBooking->count()>0)
	                                <div class="new_booking text-center">

										<h5 class="blink_me" style="color:darkred;">Appointment Booking alert!!</h5>
										<br>
										<a href="{{route('reservation.index')}}"><span class="pcoded-badge label label-info">{{$newBooking->count()}} </span> New Bookings</a>	                                
	                                       
	                                </div>
	                                @endif
	                                <!-- [ Monthly  sales section ] end -->
	                            </div>
	                            <!-- [ Main Content ] end -->
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	@elseif(Auth::user()->role=='moderator')
		<div class="pcoded-main-container">
	        <div class="pcoded-wrapper">
	            <div class="pcoded-content">
	                <div class="pcoded-inner-content">
	                    <!-- [ breadcrumb ] start -->
	                    <!-- [ breadcrumb ] end -->
	                    <div class="main-body">
	                        <div class="page-wrapper">
	                            <!-- [ Main Content ] start -->
	                            <div class="row">
	                                <!-- [ Monthly  sales section ] start -->
	                                 <div class="col-md-12 role_panel">
	                                        <img src="{{asset('resources/super-admin/images/logo.png')}}" class="img-responsive rb_logo">
	                                        <br>
	                                        <p style="font-size: 50px;">!! WELCOME !!</p>
	                                        <br>
	                                        <h3>ADMIN PANEL</h3>
	                                        
	                                </div>
	                                <!-- [ Monthly  sales section ] end -->

	                                @if($newBooking->count()>0)
	                                <div class="new_booking text-center">

										<h5 class="blink_me" style="color:darkred;">Appointment Booking alert!!</h5>
										<br>
										<a href="{{route('reservation.index')}}"><span class="pcoded-badge label label-info">{{$newBooking->count()}} </span> New Bookings</a>	                                
	                                       
	                                </div>
	                                @endif
	                            </div>
	                            <!-- [ Main Content ] end -->
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	@else
	   <div class="pcoded-main-container">
	        <div class="pcoded-wrapper">
	            <div class="pcoded-content">
	                <div class="pcoded-inner-content">
	                    <!-- [ breadcrumb ] start -->
	                    <!-- [ breadcrumb ] end -->
	                    <div class="main-body">
	                        <div class="page-wrapper">
	                            <!-- [ Main Content ] start -->
	                            <div class="row">
	                                <!-- [ Monthly  sales section ] start -->
	                                <div class="col-md-12 role_panel">
	                                        <img src="{{asset('resources/super-admin/images/logo.png')}}" class="img-responsive rb_logo">
	                                        <br>
	                                        <p style="font-size: 50px;">!! WELCOME !!</p>
	                                        <br>
	                                        <h3>STAFF PANEL</h3>
	                                        
	                                </div>
	                                <!-- [ Monthly  sales section ] end -->
	                                
	                                @if($newBooking->count()>0)
	                                <div class="new_booking text-center">

										<h5 class="blink_me" style="color:darkred;">Appointment Booking alert!!</h5>
										<br>
										<a href="{{route('reservation.index')}}"><span class="pcoded-badge label label-info">{{$newBooking->count()}} </span> New Bookings</a>	                                
	                                       
	                                </div>
	                                @endif
	                            </div>
	                            <!-- [ Main Content ] end -->
	                        </div>
	                    </div>
	                </div>
	            </div>
	        </div>
	    </div>
	@endif
@stop