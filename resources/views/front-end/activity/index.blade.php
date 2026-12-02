@extends('layouts.front-end.layouts')
@section('content')
    <section id="page-title" class="background-overlay" data-parallax-image="{{asset('uploads/Nav/thumbnail/'.$nav->image)}}">
        <div class="container">
            <div class="page-title">
                <h1 class="text-uppercase text-medium">{{$activity->title}}</h1>
                {{--<span>Work is easy when you have all tools around you!</span>--}}
            </div>
        </div>
    </section>

    <section id="activity" class="sidebar-right">
        <div class="container">
            <div class="row">

                <div class="content col-md-9">

                    <div id="blog" class="single-post">

                        <div class="post-item">
                            <div class="post-item-wrap">
                                <div class="carousel dots-inside arrows-visible" data-items="1" data-lightbox="gallery">
                                    @foreach($activity->gallery as $gallery)
                                    <a href="{{asset('uploads/ActivityGallery/thumbnail/'.$gallery->image)}}" data-lightbox="gallery-item">
                                        <img alt="image" src="{{asset('uploads/ActivityGallery/thumbnail/'.$gallery->image)}}">
                                    </a>
                                    @endforeach
                                </div>
                                <div class="post-item-description">
                                    <h2>{{$activity->title}}</h2>
                                    <p>{!! $activity->content !!}</p>
                                </div>
                                <div class="respond-form" id="respond">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="sidebar col-md-3">
                    <div class="side">
                        <div class="widget  widget-newsletter">
                            <form id="widget-search-form-sidebar"  action="{{route('search-keywords')}}" method="get" class="form-inline" autocomplete="off" data-parsley-validate novalidate>
                                <div class="input-group">
                                    <input type="text" aria-required="true" name="keywords" class="form-control widget-search-form" placeholder="Search Trips" parsley-trigger="change" required>
                                    <span class="input-group-btn">
									<button type="submit" id="widget-widget-search-form-button" class="btn btn-default"><i class="fa fa-search"></i></button>
								</span>
                                </div>
                            </form>
                        </div>


                        <div class="widget">
                            <div id="tabs-01" class="tabs simple">
                                <ul class="tabs-navigation">
                                    <li class="active"><a href="#tab1">Popular</a> </li>
                                    <li class=""><a href="#tab2">Featured</a> </li>
                                    <li class=""><a href="#tab3">Recent</a> </li>
                                </ul>
                                <div class="tabs-content">
                                    <div class="tab-pane active" id="tab1">
                                        <div class="post-thumbnail-list">
                                            @foreach($popularTrips as $popularTrip)
                                            <div class="post-thumbnail-entry">
                                                <img alt="" src="{{asset('uploads/Trip/thumbnail/'.$popularTrip->image)}}">
                                                <div class="post-thumbnail-content">
                                                    <a href="{{route('trip',$popularTrip->slug)}}">{{$popularTrip->title}}</a>

                                                    <span class="post-category"><i class="fa fa-tag"></i>  @foreach (explode(',',$popularTrip->category) as $cat)
                                                            {{\App\Helpers\TreeHelper::getCheckboxValue('trip_categories',$cat)->title}}@endforeach</span>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab2">
                                        <div class="post-thumbnail-list">
                                            @foreach($featuredTrips as $featuredTrip)
                                            <div class="post-thumbnail-entry">
                                                <img alt="" src="{{asset('uploads/Trip/thumbnail/'.$featuredTrip->image)}}">
                                                <div class="post-thumbnail-content">
                                                    <a href="{{route('trip',$featuredTrip->slug)}}">{{$featuredTrip->title}}</a>

                                                    <span class="post-category"><i class="fa fa-tag"></i> @foreach (explode(',',$featuredTrip->category) as $cat)
                                                            {{\App\Helpers\TreeHelper::getCheckboxValue('trip_categories',$cat)->title}}@endforeach</span>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab3">
                                        <div class="post-thumbnail-list">
                                            @foreach($recentTrips as $recentTrip)
                                            <div class="post-thumbnail-entry">
                                                <img alt="" src="{{asset('uploads/Trip/thumbnail/'.$recentTrip->image)}}">
                                                <div class="post-thumbnail-content">
                                                    <a href="{{route('trip',$recentTrip->slug)}}">{{$recentTrip->title}}</a>

                                                    <span class="post-category"><i class="fa fa-tag"></i> @foreach (explode(',',$featuredTrip->category) as $cat)
                                                            {{\App\Helpers\TreeHelper::getCheckboxValue('trip_categories',$cat)->title}}@endforeach</span>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if($activity->image)
                        <div class="widget" data-username="ardianmusliu" data-limit="2">
                            <h4>{{$activity->title}} Routes In Nepal</h4>
                            <div class="grid-layout" data-margin="20" data-item="grid-item" data-lightbox="gallery">
                                <div class="grid-item">
                                    <a class="image-hover-zoom" href="{{asset('uploads/Activity/thumbnail/'.$activity->image)}}" data-lightbox="gallery-item"><img src="{{asset('uploads/Activity/thumbnail/'.$activity->image)}}" class="route-img"></a>
                                </div>
                            </div>
                        </div>
                        @endif





                    </div>
                </div>

            </div>
        </div>
    </section>
@stop
@section('page-specific-scripts')

@endsection