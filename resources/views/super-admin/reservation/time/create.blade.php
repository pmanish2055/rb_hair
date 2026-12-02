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
                                    <h5 class="m-b-10">Time Management</h5>
                                </div>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:">Disable Time</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <form method="post" action="{{route('time.manage.disabled')}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate novalidate>
                    {!! csrf_field() !!}

                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <div class="col-sm-12">
                                    <!-- [ form-element ] start -->
                                    <div class="col-sm-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Time Management</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="date">Select Date</label>
                                                            <input id="d_today" class="form-control" data-provide="datepicker" name="booking_date" placeholder="Choose Date" value = "{{ old('date_created', Carbon\Carbon::today()->format('m/d/Y'))}}" onchange="getBTime(this.value)">
                                                        <span class="text-danger">{{ $errors->first('booking_date') }}</span>
                                                        </div>
                                                        <div class="form-group" id="date-fixed" style="display: none;">
                                                            <label>Available Time</label>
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
                                                        <button type="submit" class="btn btn-danger"><i class="fas fa-check"></i> Disable Time</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div >
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

