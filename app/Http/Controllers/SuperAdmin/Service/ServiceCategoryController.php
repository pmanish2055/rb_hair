<?php

namespace App\Http\Controllers\SuperAdmin\Service;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Service\ServiceCategoryRequest;
use App\Models\Service\SuperAdmin\Service\ServiceCategoryService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Kamaln7\Toastr\Facades\Toastr;
use App\Helpers\DbHelper as DbHelper;

class ServiceCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $serviceCategory;
    protected $imageController;
    function __construct(ServiceCategoryService $serviceCategory, ImageController $imageController)
    {
        $this->serviceCategory=$serviceCategory;
        $this->imageController=$imageController;
    }

    public function index()
    {
        $categories=$this->serviceCategory->paginate();
        $parents=$this->serviceCategory->all();
        $show_search='yes';
        return view('super-admin.service.category.index',compact('categories','parents','show_search'));
    }
    public function parent($id)
    {
        $categories=$this->serviceCategory->parentPaginate($id);
        $parents=$this->serviceCategory->all();
        $show_search='yes';
        $parentId=$id;
        return view('super-admin.service.category.index',compact('categories','parents','show_search','parentId'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id=NULL)
    {
        $parentId=$id;
        return view('super-admin.service.category.create',compact('parentId'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ServiceCategoryRequest $request)
    {
        $categoryInfo=$request->all();
        $categoryInfo['order']=DbHelper::nextSortOrder('service_categories');
        $folder_name='ServiceCategory';
        if($request->file('image')){
            $ImgName=$this->imageController->saveImg($request,$folder_name,415,250);
            $categoryInfo['image']=$ImgName;
        }
        if($this->serviceCategory->create($categoryInfo)){
            Toastr::success('service Category created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service-category.index');
        }else{
            Toastr::error('Problem in creating service category', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service-category.index');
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
        $category=$this->serviceCategory->find($id);
        $parentId=$category->parent_id;
        return view('super-admin.service.category.edit',compact('category','parentId'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ServiceCategoryRequest $request, $id)
    {
        $categoryInfo=$request->all();
        $folder_name='ServiceCategory';
        $category=$this->serviceCategory->find($id);
        // $categoryInfo['slug'] = $category->title;
        if($request->file('image')==''){
            if($request->get('delete_image') || $request->get('remove_image')){
                $this->imageController->deleteImg($folder_name,$category->image);
                $categoryInfo['image'] = NULL;
            }else {
                $categoryInfo['image'] = $category->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$category->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,415,250);
            $categoryInfo['image']=$ImgName;
        }
        if($this->serviceCategory->update($id, $categoryInfo)){
            Toastr::success('Service Category updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service-category.index');
        }else{
            Toastr::error('Problem in updating service category', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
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
        $category=$this->serviceCategory->find($id);
        if($this->serviceCategory->delete($id)){
            $this->imageController->deleteImg('ServiceCategory',$category->image);
            Toastr::success('Service Category deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service-category.index');
        }else{
            Toastr::error('Problem in deleting service category', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service-category.index');
        }
    }
    public function search()
    {
        $categories=$this->serviceCategory->search(\Illuminate\Support\Str::slug(request('key','')));
        $parents=$this->serviceCategory->all();
        $show_search='yes';
        return view('super-admin.service.category.index',compact('categories','parents','show_search'));
    }
}
