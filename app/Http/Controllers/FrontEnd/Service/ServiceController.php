<?php

namespace App\Http\Controllers\FrontEnd\Service;

use App\Models\Model\SuperAdmin\Destination\Destination;
use App\Models\Model\SuperAdmin\Menu\Nav;
use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;
use App\Models\Model\SuperAdmin\Service\Service;
use App\Models\Model\SuperAdmin\Service\ServiceCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use CountryState;
use Illuminate\Support\Facades\DB;
use App\Helpers\TreeHelper as TreeHelper;
use Illuminate\Support\Facades\Input;

class ServiceController extends Controller
{

    public function getIndex()
    {
        $data['model']=ServiceCategory::where('status', 'active')->firstOrFail();
        $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
        $data['meta_keywords'] = $data['model']->seo_keywords;
        $data['meta_description'] = $data['model']->seo_description;

        $data['services'] = ServiceCategory::where('status', 'active')->where('parent_id',0)->get();

        $data['bredcrumb'] = "Services";

        return view('front-end.service.services',$data);
    }
    public function bookAppointment($slug)
    {
        $data['model'] = ServiceCategory::where('slug', $slug)->firstOrFail();
        $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
        $data['meta_keywords'] = $data['model']->seo_keywords;
        $data['meta_description'] = $data['model']->seo_description;
        $data['bredcrumb'] = "Appointment For " . $data['model']->title;
        $data['service'] = ServiceCategory::where('status', 'active')->get();

        return view('front-end.service.appointment',$data);
    }
    public function serviceByCategory($slug)
    {
        $data['model']=$category= ServiceCategory::where('slug', $slug)->firstOrFail();
        $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
        $data['meta_keywords'] = $data['model']->seo_keywords;
        $data['meta_description'] = $data['model']->seo_description;
        $data['bredcrumb']= $category->title;
        $data['path']='ServiceCategory';
        $data['services']=DB::table('services')->WhereRaw('FIND_IN_SET('.$category->id.',category)')->orderBy('order','asc')->paginate(6);
        $data['popularService'] = ServiceCategory::where('popular_service', 'yes')->where('status', 'active')->paginate(3);

        return view('front-end.service.service-list',$data);
    }
    public function searchByKeywords()
    {
        $data['model'] = SiteSetting::where('id', 1)->firstorFail();
        $data['key']=$key=Input::get('keywords');
        $data['trips']=Trip::where('status','active')->where ( 'title', 'LIKE', '%' . $key . '%' )
            ->orWhere ( 'itinerary_details', 'LIKE', '%' . $key . '%' )
            ->orWhere ( 'cost_includes', 'LIKE', '%' . $key . '%' )
            ->orWhere ( 'cost_excludes', 'LIKE', '%' . $key . '%' )
            ->orWhere ( 'include_exclude', 'LIKE', '%' . $key . '%' )
            ->orWhere ( 'price', 'LIKE', '%' . $key . '%' )
            ->orWhere ( 'days', 'LIKE', '%' . $key . '%' )
            ->orWhere ( 'nights', 'LIKE', '%' . $key . '%' )
            ->orWhere ( 'max_altitude', 'LIKE', '%' . $key . '%' )
            ->paginate(6);
        return view('front-end.trip.trip-list',$data);
    }
    // public function tripRate(Request $request)
    // {
    //     $trip=Trip::where('slug',$request->get('slug'))->firstOrFail();
    //     $checkRating=DB::table('ratings')
    //         ->where('ip_address',$_SERVER["REMOTE_ADDR"])
    //         ->where('trip_id', $trip->id)
    //         ->first();
    //     if($checkRating){
    //         return 0;
    //     }else{
    //         $rating=DB::table('ratings')->insert(
    //             ['trip_id' => $trip->id, 'rate' => $request->get('rating'),'ip_address'=>$_SERVER["REMOTE_ADDR"]]
    //         );
    //         return 1;
    //     }
    // }

}
