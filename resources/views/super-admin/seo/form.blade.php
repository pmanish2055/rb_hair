<div class="main-body">
    <div class="page-wrapper">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-sm-8">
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
                                        <label>Title</label>
                                        <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($seo->title) ? $seo->title: '')}}" placeholder="Enter SEO" parsley-trigger="change" required>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                    <div class="form-group">
                                        <label>Select</label>
                                        <select class="form-control" id="slug" name="slug" required>
                                            <option value="">--Select Page--</option>
                                            <option value="albums" {{ old('slug', isset($seo->slug) ? $seo->slug : '')=='albums'?'selected="selected"':''}}>Albums</option>
                                            <option value="contact-us" {{ old('slug', isset($seo->slug) ? $seo->slug : '')=='contact-us'?'selected="selected"':''}}>Contact Us</option>
                                            <option value="blogs" {{ old('slug', isset($seo->slug) ? $seo->slug : '')=='blogs'?'selected="selected"':''}}>Blogs</option>
                                            <option value="careers" {{ old('slug', isset($seo->slug) ? $seo->slug : '')=='careers'?'selected="selected"':''}}>Careers</option>
                                            <option value="services" {{ old('slug', isset($seo->slug) ? $seo->slug : '')=='services'?'selected="selected"':''}}>Services</option>
                                        </select>
                                        {{--<input type="text" class="form-control" name="slug" id="slug" value="{{ old('slug', isset($seo->slug) ? $seo->slug: '')}}" placeholder="Enter Slug" parsley-trigger="change" required>--}}
                                    </div>
                                    <span class="text-danger">{{ $errors->first('slug') }}</span>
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
                                        <input type="text" class="form-control" name="seo_title" id="seo_title" value="{{ old('seo_title', isset($seo->seo_title) ? $seo->seo_title: '')}}" placeholder="Enter SEO Title" parsley-trigger="change">
                                    </div>
                                    <div class="form-group">
                                        <label>Seo Keywords</label>
                                        <input type="text" id="tags" class="tagsinput form-control" name="seo_keywords" value="{{ old('seo_keywords', isset($seo->seo_keywords) ? $seo->seo_keywords: '')}}" placeholder="Enter SEO Keywords" parsley-trigger="change">
                                    </div>
                                    <div class="form-group">
                                        <label for="content">Description</label>
                                        <textarea name="seo_description" id="seo_description" rows="8" class="form-control" placeholder="Enter SEO Description.">{{ old('seo_description', isset($seo->seo_description) ? $seo->seo_description: '')}}</textarea>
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