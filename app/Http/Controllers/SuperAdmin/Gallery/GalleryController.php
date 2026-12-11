<?php

namespace App\Http\Controllers\SuperAdmin\Gallery;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Gallery\GalleryRequest;
use App\Models\Service\SuperAdmin\Gallery\GalleryService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Helpers\DbHelper as DbHelper;
use Kamaln7\Toastr\Facades\Toastr;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $gallery;
    protected $imageController;
    function __construct(GalleryService $gallery, ImageController $imageController)
    {
        $this->gallery=$gallery;
        $this->imageController=$imageController;
    }

    public function index($id)
    {
        $galleries=$this->gallery->paginate($id);
        $show_search='yes';
        $album_id=$id;
        return view('super-admin.gallery.index',compact('galleries','show_search','album_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        $album_id=$id;
        return view('super-admin.gallery.create',compact('album_id'));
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
            $albumsInfo = $request->all();
            $albumsInfo['album_id'] = $request->get('album_id');
            $albumsInfo['order'] = DbHelper::nextSortOrder('galleries');
            $folder_name = 'Gallery';
            $ImgName = $this->imageController->saveGallery($file, $folder_name,1080,1080);
            $albumsInfo['title'] = trim(strip_tags(DbHelper::fileName($file->getClientOriginalName())));
            $albumsInfo['image'] = $ImgName;
            $this->gallery->create($albumsInfo);
        }
        Toastr::success('Gallery created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('albums.index');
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
    public function edit($id,$albumId)
    {
        $gallery=$this->gallery->find($id);
        $album_id=$albumId;
        return view('super-admin.gallery.edit',compact('gallery','album_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(GalleryRequest $request, $id)
    {
        $galleryInfo=$request->all();
        $album=$this->gallery->find($id);
        $folder_name='Gallery';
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
            $ImgName=$this->imageController->saveImg($request,$folder_name,1080,1080);
            $galleryInfo['image']=$ImgName;
        }
        $albumId = $request->get('album_id', $album ? $album->album_id : null);
        if($this->gallery->update($id, $galleryInfo)){
            Toastr::success('Gallery updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('gallery.index', $albumId);
        }else{
            Toastr::error('Problem in updating gallery', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('gallery.index', $albumId ?: ($album ? $album->album_id : 0));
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
        $gallery=$this->gallery->find($id);
        if (!$gallery) {
            Toastr::error('Gallery image not found.', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('albums.index');
        }

        $albumId = $gallery->album_id;
        $image = $gallery->image;

        if($this->gallery->delete($id)){
            if (!empty($image)) {
                $this->imageController->deleteImg('Gallery', $image);
            }
            Toastr::success('Gallery deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('gallery.index', $albumId ?: $gallery->album_id);
        }else{
            Toastr::error('Problem in deleting gallery', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('gallery.index', $albumId ?: 0);
        }
    }
    public function search()
    {
        $galleries=$this->gallery->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.gallery.index',compact('galleries','show_search'));
    }
}
