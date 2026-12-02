<?php

namespace App\Http\Controllers\SuperAdmin\Career;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Career\CareerRequest;
use App\Models\Model\SuperAdmin\Career\Career;
use App\Models\Model\SuperAdmin\Career\CareerCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;
use App\Helpers\DbHelper as DbHelper;

class CareerController extends Controller
{
    protected $imageController;

    function __construct(ImageController $imageController)
    {
        $this->imageController = $imageController;
    }

    public function index()
    {
        $careers = Career::paginate(15); // Adjust pagination as needed
        $show_search = 'yes';
        return view('super-admin.career.index', compact('careers', 'show_search'));
    }

    public function create()
    {
        $categories = CareerCategory::all();
        return view('super-admin.career.create', compact('categories'));
    }

public function store(CareerRequest $request)
{
    $validator = Validator::make($request->all(), [
        'image' => 'mimes:jpeg,jpg,png,gif',
    ]);

    if ($validator->fails()) {
        return back()->withInput()->withErrors($validator);
    }

    $careerInfo = $request->all();

    // Generate slug manually
    $slug = strtolower($request->title); // Convert to lowercase
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug); // Remove special characters
    $slug = preg_replace('/\s+/', '-', $slug); // Replace spaces with hyphens
    $slug = trim($slug, '-'); // Trim hyphens from both ends

    // Ensure the slug is unique
    $originalSlug = $slug;
    $count = 1;
    while (Career::where('slug', $slug)->exists()) {
        $slug = $originalSlug . '-' . $count;
        $count++;
    }

    $careerInfo['slug'] = $slug;
    $careerInfo['order'] = DbHelper::nextSortOrder('careers');

    // Uncomment and adjust if you want to handle image upload
    // $folder_name = 'Career';
    // $ImgName = $this->imageController->saveImg($request, $folder_name, 740, 479);
    // $careerInfo['image'] = $ImgName;

    $career = Career::create($careerInfo);

    if ($career) {
        Toastr::success('Career created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('career.index');
    } else {
        Toastr::error('Problem in creating career', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('career.index');
    }
}


    public function show($id)
    {
        // Implement if needed
    }

    public function edit($id)
    {
        $career = Career::findOrFail($id);
        $categories = CareerCategory::all();
        return view('super-admin.career.edit', compact('career', 'categories'));
    }

    public function update(CareerRequest $request, $id)
    {
        $career = Career::findOrFail($id);
        $careerInfo = $request->all();

        // Uncomment and adjust if you want to handle image upload
        // $folder_name = 'Career';
        // if ($request->hasFile('image')) {
        //     $this->imageController->deleteImg($folder_name, $career->image);
        //     $ImgName = $this->imageController->saveImg($request, $folder_name, 740, 479);
        //     $careerInfo['image'] = $ImgName;
        // } else {
        //     $careerInfo['image'] = $career->image;
        // }

        if ($career->update($careerInfo)) {
            Toastr::success('Career updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('career.index');
        } else {
            Toastr::error('Problem in updating career', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('career.index');
        }
    }

    public function destroy($id)
    {
        $career = Career::findOrFail($id);
        
        if ($career->delete()) {
            // Uncomment if you need to delete the image
            // $this->imageController->deleteImg('career', $career->image);
            Toastr::success('Career deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('career.index');
        } else {
            Toastr::error('Problem in deleting career', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('career.index');
        }
    }

    public function search()
    {
        $key = \Illuminate\Support\Str::slug(request('key',''));
        $careers = Career::where('title', 'LIKE', "%{$key}%")
            ->orWhere('content', 'LIKE', "%{$key}%")
            ->paginate(15); // Adjust pagination as needed
        $show_search = 'yes';
        return view('super-admin.career.index', compact('careers', 'show_search'));
    }
}