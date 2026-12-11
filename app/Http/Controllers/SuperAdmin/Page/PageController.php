<?php

namespace App\Http\Controllers\SuperAdmin\Page;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Page\PageRequest;
use App\Models\Service\SuperAdmin\Menu\NavService;
use App\Models\Service\SuperAdmin\Page\PageService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Kamaln7\Toastr\Facades\Toastr;
use App\Helpers\DbHelper as DbHelper;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $page;
    protected $imageController;
    function __construct(PageService $page, ImageController $imageController)
    {
        $this->page=$page;
        $this->imageController=$imageController;
    }

    public function index()
    {
        $pages=$this->page->paginate();
        $parents=$this->page->all();
        $show_search='yes';
        return view('super-admin.page.index',compact('pages','parents','show_search'));
    }
    public function parent($id)
    {
        $pages=$this->page->parentPaginate($id);
        $parents=$this->page->all();
        $show_search='yes';
        return view('super-admin.page.index',compact('pages','parents','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('super-admin.page.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PageRequest $request)
    {
        $pageInfo=$request->all();
        $pageInfo['order']=DbHelper::nextSortOrder('pages');
        $folder_name='Page';
        if($request->file('image')){
            $ImgName=$this->imageController->saveImg($request,$folder_name,531,368);
            $pageInfo['image']=$ImgName;
        } 
        if($request->file('bgimage')){
            $ImgName=$this->imageController->saveBGImg($request,$folder_name,1600,570);
            $pageInfo['bgimage']=$ImgName;
        }
        if($this->page->create($pageInfo)){
            Toastr::success('page created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('page.index');
        }else{
            Toastr::error('Problem in creating page', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('page.index');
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
        $page=$this->page->find($id);
        return view('super-admin.page.edit',compact('page'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PageRequest $request, $id)
    {
        $pageInfo=$request->all();
        $folder_name='Page';
        $page=$this->page->find($id);
        if($request->file('image')==''){
            if($request->get('delete_image') || $request->get('remove_image')){
                $this->imageController->deleteImg($folder_name,$page->image);
                $pageInfo['image'] = NULL;
            }else {
                $pageInfo['image'] = $page->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$page->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,531,368);
            $pageInfo['image']=$ImgName;
        }
        if($request->file('bgimage')==''){
            if($request->get('delete_bgimage') || $request->get('remove_bgimage')){
                $this->imageController->deleteImg($folder_name,$page->bgimage);
                $pageInfo['bgimage'] = NULL;
            }else {
                $pageInfo['bgimage'] = $page->bgimage;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$page->bgimage);
            $ImgName=$this->imageController->saveBGImg($request,$folder_name,1600,570);
            $pageInfo['bgimage']=$ImgName;
        }

        if($this->page->update($id, $pageInfo)){
            Toastr::success('page updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('page.index');
        }else{
            Toastr::error('Problem in updating page', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('page.index');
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
        $page=$this->page->find($id);
        if($this->page->delete($id)){
            $this->imageController->deleteImg('PageChild',$page->image);
            Toastr::success('page deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('page.index');
        }else{
            Toastr::error('Problem in deleting page', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('page.index');
        }
    }
    public function search()
    {
        $pages=$this->page->search(\Illuminate\Support\Str::slug(request('key','')));
        $parents=$this->page->all();
        $show_search='yes';
        return view('super-admin.page.index',compact('pages','parents','show_search'));
    }
}
