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
     //Chart of client by month
        $clientList = Clients::where(DB::raw("(DATE_FORMAT(created_at,'%Y'))"),date('Y'))
        ->get();
        $chart = Charts::database($clientList, 'bar', 'chartjs')
        ->title("")
        ->elementLabel("Clients")
        ->dimensions(1000, 360)
        ->responsive(false)
        ->colors(['#3b82f6'])
        ->groupByMonth(date('Y'), true);

    //Pie Chart
        $fr = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Friends')->count();
        $r = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Relatives')->count();
        $wi = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Walk in')->count();
        $fb = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Facebook')->count();
        $ws = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Website')->count();
        $bp = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Brochure and Pamplet')->count();
        $ot = ReceivedServiceInfo::where('status','active')->where('inform_via','=', 'Other')->count();

        $pie  = Charts::create('pie', 'chartjs')
        ->title('')
        ->colors(['#3b82f6', '#8b5cf6', '#f59e0b', '#10b981', '#06b6d4', '#f43f5e', '#64748b'])
        ->labels(['Walk In', 'Friends', 'Relatives', 'Facebook', 'Website', 'Brochure', 'Others'])
        ->values([$wi,$fr,$r,$fb,$ws,$bp,$ot])
        ->dimensions(800,500)
        ->responsive(false);
        // $same_date = DB::table('info_received_services')
        // ->select('received_date')
        // ->groupBy('received_date')
        // ->get();
        $services = ReceivedServiceInfo::pluck('service_categories');
        $display = '';
        foreach($services as $s){
            $display=$display.$s.";";
        }
        $total_display = trim($display,";");
        $service=(explode(";", $total_display));

        // dd(count($service));

         $cat = ServiceCategory::where('status', 'active')->pluck('title');
        // dd($cat);

        $hair_st = $cat[0];
        $hair_trt = $cat[1];
        $color = $cat[2];
        $hair_cut = $cat[3];
        $facial = $cat[4];
        $face_bleach = $cat[5];
        $thrd = $cat[6];
        $eye_trt = $cat[7];
        $wax = $cat[8];

        $hst = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $hair_st)->count();
        $ht = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $hair_trt)->count();
        $cf = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $color)->count();
        $hct = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $hair_cut)->count();
        $fac = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $facial)->count();
        $fb = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $face_bleach)->count();
        $thread = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $thrd)->count();
        $et = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $eye_trt)->count();
        $waxing = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $wax)->count();  
        $per = Charts::multi('bar', 'c3')
        ->title('')
        ->colors(['#6366f1', '#22c55e'])
        ->labels([ 'Hair Straightening', 'Hair Treatment', 'Colour & Foils', 'Hair Cut', 'Facial', 'Face Bleach', 'Threading', 'Eye Treatment', 'Waxing'])
        ->dataset('Till Now',  [$hst, $ht, $cf, $hct, $fac, $fb, $thread, $et, $waxing]);

        // Monthly Bookings
        $bookingList = \App\Models\Model\SuperAdmin\Reservation\Reservation::whereYear('booking_date', date('Y'))->get();
        $bookingChart = Charts::database($bookingList, 'line', 'chartjs')
            ->title('')
            ->elementLabel('Bookings')
            ->dimensions(1000, 360)
            ->responsive(false)
            ->colors(['#2563eb'])
            ->groupByMonth(date('Y'), true);

        // Booking Status
        $approved = \App\Models\Model\SuperAdmin\Reservation\Reservation::where('is_approved','yes')->count();
        $pending = \App\Models\Model\SuperAdmin\Reservation\Reservation::where(function($q){ $q->where('is_approved','no')->orWhereNull('is_approved')->orWhere('is_approved',''); })->count();
        $booked = \App\Models\Model\SuperAdmin\Reservation\Reservation::where('is_booked','yes')->count();
        $statusPie = Charts::create('donut', 'chartjs')
            ->title('')
            ->labels(['Approved', 'Pending/Other', 'Booked'])
            ->values([$approved, $pending, $booked])
            ->dimensions(800, 500)
            ->responsive(false)
            ->colors(['#10b981','#f59e0b','#6366f1']);

        // Monthly Revenue
        $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $revData = [];
        for ($m=1;$m<=12;$m++) {
            $revData[] = round((float) ReceivedServiceInfo::whereYear('received_date', date('Y'))->whereMonth('received_date', $m)->sum('price'), 2);
        }
        $revenueChart = Charts::create('bar', 'chartjs')
            ->title('Monthly Revenue ('.date('Y').')')
            ->elementLabel('Revenue ($)')
            ->labels($months)
            ->values($revData)
            ->dimensions(1000, 360)
            ->responsive(false)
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
    //Today Income by cash
        $today_date= old('date_created', \Carbon\Carbon::today()->format('Y-m-d'));
        $today_price =Clients::where('status','active')->whereDate('received_date','=', $today_date)->sum('cash_paid');
    //Today Income by card
        $today_card_price = Clients::where('status','active')->whereDate('received_date','=', $today_date)->sum('card_paid'); 
    //Overall Income Till Now
        $sum_price = Clients::where('status','active')->sum('price');
    //Todays Income by Date
        $sum_today_total_price = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->sum('price');
        $sum_today_total_price = number_format($sum_today_total_price, 2, '.', ',');

     //Chart of client by month
        $clientList = Clients::where(DB::raw("(DATE_FORMAT(created_at,'%Y'))"),date('Y'))
        ->get();
        $chart = Charts::database($clientList, 'bar', 'chartjs')
        ->title("")
        ->elementLabel("Clients")
        ->dimensions(1000, 360)
        ->responsive(false)
        ->colors(['#3b82f6'])
        ->groupByMonth(date('Y'), true);
    //Pie Chart by date
        $fr = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Friends')->count();
        $r = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Relatives')->count();
        $wi = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Walk in')->count();
        $fb = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Facebook')->count();
        $ws = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Website')->count();
        $bp = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Brochure and Pamplet')->count();
        $ot = ReceivedServiceInfo::where('status','active')->whereDate('received_date','=', $selected_date)->where('inform_via','=', 'Other')->count();
        $pie  = Charts::create('pie', 'chartjs')
        ->title('')
        ->colors(['#3b82f6', '#8b5cf6', '#f59e0b', '#10b981', '#06b6d4', '#f43f5e', '#64748b'])
        ->labels(['Walk In', 'Friends', 'Relatives', 'Facebook', 'Website', 'Brochure', 'Others'])
        ->values([$wi,$fr,$r,$fb,$ws,$bp,$ot])
        ->dimensions(800,500)
        ->responsive(false);
        $cat = ServiceCategory::where('status', 'active')->pluck('title');
        // dd($cat);
        $hair_st = $cat[0];
        $hair_trt = $cat[1];
        $color = $cat[2];
        $hair_cut = $cat[3];
        $facial = $cat[4];
        $face_bleach = $cat[5];
        $thrd = $cat[6];
        $eye_trt = $cat[7];
        $wax = $cat[8];

        $hst = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $hair_st)->count();
        $ht = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $hair_trt)->count();
        $cf = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $color)->count();
        $hct = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $hair_cut)->count();
        $fac = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $facial)->count();
        $fb = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $face_bleach)->count();
        $thread = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $thrd)->count();
        $et = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $eye_trt)->count();
        $waxing = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $wax)->count();  
        //Services of selected date
        $hast = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $hair_st)->where('received_date','=', $selected_date)->count();
        $htr = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $hair_trt)->where('received_date','=', $selected_date)->count();
        $cnf = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $color)->where('received_date','=', $selected_date)->count();
        $hcut = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $hair_cut)->where('received_date','=', $selected_date)->count();
        $faci = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $facial)->where('received_date','=', $selected_date)->count();
        $fab = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $face_bleach)->where('received_date','=', $selected_date)->count();
        $thred = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $thrd)->where('received_date','=', $selected_date)->count();
        $etrt = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $eye_trt)->where('received_date','=', $selected_date)->count();
        $waxx = ReceivedServiceInfo::where('status','active')->where('service_categories' ,'=', $wax)->where('received_date','=', $selected_date)->count();
        $per = Charts::multi('bar', 'c3')
        ->title('Total Services')
        ->colors([ '#963528', '#53438e'])
        ->labels([ 'Hair Straightening', 'Hair Treatment', 'Colour & Foils', 'Hair Cut', 'Facial', 'Face Bleach', 'Threading', 'Eye Treatment', 'Waxing'])
        ->dataset(date('d M, Y', strtotime($request->date_value)), [$hast, $htr, $cnf, $hcut, $faci, $fab, $thred, $etrt, $waxx])
        ->dataset('Till Now',  [$hst, $ht, $cf, $hct, $fac, $fb, $thread, $et, $waxing]);

        $bookingList = \App\Models\Model\SuperAdmin\Reservation\Reservation::whereYear('booking_date', date('Y'))->get();
        $bookingChart = Charts::database($bookingList, 'line', 'chartjs')
            ->title('')
            ->elementLabel('Bookings')
            ->dimensions(1000, 360)
            ->responsive(false)
            ->colors(['#2563eb'])
            ->groupByMonth(date('Y'), true);

        $approved = \App\Models\Model\SuperAdmin\Reservation\Reservation::where('is_approved','yes')->count();
        $pending = \App\Models\Model\SuperAdmin\Reservation\Reservation::where(function($q){ $q->where('is_approved','no')->orWhereNull('is_approved')->orWhere('is_approved',''); })->count();
        $booked = \App\Models\Model\SuperAdmin\Reservation\Reservation::where('is_booked','yes')->count();
        $statusPie = Charts::create('donut', 'chartjs')
            ->title('Booking Status')
            ->labels(['Approved', 'Pending/Other', 'Booked'])
            ->values([$approved, $pending, $booked])
            ->dimensions(800, 500)
            ->responsive(false)
            ->colors(['#10b981','#f59e0b','#6366f1']);

        $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $revData = [];
        for ($m=1;$m<=12;$m++) {
            $revData[] = round((float) ReceivedServiceInfo::whereYear('received_date', date('Y'))->whereMonth('received_date', $m)->sum('price'), 2);
        }
        $revenueChart = Charts::create('bar', 'chartjs')
            ->title('Monthly Revenue ('.date('Y').')')
            ->elementLabel('Revenue ($)')
            ->labels($months)
            ->values($revData)
            ->dimensions(1000, 360)
            ->responsive(false)
            ->colors(['#0ea5e9']);

        $totalClients = Clients::count();
        $totalBookings = \App\Models\Model\SuperAdmin\Reservation\Reservation::count();
        $totalServices = ReceivedServiceInfo::count();

        return view('super-admin.rbsystem.infography.search_index', compact('chart', 'pie', 'selected_date', 'sum_price','today_price','today_card_price','per','sum_today_total_price','select_date','bookingChart','statusPie','revenueChart','totalClients','totalBookings','totalServices'));
    }

}
