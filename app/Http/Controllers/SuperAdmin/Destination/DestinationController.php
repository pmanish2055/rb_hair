<?php

namespace App\Http\Controllers\SuperAdmin\Destination;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Destination\DestinationRequest;
use App\Models\Service\SuperAdmin\Destination\DestinationService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;
use App\Helpers\DbHelper as DbHelper;

class DestinationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $destination;
    protected $imageController;
    function __construct(DestinationService $destination, ImageController $imageController)
    {
        $this->destination=$destination;
        $this->imageController=$imageController;
    }

    public function index()
    {
        $destinations=$this->destination->paginate();
        $show_search='yes';
        return view('super-admin.destination.index',compact('destinations','show_search'));
    }
    public function parent($id)
    {
        $destinations=$this->destination->parentPaginate($id);
        $show_search='yes';
        $parentId=$id;
        return view('super-admin.destination.index',compact('destinations','show_search','parentId'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id=NULL)
    {
        $parentId=$id;
        return view('super-admin.destination.create',compact('parentId'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(DestinationRequest $request)
    {

        $destinationInfo=$request->all();
        $destinationInfo['order']=DbHelper::nextSortOrder('destinations');
        $folder_name='Destination';
        if($request->file('image')){
            $ImgName=$this->imageController->saveImg($request,$folder_name,740,479);
            $destinationInfo['image']=$ImgName;
        }
        if($this->destination->create($destinationInfo)){
            Toastr::success('Destination created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('destination.index');
        }else{
            Toastr::error('Problem in creating destination', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('destination.index');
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
        $destination=$this->destination->find($id);
        $parentId=$destination->parent_id;
        return view('super-admin.destination.edit',compact('destination','parentId'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(DestinationRequest $request, $id)
    {
        $destinationInfo=$request->all();
        $destination=$this->destination->find($id);
        $folder_name='Destination';
        if($request->file('image')==''){
            if($request->get('remove_image') || $request->get('delete_image')){
                $this->imageController->deleteImg($folder_name,$destination->image);
                $destinationInfo['image'] = null;
            } else {
                $destinationInfo['image']=$destination->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$destination->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,740,479);
            $destinationInfo['image']=$ImgName;
        }
        if($this->destination->update($id, $destinationInfo)){
            Toastr::success('Destination updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('destination.index');
        }else{
            Toastr::error('Problem in updating destination', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('destination.index');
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
        $destination=$this->destination->find($id);
        if($this->destination->delete($id)){
            $this->imageController->deleteImg('Destination',$destination->image);
            Toastr::success('Destination deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('destination.index');
        }else{
            Toastr::error('Problem in deleting destination', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('destination.index');
        }
    }
    public function search()
    {
        $destinations=$this->destination->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.destination.index',compact('destinations','show_search'));
    }
}
