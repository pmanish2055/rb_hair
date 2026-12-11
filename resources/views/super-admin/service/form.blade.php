<div class="main-body">
    <div class="page-wrapper">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-8">
                <!-- [ form-element ] start -->
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Service Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group form-group--full">
                                        <label>Title</label>
                                        <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($service->title) ? $service->title: '')}}" placeholder="Enter Service Title" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                    <div class="row">
                                        <div class="@if(isset($service->image))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                <label>Upload Service Image</label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="image" name="image" value="{{ old('image', isset($service->image) ? $service->image: '')}}" @if(!isset($service->image)) @endif>
                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                </div>
                                                <span class="text-danger">{{ $errors->first('image') }}</span>
                                            </div></div>
                                        @if(isset($service->image))
                                            <div class="col-md-4">
                                                <div class="image-trap">
                                                    <a href="{{asset('uploads/Service/thumbnail/'.$service->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Service/thumbnail/'.$service->image)}}" alt="activity-user">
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
    <label for="time_to_perform">Time To Perform</label>
    <div class="input-group">
        <input type="number" name="time_to_perform" class="form-control"  
               value="{{ old('time_to_perform', isset($service->time_to_perform) ? $service->time_to_perform : '') }}" 
               id="time_to_perform" min="1" required>
        <div class="input-group-append">
            <button class="btn btn-outline-secondary dropdown-toggle" type="button" 
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" id="text-display">
                {{ old('time_measure', isset($service->time_measure) ? $service->time_measure : 'Minute') }}
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item provide-measure-time" href="#" data-measure="Hour">Hour</a>
                <a class="dropdown-item provide-measure-time" href="#" data-measure="Minute">Minute</a>
            </div>
        </div>
    </div>
    <input type="hidden" name="time_measure" id="time_measure" 
           value="{{ old('time_measure', isset($service->time_measure) ? $service->time_measure : 'Minute') }}">
    <span class="text-danger">{{ $errors->first('time_to_perform') }}</span>
</div>

                                    <div class="form-group">
                                        <label for="price">Price</label>
                                        <input type="text" class="form-control" name="price" id="price" value="{{ old('price', isset($service->price) ? $service->price: '')}}" placeholder="Enter Service Price">
                                        <span class="text-info">Price is in $. Enter the numeric value only, for example: 200</span>
                                    </div>

                                    <div class="form-group">
                                        <label for="content">Content</label>
                                        <textarea name="content" id="editor" rows="8" class="form-control" placeholder="Enter content here." required>{{ old('content', isset($page->content) ? $page->content: '')}}</textarea>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('content') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Categories</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="custom-control custom-checkbox category-picker">
                                        @php $checkedCat=[]; @endphp
                                        @if(isset($service->category))
                                            @foreach (explode(',',$service->category) as $cat)
                                                @php $checkedCat[]=$cat; @endphp
                                            @endforeach
                                            {!! \App\Helpers\TreeHelper::checkboxCat($name = 'category[]', $checkeds=$checkedCat, $table = 'service_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                                        @else
                                            {!! \App\Helpers\TreeHelper::checkboxCat($name = 'category[]', $checkeds=$checkedCat, $table = 'service_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                                        @endif
                                    </div>
                                    <span class="text-danger">{{ $errors->first('category') }}</span>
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
                                        <input type="text" class="form-control" name="seo_title" id="seo_title" value="{{ old('seo_title', isset($service->seo_title) ? $service->seo_title: '')}}" placeholder="Enter SEO Title" parsley-trigger="change">
                                    </div>
                                    <div class="form-group">
                                        <label>Seo Keywords</label>
                                        <input type="text" id="tags" class="tagsinput form-control" name="seo_keywords" value="{{ old('seo_keywords', isset($service->seo_keywords) ? $service->seo_keywords: '')}}" placeholder="Enter SEO Keywords" parsley-trigger="change">
                                    </div>
                                    <div class="form-group">
                                        <label for="content">Description</label>
                                        <textarea name="seo_description" id="seo_description" rows="8" class="form-control" placeholder="Enter SEO Description.">{{ old('seo_description', isset($service->seo_description) ? $service->seo_description: '')}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Service Type</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="service_type" id="hot" value="hot" {{ old('service_type', isset($service->service_type) ? $service->service_type : '')=='hot'?'checked="checked"':''}}>
                                            <label class="form-check-label" for="hot">Hot Service</label>
                                        </div><br/>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="service_type" id="new" value="new" {{ old('service_type', isset($service->service_type) ? $service->service_type : '')=='new'?'checked="checked"':''}}>
                                            <label class="form-check-label" for="new">New Service</label>
                                        </div><br/>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="service_type" id="none" value="none" {{ old('service_type', isset($service->service_type) ? $service->service_type : '')=='none'?'checked="checked"':''}}>
                                            <label class="form-check-label" for="none">None</label>
                                        </div>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('service_type') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                {{-- <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Showing Under</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="status">Popular Services</label>
                                        <select class="form-control" id="popular_service" name="popular_service" required>
                                            <option value="no" {{ old('popular_service', isset($service->popular_service) ? $service->popular_service : '')=='no'?'selected="selected"':''}}>No</option>
                                            <option value="yes" {{ old('popular_service', isset($service->popular_service) ? $service->popular_service : '')=='yes'?'selected="selected"':''}}>Yes</option>
                                        </select>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('popular_service') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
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
                                            <option value="active" {{ old('status', isset($service->status) ? $service->status : '')=='active'?'selected="selected"':''}}>Active</option>
                                            <option value="in_active" {{ old('status', isset($service->status) ? $service->status : '')=='in_active'?'selected="selected"':''}}>Inactive</option>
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