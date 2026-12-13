<?php

namespace App\Http\Controllers\FrontEnd\Product;

use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;
use App\Models\Model\SuperAdmin\Product\Product;
use App\Models\Model\SuperAdmin\Product\ProductCategory;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function productList()
    {
        // Fetch site settings for metadata fallback
        $data['model'] = SiteSetting::where('id', 1)->firstOrFail();

        // Fetch all active products, paginated
        $data['products'] = Product::where('status', 'active')
            ->orderBy('created_at', 'desc') // Or any other sorting, e.g., 'order', 'title'
            ->paginate(6);

        // Fetch popular products for sidebar or additional display
        $data['popular_products'] = Product::where('popular_product', 'yes')
            ->orderBy('order', 'desc')
            ->paginate(4);

        // Metadata
        $data['meta_title'] = 'All Products'; // Customize as needed
        $data['meta_keywords'] = $data['model']->seo_keywords ?? 'products, catalog'; // Fallback to site settings
        $data['meta_description'] = $data['model']->seo_description ?? 'Browse our full range of products.'; // Fallback to site settings

        // Breadcrumb
        $data['bredcrumb'] = 'All Products';

        // Optional: Path for view logic (if needed in product-list.blade.php)
        $data['path'] = 'ProductList';
        $data['bannerPage'] = 'products';
        $data['categories'] = \App\Models\Model\SuperAdmin\Product\ProductCategory::where('status','active')->orderBy('order','asc')->get();

        return view('front-end.product.product-list', $data);
    }

    // Existing methods (unchanged, included for context)
    public function index($slug)
    {
        $data['model'] = $product = Product::where('slug', $slug)->firstOrFail();
        $product->increment('views'); // Using Eloquent instead of DB::table
        $data['meta_title'] = $data['model']->seo_title ?? $data['model']->title;
        $data['meta_keywords'] = $data['model']->seo_keywords;
        $data['meta_description'] = $data['model']->seo_description;
        $data['related_products'] = Product::where('id', '!=', $data['model']->id)
            ->inRandomOrder()
            ->paginate(4);

        $checkedCat = [];
        if (!empty($product->category)) {
            foreach (explode(',', $product->category) as $cat) {
                $checkboxValue = \App\Helpers\TreeHelper::getCheckboxValue('product_categories', $cat);
                if ($checkboxValue) {
                    $checkedCat[] = $checkboxValue->id;
                }
            }
        }

        $data['bredcrumb'] = $data['model']->title;
        return view('front-end.product.product', $data);
    }

    public function productByCategory($slug)
    {
        $data['model'] = $category = ProductCategory::where('slug', $slug)->firstOrFail();
        $data['meta_title'] = $data['model']->seo_title ?? $data['model']->title;
        $data['meta_keywords'] = $data['model']->seo_keywords;
        $data['meta_description'] = $data['model']->seo_description;
        $data['path'] = 'ProductCategory';
        $data['bannerPage'] = 'product_categories';
        $data['products'] = Product::whereRaw('FIND_IN_SET(?, category)', [$category->id])
            ->orderBy('created_at', 'desc')
            ->paginate(6);
        $data['popular_products'] = Product::where('popular_product', 'yes')
            ->orderBy('order', 'desc')
            ->paginate(4);
        $data['bredcrumb'] = $category->title;
        $data['categories'] = \App\Models\Model\SuperAdmin\Product\ProductCategory::where('status','active')->orderBy('order','asc')->get();

        return view('front-end.product.product-list', $data);
    }

    public function searchByKeywords()
    {
        $data['model'] = SiteSetting::where('id', 1)->firstOrFail();
        $data['key'] = $key = request()->input('keywords');
        $data['products'] = Product::where('status', 'active')
            ->where('title', 'LIKE', '%' . $key . '%')
            ->paginate(6);
        $data['bredcrumb'] = "Search Product";
        $data['bannerPage'] = 'products';
        $data['popular_products'] = Product::where('popular_product', 'yes')
            ->orderBy('order', 'asc')
            ->get();
        $data['categories'] = \App\Models\Model\SuperAdmin\Product\ProductCategory::where('status','active')->orderBy('order','asc')->get();

        return view('front-end.product.product-list', $data);
    }

    public function productRate(Request $request)
    {
        $product = Product::where('slug', $request->get('slug'))->firstOrFail();
        $checkRating = DB::table('ratings')
            ->where('ip_address', $_SERVER["REMOTE_ADDR"])
            ->where('product_id', $product->id)
            ->first();
        if ($checkRating) {
            return 0;
        } else {
            DB::table('ratings')->insert([
                'product_id' => $product->id,
                'rate' => $request->get('rating'),
                'ip_address' => $_SERVER["REMOTE_ADDR"]
            ]);
            return 1;
        }
    }
}