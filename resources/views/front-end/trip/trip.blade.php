@extends('layouts.front-end.layouts')
@section('content')
    <section id="page-title" class="background-overlay" data-parallax-image="{{asset('uploads/Nav/'.$site_data->image)}}">
        <div class="container">
            <div class="page-title">
                <h1 class="text-uppercase text-medium">{{$model->title}}</h1>
                {{--<span>Work is easy when you have all tools around you!</span>--}}
            </div>
        </div>
    </section>
    <section id="activity" class="sidebar-right">
        <div class="container">
            <div class="row">
                <div class="content col-md-9">
                    <div id="blog" class="single-post">
                        <div class="post-item-trip">
                            <div class="post-item-wrap">
                                <div class="post-image">
                                    <a href="">
                                        <img alt="" src="{{asset('uploads/Trip/thumbnail/'.$model->image)}}">
                                    </a>

                                </div>
                                <div class="pull-right" id="rateYo"></div><br/>
                                    <span class="rating-tag pull-right"></span>
                                    <button class="btn pull-right" id="rate-btn" style="display: none" href="#">Rate it !</button>
                                <div class="post-item-description">
                                    <h2>{{$model->title}}</h2>
                                    <div class="post-meta">
                                        <span class="post-meta-category"><a href="javascript:void(0)"><i class="fa fa-tag"></i>
                                                @foreach (explode(',',$model->category) as $cat)
                                                    {{\App\Helpers\TreeHelper::getCheckboxValue('trip_categories',$cat)->title}}
                                                @endforeach
                                            </a></span>
                                        <div class="post-meta-share">
                                           @if($model->price)<h3>$ {{$model->price}}
                                                @foreach (explode(',',$model->destination) as $cat)
                                                    @if((\App\Helpers\TreeHelper::getCheckboxValue('destinations',$cat))->slug=='bhutan')
                                                        Per day/Per person
                                                        @else
                                                        /p
                                                    @endif
                                                @endforeach</h3>@endif
                                        </div>
                                    </div>
                                    <p>{!! $model->content !!}</p>
                                    <div class="accordion radius border">
                                        <div class="ac-item">
                                            <h5 class="ac-title"><i class="fa fa-list-alt"></i>Overview</h5>
                                            <div class="ac-content">
                                               {!! $model->itinerary_overview !!}
                                            </div>
                                        </div>
                                        <div class="ac-item">
                                            <h5 class="ac-title"><i class="fa fa-heart"></i>Itineries</h5>
                                            <div class="ac-content">
                                               <p>{!! $model->itinerary_details !!}</p>
                                            </div>
                                        </div>
                                        <div class="ac-item">
                                            <h5 class="ac-title"><i class="fa fa-shopping-cart"></i>Includes/Exclude</h5>
                                            <div class="ac-content">
                                                <p>{!! $model->include_exclude !!}</p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <a class="btn" data-target="#modal-3" data-toggle="modal" href="#">Book Now !</a>
                    <div class="modal fade" id="modal-3" tabindex="-1" role="modal" aria-labelledby="modal-label-3" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
                                    <h4 id="modal-label-3" class="modal-title">{{$model->title}}</h4>
                                </div>
                                <div class="modal-body">
                                    <div class="row mb20">
                                        <div class="col-sm-12">
                                            <p>{!! \Illuminate\Support\Str::limit($model->content,150) !!}</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-10 col-md-offset-1">
                                            <form class="form-gray-fields" method="post" action="{{route('book-trip')}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate novalidate>
                                                {!! csrf_field() !!}
                                                <input type="hidden" name="trip_id" value="{{$model->id}}">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="upper" for="name">Your Name</label>
                                                            <input type="text" class="form-control" name="name" placeholder="Enter name" id="name3" aria-required="true" value="{{old('name')}}"  parsley-trigger="change" required>
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="upper" for="email">Your Email</label>
                                                            <input type="email" class="form-control" name="email" placeholder="Enter email" id="email3" aria-required="true" value="{{old('email')}}"  parsley-trigger="change" required>
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="upper" for="phone">Your Phone</label>
                                                            <input type="text" class="form-control" name="number" placeholder="Enter phone" id="phone3" aria-required="true" value="{{old('phone')}}"  parsley-trigger="change" required>
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('number') }}</span>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="upper" for="company">Date</label>
                                                            <input type="date" class="form-control" name="booking_date" id="date" aria-required="true" value="{{old('date')}}"  parsley-trigger="change" required>
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('booking_date') }}</span>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="upper" for="phone">Group Size</label>
                                                            <input type="number" min="1" class="form-control" name="group_size" placeholder="Enter Group Size" id="phone3" aria-required="true" value="{{old('phone')}}"  parsley-trigger="change" required>
                                                        </div>
                                                        <span class="text-danger">{{ $errors->first('group_size') }}</span>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="upper" for="company">Country</label>
                                                            <select class="form-control" id="country" name="country"  parsley-trigger="change" required>
                                                                <option value="">--Select Country--</option>
                                                                @foreach($countries as $country)
                                                                    <option value="{{$country}}">{{$country}}</option>
                                                                @endforeach
                                                            </select>
                                                            <span class="text-danger">{{ $errors->first('country') }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="upper" for="comment">Your Message</label>
                                                            <textarea class="form-control required" name="message" rows="3" placeholder="Enter Message" id="comment" aria-required="true"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="subject">Captcha</label>
                                                            <div class="captcha">
                                                                <span>{!! captcha_img() !!}</span>
                                                                <i class="fas fa-sync-alt refresh" id="refresh"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <input type="text" id="captcha" name="captcha" value="" class="form-control" placeholder="Enter Captcha" parsley-trigger="change" required>
                                                    </div>
                                                    <span class="text-danger">{{ $errors->first('captcha') }}</span>
                                                </div>
                                                </div>
                                                <div class="modal-footer">
                                                  <button class="btn btn-b" type="submit">Book</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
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
                                                    <span class="post-category"><i class="fa fa-tag"></i> @foreach (explode(',',$popularTrip->category) as $cat)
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
                        @if($model->route_map)
                        <div class="widget" data-username="ardianmusliu" data-limit="2">
                            <h4>{{$model->title}} Route Map</h4>
                            <div class="grid-layout" data-margin="20" data-item="grid-item" data-lightbox="gallery">
                                <div class="grid-item">
                                    <a class="image-hover-zoom" href="{{asset('uploads/Trip/thumbnail/'.$model->route_map)}}" data-lightbox="gallery-item"><img src="{{asset('uploads/Trip/thumbnail/'.$model->route_map)}}" class="route-img"></a>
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
    <script>
        $(function () {
            $("#rateYo").rateYo({
                fullStar: true,
                starWidth: "25px",
                onSet: function (rating, rateYoInstance) {
                    $('.rating-tag').empty();
                    $.ajax({
                        method: 'POST',
                        url: '{{ route('trip-rate') }}',
                        data: {
                            '_token': '{{ csrf_token() }}',
                            slug:'<?php echo $model->slug; ?>',
                            rating:rating,
                        },
                        dataType: "json",
                        success:function(data){
                            if(data==1){
                                $('#rate-btn').hide();
                                $(".rating-tag").append('<p class="rating-tag-success">Thank You For Rating Us.</p>');
                            }
                            if(data==0){
                                $('#rate-btn').hide();
                                $(".rating-tag").append('<p class="rating-tag-error">You already rated this.</p>');
                            }
                        },
                        error: function (data, textStatus, errorThrown) {
                        }
                    });
                }
            });
            });
    </script>
@endsection