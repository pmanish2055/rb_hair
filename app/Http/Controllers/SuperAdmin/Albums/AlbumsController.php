<?php

namespace App\Http\Controllers\SuperAdmin\Albums;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Albums\AlbumsRequest;
use App\Models\Service\SuperAdmin\Albums\AlbumsService;
use App\Models\Service\SuperAdmin\Service\ServiceService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Helpers\DbHelper as DbHelper;
use Kamaln7\Toastr\Facades\Toastr;

class AlbumsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $albums;
    protected $imageController;
    protected $service;
    function __construct(AlbumsService $albums, ImageController $imageController, ServiceService $service)
    {
        $this->albums=$albums;
        $this->imageController=$imageController;
        $this->service=$service;
    }

    public function index()
    {
        $albums=$this->albums->paginate();
        $show_search='yes';
        return view('super-admin.albums.index',compact('albums','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $services=$this->service->all();
        return view('super-admin.albums.create',compact('services'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AlbumsRequest $request)
    {
        $validator = Validator::make($request->all(), [
            'image'=>'required|mimes:jpeg,jpg,png,gif',
        ]);
        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }
        $albumsInfo=$request->all();
        $albumsInfo['order']=DbHelper::nextSortOrder('albums');
        $folder_name='Albums';
        $ImgName=$this->imageController->saveImg($request,$folder_name,100,100);
        $albumsInfo['image']=$ImgName;
        if($this->albums->create($albumsInfo)){
            Toastr::success('Albums created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('albums.index');
        }else{
            Toastr::error('Problem in creating albums', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('albums.index');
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
        $album=$this->albums->find($id);
        $services=$this->service->all();
        return view('super-admin.albums.edit',compact('album','services'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(AlbumsRequest $request, $id)
    {
        $albumsInfo=$request->all();
        $album=$this->albums->find($id);
        $folder_name='Albums';
        if($request->file('image')==''){
            if($request->get('remove_image') || $request->get('delete_image')){
                $this->imageController->deleteImg($folder_name,$album->image);
                $albumsInfo['image'] = null;
            } else {
                $albumsInfo['image']=$album->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$album->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,100,100);
            $albumsInfo['image']=$ImgName;
        }
        if($this->albums->update($id, $albumsInfo)){
            Toastr::success('Albums updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('albums.index');
        }else{
            Toastr::error('Problem in updating albums', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('albums.index');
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
        $album=$this->albums->find($id);
        if (!$album) {
            Toastr::error('Album not found.', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('albums.index');
        }

        // Remove gallery images/files under this album first.
        $galleries = \App\Models\Model\SuperAdmin\Gallery\Gallery::where('album_id', $album->id)->get();
        foreach ($galleries as $gallery) {
            if (!empty($gallery->image)) {
                $this->imageController->deleteImg('Gallery', $gallery->image);
            }
            $gallery->delete();
        }

        $albumImage = $album->image;
        if($this->albums->delete($id)){
            if (!empty($albumImage)) {
                $this->imageController->deleteImg('Albums', $albumImage);
            }
            Toastr::success('Albums deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('albums.index');
        }else{
            Toastr::error('Problem in deleting albums', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('albums.index');
        }
    }
    public function search()
    {
        $albums=$this->albums->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.albums.index',compact('albums','show_search'));
    }
}
