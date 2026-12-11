<?php

namespace App\Http\Controllers\SuperAdmin\Product;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Product\CategoryGalleryRequest;
use App\Models\Service\SuperAdmin\Product\CategoryGalleryService;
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
        return view('super-admin.product.category.gallery.index',compact('galleries','show_search','category_id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        $category_id=$id;
        return view('super-admin.product.category.gallery.create',compact('category_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function store(Request $request)
{
    // Iterate over each image uploaded
    foreach ($request->file('image') as $file) {
        // Validation rules for the image
        $rules = [
            'image' => 'required|mimes:jpeg,jpg,png,gif'
        ];

        // Validate the uploaded file
        $validator = Validator::make(['image' => $file], $rules);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        // Collect the request data and set additional properties
        $galleryInfo = $request->all();
        $galleryInfo['category_id'] = $request->get('category_id'); // Product category ID
        $galleryInfo['order'] = DbHelper::nextSortOrder('category_galleries'); // Get next sort order

        // Set folder name and image resizing details
        $folder_name = 'CategoryGallery';
        $ImgName = $this->imageController->saveGallery($file, $folder_name, 367, 267);
        $galleryInfo['title'] = trim(strip_tags(DbHelper::fileName($file->getClientOriginalName()))); // Clean the title
        $galleryInfo['image'] = $ImgName; // Assign the image name to gallery info

        // Check if the category_id exists in the product_category table
        $categoryExists = DB::table('product_categories')->where('id', $galleryInfo['category_id'])->exists();

        // If the category does not exist, return an error
        if (!$categoryExists) {
            return back()->with('error', 'Product Category not found.');
        }

        // Use DB facade to insert into the category_galleries table and check the result
        $inserted = DB::table('category_galleries')->insert($galleryInfo);

        // If the insert fails, dump the data and stop execution
        if (!$inserted) {
            dd('Insert failed. Data:', $galleryInfo);
        }
    }

    // Show success message using Toastr
    Toastr::success('Category Gallery created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);

    // Redirect to the product category index page
    return redirect()->route('product-category.index');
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
        return view('super-admin.product.category.gallery.edit',compact('gallery','category_id'));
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
            return redirect()->route('product-category.index');
        }else{
            Toastr::error('Problem in updating category gallery', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product-category.index');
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
            return redirect()->route('product-category.index');
        }else{
            Toastr::error('Problem in deleting activity gallery', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product-category.index');
        }
    }
    public function search()
    {
        $galleries=$this->categoryGallery->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.product.category.gallery.index',compact('galleries','show_search'));
    }
}
