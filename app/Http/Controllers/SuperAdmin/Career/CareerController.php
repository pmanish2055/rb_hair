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
        'image' => 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120',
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

    // Handle image upload (saved under public/uploads/Career/)
    unset($careerInfo['_token'], $careerInfo['image'], $careerInfo['remove_image']);
    $careerInfo['image'] = $request->hasFile('image') ? $this->saveCareerImage($request) : null;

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

        unset($careerInfo['_token'], $careerInfo['image'], $careerInfo['remove_image']);

        if ($request->hasFile('image')) {
            $this->imageController->deleteImg('Career', $career->image);
            $careerInfo['image'] = $this->saveCareerImage($request);
        } elseif ($request->boolean('remove_image')) {
            $this->imageController->deleteImg('Career', $career->image);
            $careerInfo['image'] = null;
        } else {
            $careerInfo['image'] = $career->image;
        }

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
            if (!empty($career->image)) {
                $this->imageController->deleteImg('Career', $career->image);
            }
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
    protected function saveCareerImage(Request $request)
    {
        $file = $request->file('image');
        $baseName = \Illuminate\Support\Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'career';
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = $baseName . '_' . time() . '.' . $extension;
        $directory = public_path('uploads/Career');

        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }

        $file->move($directory, $filename);

        try {
            $thumbnailDirectory = $directory . '/thumbnail';
            if (!file_exists($thumbnailDirectory)) {
                mkdir($thumbnailDirectory, 0777, true);
            }
            if (function_exists('ini_set')) {
                @ini_set('memory_limit', '256M');
            }
            \Intervention\Image\Facades\Image::make($directory . '/' . $filename)
                ->fit(740, 479)
                ->save($thumbnailDirectory . '/' . $filename);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Career thumbnail generation failed for ' . $filename . ': ' . $e->getMessage());
        }

        return $filename;
    }

}