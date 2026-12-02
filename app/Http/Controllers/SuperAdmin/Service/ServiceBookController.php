<?php

namespace App\Http\Controllers\SuperAdmin\Service;

use App\Http\Requests\SuperAdmin\Service\BookDateRequest;
use App\Models\Service\SuperAdmin\Service\BookDateService;
use App\Models\Service\SuperAdmin\Service\ServiceService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Kamaln7\Toastr\Facades\Toastr;
use App\Helpers\DbHelper as DbHelper;

class ServiceBookController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $bookDate;
    protected $service;
    function __construct(BookDateService $bookDate, ServiceService $service)
    {
        $this->bookDate=$bookDate;
        $this->service=$service;
    }

    public function index()
    {
        $dates=$this->bookDate->paginate();
        $show_search='yes';
        return view('super-admin.service.book-date.index',compact('dates','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $services=$this->service->all();
        return view('super-admin.service.book-date.create',compact('services'));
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
            Toastr::success('Service book date created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('book-date.index');
        }else{
            Toastr::error('Problem in creating service book date', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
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
        return view('super-admin.service.book-date.edit',compact('date'));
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
        $services=$this->service->all();
        return view('super-admin.service.book-date.edit',compact('date','services'));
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
            Toastr::success('Service book date updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('book-date.index');
        }else{
            Toastr::error('Problem in updating service book date', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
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
            Toastr::success('Service book date deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('book-date.index');
        }else{
            Toastr::error('Problem in deleting service book date', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('book-date.index');
        }
    }
    public function search()
    {
        $dates=$this->bookDate->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.service.book-date.index',compact('dates','show_search'));
    }
}
