@extends('layouts.super-admin.layouts')
@section('content')
<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="page-header">
                    <div class="page-block">
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <div class="page-header-title">
                                    <h5 class="m-b-10">Booking Details</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('reservation.index')}}">All Bookings</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:">Booking</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="main-body">
                    <div class="page-wrapper">
                        <!-- [ Main Content ] start -->
                        <div class="row invoive-info">
                            <div class="col-sm-6">
                                <!-- [ form-element ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Client Information</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="button-card text-right ">
                                                <a href="{{route('booking.custom',$client->id)}}" ><i class="fas fa-edit"></i></a>&nbsp;&nbsp;<i class="fas fa-trash" data-toggle="modal" data-target="#deleteModals"></i>
                                                        
                                                        <!-- delete -->
                                                        <div class="modal fade" id="deleteModals" tabindex="-1" role="dialog">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        Are you sure you want to delete <b>{{$client->name}} ?</b>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <a href="{{route('reservation.destroy',$client->id)}}" class="btn btn-danger">Delete</a>
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                        </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <table class="table table-responsive invoice-table invoice-order table-borderless">
                                                        <tbody>
                                                            <tr>
                                                                <th>Name :</th>
                                                                <td>{{$client->name}}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Email :</th>
                                                                <td>
                                                                    @if($client->email) {{$client->email}} @else Not Mentioned @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Phone No :</th>
                                                                <td>
                                                                    @if($client->number) {{$client->number}} @else Not Given @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Address :</th>
                                                                <td>
                                                                    @if($client->address) {{$client->address}}
                                                                    @else Not Mentioned @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Date of Birth : </th>
                                                                <td>
                                                                    @if($client->dob) {{$client->dob}} @else
                                                                    Not Given @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Comments :</th>
                                                                <td>
                                                                    @if($client->content) {{$client->content}} @else No Commetnts @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Recommended By : &nbsp;</th>
                                                                <td>
                                                                    @if($client->inform_via) {{$client->inform_via}} @else No One @endif
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Booking Information --}}
                                        <div class="card-header">
                                            <h5>Booked Service Information</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <table class="table table-responsive invoice-table invoice-order table-borderless">
                                                        <tbody>
                                                            <tr>
                                                                <th>Service Name :</th>
                                                                <td>@if($client->categories) {{$client->categories}} @endif <br>
                                                                    @if($client->sub_categories)[ {{$client->sub_categories}} ] @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Booking Date : &nbsp;</th>
                                                                <td>{{date('M d, Y', strtotime($client->booking_date))}} </td>
                                                            </tr>
                                                            <tr>
                                                                <th>Booking Time : </th>
                                                                <td>{{$client->booking_time}}</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Payment Status : </th>
                                                                <td>
                                                                    @php
                                                                        $paymentStatus = strtolower($client->payment_status ?? 'unpaid');
                                                                        $paymentBadge = $paymentStatus === 'paid' ? 'badge-success' : ($paymentStatus === 'failed' ? 'badge-danger' : 'badge-secondary');
                                                                    @endphp
                                                                    <span class="badge {{ $paymentBadge }}">{{ ucfirst($paymentStatus) }}</span>
                                                                </td>
                                                            </tr>
                                                            @if($client->payment_amount)
                                                                <tr>
                                                                    <th>Deposit Amount : </th>
                                                                    <td>{{ $client->payment_currency }} {{ number_format((float) $client->payment_amount, 2) }}</td>
                                                                </tr>
                                                            @endif
                                                            @if($client->payment_method)
                                                                <tr>
                                                                    <th>Payment Method : </th>
                                                                    <td>{{ ucfirst($client->payment_method) }}</td>
                                                                </tr>
                                                            @endif
                                                            @if($client->paid_at)
                                                                <tr>
                                                                    <th>Paid At : </th>
                                                                    <td>{{ \Carbon\Carbon::parse($client->paid_at)->format('d M Y, g:i A') }}</td>
                                                                </tr>
                                                            @endif
                                                            @if($client->payment_intent_id)
                                                                <tr>
                                                                    <th>Stripe Reference : </th>
                                                                    <td><code style="font-size:12px;">{{ $client->payment_intent_id }}</code></td>
                                                                </tr>
                                                            @endif
                                                            @if(($client->payment_status ?? 'unpaid') !== 'paid' && $client->payment_token)
                                                                <tr>
                                                                    <th>Payment Link : </th>
                                                                    <td>
                                                                        <input type="text" class="form-control" style="font-size:12px;" readonly
                                                                               value="{{ url('appointment/payment/' . $client->id . '/' . $client->payment_token) }}"
                                                                               onclick="this.select()">
                                                                        <small class="text-muted">Send this secure link to the client to collect the deposit.</small>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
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
                                            <h5>Booking Status</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <p>
                                                        Appointment Status:
                                                        @if(($client->appointment_status ?? null) === 'completed')
                                                            <span class="badge badge-success">Completed</span>
                                                            @if(!empty($client->completed_at))<span class="text-muted">({{ date('d M Y, g:i A', strtotime($client->completed_at)) }})</span>@endif
                                                        @elseif(($client->appointment_status ?? null) === 'confirmed' || ($client->is_approved ?? '') === 'yes')
                                                            <span class="badge badge-info">Confirmed</span>
                                                        @else
                                                            <span class="badge badge-warning">Pending</span>
                                                        @endif
                                                        <span class="text-muted">· Payment: {{ ($client->payment_status ?? '') === 'paid' ? 'Paid' : 'Unpaid' }}</span>
                                                    </p>
                                                    @if(($client->appointment_status ?? null) === 'completed')
                                                        <a href="{{ route('reservation.reopen', $client->id) }}" class="btn btn-warning btn-sm m-t-5"><i class="fas fa-undo"></i> Reopen Booking</a>
                                                        <br><br>
                                                    @endif
                                                    @if($client->is_booked == "yes" && $client->is_approved == "yes")
                                                    <a class="btn btn-primary m-t-5" data-toggle="collapse" href="#receivedInfo" role="button" aria-expanded="false" aria-controls="receivedInfo">It is Booked Now Click Here</a>
                                                    <br><br>
                                                    {{-- starting of receiving booking --}}
                                                    <form method="post" action="{{route('reservation.received',$client->id)}}">
                                                        {!!csrf_field()!!}
                                                        <div class="collapse" id="receivedInfo">
                                                            <div class="card">
                                                                <div class="card-header">
                                                                    <h5>Service Receiving Information!!</h5>
                                                                </div>
                                                                <div class="card-body">
                                                                    <div class="row">
                                                                        <div class="col-md-12">
                                                                            <div class="form-group">
                                                                                <label>Formula (If any)</label>
                                                                                <input type="text" name="formula" class="form-control" placeholder="Enter Formula">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label>Cash Paid</label>
                                                                                <input type="text" name="cash_paid" class="form-control" placeholder="Enter Cash Paid Price">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <label>Card Paid</label>
                                                                                <input type="text" name="card_paid" class="form-control" placeholder="Enter Card Paid Price">
                                                                            </div>
                                                                            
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
                                                                            <button type="submit" class="btn btn-success">Done</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    {{-- end of receiving booking --}}
                                                    <a href="{{ route('reservation.complete', $client->id) }}" class="btn btn-success m-t-5"><i class="fas fa-check-double"></i> Mark as Completed (service done)</a>
                                                    <br><br>
                                                    @else
                                                    {{-- Acceptance Of Booking --}}
                                                    <span type="button" class="btn btn-info"  data-toggle="modal" data-target="#acceptModal">Approve Booking <i class="fas fa-check"></i></span>
                                                    <!-- accept -->
                                                    <div class="modal fade" id="acceptModal" tabindex="-1" role="dialog">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title" id="defaultModalLabel">Booking Confirmation!!!</h4>
                                                                </div>
                                                                <div class="modal-body">
                                                                    Do you want to confirm booking of <b>{{$client->name}}</b> ?
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <a href="{{route('reservation.approve',$client->id)}}" class="btn btn-success">Confirm Booking</a>
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{-- end of acceptance --}}
                                                    {{-- Rejection Of Booking --}}
                                                    <span type="button" class="btn btn-danger" data-toggle="modal" data-target="#rejectModal">Reject Booking <i class="fas fa-times"></i></span>
                                                    <!-- reject -->
                                                    <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title" id="defaultModalLabel">Booking Cancelation!!!</h4>
                                                                </div>
                                                                <div class="modal-body">
                                                                    Do you want to cancel booking of <b>{{$client->name}}</b> ?
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <a href="{{route('reservation.decline',$client->id)}}" class="btn btn-danger">Cancel Booking</a>
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    {{-- end of rejection --}}
                                                     <!-- Change Booking Date Button -->
                                                    <button class="btn btn-warning" data-toggle="modal" data-target="#changeDateModal">
                                                        Change Booking Date <i class="fas fa-calendar-alt"></i>
                                                    </button>

                                                 <!-- Change Booking Date Modal -->
                                            <div class="modal fade" id="changeDateModal" tabindex="-1" role="dialog">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <form method="POST" action="{{ route('reservation.changeDate', $client->id) }}">
                                                            @csrf
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Change Booking Date & Time</h5>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <!-- New Booking Date -->
                                                                <label for="new_booking_date">New Booking Date:</label>
                                                                <input type="date" name="new_booking_date" class="form-control" value="{{ \Carbon\Carbon::parse($client->booking_date)->format('Y-m-d') }}" required>
                                                                
                                                                <!-- New Booking Time -->
                                                                <label for="new_booking_time" class="mt-3">New Booking Time:</label>
                                                                <input type="time" name="new_booking_time" class="form-control" value="{{$client->booking_time}}" required>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-success">Save Date & Time</button>
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Change Booking Date Modal -->


                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ Main Content ] end -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@stop