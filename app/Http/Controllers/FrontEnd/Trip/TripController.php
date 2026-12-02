<?php

namespace App\Http\Controllers\FrontEnd\Trip;

use App\Models\Model\SuperAdmin\Destination\Destination;
use App\Models\Model\SuperAdmin\Menu\Nav;
use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;
use App\Models\Model\SuperAdmin\Trip\Trip;
use App\Models\Model\SuperAdmin\Trip\TripCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use CountryState;
use Illuminate\Support\Facades\DB;
use App\Helpers\TreeHelper as TreeHelper;
use Illuminate\Support\Facades\Input;

class TripController extends Controller
{
    public function index($slug)
    {
        $data['model'] =$trip= Trip::where('slug', $slug)->firstOrFail();
        DB::table('trips')->where('slug', $slug)->update(['views' => $trip->views+1]);
        $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
        $data['meta_keywords'] = $data['model']->seo_keywords;
        $data['meta_description'] = $data['model']->seo_description;
//        nav details
//        $data['nav']= Nav::where('slug', 'tour')->firstOrFail();
//        related trips
        $checkedDest=[];
        $checkedCat=[];
        foreach (explode(',',$trip->destination) as $dest) {
            TreeHelper::getCheckboxValue('destinations', $dest)->id;
            $checkedDest[]=(TreeHelper::getCheckboxValue('destinations', $dest)->id);
        }
        foreach (explode(',',$trip->category) as $cat) {
            TreeHelper::getCheckboxValue('trip_categories', $cat)->id;
            $checkedCat[]=(TreeHelper::getCheckboxValue('trip_categories', $cat)->id);
        }
        $data['popularTrips']='';
        foreach ($checkedDest as $checkDest){
            $data['popularTrips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$checkDest.',destination)')->where('slug','!=',$slug)->orderBy('views','desc')->paginate(4);
        }
        foreach ($checkedCat as $checkCat){
            $data['popularTrips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$checkCat.',category)')->where('slug','!=',$slug)->orderBy('views','desc')->paginate(4);
        }
        $data['featuredTrips']='';
        foreach ($checkedDest as $checkDest){
            $data['featuredTrips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$checkDest.',destination)')->where('slug','!=',$slug)->orderBy('order','asc')->paginate(4);
        }
        foreach ($checkedCat as $checkCat){
            $data['featuredTrips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$checkCat.',category)')->where('slug','!=',$slug)->orderBy('order','asc')->paginate(4);
        }
        $data['recentTrips']='';
        foreach ($checkedDest as $checkDest){
            $data['recentTrips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$checkDest.',destination)')->where('slug','!=',$slug)->orderBy('created_at','desc')->paginate(4);
        }
        foreach ($checkedCat as $checkCat){
            $data['recentTrips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$checkCat.',category)')->where('slug','!=',$slug)->orderBy('created_at','desc')->paginate(4);
        }
        $data['countries'] = CountryState::getCountries();
        return view('front-end.trip.trip',$data);
    }
    public function tripByCategory($slug)
    {
        $data['model']=$category= TripCategory::where('slug', $slug)->firstOrFail();
        $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
        $data['meta_keywords'] = $data['model']->seo_keywords;
        $data['meta_description'] = $data['model']->seo_description;
        $data['path']='TripCategory';
        $data['trips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$category->id.',category)')->orderBy('order','asc')->paginate(6);
        return view('front-end.trip.trip-list',$data);
    }
    public function tripByDestination($slug)
    {
        $data['model']=$destination= Destination::where('slug', $slug)->firstOrFail();
        $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
        $data['meta_keywords'] = $data['model']->seo_keywords;
        $data['meta_description'] = $data['model']->seo_description;
        $data['path']='Destination';
        $data['trips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$destination->id.',destination)')->orderBy('order','asc')->paginate(6);
        return view('front-end.trip.trip-list',$data);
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
    public function tripRate(Request $request)
    {
        $trip=Trip::where('slug',$request->get('slug'))->firstOrFail();
        $checkRating=DB::table('ratings')
            ->where('ip_address',$_SERVER["REMOTE_ADDR"])
            ->where('trip_id', $trip->id)
            ->first();
        if($checkRating){
            return 0;
        }else{
            $rating=DB::table('ratings')->insert(
                ['trip_id' => $trip->id, 'rate' => $request->get('rating'),'ip_address'=>$_SERVER["REMOTE_ADDR"]]
            );
            return 1;
        }
    }

}
