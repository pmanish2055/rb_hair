<div class="main-body">
    <div class="page-wrapper">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-8">
                <!-- [ form-element ] start -->
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Testimonial Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" class="form-control" name="name" id="name" value="{{ old('name', isset($testimonial->name) ? $testimonial->name: '')}}" placeholder="Enter Name" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                    {{-- <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" class="form-control" name="email" id="email" value="{{ old('email', isset($testimonial->email) ? $testimonial->email: '')}}" placeholder="Enter Email" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('email') }}</span> --}}

                                     <div class="form-group">
                                        <label>Profession</label>
                                        <input type="text" class="form-control" name="profession" id="profession" value="{{ old('profession', isset($testimonial->profession) ? $testimonial->profession: '')}}" placeholder="Enter Profession" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('profession') }}</span>

                                    {{-- <div class="form-group">
                                        <label>Country</label>
                                        <select class="form-control" id="country" name="country" required>
                                            @foreach($countries as $country)
                                                <option value="{{$country}}" {{ old('country', isset($testimonial->country) ? $testimonial->country : '')==$country?'selected="selected"':''}}>{{$country}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('country') }}</span> --}}
                                    <div class="row">
                                        <div class="@if(isset($testimonial->image))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                <label>Upload Testimonial Image</label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="image" name="image" value="{{ old('image', isset($testimonial->image) ? $testimonial->image: '')}}" @if(!isset($testimonial->image))required @endif>
                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                </div>
                                                <span class="text-danger">{{ $errors->first('image') }}</span>
                                            </div></div>
                                        @if(isset($testimonial->image))
                                            <div class="col-md-4">
                                                <div class="image-trap">
                                                    <a href="{{asset('uploads/Testimonial/thumbnail/'.$testimonial->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Testimonial/thumbnail/'.$testimonial->image)}}" alt="activity-user">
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
                                        <label for="content">Content</label>
                                        <textarea name="content" id="editor" rows="8" class="form-control" placeholder="Enter content here." required>{{ old('content', isset($testimonial->content) ? $testimonial->content: '')}}</textarea>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('content') }}</span>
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
                                            <option value="active" {{ old('status', isset($testimonial->status) ? $testimonial->status : '')=='active'?'selected="selected"':''}}>Active</option>
                                            <option value="in_active" {{ old('status', isset($testimonial->status) ? $testimonial->status : '')=='in_active'?'selected="selected"':''}}>Inactive</option>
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