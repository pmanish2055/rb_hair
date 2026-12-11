<div class="main-body">
    <div class="page-wrapper">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-8">

                <!-- [ form-element ] start -->
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Team Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" class="form-control" name="name" id="title" value="{{ old('name', isset($team->name) ? $team->name: '')}}" placeholder="Enter Team Name" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                    <div class="form-group">
                                        <label>Designation</label>
                                        <input type="text" class="form-control" name="designation" id="designation" value="{{ old('name', isset($team->designation) ? $team->designation: '')}}" placeholder="Enter Team Designation" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('designation') }}</span>
                                    <div class="form-group">
                                        <label for="content">Description</label>
                                        <textarea name="description" id="editor" rows="8" class="form-control" placeholder="Enter description here.">{{ old('description', isset($team->description) ? $team->description: '')}}</textarea>
                                    </div>
                                    <div class="row">
                                        <div class="@if(isset($team->image))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                <label>Upload Team Image</label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="image" name="image" value="{{ old('image', isset($team->image) ? $team->image: '')}}" @if(!isset($team->image))required @endif>
                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                </div>
                                                <span class="text-danger">{{ $errors->first('image') }}</span>
                                            </div></div>
                                        @if(isset($team->image))
                                            <div class="col-md-4">
                                                <div class="image-trap">
                                                    <a href="{{asset('uploads/Team/thumbnail/'.$team->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Team/thumbnail/'.$team->image)}}" alt="activity-user">
                                                    </a>
                                                </div>
                                <div class="custom-control custom-checkbox mt-2">
                                    <input type="checkbox" class="custom-control-input remove-image-checkbox" id="remove_image" name="remove_image" value="1">
                                    <label class="custom-control-label text-danger" for="remove_image">Remove image</label>
                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Facebook</label>
                                        <input type="text" class="form-control" id="facebook" name="facebook" value="{{ old('facebook', isset($team->facebook) ? $team->facebook: '')}}" aria-describedby="emailHelp" placeholder="Enter Facebook Link">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Twitter</label>
                                        <input type="text" class="form-control" id="twitter" name="twitter" value="{{ old('twitter', isset($team->twitter) ? $team->twitter: '')}}" aria-describedby="emailHelp" placeholder="Enter Twitter Link">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Skype</label>
                                        <input type="text" class="form-control" id="skype" name="skype" value="{{ old('skype', isset($team->skype) ? $team->skype: '')}}" aria-describedby="emailHelp" placeholder="Enter Skype Name">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Instagram</label>
                                        <input type="text" class="form-control" id="instagram" name="instagram" value="{{ old('instagram', isset($team->instagram) ? $team->instagram: '')}}" aria-describedby="emailHelp" placeholder="Enter Instagram Link">
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Phone</label>
                                        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', isset($team->phone) ? $team->phone: '')}}" aria-describedby="emailHelp" placeholder="Enter Phone Number">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <!-- [ form-element ] start -->
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Action</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">

                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <select class="form-control" id="status" name="status" required>
                                            <option value="active" {{ old('status', isset($team->status) ? $team->status : '')=='active'?'selected="selected"':''}}>Active</option>
                                            <option value="in_active" {{ old('status', isset($team->status) ? $team->status : '')=='in_active'?'selected="selected"':''}}>Inactive</option>
                                        </select>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('status') }}</span>
                                    <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div >