<?php

namespace App\Http\Controllers\FrontEnd\Home;

use App\Http\Requests\FrontEnd\Subscriber\SubscriberRequest;
use App\Models\Model\SuperAdmin\Blog\Blog;
use App\Models\Model\SuperAdmin\Product\Product;
use App\Models\Model\SuperAdmin\Product\ProductCategory;
use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;
use App\Models\Model\SuperAdmin\Testimonial\Testimonial;
use App\Models\Model\SuperAdmin\Service\Service;
use App\Models\Model\SuperAdmin\Service\ServiceCategory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Spatie\Searchable\Search;


use App\Models\Model\SuperAdmin\Banner\Banner;
use App\Models\Model\SuperAdmin\Page\Page;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $data['banners'] = Banner::where('status', 'active')
            ->where('display_location', 'home_slider')
            ->orderBy('order','asc')
            ->get();
        $data['homepageSections'] = \App\Models\Model\SuperAdmin\HomepageSection::active()->get()->keyBy('section_key');
        $data['first_page'] = Page::where('status', 'active')
            ->where('id', 1)
            ->get();

        $data['testimonials'] = Testimonial::where('status', 'active')
            ->orderBy('order','asc')
            ->get();
        $data['blogs'] = Blog::where('status', 'active')
            ->orderBy('order','asc')
            ->paginate(3);
        $data['siteSettings']=SiteSetting::where('id', 1)
            ->firstOrFail();
        $data['topTrendingTours'] = Service::where('status', 'active')
            ->orderBy('order', 'asc')
            ->paginate(6);
        $data['categories'] = ServiceCategory::where('status', 'active')
        ->where('parent_id', 0)
            ->orderBy('order', 'asc')
            ->get();
        $data['featuredProducts'] = Product::where('status','active')->orderBy('order','asc')->take(4)->get();
        $data['galleryImages'] = \App\Models\Model\SuperAdmin\Gallery\Gallery::where('status','active')->orderBy('order','asc')->orderBy('id','desc')->take(6)->get();
        $data['videos'] = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('videos')) {
                $data['videos'] = \App\Models\Model\SuperAdmin\Video\Video::where('status', 'active')
                    ->orderBy('order', 'asc')
                    ->orderByDesc('id')
                    ->paginate(8, ['*'], 'videos_page')
                    ->fragment('videos');
            }
        } catch (\Exception $e) {
            $data['videos'] = collect();
        }
        return view('front-end.home.index',$data);
    }

   public function subscriber(SubscriberRequest $request)
    {
        $subscriber=DB::table('subscribers')
            ->where('email', $request->get('email'))
            ->first();
        if(!$subscriber){
            DB::table('subscribers')->insert(
                ['email' => $request->get('email')]
            );
            return 1;
        }
        return back();
    }
    public function search()
    {
        $data['bredcrumb'] = "Search Results";
        $data['key']=$key=Input::get('search');
        $data['searchResults'] = (new Search())
            ->registerModel(Service::class, 'title')
            ->registerModel(ServiceCategory::class, 'title')
            ->registerModel(Product::class, 'title')
            ->registerModel(ProductCategory::class, 'title')
            ->search($key);
        return view('front-end.search.index',$data);

    }
    public function downloadBrochure($imageId){

   $brochure = SiteSetting::where('id', $imageId)->firstOrFail();
   $path = public_path(). '/uploads/Settings/thumbnail/'. $brochure->brochure;
   return response()->download($path, $brochure
            ->original_filename, ['Content-Type' => $brochure->mime]);
    }

}
