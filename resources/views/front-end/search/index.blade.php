@extends('layouts.front-end.layouts')
@section('content')
    <div class="banner-innerpage" style="background-image:url('{{asset('resources/front-end/images/top-ban.jpg')}}')">
        <div class="container">
            <!-- Row  -->
            <div class="row justify-content-center ">
                <!-- Column -->
                <div class="col-md-6 align-self-center text-center aos-init aos-animate" data-aos="fade-down" data-aos-duration="1200">
                    <h1 class="title">{{$bredcrumb}}</h1>
                    {{-- <h6 class="subtitle op-8">We are Small Team of Creative People working together</h6> --}}
                </div>
                <!-- Column -->
            </div>
        </div>
    </div>

    <div class="spacer feature7 bg-light">
        <div class="container">
            <h3>Searching For :- {{$key}}</h3>
            <span>!! Total {{$searchResults->count()}} Result Found !!</span>

            <div class="row m-t-40">
                @foreach($searchResults->groupByType() as $type => $modelSearchResults)
                    @foreach($modelSearchResults as $searchResult)
                    <div class="col-md-2 wrap-feature7-box">
                        <a href="{{$searchResult->url}}">
                            <div class="service" data-aos="fade-up" data-aos-duration="900">
                                @if($searchResult->image)
                                    <div class="service-img">
                                        <img class="rounded img-responsive" src="{{asset('uploads/'.$searchResult->image)}}" alt = "{{$searchResult->title}}"/>
                                    </div>
                                @endif
                                <div class="m-t-20 m-b-20 text-center">
                                    <h5 class="font-medium text-themecolor">{{$searchResult->title}}</h5>
{{--                                    <p>{!! \Illuminate\Support\Str::limit($searchResult->content,400) !!}</p>--}}
                                </div>
                            </div>
                        </a>
                    </div>
                     @endforeach
                @endforeach
            </div>
        </div>
    </div>


@stop
@section('page-specific-scripts')

@endsection