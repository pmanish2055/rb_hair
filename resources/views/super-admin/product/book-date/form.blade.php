<div class="main-body">
    <div class="page-wrapper">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-8">
                <!-- [ form-element ] start -->
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Product Book Date Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="status">Product</label>
                                        <select class="form-control" id="product_id" name="product_id" required>
                                                @foreach($products as $k=> $product)
                                                    <option value="{{$product->id}}" {{ old('product_id', isset($date->product_id) ? $date->product_id : '')==$product->id?'selected="selected"':''}}>{{$product->title}}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('product_id') }}</span>
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="text" class="form-control d_auto" id="d_auto" name="start_date" value="{{ old('start_date', isset($date->start_date) ? $date->date: '')}}" placeholder="Enter Product Date" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('start_date') }}</span>
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <input type="text" class="form-control d_auto" id="d_auto" name="end_date" value="{{ old('end_date', isset($date->end_date) ? $date->date: '')}}" placeholder="Enter Product Date" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('end_date') }}</span>
                                    <div class="form-group">
                                        <label>Price</label>
                                        <input type="number" min="0" class="form-control" name="price" id="price" value="{{ old('price', isset($date->price) ? $date->price: '')}}" placeholder="Enter Product Price" parsley-trigger="change" required>
                                        <span class="text-green">*Price will be in $. Write price value only.</span>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('price') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <!-- [ form-element ] start -->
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
                                            <option value="active" {{ old('status', isset($date->status) ? $date->status : '')=='active'?'selected="selected"':''}}>Active</option>
                                            <option value="in_active" {{ old('status', isset($date->status) ? $date->status : '')=='in_active'?'selected="selected"':''}}>Inactive</option>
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