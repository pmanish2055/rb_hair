<?php

namespace App\Http\Controllers\FrontEnd\Albums;

use App\Helpers\TreeHelper;
use App\Models\Model\SuperAdmin\Albums\Albums;
use App\Models\Model\SuperAdmin\Gallery\Gallery;
use App\Models\Model\SuperAdmin\Seo\Seo;
use App\Models\Model\SuperAdmin\SiteSetting\SiteSetting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AlbumsController extends Controller
{
    public function index()
    {
        $data['albums'] =  Albums::with(array('gallery' => function($query)
        {
            $query->where('status','active')->paginate(8);
        }))
            ->where('status', 'active')
            ->orderBy('order', 'asc')
            ->paginate(8);
        $data['model'] = Seo::where('slug', 'albums')->first();
        if($data['model']) {
            $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
            $data['meta_keywords'] = $data['model']->seo_keywords;
            $data['meta_description'] = $data['model']->seo_description;
        }

//        nav details
        $data['nav']=$nav=TreeHelper::getNav('albums');

        $data['bredcrumb'] = "Gallery"; 

        $data['images'] = Gallery::where('status', 'active')
            ->orderBy('order', 'asc')
            ->paginate(8);

        return view('front-end.albums.index',$data);
    }
}
