@section('content')

<h2>Dear {{$name}},</h2>
<br>
<p>{{$content}}</p>
<br>
<h4>Contact:</h4>
<br>

<strong>{{$message_from}} <br/>
<strong>{{$phone}}<br/>
<strong>{{$location}}<br/>
<p>----------------------------------------</p>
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