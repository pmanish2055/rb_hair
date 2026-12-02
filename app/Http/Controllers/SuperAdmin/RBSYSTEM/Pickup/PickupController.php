<?php

namespace App\Http\Controllers\SuperAdmin\RBSYSTEM\Pickup;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\PickUp\PickUp;
use App\Models\Model\SuperAdmin\Reservation\Reservation;
use App\Models\Model\SuperAdmin\Clients\Clients;
use Kamaln7\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Input;
use Carbon\Carbon;

class PickupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //to get today cash
        $today_date= old('date_created', \Carbon\Carbon::today()->format('Y-m-d'));
        // dd($today_date);
        $yesterday_date= old('date_created', \Carbon\Carbon::yesterday()->format('Y-m-d'));
        // dd($yesterday_date);

        $sum_today_price = Clients::where('status','active')->whereDate('received_date','=', $today_date)->sum('cash_paid');

        // dd($sum_today_price);

        $sum_today_card_price = Clients::whereDate('received_date','=', $today_date)->sum('card_paid');
        // dd($sum_today_card_price);

        $float = PickUp::where('status','active')->whereDate('new_date','=', $yesterday_date)->take(1)->get();

        $moneyTill = PickUp::where('status','active')->whereDate('new_date','=', $yesterday_date)->take(1)->get();

        $total_sales = PickUp::where('status','active')->whereDate('new_date','=', $yesterday_date)->take(1)->get();

        return view('super-admin.rbsystem.pickup.index', compact('sum_today_price', 'sum_today_card_price', 'total_sales', 'float', 'moneyTill'));
    }

    public function save(Request $request)
    {
        // dd("here");
         $rules = array(
            "deposit_cash" => "required",
        );

        $validator = validator(Input::all(), $rules);

        if ($validator->fails()) {

            return redirect()->back()->withInput()->withErrors($validator);
        }

        // $yesterday_date= old('date_created', \Carbon\Carbon::yesterday()->format('Y-m-d'));

        // $pickUP = PickUp::where('status','active')->whereDate('new_date','=', $yesterday_date)->firstOrFail();
        
        $data  = array(
            'old_date' => Carbon::parse($request->new_date)->format('Y-m-d'),
            'float_cash'=>$request->till_money,
            'sum_today_cash'=>$request->today_cash,
            'sum_today_card_cash'=>$request->card_total_cash,
            'deposit_cash'=>$request->deposit_cash,
            'till_money'=>$request->till_money,
            'total_sales_cash'=>$request->total_sales_cash,
            'new_date'=>Carbon::parse($request->new_date)->format('Y-m-d'),
            'status'=>'active',
        );

        PickUp::createModel($data);
          Toastr::success('PickUp Payment is Updated', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('superadmin.rbsystem.pickup');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
