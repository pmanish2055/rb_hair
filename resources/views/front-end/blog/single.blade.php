@extends('layouts.front-end.layouts')
@section('content')
    <section id="page-title" class="background-overlay" data-parallax-image="{{asset('uploads/Nav/thumbnail/'.$nav->image)}}">
        <div class="container">
            <div class="page-title">
                <h1 class="text-uppercase text-medium">Blog</h1>
                <span>{{$blog->title}}</span>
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
                                <div class="post-image">
                                    <a href="#">
                                        <img alt="" src="{{asset('uploads/Blog/thumbnail/'.$blog->image)}}">
                                    </a>
                                </div>

                                <div class="post-item-description">
                                    <h2>{{$blog->title}}</h2>
                                    <div class="post-meta">
                                        <span class="post-meta-date"><i class="fa fa-calendar-o"></i>Jan 21, 2017</span>
                                        <span class="post-meta-comments"><a href="javascript:void(0)"><i class="fa fa-user"></i>{{$blog->author}}</a></span>
                                        <span class="post-meta-category"><a href="{{route('blog-by-category',\App\Helpers\TreeHelper::getBlogCategory($blog->category_id)->slug)}}"><i class="fa fa-tag"></i>{{\App\Helpers\TreeHelper::getBlogCategory($blog->category_id)->title}}</a></span>
                                    </div>
                                    <p>{!! $blog->content !!}</p>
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
                            <form method="get" action="{{route('blog-search')}}/?search" id="widget-search-form-sidebar" class="form-inline" data-parsley-validate novalidate>
                                <div class="input-group">
                                    <input type="text" aria-required="true" name="search" class="form-control widget-search-form" placeholder="Search" parsley-trigger="change" required>
                                    <span class="input-group-btn">
										<button type="submit" id="widget-widget-search-form-button" class="btn btn-default"><i class="fa fa-search"></i></button>
									</span> </div>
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
                                            @foreach($popular_blogs as $popular_blog)
                                            <div class="post-thumbnail-entry">
                                                <img alt="" src="{{asset('uploads/Blog/thumbnail/'.$popular_blog->image)}}">
                                                <div class="post-thumbnail-content">
                                                    <a href="{{route('blog-single',$popular_blog->slug)}}">{{$popular_blog->title}}</a>
                                                    <span class="post-category"><i class="fa fa-tag"></i> {{\App\Helpers\TreeHelper::getBlogCategory($popular_blog->category_id)->title}}</span>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab2">
                                        <div class="post-thumbnail-list">
                                            @foreach($featured_blogs as $featured_blog)
                                            <div class="post-thumbnail-entry">
                                                <img alt="" src="{{asset('uploads/Blog/thumbnail/'.$featured_blog->image)}}">
                                                <div class="post-thumbnail-content">
                                                    <a href="{{route('blog-single',$featured_blog->slug)}}">{{$featured_blog->title}}</a>

                                                    <span class="post-category"><i class="fa fa-tag"></i> {{\App\Helpers\TreeHelper::getBlogCategory($featured_blog->category_id)->title}}</span>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="tab3">
                                        <div class="post-thumbnail-list">
                                            @foreach($recent_blogs as $recent_blog)
                                            <div class="post-thumbnail-entry">
                                                <img alt="" src="{{asset('uploads/Blog/thumbnail/'.$recent_blog->image)}}">
                                                <div class="post-thumbnail-content">
                                                    <a href="{{route('blog-single',$recent_blog->slug)}}">{{$recent_blog->title}}</a>

                                                    <span class="post-category"><i class="fa fa-tag"></i> {{\App\Helpers\TreeHelper::getBlogCategory($recent_blog->category_id)->title}}</span>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="widget  widget-tags">
                            <h4 class="widget-title">Tags</h4>
                            <div class="tags">
                                @foreach($tags as $tag)
                                        <a href="{{route('blog-by-tag',$tag)}}">{{$tag}}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@stop
@section('page-specific-scripts')

@endsection