@extends('layouts.super-admin.layouts')
@section('content')
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10">Edit Notice</h5>
                                    </div>
                                    <div class="button-card text-right">
                                        <a href="{{ route('notice.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Notice List
                                        </a>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('notice.index')}}">Notices</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Edit Notice</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form method="post" action="{{route('notice.update',$notice->id)}}" autocomplete="off" data-parsley-validate>
                        {!! csrf_field() !!}
                        @include('super-admin.notice.form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('page-specific-scripts')
    <script type="text/javascript">
        $(document).ready(function() { $('form').parsley(); });
    </script>
@endsection
