

@section('content')
    <h1>New Career Application</h1>
    <div>
        <strong>Name:</strong> {{$name}} <br/>
        <strong>Phone:</strong> {{$phone}} <br/>
        <strong>Email:</strong> {{$from}} <br/>
        <strong>Address:</strong>  {{$address}}<br/>
        <strong>CV:</strong>  {{$cv ?? 'Not attached'}}<br/>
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
@stop
@extends('emails.layouts')