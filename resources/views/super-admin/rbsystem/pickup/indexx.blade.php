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
                                    <li class="breadcrumb-item"><a href="javascript:"><i class="feather icon-home"></i>System</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:">Pickup/Payments</a></li>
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
                            <!-- [ form-element ] start -->
                            <div class="col-sm-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Pickup/Payments</h5><br>
                                        <span  class="text-info">*All Cash will be in $. So, Write amount only. for example:- 200</span>
                                    </div>
                                    <div class="card-body">
                                        <form method="post" action="{{route('pickup.store')}}">
                                            {!!csrf_field()!!}
                                        <div class="row justify-content-center">
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label>Choose Date</label>
                                                     <input id="d_auto" class="form-control" data-provide="datepicker" name="booking_date" placeholder="Choose Date" name="new_date" value="{{ old('date_created', Carbon\Carbon::today()->format('m/d/Y'))}}">
                                                </div>
                                            </div>

                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label for="float">Float</label>
                                                    @foreach($float as $fl)
                                                    <input type="text" class="form-control" id="float" value="{{$fl->float_cash}}" name = "float_cash" readonly>
                                                    @endforeach
                                                </div>

                                            </div>

                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label for="cash_total">Cash Total</label>
                                                    <input type="text" class="form-control" id="cash_total" value="{{$sum_today_price}}" name="today_cash" readonly>
                                                </div>

                                            </div>

                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label for="card_sales">EFTPOS/ Card Sales</label>
                                                    <input type="text" class="form-control" id="card_sales" value="{{$sum_today_card_price}}"  name="card_total_cash" readonly>
                                                </div>

                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label for="deposit">Deposit</label>
                                                    <input type="text" class="form-control price" id="deposit" placeholder="Enter Deposit Amount" name="deposit_cash" onkeyup="moneyTill()">
                                                     <span class="text-danger">{{ $errors->first('deposit_cash') }}</span>
                                                </div>

                                            </div>

                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label for="till_money">Money In Till Date</label>
                                                    @foreach($moneyTill as $mt)
                                                    <input type="text" class="form-control" id="till_money"  name="till_money" value="{{$mt->till_money}}"  readonly>
                                                    @endforeach
                                                </div>

                                            </div>

                                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js "></script>

                                                <script>
                                                // we used jQuery 'keyup' to trigger the computation as the user type
                                                $('.price').keyup(function () {

                                                // initialize the sum (total price) to zero
                                                var sum = 0;
                                                var totsales = 0;
                                                 
                                                // we use jQuery each() to loop through all the textbox with 'price' class
                                                // and compute the sum for each loop
                                                $('.price').each(function() {
                                                    var todayAmt = parseFloat(document.getElementById('cash_total').value);
                                                    var cardAmt = parseFloat(document.getElementById('card_sales').value);
                                                    var floatAmt = parseFloat(document.getElementById('float').value);
                                                    sum = todayAmt + floatAmt - Number($(this).val());
                                                    totsales = todayAmt +  cardAmt - sum;

                                                });
                                                 
                                                // set the computed value to 'money till now' textbox
                                                $('#till_money').val(sum);

                                                // set the computed value to 'total sales' textbox
                                                $('#total_sales').val(totsales);
                                                 
                                                });
                                                </script>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label for="total_sales_cash">Total Sales</label>
                                                    @foreach($total_sales as $ts)
                                                    <input type="text" class="form-control" id="total_sales"  name="total_sales_cash" value="{{$ts->total_sales_cash}}" readonly>
                                                    @endforeach
                                                </div>

                                            </div>

                                            <div class="col-md-8 text-right">
                                            <button type="sumbit" class="btn btn-success sweet-success">Save </button>
                                            </div>
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- [ form-element ] end -->
                    </div>
                </div>
             
            </div>
        </div>

    </div>

    
</section>

@stop