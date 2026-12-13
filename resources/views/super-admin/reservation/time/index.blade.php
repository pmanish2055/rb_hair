@extends('layouts.super-admin.layouts')
@section('content')
    <section class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <!-- [ breadcrumb ] start -->
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10"></h5>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="javascript:">Time List</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ breadcrumb ] end -->
                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <!-- [ configuration table ] start -->
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Disabed Time List</h5>
                                        </div>
                                        <div class="button-card text-right ">
                                            <a href="{{route('time.manage')}}"><button type="button" class="btn btn-success"><i class="fas fa-clock"></i> Disable Your Time</button></a>
                                        </div>
                                        <div class="card-block">
                                            @if($time_list->count()>0)
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover todo-list ui-sortable">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Date</th>
                                                            <th>Time</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($time_list as $k=>$time)
                                                    <tr class="unread">
                                                        <td>{{$k+1}}</td>
                                                        <td>
                                                            <h6 class="text-muted">{{date('d M, Y', strtotime($time->booking_date))}}</h6>
                                                        </td>
                                                        <td>
                                                            {{$time->booking_time}}
                                                        </td>
                                                        <td>@if($time->status=='in_active')<a  class="label theme-bg text-white f-12">Disabled</a> @endif</td>
                                                        <td><a href="#" class="label theme-bg2 text-white f-12" data-toggle="modal" data-target="#timeEnable-{{$k}}">Enable Now</a>
                                                            <!-- delete -->
                                                            <div class="modal fade" id="timeEnable-{{$k}}" tabindex="-1" role="dialog">
                                                                <div class="modal-dialog" role="document">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h4 class="modal-title" id="defaultModalLabel">Time Enable Attention !!!</h4>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            Do You Want To Enable This Time</b>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <a href="{{route('time.damage',$time->id)}}" class="btn btn-success">Yes, Enable It! </a>
                                                                            <button type="button" class="btn btn-danger" data-dismiss="modal">No, Cancel!</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                   </tbody>
                                                </table>
                                                <div class="mt-3 d-flex justify-content-end">
                                                    <ul class="pagination">
                                                        {!! $time_list->render() !!}
                                                    </ul>
                                                </div>
                                            </div>
                                            @else
                                            <h4 class="alert alert-info">You have not make any time disabled.</h4>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@stop
