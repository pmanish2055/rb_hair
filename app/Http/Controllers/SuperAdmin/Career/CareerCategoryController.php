<?php

namespace App\Http\Controllers\SuperAdmin\Career;

use App\Http\Requests\SuperAdmin\Career\CareerCategoryRequest;
use App\Models\Service\SuperAdmin\Career\CareerCategoryService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Kamaln7\Toastr\Facades\Toastr;

class CareerCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $careerCategory;

    function __construct(CareerCategoryService $careerCategory)
    {
        $this->careerCategory = $careerCategory;
    }

    public function index()
    {
        $categories=$this->careerCategory->paginate();
        $show_search='yes';
        return view('super-admin.career.career-category',compact('categories','show_search'));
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
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(CareerCategoryRequest $request)
    {
        if($this->careerCategory->create($request->all())){
            Toastr::success('Category Add successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('career-cat.index');
        }else{
            Toastr::error('Problem in adding career category', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('career-cat.index');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(CareerCategoryRequest $request, $id)
    {
        if($this->careerCategory->update($id,$request->all())){
            Toastr::success('Category Update successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('career-cat.index');
        }else{
            Toastr::error('Problem in updating career category', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('career-cat.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if ($this->careerCategory->delete($id)) {
            Toastr::success('Category deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('career-cat.index');
        } else {
            Toastr::error('Problem in deleting career category', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('career-cat.index');
        }
    }
    public function search()
    {
        $categories=$this->careerCategory->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.career.career-category',compact('categories','show_search'));
    }
}
