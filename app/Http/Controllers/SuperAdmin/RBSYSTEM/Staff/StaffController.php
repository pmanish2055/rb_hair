<?php

namespace App\Http\Controllers\SuperAdmin\RBSYSTEM\Staff;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Staff\Staff;
use App\Models\Model\SuperAdmin\Staff\StaffTotalWork;
use App\Models\Model\SuperAdmin\User\User;
use App\Models\Service\SuperAdmin\User\UserService;
use Kamaln7\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Input;
use Carbon\Carbon;
use DB;

class StaffController extends Controller
{

    protected $user;
    function __construct(UserService $user)
    {
        $this->user=$user;
    }
    public function index()
    {
       $all_staff = Staff::where('status','active')->paginate(30);
       
        return view('super-admin.rbsystem.staff.index',compact('all_staff'));
    }

    public function create()
    {
        $user = auth()->user();
        $staff_detail = null;
        return view('super-admin.rbsystem.staff.create', compact('user', 'staff_detail'));
    }

    public function show($id)
    {
        $staff = StaffTotalWork::where('staff_id',$id)->first();
        $staff_detail = StaffTotalWork::where('status','active')->where('staff_id', $id)->orderBy('order','desc')->get();
        // dd($staff_detail);

        return view('super-admin.rbsystem.staff.list',compact('staff','staff_detail'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd("storing");
        $rules = array(
            "time_in" => "required",
            "time_out" => "required",
        );

        $validator = validator(Input::all(), $rules);

        if ($validator->fails()) {

            return redirect()->back()->withInput()->withErrors($validator);
        }

        $data  = array(
            'staff_id'=>$request->staff_ids,
            'work_day'=>$request->work_day,
            'work_date'=>$request->work_date,
            'time_in'=>$request->time_in,

            'time_out'=>$request->time_out,
        );

        StaffTotalWork::createModel($data);

        Toastr::success('Working details added successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('superadmin.rbsystem.staff');
        
    }

    public function edit($id)
    {
        $staff_detail = Staff::find($id);

        return view('super-admin.rbsystem.staff.edit',compact('staff_detail'));
    }

   
    public function update(Request $request, $id)
    {

        Staff::updateModel($id);

        $staff_det = Staff::where('id', $id)->first();

        $day = date("l", strtotime($staff_det->updated_at));  
        $tothr = 0;

        // if($staff_det->time_out_form == "PM" && $staff_det->time_in_form == "AM"){
        //     $start = Carbon::parse($staff_det->time_in);
        //     $add = date('H:i',strtotime('+12 hour',strtotime($staff_det->time_out)));
        //     $end = Carbon::parse($add);
        //     $hours = $end->diffInHours($start);
        //       $seconds = $end->diffInSeconds($start);
        //     $minutes = ($seconds / 60) % 60;
        //     $tothr = $hours. ' hr ' . $minutes . ' min' ;

        // }
        // else if($staff_det->time_out_form == "PM" && $staff_det->time_out == "12:00")
        // {
        //     $start = Carbon::parse($staff_det->time_in);
        //     $end = Carbon::parse($staff_det->time_out);
        //     $hours = $start->diffInHours($end);
        //       $seconds = $start->diffInSeconds($end);
        //     $minutes = ($seconds / 60) % 60;
        //     $tothr = $hours. ' hr ' . $minutes . ' min' ;
        // }

        // else{
        //     $start = Carbon::parse($staff_det->time_in);
        //     $end = Carbon::parse($staff_det->time_out);
        //     $hours = $end->diffInHours($start);
        //     $seconds = $end->diffInSeconds($start);
        //     $minutes = ($seconds / 60) % 60;
        //     $tothr = $hours. ' hr ' . $minutes. ' min'  ;

        // }

         $start = Carbon::parse($staff_det->time_in);
            $end = Carbon::parse($staff_det->time_out);
            $hours = $end->diffInHours($start);
            $seconds = $end->diffInSeconds($start);
            $minutes = ($seconds / 60) % 60;
            $tothr = $hours. ' hr ' . $minutes. ' min'  ;
               
        $data  = array(
            'staff_id'=>$staff_det->id,
            'staff_name'=>$staff_det->staff_name,
            'work_day'=>$staff_det->work_day,
            'work_date'=>$staff_det->work_date,
            'time_in'=>$staff_det->time_in,
            'time_out'=>$staff_det->time_out,
            'work_hour'=>$tothr,
            'status' =>$staff_det->status
        );
        // dd($data);

        StaffTotalWork::createModel($data);

        Toastr::success('Staff Work Details updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('superadmin.rbsystem.staff');
    }

    /**
     * Remove the specified resource from storage.
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       
        $staff = Staff::find($id);
        $staff->delete();

        $staff_total_work = StaffTotalWork::where('staff_id',$id)->get();
        
        foreach($staff_total_work as $st){
            
            $st->delete();
        }

            Toastr::success('Staff Details deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('superadmin.rbsystem.staff');
       
    }


}
