<?php

namespace App\Http\Controllers\FrontEnd\Team;

use App\Helpers\TreeHelper;
use App\Models\Model\SuperAdmin\News\News;
use App\Models\Model\SuperAdmin\Seo\Seo;
use App\Models\Model\SuperAdmin\Team\Team;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TeamController extends Controller
{
    public function index()
    {
        $data['teams'] = Team::where('status', 'active')
            ->orderBy('order', 'asc')
            ->paginate(6);
        $data['model'] = Seo::where('slug', 'team')->first();
        if($data['model']) {
            $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
            $data['meta_keywords'] = $data['model']->seo_keywords;
            $data['meta_description'] = $data['model']->seo_description;
        }
        $data['nav']=$nav=TreeHelper::getNav('team');
        return view('front-end.team.index',$data);
    }
}
