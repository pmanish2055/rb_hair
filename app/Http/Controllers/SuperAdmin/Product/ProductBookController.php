<?php

namespace App\Http\Controllers\SuperAdmin\Product;

use App\Http\Requests\SuperAdmin\Product\BookDateRequest;
use App\Models\Service\SuperAdmin\Product\BookDateService;
use App\Models\Service\SuperAdmin\Product\ProductService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Kamaln7\Toastr\Facades\Toastr;
use App\Helpers\DbHelper as DbHelper;

class ProductBookController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $bookDate;
    protected $product;
    function __construct(BookDateService $bookDate, ProductService $product)
    {
        $this->bookDate=$bookDate;
        $this->product=$product;
    }

    public function index()
    {
        $dates=$this->bookDate->paginate();
        $show_search='yes';
        return view('super-admin.product.book-date.index',compact('dates','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $products=$this->product->all();
        return view('super-admin.product.book-date.create',compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BookDateRequest $request)
    {
        $bookDateInfo=$request->all();
        $bookDateInfo['order']=DbHelper::nextSortOrder('book_dates');
        if($this->bookDate->create($bookDateInfo)){
            Toastr::success('product book date created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('book-date.index');
        }else{
            Toastr::error('Problem in creating product book date', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('book-date.index');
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
        $date=$this->bookDate->find($id);
        return view('super-admin.product.book-date.edit',compact('date'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $date=$this->bookDate->find($id);
        $products=$this->product->all();
        return view('super-admin.product.book-date.edit',compact('date','products'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(BookDateRequest $request, $id)
    {
        if($this->bookDate->update($id, $request->all())){
            Toastr::success('product book date updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('book-date.index');
        }else{
            Toastr::error('Problem in updating product book date', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('book-date.index');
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
        if($this->bookDate->delete($id)){
            Toastr::success('product book date deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('book-date.index');
        }else{
            Toastr::error('Problem in deleting product book date', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('book-date.index');
        }
    }
    public function search()
    {
        $dates=$this->bookDate->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.product.book-date.index',compact('dates','show_search'));
    }
}
