<div class="main-body">
    <div class="page-wrapper">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-8">
                <!-- [ form-element ] start -->
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Product Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Title</label>
                                        <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($product->title) ? $product->title: '')}}" placeholder="Enter Product Title" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                    <div class="row">
                                        <div class="@if(isset($product->image))col-md-8 @else col-md-12 @endif"><div class="form-group">
                                                <label>Upload Product Image</label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="image" name="image" value="{{ old('image', isset($product->image) ? $product->image: '')}}" @if(!isset($product->image))required @endif>
                                                    <label class="custom-file-label" for="image">Choose file...</label>
                                                    <div class="invalid-feedback">Example invalid custom file feedback</div>
                                                </div>
                                                <span class="text-danger">{{ $errors->first('image') }}</span>
                                            </div></div>
                                        @if(isset($product->image))
                                            <div class="col-md-4">
                                                <div class="image-trap">
                                                    <a href="{{asset('uploads/Product/thumbnail/'.$product->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class=" img-responsive">
                                                        <img class="img-thumbnail image_list"  src="{{asset('uploads/Product/thumbnail/'.$product->image)}}" alt="activity-user">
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
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active text-uppercase" id="content-tab" data-toggle="tab" href="#content" role="tab" aria-controls="content" aria-selected="true">Product Overview</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent">
                                            <div class="tab-pane fade show active" id="content" role="tabpanel" aria-labelledby="content-tab">
                                                <textarea name="content" id="" rows="8" class="form-control ckeditor" placeholder="Enter Content here." parsley-trigger="change">{{ old('content', isset($product->content) ? $product->content: '')}}</textarea>
                                            </div>
                                            <span class="text-danger">{{ $errors->first('content') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Price</label>
                                        <input type="text" class="form-control" name="price" id="price" value="{{ old('price', isset($product->price) ? $product->price: '')}}" placeholder="Enter Product Price">
                                        <span  class="text-info">*Price will be in $. So write price value only. for example:- 200</span>
                                    </div>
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
                                    <div class="custom-control custom-checkbox">
                                        @php $checkedCat=[]; @endphp
                                        @if(isset($product->category))
                                            @foreach (explode(',',$product->category) as $cat)
                                                @php $checkedCat[]=$cat; @endphp
                                            @endforeach
                                            {!! \App\Helpers\TreeHelper::checkboxCat($name = 'category[]', $checkeds=$checkedCat, $table = 'product_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
                                        @else
                                            {!! \App\Helpers\TreeHelper::checkboxCat($name = 'category[]', $checkeds=$checkedCat, $table = 'product_categories', $base_id = 0, $terms = null, $order_by = 'order', $order = 'asc')!!}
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
                                        <input type="text" class="form-control" name="seo_title" id="seo_title" value="{{ old('seo_title', isset($product->seo_title) ? $product->seo_title: '')}}" placeholder="Enter SEO Title" parsley-trigger="change">
                                    </div>
                                    <div class="form-group">
                                        <label>Seo Keywords</label>
                                        <input type="text" id="tags" class="tagsinput form-control" name="seo_keywords" value="{{ old('seo_keywords', isset($product->seo_keywords) ? $product->seo_keywords: '')}}" placeholder="Enter SEO Keywords" parsley-trigger="change">
                                    </div>
                                    <div class="form-group">
                                        <label for="content">Description</label>
                                        <textarea name="seo_description" id="seo_description" rows="8" class="form-control" placeholder="Enter SEO Description.">{{ old('seo_description', isset($product->seo_description) ? $product->seo_description: '')}}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Product Type</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="product_type" id="hot" value="hot" {{ old('product_type', isset($product->product_type) ? $product->product_type : '')=='hot'?'checked="checked"':''}} onclick="sale()">
                                            <label class="form-check-label" for="hot">Sale Product</label>
                                        </div>
                                        <div id="sales" class="form-check">
                                            <br>
                                            <label class="form-check-label">Sale Product Price</label><br>
                                            <input class="form-control" type="text" name="sale_price" id="sale_price" value=" {{ old('sale_price', isset($product->sale_price) ? $product->sale_price : '')}}">
                                        <span  class="text-info">*Price will be in $. So write price value only. for example:- 200</span>
                                    </div>
                                    <br/>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="product_type" id="new" value="new" {{ old('product_type', isset($product->product_type) ? $product->product_type : '')=='new'?'checked="checked"':''}} onclick="neww()">
                                            <label class="form-check-label" for="new">New Product</label>
                                        </div><br/>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="product_type" id="none" value="none" {{ old('product_type', isset($product->product_type) ? $product->product_type : '')=='none'?'checked="checked"':''}} onclick="no()">
                                            <label class="form-check-label" for="none">None</label>
                                        </div>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('product_type') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Showing Under</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="status">Popular Products</label>
                                        <select class="form-control" id="popular_product" name="popular_product" required>
                                            <option value="no" {{ old('popular_product', isset($product->popular_product) ? $product->popular_product : '')=='no'?'selected="selected"':''}}>No</option>
                                            <option value="yes" {{ old('popular_product', isset($product->popular_product) ? $product->popular_product : '')=='yes'?'selected="selected"':''}}>Yes</option>
                                        </select>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('popular_product') }}</span>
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
                                            <option value="active" {{ old('status', isset($product->status) ? $product->status : '')=='active'?'selected="selected"':''}}>Active</option>
                                            <option value="in_active" {{ old('status', isset($product->status) ? $product->status : '')=='in_active'?'selected="selected"':''}}>Inactive</option>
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