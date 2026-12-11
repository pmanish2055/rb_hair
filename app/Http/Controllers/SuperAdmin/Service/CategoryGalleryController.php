<?php

namespace App\Http\Controllers\SuperAdmin\Service;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Service\CategoryGalleryRequest;
use App\Models\Service\SuperAdmin\Service\CategoryGalleryService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\DbHelper as DbHelper;
use Kamaln7\Toastr\Facades\Toastr;

class CategoryGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $categoryGallery;
    protected $imageController;
    function __construct(CategoryGalleryService $categoryGallery, ImageController $imageController)
    {
        $this->categoryGallery=$categoryGallery;
        $this->imageController=$imageController;
    }

    public function index($id)
    {
        $galleries=$this->categoryGallery->paginate($id);
        $show_search='yes';
        $category_id=$id;
        return view('super-admin.service.category.gallery.index',compact('galleries','show_search','category_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        $category_id=$id;
        return view('super-admin.service.category.gallery.create',compact('category_id'));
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
            $galleryInfo['category_id'] = $request->get('category_id');
            $galleryInfo['order'] = DbHelper::nextSortOrder('category_galleries');
            $folder_name = 'CategoryGallery';
            $ImgName = $this->imageController->saveGallery($file, $folder_name,367,267);
            $galleryInfo['title'] = trim(strip_tags(DbHelper::fileName($file->getClientOriginalName())));
            $galleryInfo['image'] = $ImgName;
            $this->categoryGallery->create($galleryInfo);
        }
        Toastr::success('Category Gallery created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('service-category.index');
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
        $gallery=$this->categoryGallery->find($id);
        $category_id=$activityId;
        return view('super-admin.service.category.gallery.edit',compact('gallery','category_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryGalleryRequest $request, $id)
    {
        $galleryInfo=$request->all();
        $album=$this->categoryGallery->find($id);
        $folder_name='CategoryGallery';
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
            $ImgName=$this->imageController->saveImg($request,$folder_name,367,267);
            $galleryInfo['image']=$ImgName;
        }
        if($this->categoryGallery->update($id, $galleryInfo)){
            Toastr::success('Category Gallery updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service-category.index');
        }else{
            Toastr::error('Problem in updating category gallery', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service-category.index');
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
        $gallery=$this->categoryGallery->find($id);
        if($this->categoryGallery->delete($id)){
            $this->imageController->deleteImg('CategoryGallery',$gallery->image);
            Toastr::success('Category Gallery deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service-category.index');
        }else{
            Toastr::error('Problem in deleting activity gallery', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service-category.index');
        }
    }
    public function search()
    {
        $galleries=$this->categoryGallery->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.service.category.gallery.index',compact('galleries','show_search'));
    }
}
