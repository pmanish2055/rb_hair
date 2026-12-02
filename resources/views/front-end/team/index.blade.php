@extends('layouts.front-end.layouts')
@section('content')
    <section id="page-title" class="background-overlay" data-parallax-image="{{asset('uploads/Nav/thumbnail/'.$nav->image)}}">
        <div class="container">
            <div class="page-title">
                <h1 class="text-uppercase text-medium">OUR TEAM</h1>
                {{--<span>Work is easy when you have all tools around you!</span>--}}
            </div>
        </div>
    </section>
    <section>
        <div class="container">

            <div class="row team-members m-b-40">
                @foreach($teams as $team)
                <div class="col-md-3">
                    <div class="team-member">
                        <div class="team-image">
                            <img src="{{asset('uploads/Team/thumbnail/'.$team->image)}}">
                        </div>
                        <div class="team-desc">
                            <h3>{{$team->name}}</h3>
                            <span>{{$team->designation}}</span>
                            <p>{!! $team->description !!}</p>
                            <div class="align-center">
                                @if($team->facebook)
                                <a class="btn btn-xs btn-slide btn-light" href="{{$team->facebook}}">
                                    <i class="fa fa-facebook"></i>
                                    <span>Facebook</span>
                                </a>
                                @endif
                                @if($team->twitter)
                                <a class="btn btn-xs btn-slide btn-light" href="{{$team->twitter}}" data-width="100">
                                    <i class="fa fa-twitter"></i>
                                    <span>Twitter</span>
                                </a>
                                    @endif
                                    @if($team->instagram)
                                <a class="btn btn-xs btn-slide btn-light" href="{{$team->instagram}}" data-width="118">
                                    <i class="fa fa-instagram"></i>
                                    <span>Instagram</span>
                                </a>
                                    @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@stop
@section('page-specific-scripts')

@endsection