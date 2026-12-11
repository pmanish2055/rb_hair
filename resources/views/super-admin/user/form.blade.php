<div class="main-body">
    <div class="page-wrapper">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Account Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" class="form-control" name="name" id="name" value="{{ old('name', isset($user->name) ? $user->name: '')}}" placeholder="Enter full name" parsley-trigger="change">
                                </div>
                                <span class="text-danger">{{ $errors->first('name') }}</span>

                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" value="{{ old('username', isset($user->username) ? $user->username: '')}}" {{isset($user->username) ? 'readonly="readonly"': ''}} placeholder="Enter username">
                                </div>
                                <span class="text-danger">{{ $errors->first('username') }}</span>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', isset($user->email) ? $user->email: '')}}" aria-describedby="emailHelp" placeholder="Enter email address">
                                </div>
                                <span class="text-danger">{{ $errors->first('email') }}</span>

                                <div class="form-group">
                                    <label>Contact No.</label>
                                    <input type="text" class="form-control" name="phone" id="phone" value="{{ old('phone', isset($user->phone) ? $user->phone: '')}}" placeholder="Enter contact number">
                                </div>
                                <span class="text-danger">{{ $errors->first('phone') }}</span>

                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" class="form-control" name="address" id="address" value="{{ old('address', isset($user->address) ? $user->address: '')}}" placeholder="Enter address">
                                </div>
                                <span class="text-danger">{{ $errors->first('address') }}</span>

                                <div class="form-group">
                                    <label for="branch">Branch</label>
                                    <input type="text" class="form-control" id="branch" name="branch" value="{{ old('branch', isset($user->branch) ? $user->branch: '')}}" placeholder="Enter branch">
                                </div>
                                <span class="text-danger">{{ $errors->first('branch') }}</span>

                                <div class="form-group">
                                    <label for="gender">Gender</label>
                                    <select class="form-control" id="gender" name="gender">
                                        <option value="male" {{ old('gender', isset($user->gender) ? $user->gender : '')=='male'?'selected="selected"':''}}>Male</option>
                                        <option value="female" {{ old('gender', isset($user->gender) ? $user->gender : '')=='female'?'selected="selected"':''}}>Female</option>
                                        <option value="others" {{ old('gender', isset($user->gender) ? $user->gender : '')=='others'?'selected="selected"':''}}>Others</option>
                                    </select>
                                </div>
                                <span class="text-danger">{{ $errors->first('gender') }}</span>

                                <div class="form-group">
                                    <label for="role">Role</label>
                                    <select class="form-control" id="role" name="role">
                                        @php $currentRole = old('role', isset($selectedRole) ? $selectedRole : (isset($user->role) ? $user->role : '')); @endphp
                                        @foreach(($roles ?? []) as $r)
                                            @if($r->slug === 'superadmin' && Auth::user()->role !== 'superadmin')
                                                @continue
                                            @endif
                                            <option value="{{ $r->slug }}" {{ $currentRole == $r->slug ? 'selected="selected"' : '' }}>{{ $r->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <span class="text-danger">{{ $errors->first('role') }}</span>

                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="active" {{ old('status', isset($user->status) ? $user->status : '')=='active'?'selected="selected"':''}}>Active</option>
                                        <option value="in_active" {{ old('status', isset($user->status) ? $user->status : '')=='in_active'?'selected="selected"':''}}>Inactive</option>
                                    </select>
                                </div>
                                <span class="text-danger">{{ $errors->first('status') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5>Security & Profile Image</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" value="{{isset($user->password) ? $user->password: ''}}" placeholder="Enter password">
                                </div>
                                <span class="text-danger">{{ $errors->first('password') }}</span>

                                <div class="form-group">
                                    <label for="password_confirmation">Re-Type Password</label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" value="{{isset($user->password) ? $user->password: ''}}" placeholder="Re-enter password">
                                </div>

                                <div class="form-group">
                                    <label>Upload User Image</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image" name="image" value="{{ old('image', isset($user->image) ? $user->image: '')}}">
                                        <label class="custom-file-label" for="image">Choose file...</label>
                                        <div class="invalid-feedback">Example invalid custom file feedback</div>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('image') }}</span>
                                </div>

                                @if(isset($user->image))
                                    <div class="form-group">
                                        <label>Current Image</label>
                                        <div class="image-trap" style="max-width: 180px;">
                                            <a href="{{asset('uploads/User/thumbnail/'.$user->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class="img-responsive">
                                                <img class="img-thumbnail image_list" src="{{asset('uploads/User/thumbnail/'.$user->image)}}" alt="User image">
                                            </a>
                                        </div>
                                        <div class="custom-control custom-checkbox mt-2">
                                            <input type="checkbox" class="custom-control-input" id="remove_image" name="remove_image" value="1">
                                            <label class="custom-control-label text-danger" for="remove_image">Remove image</label>
                                        </div>
                                    </div>
                                @endif

                                <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
