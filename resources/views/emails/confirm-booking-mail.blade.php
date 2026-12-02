@section('content')
<h2>{{$content}}</h2>
<br>
<h4><u>Service Information</u></h4>
<br>
<strong>Service Name:</strong> {{$categories}} <br/>
<strong>Booking Date:</strong>  {{date('d M Y', strtotime($booking_date))}}<br/>
<strong>Booking Time:</strong>  {{$booking_time}}<br/>
<br>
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
@stop
@extends('emails.layouts')