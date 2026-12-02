@extends('layouts.front-end.layouts')
@section('content')
    <section id="page-title" class="background-overlay" data-parallax-image="{{asset('uploads/Nav/thumbnail/'.$nav->image)}}">
        <div class="container">
            <div class="page-title">
                <h1 class="text-uppercase text-medium">ABOUT US</h1>
                {{--<span>Work is easy when you have all tools around you!</span>--}}
            </div>
        </div>
    </section>
    <section class="p-b-10">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="heading heading text-left">
                        <p class="about-para">{!! $model->content !!}</p>
                    </div>
                </div>
                @if($model->image)
                <div class="col-md-6 m-t-60">
                    <img src="{{asset('uploads/Page/thumbnail/'.$model->image)}}" class="img-responsive">
                </div>
                    @endif
            </div>
        </div>
    </section>
@stop
@section('page-specific-scripts')

@endsection