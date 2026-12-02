<section id="slider-sec" class="slider4">
    <div id="slider4" class="carousel bs-slider slide control-round indicators-line" 
        data-ride="carousel" data-pause="hover" data-interval="7000" data-touch="true">
        
        <ol class="carousel-indicators">
            @foreach($banners as $key =>$bn)
                <li data-target="#slider4" data-slide-to="{{$key}}" class="{{ $key == 0 ? 'active' : '' }}"></li>
            @endforeach
        </ol>

        <div >
            @foreach($banners as $key => $banner)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    @if($banner->image)
                        <img src="{{asset('uploads/Banner/thumbnail/'.$banner->image)}}" 
                            alt="{{$banner->title}}" class="slide-image w-100">
                    @endif
                    
                    <!-- Slide Text Layer -->
                    <div class="slide-text slide_style_right position-absolute w-100 h-100 d-flex align-items-center" style="pointer-events: auto;">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-12 col-lg-12 text-center text-md-right">
                                    <label class="font-20 d-inline-block" >
                                        <img src="{{asset('uploads/Settings/thumbnail/'.$site_data->image)}}" 
                                            class="img-fluid nsw"> {{$site_data->cert_title}} 
                                    </label>
                                    <h2  class="title font-bold m-0 p-b-40 text-themecolor">
                                        {{$banner->title}}
                                    </h2>
                                    {!! $banner->content !!}
                                    
                                    <!-- Fix Button Click Issue -->
                                    <a href="{{route('appointment')}}" class="btn btn-info-gradiant btn-md btn-arrow"> <span>Get Appointment<i class="ti-arrow-right"></i></span> </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach 
        </div>
    </div>
</section>


