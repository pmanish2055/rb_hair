@section('content')
 <h3>Dear {{$name}}, </h3><br>
        <p>Your appointment request has been sent. We will notify you for appointment confirmation soon. THANK YOU !!.</p>
        @if(!empty($payment_url))
            <div style="margin:18px 0;padding:16px 18px;border:1px solid #d6c5a5;border-radius:8px;background:#f7f4ec;">
                <p style="margin:0 0 8px;color:#145c39;"><strong>Booking deposit: {{ $payment_currency }} {{ number_format((float) $payment_amount, 2) }}</strong></p>
                <p style="margin:0 0 12px;">Please pay your deposit to secure this appointment.</p>
                <a href="{{ $payment_url }}" style="display:inline-block;background:#0f9948;color:#ffffff;text-decoration:none;padding:11px 20px;border-radius:24px;font-weight:600;">Pay deposit securely</a>
            </div>
        @endif
        <br>
    <div class="container">
       
        <div class="row">
            <div class="col-md-6">
                <h4><u>Booked Service Information</u></h4>
                <br>
                    <div>
                        <strong>Service Name:</strong> {{$categories}} <br/>
                       [ {{$sub_categories}} ] <br/>
                        <strong>Booking Date:</strong>  {{date('d M, Y', strtotime($booking_date))}}<br/>
                        <strong>Booking Time:</strong>  {{$booking_time}}<br/>
                    </div>
            </div>
            <br>
            <div class="col-md-6">
                <h4><u>Provided Information</u></h4>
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
<pre>
Regards,
Customer Service
RB Hair & Beauty Lounge
<img src = "{{asset('resources/front-end/images/logo.png')}}" height = 100 width = 180>
Shop 3/46  Morts Road,
Mortdale, 2223, NSW , Sydney
0280654661
<a href = "http://rbhairlounge.com.au">rbhairlounge.com.au</a>
Visit us on Social Network
Facebook: <a href = "https://www.facebook.com/rbhairandbeautylounge/">https://www.facebook.com/rbhairandbeautylounge/</a>
Instagram:<a href = "https://www.instagram.com/rbhairandbeautylounge/">https://www.instagram.com/rbhairandbeautylounge/</a>
</pre>
        </div>
    </div>

@stop
@extends('emails.layouts')