@extends('layouts.front-end.layouts')
@section('content')
    <section id="page-title" class="background-overlay" data-parallax-image="{{asset('uploads/Nav/thumbnail/'.$nav->image)}}">
        <div class="container">
            <div class="page-title">
                <h1 class="text-uppercase text-medium">Our Blogs</h1>
                {{--<span>Work is easy when you have all tools around you!</span>--}}
            </div>
        </div>
    </section>

    <!-- blogs -->
    <section class="blogs">
        <div class="container">

            <div id="blog" class="grid-layout post-3-columns m-b-30" data-item="post-item">
                @if(isset($blogs))
                @foreach($blogs as $blog)
                <div class="post-item border">
                    <div class="post-item-wrap">
                        <div class="post-image">
                            <a href="{{route('blog-single',$blog->slug)}}">
                                <img alt="" src="{{asset('uploads/Blog/thumbnail/'.$blog->image)}}">
                            </a>
                        </div>
                        <div class="post-item-description">
                            <span class="post-meta-date"><i class="fa fa-calendar-o"></i>{{date('d M Y', strtotime($blog->created_at))}}</span>

                            <h2><a href="{{route('blog-single',$blog->slug)}}">{{$blog->title}}
                                </a></h2>
                            <p>{!! \Illuminate\Support\Str::limit($blog->content,150) !!}</p>
                            <a href="{{route('blog-single',$blog->slug)}}" class="item-link">Read More <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                @endforeach
                    @else
                    <h2>--Nothing Found--</h2>
                @endif
            </div>
            <div class="pagination pagination-simple">
                {!! $blogs->render() !!}
            </div>
        </div>
    </section>

@stop
@section('page-specific-scripts')

@endsection