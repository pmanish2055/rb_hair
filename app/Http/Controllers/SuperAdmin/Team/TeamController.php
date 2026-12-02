<?php

namespace App\Http\Controllers\SuperAdmin\Team;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\Team\TeamRequest;
use App\Models\Model\SuperAdmin\Team\Team;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;
use App\Helpers\DbHelper as DbHelper;

class TeamController extends Controller
{
    protected $imageController;

    function __construct(ImageController $imageController)
    {
        $this->imageController = $imageController;
    }

    public function index()
    {
        $teams = Team::paginate(15);
        $show_search = 'yes';
        return view('super-admin.team.index', compact('teams', 'show_search'));
    }

    public function create()
    {
        return view('super-admin.team.create');
    }

    public function store(TeamRequest $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|mimes:jpeg,jpg,png,gif',
        ]);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        $teamInfo = $request->all();
        $teamInfo['order'] = DbHelper::nextSortOrder('teams');
        $teamInfo['slug'] = $this->generateSlug($teamInfo['name']);
        
        $folder_name = 'Team';
        $ImgName = $this->imageController->saveImg($request, $folder_name, 360, 345);
        $teamInfo['image'] = $ImgName;

        $team = Team::create($teamInfo);

        if ($team) {
            Toastr::success('Team created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('team.index');
        } else {
            Toastr::error('Problem in creating team', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('team.index');
        }
    }

    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('super-admin.team.edit', compact('team'));
    }

    public function update(TeamRequest $request, $id)
    {
        $team = Team::findOrFail($id);
        $teamInfo = $request->all();
        $teamInfo['slug'] = $this->generateSlug($teamInfo['name']);
        
        $folder_name = 'Team';
        if ($request->hasFile('image')) {
            $this->imageController->deleteImg($folder_name, $team->image);
            $ImgName = $this->imageController->saveImg($request, $folder_name, 360, 345);
            $teamInfo['image'] = $ImgName;
        } else {
            $teamInfo['image'] = $team->image;
        }

        if ($team->update($teamInfo)) {
            Toastr::success('Team updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('team.index');
        } else {
            Toastr::error('Problem in updating team', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('team.index');
        }
    }

    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        
        if ($team->delete()) {
            $this->imageController->deleteImg('Team', $team->image);
            Toastr::success('Team deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('team.index');
        } else {
            Toastr::error('Problem in deleting team', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('team.index');
        }
    }

    public function search()
    {
        $key = $this->generateSlug(request('key',''));
        $teams = Team::where('name', 'LIKE', "%{$key}%")
            ->orWhere('description', 'LIKE', "%{$key}%")
            ->orWhere('designation', 'LIKE', "%{$key}%")
            ->paginate(15);
        $show_search = 'yes';
        return view('super-admin.team.index', compact('teams', 'show_search'));
    }

    private function generateSlug($string)
    {
        $slug = strtolower($string);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // Ensure uniqueness
        $originalSlug = $slug;
        $count = 1;
        while (Team::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        
        return $slug;
    }
}