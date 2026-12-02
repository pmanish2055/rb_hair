<!-- Load Facebook SDK for JavaScript -->
      <div id="fb-root"></div>
      <script>
        window.fbAsyncInit = function() {
          FB.init({
            xfbml            : true,
            version          : 'v4.0'
          });
        };

        (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));</script>

      <!-- Your customer chat code -->
      <div class="fb-customerchat"
        attribution=setup_tool
        page_id="394675844390872"
  theme_color="#67b868"
  logged_in_greeting="Hi! How can we help you? Do you need any appointment?"
  logged_out_greeting="Hi! How can we help you? Do you need any appointment?">
      </div>

        <!-- social -->
        <nav class="social" id="pc">
          <ul>
              @if($site_data->facebook)
              <li><a href="{{$site_data->facebook}}"><i class="icon-Facebook-2"></i><b>Facebook</b></a></li>@endif
              @if($site_data->instagram)
              <li><a href="{{$site_data->instagram}}"><i class="icon-Instagram"></i><b>Instagram</b></a></li>@endif
              @if($site_data->youtube)
              <li><a href="{{$site_data->youtube}}"><i class="icon-Youtube"></i><b>YouTube</b></a></li>
              @endif
              <li><a href="{{ route('brochure.download', $site_data->id) }}"><i class="icon-Download"></i><b>Brochure</b></a></li>
             <li><a href="{{route('appointment')}}" onclick="window.open(this.href,'_blank');return false;"><i class="icon-Edit"></i><b>Appointment</b></a></li>
             
          </ul>
      </nav>

            <!-- footer -->
            <!-- ============================================================== -->
            <div class="footer2 font-14 bg-dark">
                <div class="f2-middle">
                    <div class="container">
                        <div class="row">
                            <!-- Column -->
                            <div class="col-lg-4 col-md-6">
                                {!!$site_data->footer_content!!}
                                <div class="map">
                                    
                                </div>
                                <div class="m-t-20 m-b-30">
                                    @if($site_data->facebook)
                                    <a href="{{$site_data->facebook}}" class="link"><i class="fa fa-facebook"></i></a>
                                    @endif
                                    @if($site_data->instagram)
                                    <a href="{{$site_data->instagram}}" class="link"><i class="fa fa-instagram"></i></a>
                                    @endif
                                    @if($site_data->twitter)
                                    <a href="{{$site_data->twitter}}" class="link"><i class="fa fa-twitter"></i></a>
                                    @endif
                                    @if($site_data->youtube)
                                    <a href="{{$site_data->youtube}}" class="link"><i class="fa fa-youtube"></i></a>
                                    @endif
                                    
                                </div>
                            </div>
                            <!-- Column -->
                            <div class="col-lg-2 col-md-6">
                                <?php
                                \App\Helpers\TreeHelper::$level = 0;
                                \App\Helpers\TreeHelper::$result = null;
                            ?>
                        {!! \App\Helpers\TreeHelper::footerMenu(24,'','general-listing','')!!}
                             
                            </div>
                            <!-- Column -->
                            <!-- Column -->
                            <div class="col-lg-3 col-md-6 info-box">
                                @if($site_data->address)
                                <div class="d-flex no-block">
                                    <div class="display-7 m-r-20 align-self-top"><i class="icon-Location-2"></i></div>
                                    <div class="info">
                                        {{$site_data->address}}
                                    </div>
                                </div>
                                @endif
                                @if($site_data->open_hours)
                                <div class="d-flex no-block">
                                    <div class="display-7 m-r-20 align-self-top"><i class="icon-Over-Time"></i></div>
                                    <div class="info">
                                        <span class="font-medium text-muted db  m-t-5">{{$site_data->open_hours}}</span>
                                    </div>
                                </div>
                                @endif
                                @if($site_data->tel_no)
                                <div class="d-flex no-block">
                                    <div class="display-7 m-r-20 align-self-top"><i class="icon-Phone-2"></i></div>
                                    <div class="info">
                                        <span class="font-medium text-muted db  m-t-5">{{$site_data->tel_no}}</span>
                                    </div>
                                </div>
                                @endif
                                @if($site_data->email)
                                <div class="d-flex no-block">
                                    <div class="display-7 m-r-20 align-self-top"><i class="icon-Mail-2"></i></div>
                                    <div class="info">
                                        <a href="mailto:{{$site_data->email}}" class="font-medium text-muted db  m-t-5">{{$site_data->email}}</a>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <!-- Column -->
                            <!-- Column -->
                            <div class="col-lg-3 col-md-6">
                                <div class="subscribe-box">
                                    <div class="display-4 text-white"><i class="icon-Mail-3"></i></div>
                                    {!!$site_data->subscribe_content!!}
                                    {{--<form method="post" action="{{route('newsletter.subscriber')}}">--}}

                                        <div class="m-b-20">
                                            <input class="form-control" placeholder="Enter Your Email" id="email" name="email">
                                        </div>
                                        <button class="btn btn-info" id="submit-newsletter_2">Subscribe</button>
                                        <span class="text-danger" id="error-message"></span>
                                        <span class="text-success" id="error-success"></span>
                                    {{--</form>--}}
                                </div>

                            </div>
                            <div class="col-lg-12 col-md-12 text-center m-t-10">
    <div>
        &copy; Rajbhandari Group Pvt. Ltd. <script>document.write(new Date().getFullYear())</script></small>. All Rights Reserved.
    </div>
    <div class="copyright-text text-muted small m-t-5">
        
        Developed By: <a href="https://www.maptechnepal.com" class="text-themecolor" target="_blank">M.A.P. Tech</a>
