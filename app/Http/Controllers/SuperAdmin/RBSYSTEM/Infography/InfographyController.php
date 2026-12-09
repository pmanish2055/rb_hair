<?php

namespace App\Http\Controllers\SuperAdmin\RBSYSTEM\Infography;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Clients\Clients;
use App\Models\Model\SuperAdmin\Clients\ReceivedServiceInfo;
use App\Models\Model\SuperAdmin\Service\ServiceCategory;
use App\Models\Model\SuperAdmin\PickUp\PickUp;
use Kamaln7\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Input;
use Carbon\Carbon;
use Charts;
use DB;


class InfographyController extends Controller
{

    public function index()
    {

    //Today Income by cash
        $today_date= old('date_created', \Carbon\Carbon::today()->format('Y-m-d'));
        $today_price_1 =Clients::where('status','active')->whereDate('received_date','=', $today_date)->sum('cash_paid');
        $today_price = number_format($today_price_1, 2, '.', ',');
        
    //Today Income by card
        $today_card_price_1 = Clients::where('status','active')->whereDate('received_date','=', $today_date)->sum('card_paid'); 
         $today_card_price = number_format($today_card_price_1, 2, '.', ',');
        
    //Overall Income Till Now
        $sum_priced = ReceivedServiceInfo::sum('price');
    //   $sum_price = round($sum_priced, 1);
    $sum_price = number_format($sum_priced, 2, '.', ',');
        // Chart of clients by month (current year)
        $clientList = Clients::where(DB::raw("(DATE_FORMAT(created_at,'%Y'))"), date('Y'))->get();
        $chart = Charts::database($clientList, 'bar', 'chartjs')
            ->title('')
            ->elementLabel('Clients')
            ->height(260)
            ->responsive(true)
            ->colors(['#0f766e'])
            ->groupByMonth(date('Y'), true);

        // Recommendation sources (all time)
        $fr = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Friends')->count();
        $r = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Relatives')->count();
        $wi = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Walk in')->count();
        $fb = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Facebook')->count();
        $ws = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Website')->count();
        $bp = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Brochure and Pamplet')->count();
        $ot = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Other')->count();

        $sourceLabels = ['Walk In', 'Friends', 'Relatives', 'Facebook', 'Website', 'Brochure', 'Others'];
        $sourceValues = [$wi, $fr, $r, $fb, $ws, $bp, $ot];
        $sourceColors = ['#0f766e', '#2563eb', '#8b5cf6', '#f59e0b', '#06b6d4', '#f43f5e', '#94a3b8'];
        if (array_sum($sourceValues) == 0) {
            $sourceLabels = ['No data yet'];
            $sourceValues = [1];
            $sourceColors = ['#e2e8f0'];
        }
        $pie = Charts::create('pie', 'chartjs')
            ->title('')
            ->colors($sourceColors)
            ->labels($sourceLabels)
            ->values($sourceValues)
            ->height(240)
            ->responsive(true);

        // Services overview (top active categories)
        $cat = ServiceCategory::where('status', 'active')->orderBy('order', 'asc')->pluck('title')->values();
        $serviceLabels = [];
        $serviceTotals = [];
        foreach ($cat->take(10) as $catTitle) {
            $serviceLabels[] = $catTitle;
            $serviceTotals[] = ReceivedServiceInfo::where('status','active')->where('service_categories', '=', $catTitle)->count();
        }
        if (empty($serviceLabels)) {
            $serviceLabels = ['No services'];
            $serviceTotals = [0];
        }

        $per = Charts::create('bar', 'chartjs')
            ->title('')
            ->elementLabel('Services')
            ->labels($serviceLabels)
            ->values($serviceTotals)
            ->height(260)
            ->responsive(true)
            ->colors(['#6366f1']);

        // Monthly bookings (current year)
        $bookingList = \App\Models\Model\SuperAdmin\Reservation\Reservation::whereYear('booking_date', date('Y'))->get();
        $bookingChart = Charts::database($bookingList, 'line', 'chartjs')
            ->title('')
            ->elementLabel('Bookings')
            ->height(260)
            ->responsive(true)
            ->colors(['#2563eb'])
            ->groupByMonth(date('Y'), true);

        // Booking status
        $approved = \App\Models\Model\SuperAdmin\Reservation\Reservation::where('is_approved','yes')->count();
        $pending = \App\Models\Model\SuperAdmin\Reservation\Reservation::where(function($q){ $q->where('is_approved','no')->orWhereNull('is_approved')->orWhere('is_approved',''); })->count();
        $booked = \App\Models\Model\SuperAdmin\Reservation\Reservation::where('is_booked','yes')->count();
        $statusLabels = ['Approved', 'Pending / Other', 'Booked'];
        $statusValues = [$approved, $pending, $booked];
        $statusColors = ['#10b981', '#f59e0b', '#6366f1'];
        if (array_sum($statusValues) == 0) {
            $statusLabels = ['No data yet'];
            $statusValues = [1];
            $statusColors = ['#e2e8f0'];
        }
        $statusPie = Charts::create('pie', 'chartjs')
            ->title('')
            ->labels($statusLabels)
            ->values($statusValues)
            ->height(240)
            ->responsive(true)
            ->colors($statusColors);

        // Monthly revenue (current year)
        $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $revData = [];
        for ($m=1; $m<=12; $m++) {
            $revData[] = round((float) ReceivedServiceInfo::whereYear('received_date', date('Y'))->whereMonth('received_date', $m)->sum('price'), 2);
        }
        $revenueChart = Charts::create('bar', 'chartjs')
            ->title('')
            ->elementLabel('Revenue ($)')
            ->labels($months)
            ->values($revData)
            ->height(260)
            ->responsive(true)
            ->colors(['#0ea5e9']);

        $totalClients = Clients::count();
        $totalBookings = \App\Models\Model\SuperAdmin\Reservation\Reservation::count();
        $totalServices = ReceivedServiceInfo::count();

        return view('super-admin.rbsystem.infography.index', compact( 'pie','chart', 'sum_price','today_price','today_card_price','per','bookingChart','statusPie','revenueChart','totalClients','totalBookings','totalServices'));
    }

