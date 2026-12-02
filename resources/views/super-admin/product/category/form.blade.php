<div class="main-body">
    <div class="page-wrapper">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-8">
                <!-- [ form-element ] start -->
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Product Category Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="status">Parent</label>
                                        <select class="form-control" id="parent_id" name="parent_id" required>
                                            <?php
                                            if (isset($category)) {
                                                $options = array(0 => 'None') + \App\Helpers\TreeHelper::selectOptions('product_categories', $base_id = 0, $id = $category->id, $terms = null, $order_by = 'title', $order = 'asc');
                                            } else {
                                                $options = array(0 => 'None') + \App\Helpers\TreeHelper::selectOptions('product_categories', $base_id = 0, $id = null, $terms = null, $order_by = 'title', $order = 'asc');
                                            }
                                            ?>
                                                @foreach($options as $k=> $option)
                                                    <option value="{{$k}}" {{ old('parent_id', isset($parentId) ? $parentId : '')==$k?'selected="selected"':''}}>{{$option}}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('parent_id') }}</span>
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($category->title) ? $category->title: '')}}" placeholder="Enter Product Category Title" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                    <div class="row">
                                        <div class="@if(isset($category->image))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                <label>Upload Category Image</label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="image" name="image" value="{{ old('image', isset($category->image) ? $category->image: '')}}">
                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                </div>
                                                <span class="text-danger">{{ $errors->first('image') }}</span>
                                            </div></div>
                                        @if(isset($category->image))
                                            <div class="col-md-4">
                                                <div class="image-trap">
                                                    <div class="custom-control custom-checkbox select-1">
                                                        <input type="checkbox" class="custom-control-input" id="customCheck"  name="delete_image" value="delete_image">
                                                        <label class="custom-control-label" for="customCheck" title="Check for delete this image"></label>
                                                    </div>
                                                    <a href="{{asset('uploads/ProductCategory/thumbnail/'.$category->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/ProductCategory/thumbnail/'.$category->image)}}" alt="activity-user">
                                                    </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <label for="content">Content</label>
                                        <textarea name="content" id="editor" rows="8" class="form-control" placeholder="Enter content here.">{{ old('content', isset($category->content) ? $category->content: '')}}</textarea>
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
                            <h5>SEO</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Seo Title</label>
                                        <input type="text" class="form-control" name="seo_title" id="seo_title" value="{{ old('seo_title', isset($category->seo_title) ? $category->seo_title: '')}}" placeholder="Enter SEO Title" parsley-trigger="change">
                                    </div>
                                    <div class="form-group">
                                        <label>Seo Keywords</label>
                                        <input type="text" id="tags" class="tagsinput form-control" name="seo_keywords" value="{{ old('seo_keywords', isset($category->seo_keywords) ? $category->seo_keywords: '')}}" placeholder="Enter SEO Keywords" parsley-trigger="change">
                                    </div>
                                    <div class="form-group">
                                        <label for="content">Description</label>
                                        <textarea name="seo_description" id="seo_description" rows="8" class="form-control" placeholder="Enter SEO Description.">{{ old('seo_description', isset($category->seo_description) ? $category->seo_description: '')}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Destinations</h5>
                        </div>
                        <div class="col-md-12">
                            <div class="custom-control custom-checkbox">
                                @php $checked=[]; @endphp
                                @if(isset($category->destination))
                                    @foreach (explode(',',$category->destination) as $dest)
                                        @php $checked[]=$dest; @endphp
                                    @endforeach
                                    {!! \App\Helpers\TreeHelper::checkbox($name = 'destination[]', $checkeds=$checked, $table = 'destinations', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                                @else
                                    {!! \App\Helpers\TreeHelper::checkbox($name = 'destination[]', $checkeds=$checked, $table = 'destinations', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                                @endif
                            </div>
                            <span class="text-danger">{{ $errors->first('destination') }}</span>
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
                                            <option value="active" {{ old('status', isset($category->status) ? $category->status : '')=='active'?'selected="selected"':''}}>Active</option>
                                            <option value="in_active" {{ old('status', isset($category->status) ? $category->status : '')=='in_active'?'selected="selected"':''}}>Inactive</option>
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