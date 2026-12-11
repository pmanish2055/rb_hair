<?php

namespace App\Http\Controllers\SuperAdmin\Activity;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Activity\ActivityRequest;
use App\Models\Service\SuperAdmin\Activity\ActivityService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Helpers\DbHelper as DbHelper;
use Kamaln7\Toastr\Facades\Toastr;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $activity;
    protected $imageController;
    function __construct(ActivityService $activity, ImageController $imageController)
    {
        $this->activity=$activity;
        $this->imageController=$imageController;
    }

    public function index()
    {
        $activities=$this->activity->paginate();
        $show_search='yes';
        return view('super-admin.activity.index',compact('activities','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('super-admin.activity.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ActivityRequest $request)
    {

        $activityInfo=$request->all();
        $activityInfo['order']=DbHelper::nextSortOrder('activities');
        $folder_name='Activity';
        if($request->file('image')){
            $ImgName=$this->imageController->saveAnyImg($request,$folder_name,'image',1000,561);
            $activityInfo['image']=$ImgName;
        }
        if($this->activity->create($activityInfo)){
            Toastr::success('Activity created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('activity.index');
        }else{
            Toastr::error('Problem in creating activity', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('activity.index');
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
        $activity=$this->activity->find($id);
        return view('super-admin.activity.edit',compact('activity'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ActivityRequest $request, $id)
    {
        $activityInfo=$request->all();
        $activity=$this->activity->find($id);
        $folder_name='Activity';
        if($request->file('image')==''){
            if($request->get('delete_image') || $request->get('remove_image')){
                $this->imageController->deleteImg($folder_name,$activity->image);
                $activityInfo['image'] = NULL;
            }else {
                $activityInfo['image']=$activity->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$activity->image);
            $ImgName=$this->imageController->saveAnyImg($request,$folder_name,'image',1000,561);
            $activityInfo['image']=$ImgName;
        }
        if($this->activity->update($id, $activityInfo)){
            Toastr::success('Activity updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('activity.index');
        }else{
            Toastr::error('Problem in updating activity', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('activity.index');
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
        $activity=$this->activity->find($id);
        if($this->activity->delete($id)){
            $this->imageController->deleteImg('Activity',$activity->image);
            Toastr::success('Activity deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('activity.index');
        }else{
            Toastr::error('Problem in deleting activity', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('activity.index');
        }
    }
    public function search()
    {
        $activities=$this->activity->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.activity.index',compact('activities','show_search'));
    }
}
