<div class="main-body">
    <div class="page-wrapper">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-8">
                <!-- [ form-element ] start -->
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Career Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($career->title) ? $career->title: '')}}" placeholder="Enter Career Title" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                    <div class="form-group">
                                        <label for="status">Category</label>
                                        <select class="form-control" id="category_id" name="category_id" required>
                                            @foreach($categories as $cat)
                                            <option value="{{$cat->id}}" {{ old('category_id', isset($career->category_id) ? $career->category_id : '')==$cat->id?'selected="selected"':''}}>{{$cat->title}}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('category_id') }}</span>
                                    <div class="form-group">
                                        <label>DeadLine Date</label>
                                        <input type="text" class="form-control" id="d_today" placeholder="Choose Date" name="deadline" value="{{ old('deadline', isset($career->deadline) ? $career->deadline: '')}}" >
                                    </div>
                                    <span class="text-danger">{{ $errors->first('deadline') }}</span>
                                    <div class="row">
                                        <div class="@if(isset($career->image))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                <label>Upload Career Image</label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="image" name="image" value="{{ old('image', isset($career->image) ? $career->image: '')}}" @if(!isset($career->image)) @endif>
                                                    <label class="custom-file-label" for="image">Choose career image...</label>
                                                    <small class="form-text text-muted">Shown on the careers page card and detail page. JPG/PNG recommended.</small>
                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                </div>
                                                <span class="text-danger">{{ $errors->first('image') }}</span>
                                            </div></div>
                                        @if(isset($career->image))
                                            <div class="col-md-4">
                                                <div class="image-trap">
                                                    <a href="{{asset('uploads/Career/thumbnail/'.$career->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Career/thumbnail/'.$career->image)}}" alt="activity-user">
                                                    </a>
                                                </div>
                                <div class="custom-control custom-checkbox mt-2">
                                    <input type="checkbox" class="custom-control-input remove-image-checkbox" id="remove_image" name="remove_image" value="1">
                                    <label class="custom-control-label text-danger" for="remove_image">Remove image</label>
                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    {{-- <div class="form-group">
                                        <label for="content">Content</label>
                                        <textarea name="content" id="editor" rows="8" class="form-control" placeholder="Enter content here." required>{{ old('content', isset($career->content) ? $career->content: '')}}</textarea>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('content') }}</span> --}}
                                    <div class="form-group">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active text-uppercase" id="content-tab" data-toggle="tab" href="#content" role="tab" aria-controls="content" aria-selected="true">Job Descriptions</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-uppercase" id="home-tab" data-toggle="tab" href="#requirement" role="tab" aria-controls="requirement" aria-selected="true">Job Requirements</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-uppercase" id="responsibility-tab" data-toggle="tab" href="#responsibility" role="tab" aria-controls="responsibility" aria-selected="false">Job Responsibilities</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent">
                                            <div class="tab-pane fade show active" id="content" role="tabpanel" aria-labelledby="content-tab">
                                                <textarea name="content" id="" rows="8" class="form-control ckeditor" placeholder="Enter Content here." parsley-trigger="change">{{ old('content', isset($career->content) ? $career->content: '')}}</textarea>
                                            </div>
                                            <span class="text-danger">{{ $errors->first('content') }}</span>
                                            <div class="tab-pane fade" id="requirement" role="tabpanel" aria-labelledby="requirement-tab">
                                                <textarea name="job_requirements" id="" rows="8" class="form-control ckeditor" parsley-trigger="change">{{ old('job_requirements', isset($career->job_requirements) ? $career->job_requirements: '')}}</textarea>
                                            </div>
                                            <span class="text-danger">{{ $errors->first('job_requirements') }}</span>
                                            <div class="tab-pane fade" id="responsibility" role="tabpanel" aria-labelledby="responsibility-tab">
                                                <textarea name="job_responsibility" id="" rows="8" class="form-control ckeditor" parsley-trigger="change">{{ old('job_responsibility', isset($career->job_responsibility) ? $career->job_responsibility: '')}}</textarea>
                                            </div>
                                            <span class="text-danger">{{ $errors->first('job_responsibility') }}</span>
                                        </div>
                                    </div>
                                    {{-- <div class="form-group">
                                        <label>Career Tags</label>
                                        <input type="text" id="tagsinput" class="tagsinput form-control tags" name="tags" value="{{ old('tags', isset($career->tags) ? $career->tags: '')}}" placeholder="Enter Career Tags" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('tags') }}</span> --}}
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
                            <h5>SEO</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Seo Title</label>
                                        <input type="text" class="form-control" name="seo_title" id="seo_title" value="{{ old('seo_title', isset($career->seo_title) ? $career->seo_title: '')}}" placeholder="Enter SEO Title" parsley-trigger="change">
                                    </div>
                                    <div class="form-group">
                                        <label>Seo Keywords</label>
                                        <input type="text" id="tags" class="tagsinput form-control" name="seo_keywords" value="{{ old('seo_keywords', isset($career->seo_keywords) ? $career->seo_keywords: '')}}" placeholder="Enter SEO Keywords" parsley-trigger="change">
                                    </div>
                                    <div class="form-group">
                                        <label for="content">Description</label>
                                        <textarea name="seo_description" id="seo_description" rows="8" class="form-control" placeholder="Enter SEO Description.">{{ old('seo_description', isset($career->seo_description) ? $career->seo_description: '')}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                                            <option value="active" {{ old('status', isset($career->status) ? $career->status : '')=='active'?'selected="selected"':''}}>Active</option>
                                            <option value="in_active" {{ old('status', isset($career->status) ? $career->status : '')=='in_active'?'selected="selected"':''}}>Inactive</option>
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