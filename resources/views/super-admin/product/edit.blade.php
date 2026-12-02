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
                                        <h5 class="m-b-10">Edit Product</h5>
                                    </div>
                                    <div class="button-card text-right">
                                        <a href="{{ route('product.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Product List
                                        </a>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="{{route('product.index')}}">Product</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Edit Product</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form method="post" action="{{route('product.update',$product->id)}}" enctype="multipart/form-data" autocomplete="off" data-parsley-validate>
                        {!! csrf_field() !!}
                        @include('super-admin.product.form')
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
        });

            document.getElementById('sales').style.display ='none';
        function sale(){
  document.getElementById('sales').style.display ='inline';
}
function neww(){
  document.getElementById('sales').style.display ='none';
}
function no(){
  document.getElementById('sales').style.display ='none';
}
    </script>
@endsection
