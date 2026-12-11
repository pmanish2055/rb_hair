<?php

namespace App\Http\Controllers\SuperAdmin\Product;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Product\ProductRequest;
use App\Models\Service\SuperAdmin\Product\ProductService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\DbHelper as DbHelper;
use Kamaln7\Toastr\Facades\Toastr;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $product;
    protected $imageController;
    function __construct(ProductService $product, ImageController $imageController)
    {
        $this->product=$product;
        $this->imageController=$imageController;
    }

    public function index()
    {
        $products=$this->product->paginate();
        $show_search='yes';
        return view('super-admin.product.index',compact('products','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('super-admin.product.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    {
        $productInfo=$request->all();
        // $productInfo['destination']=implode(',', $request->get('destination'));
        $productInfo['category']=implode(',', $request->get('category'));
        // if($request->get('activity')){
        //     $productInfo['activity']=implode(',', $request->get('activity'));
        // }
        $productInfo['order']=DbHelper::nextSortOrder('products');
        $folder_name='Product';
        if($request->file('image')){
            $ImgName=$this->imageController->saveImg($request,$folder_name,445,445);
            $productInfo['image']=$ImgName;
        }

        if($this->product->create($productInfo)){
            Toastr::success('Product created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product.index');
        }else{
            Toastr::error('Problem in creating product', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product.index');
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
        $product=$this->product->find($id);
        return view('super-admin.product.edit',compact('product'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProductRequest $request, $id)
    {
        $productInfo=$request->all();
        // $productInfo['destination']=implode(',', $request->get('destination'));
        $productInfo['category']=implode(',', $request->get('category'));
        // if($request->get('activity')){
        //     $productInfo['activity']=implode(',', $request->get('activity'));
        // }
        $product=$this->product->find($id);
        $folder_name='Product';
        if($request->file('image')==''){
            if($request->get('remove_image') || $request->get('delete_image')){
                $this->imageController->deleteImg($folder_name,$product->image);
                $productInfo['image'] = null;
            } else {
                $productInfo['image']=$product->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$product->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,445,445);
            $productInfo['image']=$ImgName;
        }
        
        if($this->product->update($id, $productInfo)){
            Toastr::success('Product updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product.index');
        }else{
            Toastr::error('Problem in updating product', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product.index');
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
        $product=$this->product->find($id);
        if($this->product->delete($id)){
            $this->imageController->deleteImg('Product',$product->image);
            $this->imageController->deleteImg('Product',$product->top_image);
            $this->imageController->deleteImg('Product',$product->route_map);
            Toastr::success('Product deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product.index');
        }else{
            Toastr::error('Problem in deleting product', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product.index');
        }
    }
    public function search()
    {
        $products=$this->product->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.product.index',compact('products','show_search'));
    }
    public function productByDestination($id)
    {
        $products=$this->product->productByDestination($id);
        $show_search='yes';
        return view('super-admin.product.index',compact('products','show_search'));
    }
    public function productByCategory($id)
    {
        $products=$this->product->productByCategory($id);
        $show_search='yes';
        return view('super-admin.product.index',compact('products','show_search'));
    }
}
