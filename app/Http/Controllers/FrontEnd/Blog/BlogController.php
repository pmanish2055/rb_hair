<?php

namespace App\Http\Controllers\FrontEnd\Blog;

use App\Helpers\TreeHelper;
use App\Models\Model\SuperAdmin\Blog\Blog;
use App\Models\Model\SuperAdmin\Blog\BlogCategory;
use App\Models\Model\SuperAdmin\Seo\Seo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['blogs'] = Blog::where('status', 'active')
            ->orderBy('title', 'asc')
            ->paginate(6);
        $data['model'] = Seo::where('slug', 'blogs')->first();
        if($data['model']) {
            $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
            $data['meta_keywords'] = $data['model']->seo_keywords;
            $data['meta_description'] = $data['model']->seo_description;
        }
        $data['nav']=$nav=TreeHelper::getNav('blogs');
        return view('front-end.blog.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function getDetail($slug)
    {
        $data['blog']=$blog=Blog::where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();
        DB::table('blogs')->where('slug', $slug)->update(['views' => $blog->views+1]);
        $data['categories']=BlogCategory::get();
        $data['popular_blogs'] = Blog::where('status', 'active')
            ->orderBy('views', 'desc')
            ->paginate(4);
        $data['featured_blogs'] = Blog::where('status', 'active')
            ->orderBy('order', 'asc')
            ->paginate(4);
        $data['recent_blogs'] = Blog::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->paginate(4);
        $tags=[];
        $blogTags=Blog::where('status', 'active')->get();
        foreach ( $blogTags as $tag)
        {
            foreach (explode(',',$tag->tags) as $uniqueTag)
            {
                if(in_array($uniqueTag,$tags))
                {

                }else{

                    $tags[]=$uniqueTag;
                }
            }
        }
        $data['meta_title'] = $data['blog']->seo_title ? $data['blog']->seo_title : $data['blog']->title;
        $data['meta_keywords'] = $data['blog']->seo_keywords;
        $data['meta_description'] = $data['blog']->seo_description;
        $data['nav']=$nav=TreeHelper::getNav('blogs');
        return view('front-end.blog.single',$data,compact('tags'));
    }
    public function getBlogByCategory($slug)
    {
        $category=BlogCategory::where('slug',$slug)->firstOrFail();
        $data['blogs'] = Blog::where('status', 'active')
            ->where('category_id',$category->id)
            ->orderBy('title', 'asc')
            ->paginate(6);
        $data['model'] = Seo::where('slug', 'blogs')->first();
        if($data['model']) {
            $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
            $data['meta_keywords'] = $data['model']->seo_keywords;
            $data['meta_description'] = $data['model']->seo_description;
        }
        $data['nav']=$nav=TreeHelper::getNav('blogs');
        return view('front-end.blog.index',$data);
    }
    public function getBlogByTag($tag)
    {
        $data['blogs']=DB::table('blogs')->WhereRaw('FIND_IN_SET("'.$tag.'",tags)')->paginate(6);
        $data['model'] = Seo::where('slug', 'blogs')->first();
        if($data['model']) {
            $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
            $data['meta_keywords'] = $data['model']->seo_keywords;
            $data['meta_description'] = $data['model']->seo_description;
        }
        $data['nav']=$nav=TreeHelper::getNav('blogs');
        return view('front-end.blog.index',$data);
    }
    public function search()
    {
        $key=Input::get('search');
        $data['blogs']=Blog::where('status','active')->where ( 'title', 'LIKE', '%' . $key . '%' )->orWhere ( 'content', 'LIKE', '%' . $key . '%' )->paginate(3);
        $data['model'] = Seo::where('slug', 'blogs')->first();
        if($data['model']) {
            $data['meta_title'] = $data['model']->seo_title ? $data['model']->seo_title : $data['model']->title;
            $data['meta_keywords'] = $data['model']->seo_keywords;
            $data['meta_description'] = $data['model']->seo_description;
        }
        $data['nav']=$nav=TreeHelper::getNav('blogs');
        $search='yes';
        return view('front-end.blog.index',$data,compact('key','search'));
    }
}
