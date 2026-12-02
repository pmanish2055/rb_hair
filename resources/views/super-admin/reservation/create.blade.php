@extends('layouts.super-admin.layouts')
@section('page-specific-css')
    <!-- Bootstrap Select Css -->
@stop
@section('content')
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10">Book Appointment</h5>
                                    </div>
                                    <div class="button-card text-right">
                                        <a href="{{ route('reservation.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Booking List
                                        </a>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('reservation.index') }}">Booking List</a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="javascript:">Add Booking</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ breadcrumb ] end -->

                    <form method="post" action="{{ route('reservation.mail') }}" enctype="multipart/form-data"
                        autocomplete="off" data-parsley-validate novalidate class="booking-form">
                        {!! csrf_field() !!}

                        <div class="main-body">
                            <div class="page-wrapper">
                                <div class="row">
                                    <!-- Left column: booking + client -->
                                    <div class="col-lg-5">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Booking Information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="stylist_select">Assign Stylist</label>
                                                            <select id="stylist_select" class="form-control">
                                                                <option value="">Choose a stylist</option>
                                                                @foreach ($stafs as $stylist)
                                                                    <option value="{{ $stylist->id }}">
                                                                        {{ $stylist->staff_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <input type="hidden" name="stylist" id="stylist_id">
                                                            <span class="text-danger">{{ $errors->first('stylist') }}</span>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="d_today">Choose Date For Booking</label>
                                                            <input id="d_today" class="form-control"
                                                                data-provide="datepicker" name="booking_date"
                                                                placeholder="Choose Date"
                                                                onchange="getBTime(this.value)">
                                                            <span
                                                                class="text-danger">{{ $errors->first('booking_date') }}</span>
                                                        </div>

                                                        <div class="form-group form-group--full booking-time-group"
                                                            id="date-fixed" style="display: none;">
                                                            <label>Available Time Slots</label>
                                                            <div class="time-slots" id="date-fixed-button"></div>
                                                            <label class="selected-time-label" for="result">Selected Time</label>
                                                            <input type="text" id="result" class="form-control"
                                                                name="booking_time" readonly
                                                                placeholder="Select a time slot above">
                                                            <span
                                                                class="text-danger">{{ $errors->first('booking_time') }}</span>
                                                            <script>
                                                                function moveNumbers(num) {
                                                                    var txt = document.getElementById("result").value;
                                                                    txt = num;
                                                                    document.getElementById("result").value = txt;
                                                                }
                                                            </script>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Client Information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="name">Name</label>
                                                            <input type="text" class="form-control" name="name"
                                                                id="name" placeholder="Enter Full Name"
                                                                parsley-trigger="change" required>
                                                            <span class="text-danger">{{ $errors->first('name') }}</span>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="phone">Phone Number</label>
                                                            <input type="text" class="form-control" name="phone"
                                                                id="phone" placeholder="Enter Client Number"
                                                                parsley-trigger="change" required>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="email">Email</label>
                                                            <input type="text" class="form-control" name="email"
                                                                id="email" placeholder="Enter Client Email"
                                                                parsley-trigger="change" required>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="d_auto">Date of Birth</label>
                                                            <input id="d_auto" class="form-control"
                                                                data-provide="datepicker" name="dob"
                                                                placeholder="Date of Birth">
                                                        </div>

                                                        <div class="form-group form-group--full">
                                                            <label for="address">Address</label>
                                                            <input type="text" class="form-control" name="address"
                                                                id="address" placeholder="Enter Client Address"
                                                                parsley-trigger="change">
                                                        </div>

                                                        <div class="form-group form-group--full">
                                                            <label for="inform_via">How Do You Know About Us?</label>
                                                            <select class="form-control" id="inform_via"
                                                                name="inform_via">
                                                                <option value="Walk in">Walk In</option>
                                                                <option value="Friends">Friends</option>
                                                                <option value="Relatives">Relatives</option>
                                                                <option value="Facebook">Facebook</option>
                                                                <option value="Website">Website</option>
                                                                <option value="Brochure and Pamplet">Brochure and
                                                                    Pamplet</option>
                                                                <option value="Other">Others</option>
                                                            </select>
                                                        </div>

                                                        <div class="form-group form-group--full">
                                                            <label for="body_message">Comments or Message (If Any)</label>
                                                            <textarea name="body_message" id="body_message" rows="4"
                                                                class="form-control"
                                                                placeholder="Enter Message here."></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right column: services -->
                                    <div class="col-lg-7">
                                        <div class="card service-card">
                                            <div class="card-header">
                                                <h5>Service Information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="service-picker-toolbar">
                                                    <label>Choose Services</label>
                                                    <span class="service-count" id="serviceCount">0 selected</span>
                                                </div>
                                                <div class="service-search-wrap">
                                                    <i class="fas fa-search"></i>
                                                    <input type="text" id="serviceSearch" class="form-control"
                                                        placeholder="Search services...">
                                                </div>
                                                <div class="service-picker-scroll-wrap">
                                                    <div class="service-picker-scroll">
                                                        <div class="custom-control custom-checkbox service-picker">
                                                            {!! \App\Helpers\TreeHelper::mainCat($name = 'categories[]', $subname = 'sub_categories[]', $table = 'service_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc') !!}
                                                        </div>
                                                    </div>
                                                    <button type="button" class="service-scroll-hint" id="serviceScrollHint">
                                                        <i class="fas fa-chevron-down"></i> More services
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="ui-form-actions booking-form-actions">
                                    <button type="submit" class="btn btn-success ui-submit-btn">
                                        <i class="fas fa-paper-plane"></i> Book Appointment
                                    </button>
                                    <a href="{{ route('reservation.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-specific-scripts')
    <script>
        $(document).ready(function() {
            $('#stylist_select').on('change', function() {
                $('#stylist_id').val($(this).val());
            });

            function updateServiceCount() {
                var count = $('.service-picker input[type="checkbox"]:checked').length;
                $('#serviceCount').text(count + ' selected');
            }
            updateServiceCount();
            $('.service-picker').on('change', 'input[type="checkbox"]', updateServiceCount);

            var $serviceScroll = $('.service-picker-scroll');
            var $serviceWrap = $('.service-picker-scroll-wrap');

            function updateScrollHint() {
                if (!$serviceScroll.length) return;
                var el = $serviceScroll[0];
                var scrollable = el.scrollHeight > el.clientHeight + 4;
                $serviceWrap.toggleClass('is-scrollable', scrollable);
                $serviceWrap.toggleClass('at-bottom', !scrollable || el.scrollTop + el.clientHeight >= el.scrollHeight - 8);
            }
            updateScrollHint();
            $serviceScroll.on('scroll', updateScrollHint);
            $(window).on('resize', updateScrollHint);
            $('#serviceScrollHint').on('click', function() {
                $serviceScroll.animate({ scrollTop: $serviceScroll.scrollTop() + 320 }, 220);
            });

            $('#serviceSearch').on('input', function() {
                var query = $.trim($(this).val()).toLowerCase();
                $('.service-picker > ul > li').each(function() {
                    var $group = $(this);
                    var groupMatches = $group.children('.custom-control-label').text().toLowerCase().indexOf(query) !== -1;
                    var childMatches = false;

                    $group.find('ul > li').each(function() {
                        var $child = $(this);
                        var matches = !query || groupMatches || $child.text().toLowerCase().indexOf(query) !== -1;
                        $child.toggle(matches);
                        if (matches && query) childMatches = true;
                    });

                    $group.toggle(!query || groupMatches || childMatches);
                });
                updateScrollHint();
            });
        });
    </script>
@endsection
