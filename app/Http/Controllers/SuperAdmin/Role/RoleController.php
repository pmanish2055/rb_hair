<?php

namespace App\Http\Controllers\SuperAdmin\Role;

use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Role\Permission;
use App\Models\Model\SuperAdmin\Role\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Kamaln7\Toastr\Facades\Toastr;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->orderBy('id', 'asc')->get();
        $show_search = 'yes';
        return view('super-admin.role.index', compact('roles', 'show_search'));
    }

    public function create()
    {
        $permissions = Permission::orderBy('group')->orderBy('name')->get()->groupBy('group');
        return view('super-admin.role.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:roles,slug',
        ]);
        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);
        $role = Role::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);
        $role->permissions()->sync($request->input('permissions', []));
        Toastr::success('Role created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('role.index');
    }

    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::orderBy('group')->orderBy('name')->get()->groupBy('group');
        $selected = $role->permissions->pluck('id')->toArray();
        return view('super-admin.role.edit', compact('role', 'permissions', 'selected'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:roles,slug,' . $role->id,
        ]);
        $slug = $role->slug === 'superadmin' ? 'superadmin' : ($request->slug ? Str::slug($request->slug) : Str::slug($request->name));
        $role->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);
        if ($role->slug !== 'superadmin') {
            $role->permissions()->sync($request->input('permissions', []));
        } else {
            $role->permissions()->sync(Permission::pluck('id')->all());
        }
        Toastr::success('Role updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('role.index');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        if (in_array($role->slug, ['superadmin', 'moderator', 'others'])) {
            Toastr::error('Default roles cannot be deleted.', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('role.index');
        }
        $role->permissions()->detach();
        $role->users()->detach();
        $role->delete();
        Toastr::success('Role deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('role.index');
    }
}
