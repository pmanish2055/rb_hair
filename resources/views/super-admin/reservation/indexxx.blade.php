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
                                    <li class="breadcrumb-item"><a href="javascript:">Booking</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="main-body">
                    <div class="page-wrapper">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Booking List</h5>
                                        </div>
                                        <div class="button-card text-right ">
                                            <div class="btn-group mb-2 mr-2">
                                                <a href="{{route('reservation.create')}}"><button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Add New Booking </button></a> &nbsp;&nbsp;
                                            </div>
                                        </div>
                                        <div class="card-block">
                                            <div class="table-responsive">
                                                <table id="sortable" class="table table-hover todo-list ui-sortable">
                                                    <thead>
                                                        <tr>
                                                            <th>S.N.</th>
                                                            <th>Client Name</th>
                                                            <th>Booked Service Category</th>
                                                            <th>Booked Service Name</th>
                                                            {{-- <th>Booking Created</th> --}}
                                                            <th>Booked Date & Time</th>
                                                            <th>Confirmation</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($reservations as $k=>$reservation)
                                                        <tr id="{{$reservation->id}}">
                                                            <td>{{$k+1}}</td>
                                                           @if($reservation->is_read =="no")
                                                           <td>{{$reservation->name}} <span class="text text-danger"> (New Booking)</span></td>
                                                           @else
                                                           <td>{{$reservation->name}}</td>
                                                           @endif
                                                            <td>
                                                                @if($reservation->categories)
                                                                  @foreach(explode(';', $reservation->categories) as $cat_info) 
                                                                    <h6 class="text-muted">{{$cat_info}}</h6>
                                                                  @endforeach
                                                                @endif
                                                            
                                                            </td>
                                                            <td>
                                                                @if($reservation->sub_categories)
                                                                  @foreach(explode(';', $reservation->sub_categories) as $serv_cat_info) 
                                                                    <h6 class="text-muted">{{$serv_cat_info}}</h6>
                                                                  @endforeach
                                                                @endif
                                                            </td>
                                                            {{-- <td>{{date('d M, Y', strtotime($reservation->created_at))}}
                                                            </td> --}}
                                                            <td>{{date('d M, Y', strtotime($reservation->booking_date))}} at {{$reservation->booking_time}}</td>
                                                            <td>
                                                                <a href="{{route('reservation.further.details',$reservation->id)}}">View More</a>
                                                            </td>
                                                            
                                                    <td>
                                                        <a href="{{route('booking.custom',$reservation->id)}}" ><i class="fas fa-edit"></i></a><i class="fas fa-trash" data-toggle="modal" data-target="#deleteModal-{{$k}}"></i>
                                                        
                                                        <!-- delete -->
                                                        <div class="modal fade" id="deleteModal-{{$k}}" tabindex="-1" role="dialog">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title" id="defaultModalLabel">Confirm Delete</h4>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        Are you sure you want to delete <b>{{$reservation->name}}</b>?</div>
                                                                    <div class="modal-footer">
                                                                        <a href="{{route('reservation.destroy',$reservation->id)}}" class="btn btn-danger">Delete</a>
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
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
                                                {!! $reservations->render() !!}
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ configuration table ] end -->
                    </div>
                {{-- </form> --}}
            </div>
        </div>
    </div>
</div>
</div>
</section>
@stop