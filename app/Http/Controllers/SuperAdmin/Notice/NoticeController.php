<?php

namespace App\Http\Controllers\SuperAdmin\Notice;

use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Notice\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;
use App\Helpers\DbHelper as DbHelper;

class NoticeController extends Controller
{
    public function index()
    {
        $notices = Notice::orderBy('order', 'asc')->paginate(25);
        $show_search = 'yes';
        return view('super-admin.notice.index', compact('notices', 'show_search'));
    }

    public function create()
    {
        return view('super-admin.notice.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'link' => 'nullable|url|max:500',
            'status' => 'required|in:active,in_active',
        ]);
        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        Notice::create([
            'title' => $request->title,
            'link' => $request->link,
            'status' => $request->status,
            'order' => DbHelper::nextSortOrder('notices'),
        ]);

        Toastr::success('Notice created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('notice.index');
    }

    public function edit($id)
    {
        $notice = Notice::findOrFail($id);
        return view('super-admin.notice.edit', compact('notice'));
    }

    public function update(Request $request, $id)
    {
        $notice = Notice::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'link' => 'nullable|url|max:500',
            'status' => 'required|in:active,in_active',
        ]);
        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        $notice->update([
            'title' => $request->title,
            'link' => $request->link,
            'status' => $request->status,
        ]);

        Toastr::success('Notice updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('notice.index');
    }

    public function destroy($id)
    {
        $notice = Notice::findOrFail($id);
        $notice->delete();
        Toastr::success('Notice deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('notice.index');
    }
}
