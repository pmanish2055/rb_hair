@extends('layouts.front-end.layouts', ['pagetitle' => $bredcrumb ])
@section('content')
<div class="banner-innerpage" style="background-image:url('{{asset('resources/front-end/images/top-ban.jpg')}}')">
    <div class="container">
        <!-- Row  -->
        <div class="row justify-content-center ">
            <!-- Column -->
            <div class="col-md-6 align-self-center text-center aos-init aos-animate" data-aos="fade-down" data-aos-duration="1200">
                <h1 class="title">{{$bredcrumb}}</h1>
                <h6 class="subtitle op-8">Book Your Appointment</h6>
            </div>
            <!-- Column -->
        </div>
    </div>
</div>

<div class="spacer">
    <div class="container">
        @if(session()->has('message'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <i class="icon fa fa-check"></i> {{ session()->get('message') }}
        </div>
        @endif
        @if(session()->has('error'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <i class="icon fa fa-times "></i> {{ session()->get('error') }}
        </div>
        @endif

    @if($searched_book_id)
        <div class="row m-t-30">
            <!-- column  -->
            <div class="col-lg-5">

              <form method="post" action="{{route('book-appointment.mail')}}" class="m-b-40" id="reserve">
                {!!csrf_field()!!}

            <h6 class="m-b-20 font-medium text-themecolor">Customer INFORMATION <span style="color: #e62828;"> *</span>
            <br>
            <span style="color: #e62828; font-size: 14px; padding-left: 5px !important;">Note: * indicates required</span>
            </h6>
                <div class="form-group">
                    <label>Customer Type</label>
                    <input type="text" class="form-control" name="booking_type" value = "old" readonly>
                </div>
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Customer Full Name " name="name" value="{{$searched_book_id->name}}">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Address" name="address"  value="{{$searched_book_id->address}}">
            </div>
            <div class="form-group">
                <input type="email" class="form-control" placeholder="Email Address" name="email" value="{{$searched_book_id->email}}">
            </div>
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Contact No" name="number" value="{{$searched_book_id->phone}}">
            </div>
            <div class="form-group">
                <input id="d_auto" class="form-control" data-provide="datepicker" name="dob" placeholder="Enter Date of Birth" value="{{$searched_book_id->dob}}">
            </div>
            <div class="form-group">
                <textarea class="form-control" rows="5" placeholder="Message (If Any)" name="body_message" value="{{$searched_book_id->comments}}"></textarea>
            </div>
               
        <h5 class="m-b-20 font-medium text-themecolor">Appoinment INFORMATION<span style="color: #e62828;">* </span>
                </h5>

            <div class="form-group">
                <label>Appoinment Date<span style="color: #e62828;"> *</span></label>
                <input id="d_today" class="form-control" data-provide="datepicker" name="booking_date" onchange="getTime(this.value)">
                <span class="text-danger">{{ $errors->first('booking_date') }}</span>
            </div>
                  {{--fixed time--}}
            <div class="form-group" id="date-fixed" style="display: none;">
                <label>Available Time<span style="color: #e62828;"> *</span></label>
                <div class="button-group" id="date-fixed-button">
                </div>
                <br>
                     <label>Selected Time</label>
                        <input type="text"  id="result" class="form-control" name="booking_time" readonly>
                        <script> 
                            function moveNumbers(num) {
                            var txt=document.getElementById("result").value;
                            txt=num;
                            document.getElementById("result").value=txt;
                            }
                        </script>
            </div>
               <label>Choose Services</label>
               <br>
               <span class = "text-info">
                Please Select main service as well as its type.Example: 
                <br><i class="fa fa-check"></i> Hair Straightening
                    <br><i class="fa fa-check"></i> Permanent Hair Straight
               </span>
               <br>
                <div class="custom-control custom-checkbox">
                      <br>
                    {!! \App\Helpers\TreeHelper::mainCat($name = 'categories[]', $subname = 'sub_categories[]', $table = 'service_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                </div>
            <button type="submit" class="btn btn-info btn-md ">Get Appointed</button>
        </form>
             
    </div>
    <!-- column  -->
    <div class="col-lg-6 ml-auto">
           <iframe src="{{$site_data->address_2}}" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
        <div class="assist border m-t-20 text-center p-40 ">
            <h1 class="text-themecolor">Need Assistance </h1>
            <h2 class="text-themecolor"><b><i class="icon-Phone-2"></i>{{$site_data->tel_no}}</b> </h2>

        </div>
    </div>
    @else
     <div class="col-lg-12 ml-auto">
        <h5 class=" text-danger">
            Sorry!!! This number ({{$book_no}}) is incorrect or not avaibale. Please check once or try for our new booking. Thank You.
        </h5>
        <br>
        <div class="col-lg-6">
            <form action="{{ route('book-id.search') }}" method="post">
                {!!csrf_field()!!}
                <div class="form-group">
                    <label>Search Your Phone number</label>
                    <input type="text" class="form-control" name="phone_no" placeholder="Enter your phone number" required>
                    <br>
                    <button type = "submit" class = "booking_search"> Search</button>
                </div>
        </form>
        </div>
        <a href="{{route('appointment')}}"> <h4 class="text-info">!! Click For New Booking Here !! </h4></a>
     </div>

     @endif

</div>
</div>
</div>
@endsection
