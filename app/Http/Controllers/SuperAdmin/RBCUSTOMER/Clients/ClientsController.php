<?php

namespace App\Http\Controllers\SuperAdmin\RBCUSTOMER\Clients;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Clients\ClientsRequest;
use App\Models\Service\SuperAdmin\Clients\ClientsService;
use App\Models\Model\SuperAdmin\Service\ServiceCategory;
use App\Models\Model\SuperAdmin\Clients\Clients;
use App\Models\Model\SuperAdmin\Reservation\Reservation;
use App\Models\Model\SuperAdmin\Clients\ReceivedServiceInfo;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Mail;
use App\Helpers\DbHelper as DbHelper;
use Carbon\Carbon;

class ClientsController extends Controller
{
    protected $client;
    protected $imageController;
    function __construct(ClientsService $client)
    {
        $this->client=$client;
    }
    public function home()
    {   
        return view('super-admin.rbcustomer.customer.home');
    }
    public function index(Request $request)
    {
        $keyword = trim((string) $request->get('key', ''));

        $teams = Clients::where('status', 'active')
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('phone', 'LIKE', '%' . $keyword . '%')
                        ->orWhere('email', 'LIKE', '%' . $keyword . '%');
                });
            })
            ->orderByDesc('received_date')
            ->orderByDesc('created_at')
            ->paginate(20)
            ->appends(['key' => $keyword]);

        return view('super-admin.rbcustomer.customer.index', compact('teams', 'keyword'));
    }
    public function create()
    {
        $service_cat = ServiceCategory::where('parent_id', 0)->where('status','active')->get();

        return view('super-admin.rbcustomer.customer.create', compact('service_cat'));
    }
    public function store(Request $request)
    {
        if($request->get('categories')){
              $cat = implode('; ', $request->get('categories'));
            foreach (explode(';',$cat) as $catTit){
                $cat_title[] = \App\Helpers\TreeHelper::getCheckboxValue('service_categories',$catTit)->title;
            }
            $main_Cat = implode('; ', $cat_title);
        }else{
            $cat = NULL;
            $cat_title = NULL;
            $main_Cat = NULL;
        }

        if($request->get('sub_categories')){
              $subCat = implode('; ', $request->get('sub_categories'));
            foreach (explode(';',$subCat) as $subTit){
                $sub_title[] = \App\Helpers\TreeHelper::getCheckboxValue('services',$subTit)->title;
            }
            $sub_Cat =  implode('; ', $sub_title);
        }
        else{
            $subCat = NULL;
            $sub_title = NULL;
            $sub_Cat = NULL;
        }
        $data  = array(
            'name'=>$request->name,
            'email'=>$request->email,
            'address'=>$request->address,
            'dob'=>$request->dob,
            'phone'=>$request->phone,
            'comments'=>$request->comments,
            'inform_via'=>$request->inform_via,
            'serv_cat_id'=> $cat,
            'serv_id'=> $subCat,
            'service_categories'=> $main_Cat,
            'service_sub_categories'=> $sub_Cat,
            'received_date'=> Carbon::parse($request->received_date)->format('Y-m-d'),
            'received_time'=>$request->received_time,
            'formula'=>$request->formula,
            'cash_paid'=>$request->cash_paid,
            'card_paid'=>$request->card_paid,
            'current_price'=>$request->cash_paid + $request->card_paid,
            'buy_product'=>$request->buy_product,
            'status'=>"active",
        );
        // dd($data);
        Clients::createModel($data);
        $clientId = Clients::orderBy('order', 'desc')->first();
        // dd($clientId);
        $dataReceived=array(
            'client_id' => $clientId->id,
            'client_name' => $clientId->name,
            'service_categories'=> $main_Cat,
            'service_sub_categories'=> $sub_Cat,
            'received_date'=> Carbon::parse($request->received_date)->format('Y-m-d'),
            'received_time' => $request->received_time,
            'formula' => $request->formula,
            'cash_paid'=>$request->cash_paid,
            'card_paid'=>$request->card_paid,
            'price' => $request->cash_paid + $request->card_paid,
            'inform_via' => $request->inform_via,
            'status' => "active",
        );
        // dd($dataReceived);
        ReceivedServiceInfo::createModel($dataReceived);
        Toastr::success('Client created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('list.clients');
    }
    public function edit($id)
    {
        $client=$this->client->find($id);
        return view('super-admin.rbcustomer.customer.edit',compact('client'));
    }
    public function update(Request $request, $id)
    {   
        //code if main Service is checked
        if($request->get('categories')){
              $cat = implode('; ', $request->get('categories'));
           foreach (explode('; ',$cat) as $catTit){
                $cat_title[] = \App\Helpers\TreeHelper::getCheckboxValue('service_categories',$catTit)->title;
            }
            $main_Cat = implode('; ', $cat_title);
        }else{
            $cat = NULL;
            $cat_title = NULL;
            $main_Cat = NULL;
        } 
        //code if subService is checked
        if($request->get('sub_categories')){
              $subCat = implode('; ', $request->get('sub_categories'));
            foreach (explode(';',$subCat) as $subTit){
                $sub_title[] = \App\Helpers\TreeHelper::getCheckboxValue('services',$subTit)->title;
            }
            $sub_Cat =  implode('; ', $sub_title);
        }
        else{
            $subCat = NULL;
            $sub_title = NULL;
            $sub_Cat = NULL;
        }
            $findClient = Clients::where('id',$id)->first();
            $findClient->name = $findClient->name;
            $findClient->email = $findClient->email;
            $findClient->address = $findClient->address;
            $findClient->dob = $findClient->dob;
            $findClient->phone = $findClient->phone;
            $findClient->comments = $findClient->comments;
            $findClient->inform_via = $findClient->inform_via;
            $findClient->serv_cat_id = $cat;
            $findClient->serv_id = $subCat;
            $findClient->service_categories = $main_Cat;
            $findClient->service_sub_categories = $sub_Cat;
            $findClient->received_date = Carbon::parse($request->received_date)->format('Y-m-d');
            $findClient->received_time = $request->received_time;
            $findClient->formula = $request->formula;
            $findClient->cash_paid = $request->cash_paid;
            $findClient->card_paid = $request->card_paid;
            $findClient->buy_product = $request->buy_product;
            $findClient->current_price = $request->cash_paid + $request->card_paid;
            $findClient->price = $findClient->price + $findClient->current_price;
            $findClient->total_service = $findClient->total_service + 1;
            $findClient->status = 'active';
            $findClient->updated_at = now();
            $findClient->save();

            $dataReceived=array(
            'client_id' => $findClient->id,
            'client_name' => $findClient->name,
            'service_categories' => $main_Cat,
            'service_sub_categories' => $sub_Cat,
            'received_date' => Carbon::parse($request->received_date)->format('Y-m-d'),
            'received_time' => $request->received_time,
            'formula' => $request->formula,
            'cash_paid' =>$request->cash_paid,
            'card_paid' =>$request->card_paid,
            'buy_product' =>$request->buy_product,
            'price' => $request->cash_paid + $request->card_paid,
            'inform_via' => $request->inform_via,
            'status' => "active",
        );
        // dd($dataReceived);

        ReceivedServiceInfo::createModel($dataReceived);

        Toastr::success('Client updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('list.clients');
    }

    public function customClients($id)
    {
        $client=$this->client->find($id);

        return view('super-admin.rbcustomer.customer.custom_client_edit',compact('client'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateCustomClient(Request $request, $id)
    {
        //code if main Service is checked
        if($request->get('categories')){
              $cat = implode('; ', $request->get('categories'));
           foreach (explode('; ',$cat) as $catTit){
                $cat_title[] = \App\Helpers\TreeHelper::getCheckboxValue('service_categories',$catTit)->title;
            }
            $main_Cat = implode('; ', $cat_title);
        }else{
            $cat = NULL;
            $cat_title = NULL;
            $main_Cat = NULL;
        } 
        //code if subService is checked
        if($request->get('sub_categories')){
              $subCat = implode('; ', $request->get('sub_categories'));
            foreach (explode(';',$subCat) as $subTit){
                $sub_title[] = \App\Helpers\TreeHelper::getCheckboxValue('services',$subTit)->title;
            }
            $sub_Cat =  implode('; ', $sub_title);
        }
        else{
            $subCat = NULL;
            $sub_title = NULL;
            $sub_Cat = NULL;
        }
            $findClient = Clients::where('id',$id)->first();
            $findClient->name = $request->name;
            $findClient->email = $request->email;
            $findClient->address = $request->address;
            $findClient->dob = $request->dob;
            $findClient->phone = $request->phone;
            $findClient->comments = $request->comments;
            $findClient->inform_via = $request->inform_via;
            $findClient->serv_cat_id = $cat;
            $findClient->serv_id = $subCat;
            $findClient->service_categories = $main_Cat;
            $findClient->service_sub_categories = $sub_Cat;
            $findClient->received_date = Carbon::parse($request->received_date)->format('Y-m-d');
            $findClient->received_time = $request->received_time;
            $findClient->formula = $request->formula;
            $findClient->cash_paid = $request->cash_paid;
            $findClient->card_paid = $request->card_paid;
            $findClient->current_price = $request->cash_paid + $request->card_paid;
            $findClient->price = $findClient->price + $findClient->current_price;
            $findClient->total_service = $findClient->total_service;
            $findClient->buy_product = $request->buy_product;
            $findClient->status = 'active';
            $findClient->updated_at = now();
            $findClient->save();

        //     $dataReceived=array(
        //     'client_id' => $findClient->id,
        //     'booking_id' =>$findClient->booking_id,
        //     'client_name' => $findClient->name,
        //     'service_categories' => $main_Cat,
        //     'service_sub_categories' => $sub_Cat,
        //     'received_date' => Carbon::parse($request->received_date)->format('Y-m-d'),
        //     'received_time' => $request->received_time,
        //     'formula' => $request->formula,
        //     'cash_paid' =>$request->cash_paid,
        //     'card_paid' =>$request->card_paid,
        //     'buy_product' =>$request->buy_product,
        //     'price' => $request->cash_paid + $request->card_paid,
        //     'inform_via' => $request->inform_via,
        //     'status' => "active",
        // );
        // // dd($dataReceived);

        // ReceivedServiceInfo::createModel($dataReceived);

        Toastr::success('Client updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('list.clients');
    }

    /**
     * Remove the specified resource from storage.
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $client=$this->client->find($id);
        $this->client->delete($id);
        
        $delete_from_received = ReceivedServiceInfo::where('client_id', $id)->get();
        foreach($delete_from_received as $del){
            $del->delete();
        }
        
            Toastr::success('client deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('list.clients');
       
    }
    //Client Search
    public function clientSearch(){
        $keyword = Input::get('keywords');
        $search_result = Clients::where('name', 'LIKE', '%'.$keyword.'%')->orWhere('phone', 'LIKE', '%'.$keyword.'%')->get();
        // dd($search_result);
        return view('super-admin.rbcustomer.customer.search', compact('keyword', 'search_result'));
    }

    public function clientSearchHistory($id){

        $client_history = ReceivedServiceInfo::where('client_id', $id)->orderBy('received_date', 'desc')->get();
        $c_Id = Clients::find($id);
        $c_h_id = $c_Id->id;
        $grandTot = ReceivedServiceInfo::where('client_id', $id)->sum('price');
        $grandTotal = number_format($grandTot, 2, '.', ',');

        return view('super-admin.rbcustomer.customer.search_history', compact('client_history', 'c_Id','c_h_id', 'grandTotal'));
    }

    public function getBTime(Request $request)
    {
        $date= $request->get('date');
        if($date!='') {
            $matched_date = Reservation::whereDate('booking_date', $date)->get();
            if (!$matched_date->isEmpty()) {
                $booked_date = [];
                foreach ($matched_date as $md) {
                    $booked_date[] = $md->booking_time;
                }
                return $booked_date;
            } else {
                return 1;
            }
        }else {
            return 0;
        }
    }
    //Offer Functions
    public function offerList(){
        $offers = Clients::where('status','active')->get();
        return view('super-admin.rbcustomer.offers.index', compact('offers'));
    }
    public function offerMail(Request $request)
    {
        if($request['email']!=''){
            $email=$request['email'];
            $display= '';
            foreach($email as $mail){
                $display=$display.$mail.",";
            }
            $total_display = trim($display,",");
            $emails=$total_display;
        }
        else{
            $emails='';
        }
        return view('super-admin.rbcustomer.offers.offer-mail-form',compact('emails'));
    }
    public function offerMailSend(Request $request)
    {
        if($request['to']!=''){
            $email=$request['to'];
            $display= '';
            foreach($email as $mail){
                $display=$display.$mail.",";
            }
            $total_display = trim($display,",");
            $emails=(explode(",",$total_display));;
        }
        $routedAccount = app(\App\Services\Email\EmailService::class)->resolveAccount('marketing');
        $data=array(
            'from'=>$routedAccount && !empty($routedAccount->email_address) ? $routedAccount->email_address : (SITE_EMAIL ?: config('mail.from.address', 'info@rbhairlounge.com.au')),
            'email'=>$emails,
            'subject'=>$request->subject,
            'content'=>$request->message,
        );
        app(\App\Services\Email\EmailService::class)->send('marketing', $data['email'], $data, [
            'subject' => $data['subject'],
        ]);
        Toastr::success('Mail Sent successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('reservation.index');
    }
}
