<?php

namespace App\Http\Controllers\SuperAdmin\Product;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Product\ProductCategoryRequest;
use App\Models\Model\SuperAdmin\Product\ProductCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Kamaln7\Toastr\Facades\Toastr;
use App\Helpers\DbHelper as DbHelper;

class ProductCategoryController extends Controller
{
    protected $imageController;
    
    function __construct(ImageController $imageController)
    {
        $this->imageController = $imageController;
    }

    public function index()
    {
        $categories = ProductCategory::paginate(); // Direct DB query
        $parents = ProductCategory::all(); // Direct DB query
        $show_search = 'yes';
        return view('super-admin.product.category.index', compact('categories', 'parents', 'show_search'));
    }

    public function parent($id)
    {
        $categories = ProductCategory::where('parent_id', $id)->paginate(); // Direct DB query
        $parents = ProductCategory::all(); // Direct DB query
        $show_search = 'yes';
        $parentId = $id;
        return view('super-admin.product.category.index', compact('categories', 'parents', 'show_search', 'parentId'));
    }

    public function create($id = NULL)
    {
        $parentId = $id;
        return view('super-admin.product.category.create', compact('parentId'));
    }

    public function store(ProductCategoryRequest $request)
    {
        $categoryInfo = $request->all();
        $categoryInfo['order'] = DbHelper::nextSortOrder('product_categories');
        $folder_name = 'ProductCategory';
        
        if ($request->file('image')) {
            $ImgName = $this->imageController->saveImg($request, $folder_name, 340, 339);
            $categoryInfo['image'] = $ImgName;
        }
        
        if (ProductCategory::create($categoryInfo)) { // Direct DB query
            Toastr::success('Product Category created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product-category.index');
        } else {
            Toastr::error('Problem in creating product category', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product-category.index');
        }
    }

    public function edit($id)
    {
        $category = ProductCategory::find($id); // Direct DB query
        $parentId = $category->parent_id;
        return view('super-admin.product.category.edit', compact('category', 'parentId'));
    }

    public function update(ProductCategoryRequest $request, $id)
    {
        $categoryInfo = $request->all();
        $folder_name = 'ProductCategory';
        $category = ProductCategory::find($id); // Direct DB query
        
        if ($request->file('image') == '') {
            if ($request->get('delete_image')) {
                $this->imageController->deleteImg($folder_name, $category->image);
                $categoryInfo['image'] = NULL;
            } else {
                $categoryInfo['image'] = $category->image;
            }
        } else {
            $this->imageController->deleteImg($folder_name, $category->image);
            $ImgName = $this->imageController->saveImg($request, $folder_name, 340, 339);
            $categoryInfo['image'] = $ImgName;
        }
        
        if ($category->update($categoryInfo)) { // Direct DB query
            Toastr::success('Product Category updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product-category.index');
        } else {
            Toastr::error('Problem in updating product category', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product-category.index');
        }
    }

    public function destroy($id)
    {
        $category = ProductCategory::find($id); // Direct DB query
        
        if (ProductCategory::destroy($id)) { // Direct DB query
            $this->imageController->deleteImg('ProductCategory', $category->image);
            Toastr::success('Product Category deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product-category.index');
        } else {
            Toastr::error('Problem in deleting product category', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('product-category.index');
        }
    }

    public function search()
    {
        $categories = ProductCategory::where('name', 'like', '%' . request('key','') . '%')->get(); // Direct DB query
        $parents = ProductCategory::all(); // Direct DB query
        $show_search = 'yes';
        return view('super-admin.product.category.index', compact('categories', 'parents', 'show_search'));
    }
}
