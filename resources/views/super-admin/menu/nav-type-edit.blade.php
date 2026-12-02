<?php
if (!Request::ajax()) {
    $type = Illuminate\Support\Facades\Input::old('type')? Illuminate\Support\Facades\Input::old('type'): $nav->type;;
}
?>
@if ($type=='pages')
    <label>Select Content</label>
    <select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
        @foreach(App\Models\Model\SuperAdmin\Page\Page::all() as $page)
            <option value="{{$page->id}}" {{ old('type_id', isset($nav->type_id) ? $nav->type_id : '')==$page->id?'selected="selected"':''}}>{{$page->title}}</option>
        @endforeach
    </select>
    <span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='categories')
    <label>Select Category</label>
    <select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
        @foreach(App\Models\Model\SuperAdmin\Service\ServiceCategory::all() as $category)
            <option value="{{$category->id}}" {{ old('type_id', isset($nav->type_id) ? $nav->type_id : '')==$category->id?'selected="selected"':''}}>{{$category->title}}</option>
        @endforeach
    </select>
    <span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='destinations')
    <label>Select Destination</label>
    <select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
        @foreach(App\Models\Model\SuperAdmin\Destination\Destination::all() as $destination)
            <option value="{{$destination->id}}" {{ old('type_id', isset($nav->type_id) ? $nav->type_id : '')==$destination->id?'selected="selected"':''}}>{{$destination->title}}</option>
        @endforeach
    </select>
    <span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='services')
    <label>Select Service</label>
    <select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
        @foreach(App\Models\Model\SuperAdmin\Service\Service::all() as $service)
            <option value="{{$service->id}}" {{ old('type_id', isset($nav->type_id) ? $nav->type_id : '')==$service->id?'selected="selected"':''}}>{{$service->title}}</option>
        @endforeach
    </select>
    <span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='product_categories')
    <label>Select Product</label>
    <select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
        @foreach(App\Models\Model\SuperAdmin\Product\ProductCategory::all() as $product)
            <option value="{{$product->id}}" {{ old('type_id', isset($nav->type_id) ? $nav->type_id : '')==$product->id?'selected="selected"':''}}>{{$product->title}}</option>
        @endforeach
    </select>
    <span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='activities')
    <label>Select Activity</label>
    <select class="form-control" id="type_id" name="type_id" onchange="changeType(this.value)">
        @foreach(App\Models\Model\SuperAdmin\Activity\Activity::all() as $activity)
            <option value="{{$activity->id}}" {{ old('type_id', isset($nav->type_id) ? $nav->type_id : '')==$activity->id?'selected="selected"':''}}>{{$activity->title}}</option>
        @endforeach
    </select>
    <span class="text-danger">{{ $errors->first('type_id') }}</span>

@elseif ($type=='route')
    <label>Select Route</label>
        <select class="form-control" id="url" name="url" onchange="changeType(this.value)">
            <option value="/" {{ old('url', isset($nav->url) ? $nav->url : '')=="/"?'selected="selected"':''}}>Home</option>
            <option value="albums" {{ old('url', isset($nav->url) ? $nav->url : '')=="albums"?'selected="selected"':''}}>Albums</option>
            <option value="contact-us" {{ old('url', isset($nav->url) ? $nav->url : '')=="contact-us"?'selected="selected"':''}}>Contact Us</option>
            <option value="blogs" {{ old('url', isset($nav->url) ? $nav->url : '')=="blogs"?'selected="selected"':''}}>Blogs</option>
            <option value="team" {{ old('url', isset($nav->url) ? $nav->url : '')=="team"?'selected="selected"':''}}>Team</option>
        </select>
    </select>

    <span class="text-danger">{{ $errors->first('url') }}</span>

@elseif ($type=='link')

@elseif ($type=='none')

@endif
