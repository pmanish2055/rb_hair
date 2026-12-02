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
                                        <h5 class="m-b-10">Edit Service</h5>
                                    </div>
                                    <div class="button-card text-right">
                                        <a href="{{ route('service.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Service List
                                        </a>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="{{route('service.index')}}">Service</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Edit Service</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form method="post" action="{{route('service.update',$service->id)}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate>
                        {!! csrf_field() !!}
                        @include('super-admin.service.form')
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('page-specific-scripts')
<script type="text/javascript">
    $(document).ready(function() {
        $('form').parsley();
        $('.provide-measure-time').on('click', function(e){
            e.preventDefault();
            $('#time_measure').val($(this).data('measure'));
            $('#text-display').html($(this).data('measure'));
        });
        $( "#to-time-to-perform" ).on('keyup', function() {
            // alert();
           $('#time_to_perform').val($(this).val());
        });
    });
</script>
@endsection
