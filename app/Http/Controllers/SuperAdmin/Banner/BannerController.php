<?php

namespace App\Http\Controllers\SuperAdmin\Banner;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Banner\BannerRequest;
use App\Models\Service\SuperAdmin\Banner\BannerService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;
use App\Helpers\DbHelper as DbHelper;
use Illuminate\Support\Str;
use DB;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $banner;
    protected $imageController;
    function __construct(BannerService $banner, ImageController $imageController)
    {
        $this->banner=$banner;
        $this->imageController=$imageController;
    }

    public function index()
    {
        $banners=$this->banner->paginate();
        $show_search='yes';
        return view('super-admin.banner.index',compact('banners','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('super-admin.banner.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function store(BannerRequest $request)
    {
        $bannerInfo = $request->except(['_token', 'image', 'video', 'remove_image', 'remove_video']);
        $titleSlug = Str::slug($bannerInfo['title'] ?? '');
        $bannerInfo['slug'] = $titleSlug !== '' ? $titleSlug : 'hero-slide-' . time();
        $bannerInfo['order'] = DbHelper::nextSortOrder('banners');
        $bannerInfo['media_type'] = $request->input('media_type', 'image');

        if ($bannerInfo['media_type'] === 'video') {
            if ($request->hasFile('video')) {
                $bannerInfo['video'] = $this->saveVideo($request);
            }
            // Optional poster image for video
            if ($request->hasFile('image')) {
                $bannerInfo['image'] = $this->imageController->saveImg($request, 'Banner', 1400, 790);
            } else {
                $bannerInfo['image'] = null;
            }
        } else {
            $bannerInfo['image'] = $this->imageController->saveImg($request, 'Banner', 1400, 790);
            $bannerInfo['video'] = null;
        }

        if ($this->banner->create($bannerInfo)) {
            Toastr::success('Hero slide created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('banner.index');
        }

        Toastr::error('Problem in creating hero slide', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->back()->withInput();
    }

    protected function saveVideo(Request $request)
    {
        $file = $request->file('video');
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $filenameToStore = $filename . '_' . time() . '.' . $extension;
        $directory = public_path('uploads/Banner/video');
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $file->move($directory, $filenameToStore);
        return $filenameToStore;
    }

    protected function deleteVideo($fileName)
    {
        if (empty($fileName)) {
            return;
        }
        $path = public_path('uploads/Banner/video/' . $fileName);
        if (file_exists($path)) {
            @unlink($path);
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
        $banner=$this->banner->find($id);
        return view('super-admin.banner.edit',compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(BannerRequest $request, $id)
    {
        $banner = $this->banner->find($id);
        $bannerInfo = $request->except(['_token', 'image', 'video', 'remove_image', 'remove_video']);
        $bannerInfo['media_type'] = $request->input('media_type', 'image');

        // Keep existing media by default
        $bannerInfo['image'] = $banner->image;
        $bannerInfo['video'] = $banner->video;

        // Handle image upload / removal
        if ($request->boolean('remove_image') && !empty($banner->image)) {
            $this->imageController->deleteImg('Banner', $banner->image);
            $bannerInfo['image'] = null;
        }
        if ($request->hasFile('image')) {
            if (!empty($banner->image)) {
                $this->imageController->deleteImg('Banner', $banner->image);
            }
            $bannerInfo['image'] = $this->imageController->saveImg($request, 'Banner', 1400, 790);
        }

        // Handle video upload / removal
        if ($request->boolean('remove_video') && !empty($banner->video)) {
            $this->deleteVideo($banner->video);
            $bannerInfo['video'] = null;
        }
        if ($request->hasFile('video')) {
            if (!empty($banner->video)) {
                $this->deleteVideo($banner->video);
            }
            $bannerInfo['video'] = $this->saveVideo($request);
        }

        // Enforce consistency based on selected media type
        if ($bannerInfo['media_type'] === 'video') {
            // video required (unless already present) - request validation covers new uploads
            if (empty($bannerInfo['video']) && $request->hasFile('video') === false && empty($banner->video)) {
                Toastr::error('Please upload a hero video.', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
                return redirect()->back()->withInput();
            }
            // If admin switched to video and removed image, keep null (poster optional)
        } else {
            // image mode: clear video file if switching away
            if (!empty($banner->video)) {
                $this->deleteVideo($banner->video);
            }
            $bannerInfo['video'] = null;
            if (empty($bannerInfo['image'])) {
                Toastr::error('Please upload a hero image.', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
                return redirect()->back()->withInput();
            }
        }

        if ($this->banner->update($id, $bannerInfo)) {
            Toastr::success('Hero slide updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('banner.index');
        }

        Toastr::error('Problem in updating hero slide', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('banner.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $banner=$this->banner->find($id);
        if($this->banner->delete($id)){
            $this->imageController->deleteImg('Banner',$banner->image);
            $this->deleteVideo($banner->video);
            Toastr::success('Hero slide deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('banner.index');
        }else{
            Toastr::error('Problem in deleting hero slide', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('banner.index');
        }
    }
    public function search()
    {
        $banners=$this->banner->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.banner.index',compact('banners','show_search'));
    }
}
