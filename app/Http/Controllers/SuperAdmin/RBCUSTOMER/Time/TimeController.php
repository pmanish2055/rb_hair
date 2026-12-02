<?php

namespace App\Http\Controllers\SuperAdmin\RBCUSTOMER\Time;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Time\TimeRequest;
use App\Models\Service\SuperAdmin\Time\TimeService;
use App\Models\Service\SuperAdmin\Service\ServiceService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Helpers\DbHelper as DbHelper;
use Kamaln7\Toastr\Facades\Toastr;

class TimeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $time;
    protected $imageController;
    protected $service;
    function __construct(TimeService $time, ImageController $imageController, ServiceService $service)
    {
        $this->time=$time;
        $this->imageController=$imageController;
        $this->service=$service;
    }

    public function index()
    {
        $time=$this->time->paginate();
        $show_search='yes';
        return view('super-admin.rbcustomer.time.index',compact('time','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $services=$this->service->all();
        return view('super-admin.rbcustomer.time.create',compact('services'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TimeRequest $request)
    {
        $validator = Validator::make($request->all(), [
        ]);
        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }
        $timeInfo=$request->all();
        $timeInfo['order']=DbHelper::nextSortOrder('times');
        // $folder_name='Time';
        // $ImgName=$this->imageController->saveImg($request,$folder_name,100,100);
        // $timeInfo['image']=$ImgName;
        if($this->time->create($timeInfo)){
            Toastr::success('Appointment Time created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('time.index');
        }else{
            Toastr::error('Problem in creating appointment time', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('time.index');
        }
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
        $time=$this->time->find($id);
        $services=$this->service->all();
        return view('super-admin.rbcustomer.time.edit',compact('time','services'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(TimeRequest $request, $id)
    {
        $timeInfo=$request->all();
        $time=$this->time->find($id);
        $folder_name='Time';
        if($request->file('image')==''){
            $timeInfo['image']=$time->image;
        }
        else{
            $this->imageController->deleteImg($folder_name,$time->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,100,100);
            $timeInfo['image']=$ImgName;
        }
        if($this->time->update($id, $timeInfo)){
            Toastr::success('Appointment Time updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('time.index');
        }else{
            Toastr::error('Problem in updating Appointment Time', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('time.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $time=$this->time->find($id);
        if($this->time->delete($id)){
            $this->imageController->deleteImg('Time',$time->image);
            Toastr::success('AppointmentTime deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('time.index');
        }else{
            Toastr::error('Problem in deleting Appointment Time', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('time.index');
        }
    }
    public function search()
    {
        $time=$this->time->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.rbcustomer.time.index',compact('time','show_search'));
    }
}
