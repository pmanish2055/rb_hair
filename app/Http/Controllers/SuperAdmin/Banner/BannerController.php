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
public function store(Request $request)
{
    // Validate incoming request data manually
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'image' => 'required|mimes:jpeg,jpg,png,gif',
    ]);

    if ($validator->fails()) {
        return back()->withInput()->withErrors($validator);
    }

    // Prepare data for the banner
    $bannerInfo = $request->except('_token');  // Remove the _token field from the request data

    // Generate a slug for the banner title
    $bannerInfo['slug'] = Str::slug($bannerInfo['title']);

    // Get the next sort order for the banner
    $bannerInfo['order'] = DbHelper::nextSortOrder('banners');

    // Save the uploaded image and get the file path
    $folder_name = 'Banner';
    $imagePath = $this->imageController->saveImg($request, $folder_name, 1400, 790);
    $bannerInfo['image'] = $imagePath;

    try {
        // Store the banner data manually in the database
        $banner = DB::table('banners')->insert($bannerInfo);

        if (!$banner) {
            throw new \Exception('Banner creation failed.');
        }

        // Show success message
        Toastr::success('Hero slide created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('banner.index');
    } catch (\Exception $e) {
        // Log error for debugging
        \Log::error('Error creating banner: ' . $e->getMessage());

        // Dump the error message
        dd($e->getMessage());

        // Return with error if creation fails
        return back()->withInput()->withErrors(['error' => 'Failed to create banner: ' . $e->getMessage()]);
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
        $bannerInfo=$request->all();
        $banner=$this->banner->find($id);
        $folder_name='Banner';
        if($request->file('image')==''){
            $bannerInfo['image']=$banner->image;
        }
        else{
            $this->imageController->deleteImg($folder_name,$banner->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,1400,790);
            $bannerInfo['image']=$ImgName;
        }
        if($this->banner->update($id, $bannerInfo)){
            Toastr::success('Hero slide updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('banner.index');
        }else{
            Toastr::error('Problem in updating hero slide', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('banner.index');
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
        $banner=$this->banner->find($id);
        if($this->banner->delete($id)){
            $this->imageController->deleteImg('Banner',$banner->image);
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
