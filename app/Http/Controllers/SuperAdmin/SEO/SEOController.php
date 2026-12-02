<?php

namespace App\Http\Controllers\SuperAdmin\SEO;

use App\Http\Requests\SuperAdmin\Seo\SeoRequest;
use App\Models\Service\SuperAdmin\Seo\SeoService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Kamaln7\Toastr\Facades\Toastr;

class SEOController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $seo;
    function __construct(SeoService $seo)
    {
        $this->seo=$seo;
    }

    public function index()
    {
        $seos=$this->seo->paginate();
        $show_search='yes';
        return view('super-admin.seo.index',compact('seos','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('super-admin.seo.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SeoRequest $request)
    {
        if($this->seo->create($request->all())){
            Toastr::success('Seo created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('seo.index');
        }else{
            Toastr::error('Problem in creating seo', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('seo.index');
        }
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
        $seo=$this->seo->find($id);
        return view('super-admin.seo.edit',compact('seo'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(SeoRequest $request, $id)
    {
        if($this->seo->update($id, $request->all())){
            Toastr::success('Seo updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('seo.index');
        }else{
            Toastr::error('Problem in updating seo', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('seo.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if($this->seo->delete($id)){
            Toastr::success('Seo deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('seo.index');
        }else{
            Toastr::error('Problem in deleting seo', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('seo.index');
        }
    }
    public function search()
    {
        $seos=$this->seo->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.seo.index',compact('seos','show_search'));
    }
}
