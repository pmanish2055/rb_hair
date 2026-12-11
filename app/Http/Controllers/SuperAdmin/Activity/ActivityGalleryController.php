<?php

namespace App\Http\Controllers\SuperAdmin\Activity;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Activity\ActivityGalleryRequest;
use App\Models\Service\SuperAdmin\Activity\ActivityGalleryService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\DbHelper as DbHelper;
use Kamaln7\Toastr\Facades\Toastr;

class ActivityGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $activityGallery;
    protected $imageController;
    function __construct(ActivityGalleryService $activityGallery, ImageController $imageController)
    {
        $this->activityGallery=$activityGallery;
        $this->imageController=$imageController;
    }

    public function index($id)
    {
        $galleries=$this->activityGallery->paginate($id);
        $show_search='yes';
        $activity_id=$id;
        return view('super-admin.activity.gallery.index',compact('galleries','show_search','activity_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        $activity_id=$id;
        return view('super-admin.activity.gallery.create',compact('activity_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        foreach ($request->file('image') as $file) {
            $rules = array(

                'image' => 'required|mimes:jpeg,jpg,png,gif'

            );
            $validator = validator(array('image' => $file), $rules);
            if ($validator->fails()) {
                return back()->withInput()->withErrors($validator);
            }
            $galleryInfo = $request->all();
            $galleryInfo['activity_id'] = $request->get('activity_id');
            $galleryInfo['order'] = DbHelper::nextSortOrder('activity_galleries');
            $folder_name = 'ActivityGallery';
            $ImgName = $this->imageController->saveGallery($file, $folder_name,838,479);
            $galleryInfo['title'] = trim(strip_tags(DbHelper::fileName($file->getClientOriginalName())));
            $galleryInfo['image'] = $ImgName;
            $this->activityGallery->create($galleryInfo);
        }
        Toastr::success('Activity Gallery created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('activity.index');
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
    public function edit($id,$activityId)
    {
        $gallery=$this->activityGallery->find($id);
        $activity_id=$activityId;
        return view('super-admin.activity.gallery.edit',compact('gallery','activity_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ActivityGalleryRequest $request, $id)
    {
        $galleryInfo=$request->all();
        $album=$this->activityGallery->find($id);
        $folder_name='ActivityGallery';
        if($request->file('image')==''){
            if($request->get('remove_image') || $request->get('delete_image')){
                $this->imageController->deleteImg($folder_name,$album->image);
                $galleryInfo['image'] = null;
            } else {
                $galleryInfo['image']=$album->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$album->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,838,479);
            $galleryInfo['image']=$ImgName;
        }
        if($this->activityGallery->update($id, $galleryInfo)){
            Toastr::success('Activity Gallery updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('activity.index');
        }else{
            Toastr::error('Problem in updating gallery', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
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
        $gallery=$this->activityGallery->find($id);
        if($this->activityGallery->delete($id)){
            $this->imageController->deleteImg('ActivityGallery',$gallery->image);
            Toastr::success('Activity Gallery deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('activity.index');
        }else{
            Toastr::error('Problem in deleting activity gallery', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('activity.index');
        }
    }
    public function search()
    {
        $galleries=$this->activityGallery->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.activity.gallery.index',compact('galleries','show_search'));
    }
}
