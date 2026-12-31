<?php

namespace App\Http\Controllers\SuperAdmin\Reservation;

use App\Http\Requests\SuperAdmin\Subscriber\MailFormRequest;
use App\Models\Service\SuperAdmin\Reservation\ReservationService;
use App\Models\Model\SuperAdmin\Reservation\Reservation;
use App\Models\Model\SuperAdmin\Time\Time;
use App\Models\Model\SuperAdmin\Clients\Clients;
use App\Models\Model\SuperAdmin\Service\ServiceCategory;
use App\Models\Model\SuperAdmin\Service\Service;
use App\Models\Model\SuperAdmin\Clients\ReceivedServiceInfo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Staff\Staff;
use Illuminate\Support\Facades\Redirect;
use App\Services\Email\EmailService;
use Illuminate\Support\Facades\Mail;
use Kamaln7\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ReservationController extends Controller
{
    protected $reservation;
    function __construct(ReservationService $reservation)
    {
        $this->reservation=$reservation;
    }

    public function index()
    {
        $reservations=$this->reservation->paginate();
        // dd($reservations[]);
        return view('super-admin.reservation.index',compact('reservations'));
    }

    public function getReservationWithStaff()
    {
        // $reservations=$this->reservation->paginate();
        $reservations = Reservation::orderByDesc('created_at')->get();
        // return $reservations;
        $stafs = Staff::where('status', 'active')->orderBy('order')->get();
        $todayCount = $reservations->filter(function ($r) { return substr((string) $r->booking_date, 0, 10) === now()->toDateString(); })->count();
        $monthCount = $reservations->filter(function ($r) { return substr((string) $r->booking_date, 0, 7) === now()->format('Y-m'); })->count();
        $approvedCount = $reservations->where('is_approved', 'yes')->count();
        $paidCount = $reservations->where('payment_status', 'paid')->count();
        return view('super-admin.reservation.staff-booking-index',compact('reservations', 'stafs', 'todayCount', 'monthCount', 'approvedCount', 'paidCount'));
    }


     public function create()
    {
        $data['stafs']=Staff::where('status', 'active')->orderByDesc('order')->get();
        // return $data['stafs'];
        return view('super-admin.reservation.create', $data);
    }
    
    //code for confirm new booking via system call or walking
    public function mail(Request $request)
        {

            // dd("BOOking");
            $rules=array(
                'categories' =>'required',
                'booking_date'=>'required',
                'booking_time'=>'required',
                'name'=>'required',
            );
            $validator=Validator::make($request->all(),$rules);
            $cat = implode('; ', $request->categories);
            $subCat= implode('; ', $request->sub_categories);
            foreach (explode(';',$cat) as $catTit){
                $cat_title[] = \App\Helpers\TreeHelper::getCheckboxValue('service_categories',$catTit)->title;
            }
            foreach (explode(';',$subCat) as $subTit){
                $sub_title[] = \App\Helpers\TreeHelper::getCheckboxValue('services',$subTit)->title;
            }
            
            $data  = array(
                'stylist_id'=>$request->stylist,
                'serv_cat_id'=> $cat,
                'serv_id'=> $subCat,
                'categories'=> implode('; ', $cat_title),
                'sub_categories'=> implode('; ', $sub_title),
                'booking_date'=> Carbon::parse($request->booking_date)->format('Y-m-d'),
                'booking_time'=>$request->booking_time,
                'name'=>$request->name,
                'email'=>$request->email,
                'dob'=>$request->dob,
                'address'=>$request->address,
                'number'=>$request->phone,
                'content'=>$request->body_message,
                'inform_via'=>$request->inform_via,
                'booking_type'=>"new",
                'is_booked'=>"yes",
                'is_approved'=>"yes",
                'is_read'=>"yes",
            );
            // dd($data);
                    app(EmailService::class)->send('booking_confirmation', $data['email'], $data, ['subject' => 'Booking Confirmation']); 
                    Reservation::createModel($data);
                    Toastr::success('Confirmation Mail Sent successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
                    // return redirect()->route('reservation.index');


                    // NEWLY EDITED
                    return redirect()->route('staff-reservation');
               
        }
    //code for customizing booking
    public function customBooking($id)
    {
        // dd("here");
        $client =Reservation::find($id);
        return view('super-admin.reservation.custom_booking', compact('client'));
    }

    public function updateBooking(Request $request, $id)
    {
        // dd("update");
         $rules=array(
                'booking_date'=>'required',
                'booking_time'=>'required',
                'name'=>'required',
            );
            $validator=Validator::make($request->all(),$rules);
            $cat = implode('; ', $request->categories);
            $subCat= implode('; ', $request->sub_categories);
            
            foreach (explode(';',$cat) as $catTit){
                $cat_title[] = \App\Helpers\TreeHelper::getCheckboxValue('service_categories',$catTit)->title;
            }
            foreach (explode(';',$subCat) as $subTit){
                $sub_title[] = \App\Helpers\TreeHelper::getCheckboxValue('services',$subTit)->title;
            }
            $client_reserve_id = Reservation::where('id',$id)->first();
            // dd($client_reserve_id);
            $client_reserve_id->name = $request->name;
            $client_reserve_id->address = $request->address;
            $client_reserve_id->email = $request->email;
            $client_reserve_id->number = $request->number;
            $client_reserve_id->dob = $request->dob;
            $client_reserve_id->content = $request->body_message;
            $client_reserve_id->inform_via =$client_reserve_id->inform_via;
            $client_reserve_id->serv_cat_id = $cat;
            $client_reserve_id->serv_id= $subCat;
            $client_reserve_id->categories= implode('; ', $cat_title);
            $client_reserve_id->sub_categories= implode('; ', $sub_title);
            $client_reserve_id->booking_date = Carbon::parse($request->booking_date)->format('Y-m-d');
            $client_reserve_id->booking_time = $request->booking_time;
            $client_reserve_id->status = $client_reserve_id->status;
            $client_reserve_id->order = $client_reserve_id->order;
            $client_reserve_id->is_read = $client_reserve_id->is_read;
            $client_reserve_id->is_approved = $client_reserve_id->is_approved;
            $client_reserve_id->is_booked =  $client_reserve_id->is_booked;
            $client_reserve_id->created_at = now();
            $client_reserve_id->updated_at = now();
            $client_reserve_id->save();
            // dd($client_reserve_id);
            $data  = array(
                'categories'=> implode('; ', $cat_title),
                'sub_categories'=> implode('; ', $sub_title),
                'booking_date'=> Carbon::parse($request->booking_date)->format('Y-m-d'),
                'booking_time'=>$request->booking_time,
                'name'=>$request->name,
                'email'=>$request->email,
                'dob'=>$request->dob,
                'address'=>$request->address,
                'number'=>$request->phone,
                'content'=>$request->body_message,
                
            );
            app(EmailService::class)->send('booking_update', $data['email'], $data, ['subject' => 'Update Booking Information']); 
            Toastr::success('Reservation of the client has been updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('staff-reservation');
    }
    //code for booking of existing client from system
        public function edit($id)
    {
        $client =Clients::find($id);
        return view('super-admin.reservation.edit', compact('client'));
    }
    public function sendMail(Request $request)
        {
            $rules=array(
                'categories' =>'required',
                'booking_date'=>'required',
                'booking_time'=>'required',
                'name'=>'required',
                
            );
            $validator=Validator::make($request->all(),$rules);
            $cat = implode('; ', $request->categories);
            $subCat= implode('; ', $request->sub_categories);
            foreach (explode(';',$cat) as $catTit){
                $cat_title[] = \App\Helpers\TreeHelper::getCheckboxValue('service_categories',$catTit)->title;
            }
            foreach (explode(';',$subCat) as $subTit){
                $sub_title[] = \App\Helpers\TreeHelper::getCheckboxValue('services',$subTit)->title;
            }
            $data  = array(
                'serv_cat_id'=> $cat,
                'serv_id'=> $subCat,
                'categories'=> implode('; ', $cat_title),
                'sub_categories'=> implode('; ', $sub_title),
                'booking_date'=>Carbon::parse($request->booking_date)->format('Y-m-d'),
                'booking_time'=>$request->booking_time,
                'name'=>$request->name,
                'email'=>$request->email,
                'dob'=>$request->dob,
                'address'=>$request->address,
                'number'=>$request->phone,
                'content'=>$request->body_message,
                'inform_via'=>$request->inform_via,
                'booking_type'=>"old",
                'is_booked'=>"yes",
                'is_approved'=>"yes",
                'is_read'=>"yes",
            );
            // dd($data);
            if ($validator ->fails())
                {
                    return redirect()->route('reservation.create');
                }
            else
                {
                    Reservation::createModel($data);
                    app(EmailService::class)->send('booking_confirmation', $data['email'], $data, ['subject' => 'Booking Confirmation']);
                    Toastr::success('Confirmation Mail Sent successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
                    return redirect()->route('staff-reservation');
                }
        }
    //end
    public function getBTime(Request $request)
    {
        $date= $request->get('date');
        if($date!='') {
            $matched_date = Reservation::whereDate('booking_date', Carbon::parse($date)->format('Y-m-d'))->where('status','active')->get();
            if (!$matched_date->isEmpty()) {
                $booked_date = [];
                foreach ($matched_date as $md) {
                    $booked_date[] = $md->booking_time;
                }
                return $booked_date;
            } else {
                return 1;
            }
        }else{
            return 0;
        }
    }
    public function furtherDetailPage($id)
    {
        $client =Reservation::find($id);
        return view('super-admin.reservation.further_booking_details', compact('client'));
    }

    public function destroy($id)
    {
        if($this->reservation->delete($id)){
            Toastr::success('Reservation deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('staff-reservation');
        }else{
            Toastr::error('Problem in deleting reservation', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('staff-reservation');
        }
    }
    
     public function accept($id)
    {
        // Setting value of approved and booking 
        $model = Reservation::where('id',$id)->first();
        $model->booking_type = $model->booking_type;
        $model->is_booked = "yes";
        $model->is_approved = "yes";
        $model->is_read = "yes";
        $model->appointment_status = "confirmed";
        $model->save();
        
        $subject_content = "Your booking has been confirmed. Please visit us by " . $model->booking_time . 
        " THANK YOU !!";
        
        $data=array(
            'name' => $model->name,
            'email' => $model->email,
            'content' => $subject_content,
            'message_from' =>SITE_TITLE,
            'categories' => $model->categories,
            'sub_categories' => $model->sub_categories,
            'booking_time' => $model->booking_time,
            'booking_date'=> $model->booking_date,
        );

        // Clients::confirmBooking($data);

        try {
            app(EmailService::class)->send('booking_confirmation', $data['email'], $data, ['subject' => 'Booking Confirmation', 'legacy_view' => 'emails.confirm-booking-mail']);
            Toastr::success('Confirmation Mail Sent successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Booking confirmation email failed for reservation ' . $id . ': ' . $e->getMessage());
            Toastr::success('Booking approved. Confirmation email could not be sent (check the email logs).', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        }
        return redirect()->route('staff-reservation');
    }
     public function reject($id)
    {
        //for rejection setting value of bokking
        $model = Reservation::where('id',$id)->first();
        $subject_content = "Sorry, your booking for ". $model->categories. "[ " . $model->sub_categories. "] by ". $model->booking_time ." in ". SITE_TITLE . " has been cancelled. Please contact us as soon as possible. Thank You";
        // dd($model->email);
        $data=array(
            'name' => $model->name,
            'email' => $model->email,
            'content' => $subject_content,
            'message_from' =>SITE_TITLE,
            'location' =>SITE_ADDRESS,
            'phone' =>SITE_TEL,
            'categories' => $model->categories,
            'sub_categories' => $model->sub_categories,
            'booking_time' => $model->booking_time,
        );
        try {
            app(EmailService::class)->send('booking_cancellation', $data['email'], $data, ['subject' => 'Booking Cancellation']);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Booking cancellation email failed for reservation ' . $id . ': ' . $e->getMessage());
        }
        $this->reservation->delete($id);
        Toastr::info('Booking has been removed (cancellation email attempted)', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        // return redirect()->route('reservation.index');



         // NEWLY EDITED
         return redirect()->route('staff-reservation');
    }

     public function complete($id)
    {
        $model = Reservation::findOrFail($id);
        $model->appointment_status = 'completed';
        $model->completed_at = now();
        $model->save();

        Toastr::success('Booking marked as completed', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('reservation.further.details', $id);
    }

     public function reopen($id)
    {
        $model = Reservation::findOrFail($id);
        $model->appointment_status = 'confirmed';
        $model->completed_at = null;
        $model->save();

        Toastr::success('Booking reopened as confirmed', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('reservation.further.details', $id);
    }

     public function receive($id)
    {
        $formula = Input::get('formula');
        $cashPaid = Input::get('cash_paid');
        $cardPaid = Input::get('card_paid');
        $price = $cashPaid + $cardPaid;
        $buy = Input::get('buy_product');
        $model = Reservation::where('id',$id)->first();
        
        if($model->booking_type == "new"){

            $data=array(
            'name' => $model->name,
            'address' => $model->address,
            'email' => $model->email,
            'phone' => $model->number,
            'dob' => $model->dob,
            'comments' => $model->content,
            'service_categories' => $model->categories,
            'service_sub_categories' => $model->sub_categories,
            'received_date' => $model->booking_date,
            'received_time' => $model->booking_time,
            'formula' => $formula,
            'cash_paid' => $cashPaid,
            'card_paid' => $cardPaid,
            'current_price' => $price,
            'buy_product' => $buy,
            'inform_via' => $model->inform_via,
            'status' => $model->status,
        );
        // dd($data);
        Clients::createModel($data);
      
        $modelC = Clients::orderBy('order','desc')->first();
        // dd($modelC);
    
        $dataReceived=array(
            'client_id' => $modelC->id,
            'client_name' => $model->name,
            'service_categories' => $model->categories,
            'service_sub_categories' => $model->sub_categories,
            'received_time' => $model->booking_time,
            'received_date' => $model->booking_date,
            'formula' => $formula,
            'buy_product' => $buy,
            'price' => $price,
            'inform_via' => $model->inform_via,
            'status' => $model->status,
        );
        ReceivedServiceInfo::createModel($dataReceived);
        }
        
        else{
            $client_reserve_id = Clients::where('phone',$model->number)->first();
            $client_reserve_id->name = $model->name;
            $client_reserve_id->address = $model->address;
            $client_reserve_id->email = $model->email;
            $client_reserve_id->phone = $model->number;
            $client_reserve_id->dob = $model->dob;
            $client_reserve_id->comments = $model->content;
            $client_reserve_id->service_categories = $model->categories;
            $client_reserve_id->service_sub_categories = $model->sub_categories;
            $client_reserve_id->received_date = $model->booking_date;
            $client_reserve_id->received_time = $model->booking_time;
            $client_reserve_id->formula = $formula;
            $client_reserve_id->cash_paid = $cashPaid;
            $client_reserve_id->card_paid = $cardPaid;
            $client_reserve_id->current_price = $price;
            $client_reserve_id->buy_product = $buy;
            $client_reserve_id->inform_via = $model->inform_via;
            $client_reserve_id->status = $model->status;
            $client_reserve_id->price = $client_reserve_id->price + $price ;
            $client_reserve_id->total_service = $client_reserve_id->total_service + 1;
            // dd($client_reserve_id);
            $client_reserve_id->save();
        $dataReceived=array(
            'client_id' => $client_reserve_id->id,
            'client_name' => $client_reserve_id->name,
            'service_categories' => $model->categories,
            'service_sub_categories' => $model->sub_categories,
            'received_time' => $model->booking_time,
            'received_date' => $model->booking_date,
            'formula' => $formula,
            'buy_product' => $buy,
            'price' => $price,
            'inform_via' => $model->inform_via,
            'status' => $model->status,
        );
        // dd($dataReceived);

        ReceivedServiceInfo::createModel($dataReceived);
        }
        $this->reservation->delete($id);
        
        Toastr::success('The data has been added to our client list.', 'Success !!!', ["positionClass" => "toast-bottom-right"]);

        return redirect()->route('list.clients');
    }
    //Time Funcitons
    public function disabletimeList(){
        //showing time list
        $time_list = Reservation::where('status', 'in_active')->paginate(50);
        return view('super-admin.reservation.time.index', compact('time_list'));
    }
    
    //showing managing time form

    public function manageTime(){
        return view('super-admin.reservation.time.create');
    }

    public function manageTimeStore(Request $request){
        //managing time
        $data=array(
            'booking_date'=>Carbon::parse($request->booking_date)->format('Y-m-d'),
            'booking_time'=>$request->booking_time,
            'status' => 'in_active',
        );
        // dd($data);
        Reservation::createdisableTimeModel($data);

        Toastr::warning('Selected time is disabled successfully.', 'Time Disabled !!!', ["positionClass" => "toast-bottom-right"]);

        return redirect()->route('time.index');

    }
public function changeDate(Request $request, $clientId)
{
    // Validate the request
    $request->validate([
        'new_booking_date' => 'required|date',
        'new_booking_time' => 'required|date_format:H:i', // Assuming time format HH:mm
    ]);

    // Find the client
    $client = Reservation::findOrFail($clientId);

    // Update the booking date and time
    $client->booking_date = $request->input('new_booking_date');
    if ($request->input('new_booking_time') != null) {
            $client->booking_time = $request->input('new_booking_time');
        }


    // Save the changes
    $client->save();

    // Redirect or return a response
    return redirect()->route('reservation.index')->with('success', 'Booking date and time updated successfully.');
}


    public function damageTime($id){
        //enable time ie. delete
        $this->reservation->delete($id);
        Toastr::success('Selected time is enabled successfully.', 'Time Enabled !!!', ["positionClass" => "toast-bottom-right"]);

        return redirect()->route('time.index');

    }

   
}
