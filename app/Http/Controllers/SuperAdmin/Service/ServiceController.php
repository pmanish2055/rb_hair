<?php

namespace App\Http\Controllers\SuperAdmin\Service;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Service\ServiceRequest;
use App\Models\Service\SuperAdmin\Service\ServiceService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\DbHelper as DbHelper;
use Kamaln7\Toastr\Facades\Toastr;
use DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;


class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $service;
    protected $imageController;
    function __construct(ServiceService $service, ImageController $imageController)
    {
        $this->service=$service;
        $this->imageController=$imageController;
    }

    public function index()
    {
        $services=$this->service->paginate();
        $show_search='yes';
        return view('super-admin.service.index',compact('services','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('super-admin.service.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function store(Request $request)
{
    // Validation
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'category' => 'required|array',
        'content' => 'required|string',
        'status' => 'required|string|in:active,inactive',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'time_to_perform' => 'required|integer|min:1',
        'time_measure' => 'required|string|max:255',
    ]);

    // If validation fails, dump errors and stop execution
    if ($validator->fails()) {
        dd('Validation Failed:', $validator->errors()->all()); 
    }

    // Get all the validated data
    $serviceInfo = $request->only([
        'title', 'content', 'status', 'time_to_perform', 'time_measure'
    ]);

    // Convert category array to a comma-separated string
    $serviceInfo['category'] = implode(',', $request->category);

    // Get the next order number using DbHelper
    $serviceInfo['order'] = DbHelper::nextSortOrder('services');

    // Handle Image Upload
    $folder_name = 'Service';
    if ($request->hasFile('image')) {
        $serviceInfo['image'] = $this->imageController->saveImg($request, $folder_name, 1400, 790);
    }

    // Generate slug from title
    $serviceInfo['slug'] = Str::slug($serviceInfo['title']);


    // Insert the data into the 'services' table
    try {
        $inserted = DB::table('services')->insert($serviceInfo);

        if ($inserted) {
            Toastr::success('Service created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service.index');
        } else {
            dd('Insert failed - Data Not Inserted');
        }
    } catch (\Exception $e) {
        dd('Database Error:', $e->getMessage());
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
        $service=$this->service->find($id);
        return view('super-admin.service.edit',compact('service'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ServiceRequest $request, $id)
    {
        // return $request;
        $serviceInfo=$request->all();
        $serviceInfo['category']=implode(',', $request->get('category'));
        $serviceInfo['time_to_perform']=$request->time_to_perform;
        $serviceInfo['time_measure']=$request->time_measure;
        $service=$this->service->find($id);
        $folder_name='Service';
        if($request->file('image')==''){
            if($request->get('remove_image') || $request->get('delete_image')){
                $this->imageController->deleteImg($folder_name,$service->image);
                $serviceInfo['image'] = null;
            } else {
                $serviceInfo['image']=$service->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$service->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,1400,790);
            $serviceInfo['image']=$ImgName;
        }
        if($this->service->update($id, $serviceInfo)){
            Toastr::success('Service updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service.index');
        }else{
            Toastr::error('Problem in updating service', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service.index');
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
        $service=$this->service->find($id);
        if($this->service->delete($id)){
            $this->imageController->deleteImg('Service',$service->image);
            $this->imageController->deleteImg('Service',$service->top_image);
            $this->imageController->deleteImg('Service',$service->route_map);
            Toastr::success('Service deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service.index');
        }else{
            Toastr::error('Problem in deleting service', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('service.index');
        }
    }
    public function search()
    {
        $services=$this->service->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.service.index',compact('services','show_search'));
    }
    public function serviceByDestination($id)
    {
        $services=$this->service->serviceByDestination($id);
        $show_search='yes';
        return view('super-admin.service.index',compact('services','show_search'));
    }
    public function serviceByCategory($id)
    {
        $services=$this->service->serviceByCategory($id);
        $show_search='yes';
        return view('super-admin.service.index',compact('services','show_search'));
    }
}