    public function search(Request $request)
    {
        $select_date = $request->date_value;
        $selected_date = Carbon::parse($request->date_value)->format('Y-m-d');
        // dd($selected_date);
    // Today Income by cash
        $today_date = old('date_created', \Carbon\Carbon::today()->format('Y-m-d'));
        $today_price = number_format((float) Clients::where('status','active')->whereDate('received_date','=', $today_date)->sum('cash_paid'), 2, '.', ',');
    // Today Income by card
        $today_card_price = number_format((float) Clients::where('status','active')->whereDate('received_date','=', $today_date)->sum('card_paid'), 2, '.', ',');
    // Overall Income Till Now
        $sum_price = number_format((float) ReceivedServiceInfo::sum('price'), 2, '.', ',');
    //Todays Income by Date
        $sum_today_total_price = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->sum('price');
        $sum_today_total_price = number_format($sum_today_total_price, 2, '.', ',');

        // Chart of clients by month (current year)
        $clientList = Clients::where(DB::raw("(DATE_FORMAT(created_at,'%Y'))"), date('Y'))->get();
        $chart = Charts::database($clientList, 'bar', 'chartjs')
            ->title('')
            ->elementLabel('Clients')
            ->height(240)
            ->responsive(true)
            ->colors(['#0f766e'])
            ->groupByMonth(date('Y'), true);

        // Recommendation sources (selected date)
        $fr = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Friends')->count();
        $r = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Relatives')->count();
        $wi = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Walk in')->count();
        $fb = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Facebook')->count();
        $ws = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Website')->count();
        $bp = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Brochure and Pamplet')->count();
        $ot = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Other')->count();
        $sourceLabels = ['Walk In', 'Friends', 'Relatives', 'Facebook', 'Website', 'Brochure', 'Others'];
        $sourceValues = [$wi, $fr, $r, $fb, $ws, $bp, $ot];
        $sourceColors = ['#0f766e', '#2563eb', '#8b5cf6', '#f59e0b', '#06b6d4', '#f43f5e', '#94a3b8'];
        if (array_sum($sourceValues) == 0) {
            $sourceLabels = ['No data yet'];
            $sourceValues = [1];
            $sourceColors = ['#e2e8f0'];
        }
        $pie = Charts::create('pie', 'chartjs')
            ->title('')
            ->colors($sourceColors)
            ->labels($sourceLabels)
            ->values($sourceValues)
            ->height(240)
            ->responsive(true);

        // Services overview (selected date, top active categories)
        $cat = ServiceCategory::where('status', 'active')->orderBy('order', 'asc')->pluck('title')->values();
        $serviceLabels = [];
        $serviceTotals = [];
        foreach ($cat->take(10) as $catTitle) {
            $serviceLabels[] = $catTitle;
            $serviceTotals[] = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('service_categories', '=', $catTitle)->count();
        }
        if (empty($serviceLabels)) {
            $serviceLabels = ['No services'];
            $serviceTotals = [0];
        }
        $per = Charts::create('bar', 'chartjs')
            ->title('')
            ->elementLabel('Services (Selected Date)')
            ->labels($serviceLabels)
            ->values($serviceTotals)
            ->height(240)
            ->responsive(true)
            ->colors(['#6366f1']);

        $bookingList = \App\Models\Model\SuperAdmin\Reservation\Reservation::whereYear('booking_date', date('Y'))->get();
        $bookingChart = Charts::database($bookingList, 'line', 'chartjs')
            ->title('')
            ->elementLabel('Bookings')
            ->height(240)
            ->responsive(true)
            ->colors(['#2563eb'])
            ->groupByMonth(date('Y'), true);

        $approved = \App\Models\Model\SuperAdmin\Reservation\Reservation::where('is_approved','yes')->count();
        $pending = \App\Models\Model\SuperAdmin\Reservation\Reservation::where(function($q){ $q->where('is_approved','no')->orWhereNull('is_approved')->orWhere('is_approved',''); })->count();
        $booked = \App\Models\Model\SuperAdmin\Reservation\Reservation::where('is_booked','yes')->count();
        $statusLabels = ['Approved', 'Pending / Other', 'Booked'];
        $statusValues = [$approved, $pending, $booked];
        $statusColors = ['#10b981', '#f59e0b', '#6366f1'];
        if (array_sum($statusValues) == 0) {
            $statusLabels = ['No data yet'];
            $statusValues = [1];
            $statusColors = ['#e2e8f0'];
        }
        $statusPie = Charts::create('pie', 'chartjs')
            ->title('')
            ->labels($statusLabels)
            ->values($statusValues)
            ->height(240)
            ->responsive(true)
            ->colors($statusColors);

        $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $revData = [];
        for ($m=1; $m<=12; $m++) {
            $revData[] = round((float) ReceivedServiceInfo::whereYear('received_date', date('Y'))->whereMonth('received_date', $m)->sum('price'), 2);
        }
        $revenueChart = Charts::create('bar', 'chartjs')
            ->title('')
            ->elementLabel('Revenue ($)')
            ->labels($months)
            ->values($revData)
            ->height(260)
            ->responsive(true)
            ->colors(['#0ea5e9']);

        $totalClients = Clients::count();
        $totalBookings = \App\Models\Model\SuperAdmin\Reservation\Reservation::count();
        $totalServices = ReceivedServiceInfo::count();

        return view('super-admin.rbsystem.infography.search_index', compact('chart', 'pie', 'selected_date', 'sum_price','today_price','today_card_price','per','sum_today_total_price','select_date','bookingChart','statusPie','revenueChart','totalClients','totalBookings','totalServices'));
    }

}
