<?php
if (!Request::ajax()) {
    $type = Illuminate\Support\Facades\Input::old('type');
}
?>
@if ($type=='pages')
<label>Select Content</label>
<select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
        @foreach(App\Models\Model\SuperAdmin\Page\Page::all() as $page)
            <option value="{{$page->id}}">{{$page->title}}</option>
        @endforeach
</select>
<span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='categories')
<label>Select Category</label>
<select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
@foreach(App\Models\Model\SuperAdmin\Service\ServiceCategory::all() as $category)
<option value="{{$category->id}}">{{$category->title}}</option>
@endforeach
</select>
<span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='destinations')
<label>Select Destination</label>
<select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
@foreach(App\Models\Model\SuperAdmin\Destination\Destination::all() as $destination)
<option value="{{$destination->id}}">{{$destination->title}}</option>
@endforeach
</select>
<span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='services')
<label>Select Service</label>
<select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
@foreach(App\Models\Model\SuperAdmin\Service\Service::all() as $service)
<option value="{{$service->id}}">{{$service->title}}</option>
@endforeach
</select>
<span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='product_categories')
<label>Select Product</label>
<select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
@foreach(App\Models\Model\SuperAdmin\Product\ProductCategory::all() as $product)
<option value="{{$product->id}}">{{$product->title}}</option>
@endforeach
</select>
<span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='activities')
    <label>Select Activity</label>
    <select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
        @foreach(App\Models\Model\SuperAdmin\Activity\Activity::all() as $activity)
            <option value="{{$activity->id}}">{{$activity->title}}</option>
        @endforeach
    </select>
    <span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='route')
    <label>Select Route</label>
    <select class="form-control" id="url" name="url" onchange="changeType(this.value)">
        <option value="/">Home</option>
        <option value="albums">Albums</option>
        <option value="contact-us">Contact Us</option>
        <option value="blogs">Blogs</option>
        <option value="team">Team</option>
    </select>
    <span class="text-danger">{{ $errors->first('url') }}</span>

@elseif ($type=='link')

@elseif ($type=='none')

@endif