</div>
    </div>
</div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End footer -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Back to top -->
            <!-- ============================================================== -->
            <a class="bt-top btn btn-circle btn-md btn-info" href="#top"><i class="ti-arrow-up"></i></a>
        </div>
        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Wrapper -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- All Jquery -->
    <!-- ============================================================== -->
    <script src="{{asset('resources/front-end/assets/vendor/jquery/dist/jquery.min.js')}}"></script>
    <!-- Bootstrap popper Core JavaScript -->
    <script src="{{asset('resources/front-end/assets/vendor/popper/dist/popper.min.js')}}"></script>
    <script src="{{asset('resources/front-end/assets/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
    <!-- This is for the animation -->
    <script src="{{asset('resources/front-end/assets/vendor/aos/dist/aos.js')}}"></script>
    <!--Custom JavaScript -->
    <script src="{{asset('resources/front-end/js/custom.min.js')}}"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.10.0/js/lightbox.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugins -->
    <!-- ============================================================== -->
    <script src="{{asset('resources/front-end/js/jquery.touchSwipe.min.js')}}"></script>
    <script src="{{asset('resources/front-end/assets/vendor/bootstrap-touch-slider/bootstrap-touch-slider.js')}}"></script>
    <script src="{{asset('resources/front-end/assets/vendor/owl.carousel/dist/owl.carousel.min.js')}}"></script>
    
<script src="{{asset('resources/super-admin/plugins/bootstrap-datetimepicker/js/bootstrap-datepicker.min.js')}}"></script>
<script src="{{asset('resources/super-admin/js/pages/ac-datepicker.js')}}"></script>

@yield('page-specific-scripts')
    <script type="text/javascript">



