<?php

namespace App\Http\Controllers\FrontEnd\Page;

use App\Helpers\TreeHelper;
use App\Models\Model\SuperAdmin\News\News;
use App\Models\Model\SuperAdmin\Page\Page;
use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;

class PageController extends Controller
{
    public function index($slug)
    {
        $data['model'] = Page::with(array(
            'childs' => function ($query) {
                $query->orderBy('order', 'asc');
            }
        ))->where('slug', $slug)->firstOrFail();
        $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
        $data['meta_keywords'] = $data['model']->seo_keywords;
        $data['meta_description'] = $data['model']->seo_description;

//        nav details
        try {
            $data['nav']=$nav=TreeHelper::getNav('page/'.$slug);
        } catch (\Throwable $e) {
            $data['nav']=$nav=null;
        }
        if($slug =='about-us'){
            $data['siteSettings']=SiteSetting::where('id', 1)->firstOrFail();
            return view('front-end.page.about-us',$data);
        }
        return view('front-end.page.page',$data);
    }
}
