<div class="main-body">
    <div class="page-wrapper">
        <div class="row">
            <div class="col-sm-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Banner Content</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-group--full">
                                    <label for="title">Banner Title</label>
                                    <input type="text" class="form-control" name="title" id="title"
                                        value="{{ old('title', isset($banner->title) ? $banner->title : '') }}"
                                        placeholder="Enter banner title" required>
                                </div>
                                <span class="text-danger">{{ $errors->first('title') }}</span>

                                <div class="form-group form-group--full">
                                    <label for="subtitle">Short Subtitle <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="subtitle" id="subtitle"
                                        value="{{ old('subtitle', isset($banner->subtitle) ? $banner->subtitle : '') }}"
                                        placeholder="One short supporting line">
                                </div>
                                <span class="text-danger">{{ $errors->first('subtitle') }}</span>

                                <div class="form-group form-group--full">
                                    <label for="content">Description <span class="text-muted">(optional)</span></label>
                                    <textarea name="content" id="editor" rows="6" class="form-control"
                                        placeholder="Write a short description for this banner...">{{ old('content', isset($banner->content) ? $banner->content : '') }}</textarea>
                                </div>
                                <span class="text-danger">{{ $errors->first('content') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5>Banner Image</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-group--full">
                                    <label for="image">Upload Image</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image" name="image"
                                            value="{{ old('image', isset($banner->image) ? $banner->image : '') }}"
                                            @if(!isset($banner->image)) required @endif>
                                        <label class="custom-file-label" for="image">Choose banner image...</label>
                                        <div class="invalid-feedback">Please select a valid image.</div>
                                    </div>
                                    <small class="form-text text-muted">Recommended size: 1600 × 560 px. A wide landscape image works best.</small>
                                    <span class="text-danger">{{ $errors->first('image') }}</span>
                                </div>

                                @if(isset($banner->image))
                                    <div class="form-group form-group--full">
                                        <label>Current Image</label>
                                        <div class="image-trap" style="max-width: 360px;">
                                            <a href="{{asset('uploads/SectionBanner/thumbnail/'.$banner->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class="img-responsive">
                                                <img class="img-thumbnail image_list" src="{{asset('uploads/SectionBanner/thumbnail/'.$banner->image)}}" alt="Banner image" style="width:100%; max-height:180px; object-fit:cover;">
                                            </a>
                                        </div>
                                        <div class="custom-control custom-checkbox mt-2">
                                            <input type="checkbox" class="custom-control-input" id="remove_image" name="remove_image" value="1">
                                            <label class="custom-control-label text-danger" for="remove_image">Remove image</label>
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
                        <h5>Placement</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-group--full">
                                    <label for="placement">Show Banner At</label>
                                    <select class="form-control" id="placement" name="placement" required>
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\SectionBanner::placementOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('placement', isset($banner->placement) ? $banner->placement : 'home_after_services')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Banners appear only in these fixed spots, so the layout stays predictable.</small>
                                </div>
                                <span class="text-danger">{{ $errors->first('placement') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5>Button</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-group--full">
                                    <label for="button_text">Button Text <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="button_text" id="button_text"
                                        value="{{ old('button_text', isset($banner->button_text) ? $banner->button_text : '') }}"
                                        placeholder="e.g. Book Now">
                                </div>
                                <span class="text-danger">{{ $errors->first('button_text') }}</span>

                                <div class="form-group form-group--full">
                                    <label for="button_link">Button Link <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="button_link" id="button_link"
                                        value="{{ old('button_link', isset($banner->button_link) ? $banner->button_link : '') }}"
                                        placeholder="e.g. /appointment">
                                    <small class="form-text text-muted">Use a path like <code>/appointment</code> or a full URL.</small>
                                </div>
                                <span class="text-danger">{{ $errors->first('button_link') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5>Publish Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-group--full">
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
