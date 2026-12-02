<?php

namespace App\Http\Controllers\FrontEnd\About;

use App\Models\Model\SuperAdmin\Seo\Seo;
use App\Models\Model\SuperAdmin\Page\Page;
use App\Models\Model\SuperAdmin\Team\Team;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    public function index(){
        $data['model'] = Page::with(array(
                            'childs' => function($query) {
                                $query->orderBy('order', 'asc');
                            }
                        ))
                        ->where('status','active')
                        ->where('id', 2)->firstOrFail();
       
        $data['meta_title'] = $data['model']->meta_title ? $data['model']->meta_title : $data['model']->title;
        $data['meta_keywords'] = $data['model']->meta_keywords;
        $data['meta_description'] = $data['model']->meta_description;

        //bredcrumb
        $data['bredcrumb']= "About";

        $data['team_member'] = Team::where('status', 'active')->get();

        return view('front-end.about.index', $data);
  }  
}