// NEWLY EDIT START
    var stylist_id='';
    service_id = [];
    function setStylistId(id) {
        stylist_id = id;
        $('#stylist_id').val(id);
    }

    function moveNumbers(num) {
        var txt=document.getElementById("result").value;
        txt=num;
        document.getElementById("result").value=txt;
        var time = txt;
        // alert(stylist_id);
        $.ajax({
         		 url:"{{route('appointment.getTimeTo')}}",
         		 data:{
                      time:time,
                      stylist_id:stylist_id,
                      service_id:service_id,
                    },
                    type: "get",
                    dataType: 'json',
         		 success:function(data)
         		 {     
                    $("#booking_time_to").val(data);
         		 },
         		 error: function(e) {
                  console.log(e.responseText);
                 }
                 

        });
    }

    $(document).ready(function(){
        $(document).on('change', '.subSer', function() {
            if(this.checked) {
                service_id.push($(this).val());
                console.log(service_id);
            }else{
                service_id.splice($.inArray($(this).val(), service_id),1);
                console.log(service_id);
            }
        });
    });


  $('.stylist').on('click', function(e){
    e.preventDefault();
    setStylistId($(this).data('id'));
    $('.select-btn').text($(this).text());
  });


    // NEWLY EDIT ENDED



    $('#refresh').click(function(){
        $.ajax({
            type:'GET',
            url:'{{route('refreshcaptcha')}}',
            success:function(data){
                $(".captcha span").html(data.captcha);
            }
        });
    });

    $('#submit-newsletter_2').click(function(){
        var email=$("#email").val();
        $('.error-tag').empty();
        $('.success-tag').empty();
        $.ajax({
            method: 'POST',
            url: '{{ route('newsletter.subscriber') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                email:email,
            },
            dataType: "json",
            success:function(data){
                $("#error-success").append('<p class="success-tag">Thank You For Your subscription.</p>');
            },
            error: function (data, textStatus, errorThrown) {
                $("#error-message").append('<p class="error-tag">'+data.responseJSON.errors.email+'</p>');
            }
        });
    });
</script>

    <script type="text/javascript">
    $('#slider4').bsTouchSlider();
    $(".carousel .carousel-inner").swipe({
        swipeLeft: function(event, direction, distance, duration, fingerCount) {
            this.parent().carousel('next');
        },
        swipeRight: function() {
            this.parent().carousel('prev');
        },
        threshold: 0
    });
    /*******************************/
    // this is for the testimonial 4
    /*******************************/
    $('.testi4').owlCarousel({
        loop: true,
        margin: 30,
        nav: false,
        dots: true,
        autoplay: true,
        responsiveClass: true,
        responsive: {
            0: {
                items: 1

            },
            1650: {
                items: 1
            }
        }
    })

      function getTime(d_today) {
        var timeArray = ["9:30 AM","9:45 AM", "10:00 AM", "10:15 AM","10:30 AM","10:45 AM", "11:00 AM","11:15 AM", "11:30 AM","11:45 AM", "12:00 PM","12:15 PM", "12:30 PM", "12:45 PM", "1:00 PM", "1:15 PM", "1:30 PM", "1:45 PM", "2:00 PM", "2:15 PM","2:30 PM", "2:45 PM","3:00 PM","3:15 PM", "3:30 PM","3:45 PM", "4:00 PM", "4:15 PM","4:30 PM","4:45 PM", "5:00 PM", "5:15 PM", "5:30 PM","5:45 PM",  "6:00 PM", "6:15 PM", "6:30 PM"];
//        $('#reserve,#date').onChange(function () {
        $.ajax({
            method: 'POST',
            url: '{{ route('get-time') }}',
            data: {
                '_token': '{{ csrf_token() }}',
                date: d_today,
                stylist_id:stylist_id,
            },
            dataType: "json",
            success: function (response) {
                console.log(response);
                if(response==1){
                    $('#date-fixed-button').empty();
                    $.each(timeArray, function(key, value){
                            $('#date-fixed').show();
                            $('#date-fixed-button').append('<button type="button" class="btn waves-effect btn-sm waves-light btn-outline-success" value = "'+value+'" name="time" onclick="moveNumbers(this.value)">'+value+'</button>');
                        }

                    );
                }
                else if(response==0){
                    $('#date-fixed').hide();
                }
                else {
                    $('#date-fixed-button').empty();
                    $('#date-fixed').show();
                    $.each(timeArray, function(key, value){
                        if (jQuery.inArray(value, response)!== -1) {
                            console.log(value);
                            $('#date-fixed-button').append('<button type="button" class="btn waves-effect btn-sm booked disabled" value = "'+value+'" name="time">'+value+'</button>');
                        }
                        else{
                            $('#date-fixed-button').append('<button type="button" class="btn waves-effect btn-sm waves-light btn-outline-success" value = "'+value+'" name="time" onclick="moveNumbers(this.value)">'+value+'</button>');
                        }
                    });
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.log(errorThrown)
            }
        });
//        });
    }

    </script>
</body>

</html>