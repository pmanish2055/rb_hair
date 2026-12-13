@section('content')
<h3>New Booking Alert From Website!!</h3>
    <br>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
               <h4><u>Client Information</u></h4>
               <br>
                    <div>
                        <strong>Name:</strong> {{$name}} <br/>
                        <strong>Message:</strong>  {{$content}}<br/>
                        <strong>Email:</strong>  {{$email}}<br/>
                        <strong>Address:</strong>  {{$address}}<br/>
                        <strong>Number: </strong> {{$number}}<br/>
                    </div> 
            </div>
            <br>
            <div class="col-md-6">
                <h4><u>Booked Service Information</u></h4>
                <br>
                    <div>
                        <strong>Service Name:</strong> {{$categories}} <br/>
                        [ {{$sub_categories}} ] <br/>
                        <strong>Booking Date:</strong>  {{date('d M Y', strtotime($booking_date))}}<br/>
                        <strong>Booking Time:</strong>  {{$booking_time}}<br/>
                        @if(!empty($payment_url))
                            <strong>Deposit:</strong> {{ $payment_currency }} {{ number_format((float) $payment_amount, 2) }} (secure payment link sent to client)<br/>
                        @endif
                    </div>
            </div>
        </div>
    </div>
@stop
@extends('emails.layouts')

