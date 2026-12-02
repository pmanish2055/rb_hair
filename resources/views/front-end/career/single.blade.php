@extends('layouts.front-end.layouts' , ['pagetitle' => $bredcrumb ])
@section('content')

<div class="banner-innerpage" style="background-image:url(@if($career_bg->bgimage)'{{asset('uploads/Page/bg/'.$career_bg->bgimage)}}'@else '{{asset('resources/front-end/images/top-ban.jpg')}}' @endif)">
   <div class="container">
      <!-- Row  -->
      <div class="row justify-content-center ">
         <!-- Column -->
         <div class="col-md-6 align-self-center text-center aos-init aos-animate" data-aos="fade-down" data-aos-duration="1200">
            <h1 class="title">{{$bredcrumb}}</h1>
            <h6 class="subtitle op-8">Apply Now</h6>
         </div>
         <!-- Column -->
      </div>
   </div>
</div>
<!-- ============================================================== -->
<!-- banner  -->
<!-- ============================================================== -->
<div class="spacer feature7 bg-light">
    @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <i class="icon fa fa-check"></i> {{ session()->get('message') }}
        </div>
    @endif
   <div class="container">
        @if($career->title)
        <h3 class="subtitle op-8 text-themecolor">Job Title : {{$career->title}}</h3>
        @endif

         <div class="row justify-content-center m-t-20">
            <div class="col-md-6">
            @if($career->job_requirements)
                <h5 class="subtitle op-8">Requirements</h5>
                    <ul class="p-0 m-b-40 " data-animation="animated fadeInUp">
                        {!!$career->job_requirements!!}
                    </ul>
            @endif

            @if($career->job_responsibility)
                <h5 class="subtitle op-8">Responsibility</h5>
                    <ul class="p-0 m-b-40 " data-animation="animated fadeInUp">
                            {!!$career->job_responsibility!!}
                    </ul>
            @endif
            @if($career->content)        
                <h5 class="subtitle op-8">Job Descriptions</h5>
                    <ul class="p-0 m-b-40 " data-animation="animated fadeInUp">
                        {!!$career->content!!}
                    </ul>
            @endif

            </div>
            <div class="col-md-6">
            <div class="card card-body">
                        <div class="row">
                            <div class="col-sm-12 col-xs-12">
                                <form method="post" action="{{route('career.mail')}}">
                                    {!! csrf_field() !!}
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Full Name</label>
                                        <input type="text" class="form-control" id="exampleInputEmail1" placeholder="Enter Full Name" name="name">
                                    </div>
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Email address</label>
                                        <input type="email" class="form-control" id="exampleInputEmail1-1" placeholder="Enter email" name="email">
                                    </div>
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                    <div class="form-group">
                                        <label for="exampleInputPassword1">Address</label>
                                        <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Enter Address" name="address">
                                    </div>
                                    <span class="text-danger">{{ $errors->first('address') }}</span>
                                    <div class="form-group">
                                        <label for="exampleInputPassword1">Contact No.</label>
                                        <input type="text" class="form-control" id="exampleInputPassword1-1" placeholder="Contact No." name="phone">
                                    </div>
                                    <span class="text-danger">{{ $errors->first('phone') }}</span>
                                    {{--<div class="form-group">--}}
                                {{--<strong>Upload CV</strong>--}}
                                       {{--<br> <span>File should be of less than 1MB with '.pdf' or '.doc' format.</span>--}}

                                        {{--<input type="file" class="" id="exampleInputFile" name="file">--}}
                            {{--</div>--}}
                                    {{--<span class="text-danger">{{ $errors->first('file') }}</span>--}}

                                        {{--<div class="form-group">--}}
                                            {{--<div class="captcha">--}}
                                                {{--<span>{!! captcha_img() !!}</span>--}}
                                                {{--<button type="button" class="btn btn-success" id="refresh"><i class="fa fa-refresh"></i></button>--}}
                                            {{--</div>--}}
                                        {{--</div>--}}



                                        {{--<div class="form-group">--}}
                                            {{--<input id="captcha" type="text" class="form-control" placeholder="Enter Captcha" name="captcha"></div>--}}

                                    @captcha
                                    <div class="form-group">
                                    <br><input type="text" id="captcha" name="captcha" class="form-control" placeholder="Enter Above Captcha">
                                    </div>
                                        <span class="text-danger">{{ $errors->first('captcha') }}</span>
<br>
                                    <button type="submit" class="btn btn-info waves-effect waves-light m-r-10">Submit</button>
                                    <button type="submit" class="btn btn-inverse waves-effect waves-light">Reset</button>
                                </form>
                            </div>
                        </div>
                    </div>
            </div>

    

            </div>
   </div>
</div>
@stop
@section('page-specific-scripts')
@endsection