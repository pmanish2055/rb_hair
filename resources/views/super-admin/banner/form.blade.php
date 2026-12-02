<div class="main-body">
    <div class="page-wrapper">
        <div class="row">
            <div class="col-sm-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Hero Slide Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Slide Title</label>
                                    <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($banner->title) ? $banner->title: '')}}" placeholder="Enter hero slide title" parsley-trigger="change" required>
                                </div>
                                <span class="text-danger">{{ $errors->first('title') }}</span>

                                <div class="form-group">
                                    <label for="content">Description / Content</label>
                                    <textarea name="content" id="editor" rows="8" class="form-control" placeholder="Enter banner content..." required>{{ old('content', isset($banner->content) ? $banner->content: '')}}</textarea>
                                </div>
                                <span class="text-danger">{{ $errors->first('content') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5>Hero Image</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Upload Image</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image" name="image" value="{{ old('image', isset($banner->image) ? $banner->image: '')}}" @if(!isset($banner->image))required @endif>
                                        <label class="custom-file-label" for="image">Choose hero image...</label>
                                        <div class="invalid-feedback">Please select a valid image.</div>
                                    </div>
                                    <small class="form-text text-muted">Recommended: a high-quality landscape image. This is the first thing visitors see.</small>
                                    <span class="text-danger">{{ $errors->first('image') }}</span>
                                </div>

                                @if(isset($banner->image))
                                    <div class="form-group">
                                        <label>Current Image</label>
                                        <div class="image-trap" style="max-width: 320px;">
                                            <a href="{{asset('uploads/Banner/thumbnail/'.$banner->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class="img-responsive">
                                                <img class="img-thumbnail image_list" src="{{asset('uploads/Banner/thumbnail/'.$banner->image)}}" alt="Banner image" style="width:100%; max-height:220px; object-fit:cover;">
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Publish Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="display_location">Show Hero On</label>
                                    <select class="form-control" id="display_location" name="display_location" required>
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\Banner::displayLocationOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('display_location', isset($banner->display_location) ? $banner->display_location : 'home_slider')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Choose where this hero slide should appear.</small>
                                </div>
                                <span class="text-danger">{{ $errors->first('display_location') }}</span>

                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="active" {{ old('status', isset($banner->status) ? $banner->status : '')=='active'?'selected="selected"':''}}>Active</option>
                                        <option value="in_active" {{ old('status', isset($banner->status) ? $banner->status : '')=='in_active'?'selected="selected"':''}}>Inactive</option>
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
