@extends('layouts.front-end.layouts')
@section('content')
    <section id="page-title" class="background-overlay" data-parallax-image="{{asset('uploads/Nav/thumbnail/'.$site_data->image)}}">
        <div class="container">
            <div class="page-title">
                <h1 class="text-uppercase text-medium">{{$model->title}}</h1>
                {{--<span>Work is easy when you have all tools around you!</span>--}}
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="hr-title hr-long center"><abbr>{{$model->title}}</abbr> </div>
            <div class="row">
                @if(isset($model->image)&&isset($path))
                    <div class="col-md-12 trip-list">
                        <img src="{{asset('uploads/'.$path.'/thumbnail/'.$model->image)}}" class="img-responsive">
                    </div>
                @endif
                <div class="col-md-12">
                    <div class="heading heading text-left">
                        <p class="about-para">{!! $model->content !!}</p>
                    </div>
                </div>

                @if(isset($key))<h3>Searching For:-{{$key}}</h3>@endif
                @foreach($trips as $k=>$trip)
                <div class="col-md-4">
                    <div class="product trip-block">
                        <div class="product-image">
                            <a href="{{route('trip',$trip->slug)}}"><img alt="Shop product image!" src="{{asset('uploads/Trip/thumbnail/'.$trip->image)}}" class="tour-img">
                            </a>
                            <a href="{{route('trip',$trip->slug)}}"><img alt="Shop product image!" src="{{asset('uploads/Trip/thumbnail/'.$trip->image)}}" class="tour-img">
                            </a>
                            @if($trip->trip_type=='new')<span class="product-new">NEW</span>@endif
                            @if($trip->trip_type=='hot')<span class="product-hot">HOT</span>@endif

                            <div class="product-overlay">
                                <a href="{{route('trip',$trip->slug)}}">Quick View</a>
                            </div>
                        </div>
                        <div class="product-description">
                            <div class="product-category">@foreach (explode(',',$trip->destination) as $dest)
                                    {{\App\Helpers\TreeHelper::getCheckboxValue('destinations',$dest)->title}}
                                @endforeach</div>
                            <div class="product-title">
                                <h3><a href="{{route('trip',$trip->slug)}}">{{$trip->title}}</a></h3>
                            </div>
                            <div class="product-price"> @if($trip->price)<ins>${{$trip->price}}
                                       @foreach (explode(',',$trip->destination) as $cat)
                                           @if((\App\Helpers\TreeHelper::getCheckboxValue('destinations',$cat))->slug=='bhutan')
                                               Per D/P
                                           @endif
                                       @endforeach
                               </ins>@endif
                            </div>
                            <div class="product-rate">
                                <div class="pull-right rateYo" id="rateYo{{$k}}" data-rate{{$k}}="{{\App\Helpers\TreeHelper::calculateRating($trip->id)}}"></div>
                                <script>
                                    $(function () {
                                        var rate=$('#rateYo{{$k}}').data('rate{{$k}}');
                                        $("#rateYo{{$k}}").rateYo({
                                            rating:rate,
                                            starWidth: "20px",
                                            readOnly: true
                                        });
                                    });
                                </script>
                            </div>
                            <div class="product-reviews"><a href="{{route('trip',$trip->slug)}}">{{$trip->views}} customer reviews</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div class="pagination pagination-simple">
            {!! $trips->render() !!}
        </div>
    </section>
@stop
@section('page-specific-scripts')

@endsection