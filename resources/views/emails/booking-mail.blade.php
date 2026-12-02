@section('content')
 <h3>Dear {{$name}}, </h3><br>
        <p>Your appointment request has been sent. We will notify you for appointment confirmation soon. THANK YOU !!.</p>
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