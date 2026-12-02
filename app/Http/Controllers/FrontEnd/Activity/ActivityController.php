<?php

namespace App\Http\Controllers\FrontEnd\Activity;

use App\Helpers\TreeHelper;
use App\Models\Model\SuperAdmin\Activity\Activity;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    public function index($slug)
    {
        $data['activity'] =$activity= Activity::with(array('gallery' => function($query)
        {
            $query->where('status','active');
        }))
            ->where('slug', $slug)
            ->firstorFail();
            $data['popularTrips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$activity->id.',activity)')->orderBy('views','desc')->paginate(4);
            $data['featuredTrips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$activity->id.',activity)')->orderBy('order','asc')->paginate(4);
            $data['recentTrips']=DB::table('trips')->WhereRaw('FIND_IN_SET('.$activity->id.',activity)')->orderBy('created_at','desc')->paginate(4);
        //        nav details
        $data['nav']=$nav=TreeHelper::getNav('activity/'.$slug);
        return view('front-end.activity.index',$data);
    }
}
