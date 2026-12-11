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
                                    <label>Slide Title <small class="text-muted">(optional)</small></label>
                                    <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($banner->title) ? $banner->title: '')}}" placeholder="Enter hero slide title (optional)" parsley-trigger="change">
                                </div>
                                <span class="text-danger">{{ $errors->first('title') }}</span>

                                <div class="form-group">
                                    <label for="content">Description / Content <small class="text-muted">(optional)</small></label>
                                    <textarea name="content" id="editor" rows="8" class="form-control" placeholder="Enter banner content (optional)...">{{ old('content', isset($banner->content) ? $banner->content: '')}}</textarea>
                                </div>
                                <span class="text-danger">{{ $errors->first('content') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5>Hero Buttons <small class="text-muted">(optional)</small></h5>
                        <small class="text-muted d-block mt-1">Set button text and link for this slide. Leave text empty to hide a button.</small>
                    </div>
                    <div class="card-body">
                        @php
                            $bannerButtonsConfigured = isset($banner) && (!is_null($banner->button_text) || !is_null($banner->button_link) || !is_null($banner->button2_text) || !is_null($banner->button2_link));
                            $btn1TextVal = old('button_text', $bannerButtonsConfigured ? ($banner->button_text ?? '') : (isset($banner) ? 'Book Appointment' : ''));
                            $btn1LinkVal = old('button_link', $bannerButtonsConfigured ? ($banner->button_link ?? '') : (isset($banner) ? url('/appointment') : ''));
                            $btn2TextVal = old('button2_text', $bannerButtonsConfigured ? ($banner->button2_text ?? '') : (isset($banner) ? 'Explore Services' : ''));
                            $btn2LinkVal = old('button2_link', $bannerButtonsConfigured ? ($banner->button2_link ?? '') : (isset($banner) ? url('/services') : ''));
                        @endphp
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Button 1 Text</label>
                                    <input type="text" class="form-control" name="button_text" value="{{ $btn1TextVal }}" placeholder="e.g. Book Appointment">
                                    <small class="text-muted">Leave empty to hide this button.</small>
                                </div>
                                <span class="text-danger">{{ $errors->first('button_text') }}</span>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Button 1 Link</label>
                                    <input type="text" class="form-control" name="button_link" value="{{ $btn1LinkVal }}" placeholder="e.g. /appointment or https://...">
                                </div>
                                <span class="text-danger">{{ $errors->first('button_link') }}</span>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Button 2 Text</label>
                                    <input type="text" class="form-control" name="button2_text" value="{{ $btn2TextVal }}" placeholder="e.g. Explore Services">
                                    <small class="text-muted">Leave empty to hide this button.</small>
                                </div>
                                <span class="text-danger">{{ $errors->first('button2_text') }}</span>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Button 2 Link</label>
                                    <input type="text" class="form-control" name="button2_link" value="{{ $btn2LinkVal }}" placeholder="e.g. /services or https://...">
                                </div>
                                <span class="text-danger">{{ $errors->first('button2_link') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5>Hero Media</h5>
                        <small class="text-muted d-block mt-1">Choose whether this hero slide uses an image or a video. The selected media will display on the website hero section.</small>
                    </div>
                    <div class="card-body">
                        @php
                            $selectedMediaType = old('media_type', isset($banner->media_type) ? $banner->media_type : 'image');
                        @endphp
                        <div class="form-group">
                            <label class="d-block">Media Type</label>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="media_type_image" name="media_type" value="image" class="custom-control-input media-type-toggle" {{ $selectedMediaType === 'image' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="media_type_image">Image</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="media_type_video" name="media_type" value="video" class="custom-control-input media-type-toggle" {{ $selectedMediaType === 'video' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="media_type_video">Video</label>
                            </div>
                            <small class="form-text text-muted">Switch anytime — the frontend hero will update automatically.</small>
                            <span class="text-danger d-block">{{ $errors->first('media_type') }}</span>
                        </div>

                        <div id="image-media-fields" class="media-fields">
                            <div class="form-group">
                                <label>{{ $selectedMediaType === 'video' ? 'Poster Image (optional)' : 'Upload Image' }}</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                    <label class="custom-file-label" for="image">Choose hero image...</label>
                                    <div class="invalid-feedback">Please select a valid image.</div>
                                </div>
                                <small class="form-text text-muted" id="image-help-text">Recommended: a high-quality landscape image (e.g. 1400x790). Used as the hero background.</small>
                                <span class="text-danger">{{ $errors->first('image') }}</span>
                            </div>

                            @if(isset($banner->image) && $banner->image)
                                <div class="form-group">
                                    <label>Current Image</label>
                                    <div class="image-trap" style="max-width: 360px;">
                                        <a href="{{asset('uploads/Banner/thumbnail/'.$banner->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="Current hero image" class="img-responsive">
                                            <img class="img-thumbnail image_list" src="{{asset('uploads/Banner/thumbnail/'.$banner->image)}}" alt="Current hero image" style="width:100%; max-height:220px; object-fit:cover;">
                                        </a>
                                    </div>
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" class="custom-control-input" id="remove_image" name="remove_image" value="1" {{ old('remove_image') ? 'checked' : '' }}>
                                        <label class="custom-control-label text-danger" for="remove_image">Remove current image</label>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div id="video-media-fields" class="media-fields" style="display:none;">
                            <div class="form-group">
                                <label>Upload Video</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="video" name="video" accept="video/mp4,video/webm,video/ogg,video/quicktime">
                                    <label class="custom-file-label" for="video">Choose hero video...</label>
                                    <div class="invalid-feedback">Please select a valid video.</div>
                                </div>
                                <small class="form-text text-muted">Recommended: MP4 (H.264), landscape, under 20MB for best performance. Video will autoplay, loop, and play muted on the website.</small>
                                <span class="text-danger">{{ $errors->first('video') }}</span>
                            </div>

                            @if(isset($banner->video) && $banner->video)
                                <div class="form-group">
                                    <label>Current Video</label>
                                    <div style="max-width: 420px;">
                                        <video controls muted playsinline preload="metadata" style="width:100%; max-height:240px; border-radius:8px; background:#000;">
                                            <source src="{{ asset('uploads/Banner/video/'.$banner->video) }}">
                                            Your browser does not support the video tag.
                                        </video>
                                        <p class="small text-muted mt-2 mb-1"><i class="fas fa-file-video"></i> {{ $banner->video }}</p>
                                    </div>
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" class="custom-control-input" id="remove_video" name="remove_video" value="1" {{ old('remove_video') ? 'checked' : '' }}>
                                        <label class="custom-control-label text-danger" for="remove_video">Remove current video</label>
                                    </div>
                                </div>
                            @endif

                            <div class="alert alert-light border mt-2 mb-0">
                                <strong><i class="fas fa-info-circle text-primary"></i> Video playback note:</strong>
                                <span class="text-muted">On the frontend, hero videos play automatically, loop continuously, and stay muted for a smooth, premium experience on desktop and mobile.</span>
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

<script>
(function () {
    function toggleHeroMediaFields() {
        var selected = document.querySelector('input[name="media_type"]:checked');
        var type = selected ? selected.value : 'image';
        var imageFields = document.getElementById('image-media-fields');
        var videoFields = document.getElementById('video-media-fields');
        var imageHelp = document.getElementById('image-help-text');
        if (imageFields) imageFields.style.display = (type === 'video') ? 'block' : 'block'; // image also useful as poster
        if (videoFields) videoFields.style.display = (type === 'video') ? 'block' : 'none';
        if (imageHelp) {
            imageHelp.textContent = (type === 'video')
                ? 'Optional: upload a poster image shown before the video loads (recommended 1400x790).'
                : 'Recommended: a high-quality landscape image (e.g. 1400x790). Used as the hero background.';
        }
        // Toggle required attribute client-side for better UX (server enforces real rules)
        var imageInput = document.getElementById('image');
        var videoInput = document.getElementById('video');
        var hasExistingImage = {{ (isset($banner->image) && $banner->image) ? 'true' : 'false' }};
        var hasExistingVideo = {{ (isset($banner->video) && $banner->video) ? 'true' : 'false' }};
        if (imageInput) {
            if (type === 'image' && !hasExistingImage) { imageInput.setAttribute('required', 'required'); }
            else { imageInput.removeAttribute('required'); }
        }
        if (videoInput) {
            if (type === 'video' && !hasExistingVideo) { videoInput.setAttribute('required', 'required'); }
            else { videoInput.removeAttribute('required'); }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var radios = document.querySelectorAll('.media-type-toggle');
        radios.forEach(function (r) { r.addEventListener('change', toggleHeroMediaFields); });
        toggleHeroMediaFields();

        // Bootstrap custom-file label update
        document.querySelectorAll('.custom-file-input').forEach(function (input) {
            input.addEventListener('change', function (e) {
                var fileName = e.target.files && e.target.files[0] ? e.target.files[0].name : 'Choose file...';
                var label = e.target.nextElementSibling;
                if (label) label.textContent = fileName;
            });
        });
    });
})();
</script>
