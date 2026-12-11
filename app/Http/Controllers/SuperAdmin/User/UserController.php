<?php

namespace App\Http\Controllers\SuperAdmin\User;

use App\Http\Controllers\ImageController;
use App\Http\Requests\SuperAdmin\User\ChangePasswordRequest;
use App\Http\Requests\SuperAdmin\User\UserRequest;
use App\Http\Requests\SuperAdmin\User\UserUpdateRequest;
use App\Models\Service\SuperAdmin\User\UserService;
use App\Models\Model\SuperAdmin\Staff\Staff;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;
use App\Models\Model\SuperAdmin\Role\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $user;
    protected $imageController;
    function __construct(UserService $user, ImageController $imageController)
    {
        $this->user=$user;
        $this->imageController=$imageController;
    }

    public function index()
    {
        $users=$this->user->paginate();
        $show_search='yes';
        return view('super-admin.user.index',compact('users','show_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('super-admin.user.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
{
    $userInfo = $request->all();
    $userInfo['password'] = bcrypt($request['password']);
    $folder_name = 'User';

    // Check if an image is uploaded
    if ($request->hasFile('image')) {
        $ImgName = $this->imageController->saveImg($request, $folder_name, 100, 100);
    } else {
        $ImgName = null; // No previous user to get an image from
    }

    $userInfo['image'] = $ImgName;

    // If role is "others", create staff entry
    if ($userInfo['role'] == "others") {
        $data = [
            'staff_name' => $request->name,
            'image' => $ImgName,
            'status' => $request->status,
        ];
        Staff::createModel($data);
    }

    // Save user
    $created = $this->user->create($userInfo);
    if ($created) {
        $role = Role::where('slug', $userInfo['role'])->first();
        if ($role) {
            $authUser = \App\User::find($created->id);
            if ($authUser) $authUser->roles()->sync([$role->id]);
        }
        Toastr::success('User created successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('user.index');
    } else {
        Toastr::error('Problem in creating user', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
        return redirect()->route('user.index');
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
        $user=$this->user->find($id);
        $roles = Role::orderBy('name')->get();
        $authUser = \App\User::find($id);
        $selectedRole = $authUser && $authUser->roles()->first() ? $authUser->roles()->first()->slug : $user->role;
        return view('super-admin.user.edit',compact('user','roles','selectedRole'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdateRequest $request, $id)
    {
        $userInfo=$request->all();
        $userInfo['password']=bcrypt($request['password']);
        $folder_name='User';
        $user=$this->user->find($id);
        if($request->file('image')==''){
            if($request->get('remove_image') || $request->get('delete_image')){
                $this->imageController->deleteImg($folder_name,$user->image);
                $userInfo['image'] = null;
            } else {
                $userInfo['image']=$user->image;
            }
        }
        else{
            $this->imageController->deleteImg($folder_name,$user->image);
            $ImgName=$this->imageController->saveImg($request,$folder_name,100,100);
            $userInfo['image']=$ImgName;
        }
        if($this->user->update($id, $userInfo)){
            $role = Role::where('slug', $userInfo['role'])->first();
            if ($role) {
                $authUser = \App\User::find($id);
                if ($authUser) $authUser->roles()->sync([$role->id]);
            }
            Toastr::success('User updated successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('user.index');
        }else{
            Toastr::error('Problem in updating user', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('user.index');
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
        $user=$this->user->find($id);
        if($this->user->delete($id)){
            $this->imageController->deleteImg('User',$user->image);
            Toastr::success('User deleted successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('user.index');
        }else{
            Toastr::error('Problem in deleting user', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('user.index');
        }
    }
    public function updateCredentialForm()
    {
        return view('super-admin.user.change-password');
    }
    public function updateCredential(ChangePasswordRequest $request)
    {
        $user=$this->user->find(Auth::user()->id);
        if(! Hash::check($request['oldpassword'],$user->password))
        {
            Toastr::error('Your Old Password does not match.', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('user.change-password-form');
        }
        $adminpassword['password']=bcrypt($request['password']);
        if($this->user->update(Auth::user()->id,$adminpassword)){
            Toastr::success('Password Changed successfully', 'Success !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('superadmin.logout');
        }else{
            Toastr::error('Problem in changing password', 'Oops !!!', ["positionClass" => "toast-bottom-right"]);
            return redirect()->route('superadmin.dashboard');
        }
    }
    public function search()
    {
        $users=$this->user->search(\Illuminate\Support\Str::slug(request('key','')));
        $show_search='yes';
        return view('super-admin.user.index',compact('users','show_search'));
    }
}
