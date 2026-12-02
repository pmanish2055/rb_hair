@extends('emails.layouts')
@section('content')
<h1>New Message From {{SITE_META_TITLE}}</h1>
<div>
    Message:  {!! $content !!}<br/>
</div>
<h3>E-mail: {{$from}}</h3>
    @stop