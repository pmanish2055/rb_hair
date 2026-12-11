<?php

namespace App\Http\Controllers\SuperAdmin\Testimonial;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Testimonial\TestimonialRequest;
use App\Models\Service\SuperAdmin\Testimonial\TestimonialService;
use DougSisk\CountryState\CountryStateFacade;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;
use CountryState;
use App\Helpers\DbHelper as DbHelper;
class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $testimonial;
    protected $imageController;
    function __construct(TestimonialService $testimonial, ImageController $imageController)
    {
        $this->testimonial=$testimonial;
        $this->imageController=$imageController;
    }

    public function index()
    {
        $testimonials=$this->testimonial->paginate();
        $show_search='yes';
        return view('super-admin.testimonial.index',compact('testimonials','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $countries = CountryState::getCountries();
        return view('super-admin.testimonial.create',compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TestimonialRequest $request)
    {
        $validator = Validator::make($request->all(), [
            'image'=>'mimes:jpeg,jpg,png,gif',
        ]);
        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }
        $testimonialInfo=$request->all();
        $testimonialInfo['order']=DbHelper::nextSortOrder('testimonials');
        $folder_name='Testimonial';
        $ImgName=$this->imageController->saveImg($request,$folder_name,416,351);
        $testimonialInfo['image']=$ImgName;
        if($this->testimonial->create($testimonialInfo)){
            Toastr::success('Testimonial created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('testimonial.index');
        }else{
            Toastr::error('Problem in creating testimonial', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('testimonial.index');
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
        $countries = CountryState::getCountries();
        $testimonial=$this->testimonial->find($id);
        return view('super-admin.testimonial.edit',compact('testimonial','countries'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(TestimonialRequest $request, $id)
    {
        $testimonialInfo=$request->all();
        $folder_name='Testimonial';
        $testimonial=$this->testimonial->find($id);
        if($request->file('image')==''){
            if($request->get('remove_image') || $request->get('delete_image')){
                $this->imageController->deleteImg($folder_name,$testimonial->image);
                $testimonialInfo['image'] = null;
            } else {
                $testimonialInfo['image']=$testimonial->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$testimonial->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,416,351);
            $testimonialInfo['image']=$ImgName;
        }
        if($this->testimonial->update($id, $testimonialInfo)){
            Toastr::success('Testimonial updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('testimonial.index');
        }else{
            Toastr::error('Problem in updating testimonial', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('testimonial.index');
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
        $testimonial=$this->testimonial->find($id);
        if($this->testimonial->delete($id)){
            $this->imageController->deleteImg('Testimonial',$testimonial->image);
            Toastr::success('Testimonial deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('testimonial.index');
        }else{
            Toastr::error('Problem in deleting testimonial', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('blog.index');
        }
    }
    public function search()
    {
        $testimonials=$this->testimonial->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.testimonial.index',compact('testimonials','show_search'));
    }
}
