<div class="main-body">
    <div class="page-wrapper">
        <div class="row">
            <div class="col-sm-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Placement &amp; Position</h5>
                        <small class="text-muted d-block mt-1">Choose exactly where this banner appears. No code changes are needed — the frontend picks it up automatically.</small>
                    </div>
                    <div class="card-body">
                        @php
                            $bannerPageValues = \App\Models\Model\SuperAdmin\Banner\SectionBanner::pageOptions();
                            $legacyForBanner = null;
                            if (isset($banner->placement)) {
                                $legacyForBanner = config('banner_placements.legacy.' . $banner->placement);
                            }
                            $initialPage = old('page', isset($banner->page) && $banner->page ? $banner->page : ($legacyForBanner['page'] ?? 'home'));
                            $initialAnchor = old('anchor', isset($banner->anchor) && $banner->anchor ? $banner->anchor : ($legacyForBanner['anchor'] ?? 'page_top'));
                            $initialZone = old('zone', isset($banner->zone) && $banner->zone ? $banner->zone : \App\Models\Model\SuperAdmin\Banner\SectionBanner::zoneForAnchor($initialPage, $initialAnchor));
                        @endphp
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="banner_page">Page</label>
                                    <select class="form-control" id="banner_page" name="page" required>
                                        @foreach($bannerPageValues as $value => $label)
                                            <option value="{{ $value }}" {{ $initialPage == $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">{{ $errors->first('page') }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="banner_zone">Position on Page</label>
                                    <select class="form-control" id="banner_zone" name="zone">
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\SectionBanner::zoneOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ $initialZone == $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Filters the sections available below.</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="banner_anchor">Section</label>
                                    <select class="form-control" id="banner_anchor" name="anchor" required></select>
                                    <span class="text-danger">{{ $errors->first('anchor') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info border mb-0" id="placement-preview">
                            <i class="fas fa-map-marker-alt"></i> <span id="placement-preview-text"></span>
                        </div>
                    </div>
                </div>

                <div class="card" id="card-content">
                    <div class="card-header">
                        <h5>Banner Content</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-group--full">
                                    <label for="title">Heading / Title <span class="text-danger" id="title-required-star">*</span> <span class="text-muted">(optional for Image Only layout)</span></label>
                                    <input type="text" class="form-control" name="title" id="title"
                                        value="{{ old('title', isset($banner->title) ? $banner->title : '') }}"
                                        placeholder="Enter banner heading">
                                </div>
                                <span class="text-danger">{{ $errors->first('title') }}</span>

                                <div class="form-group form-group--full">
                                    <label for="subtitle">Short Subtitle <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="subtitle" id="subtitle"
                                        value="{{ old('subtitle', isset($banner->subtitle) ? $banner->subtitle : '') }}"
                                        placeholder="One short supporting line">
                                </div>
                                <span class="text-danger">{{ $errors->first('subtitle') }}</span>

                                <div class="form-group form-group--full mb-0">
                                    <label for="content">Description <span class="text-muted">(optional)</span></label>
                                    <textarea name="content" id="editor" rows="5" class="form-control"
                                        placeholder="Write a short description for this banner...">{{ old('content', isset($banner->content) ? $banner->content : '') }}</textarea>
                                </div>
                                <span class="text-danger">{{ $errors->first('content') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card" id="card-images">
                    <div class="card-header">
                        <h5>Banner Images</h5>
                        <small class="text-muted d-block mt-1">Upload separate desktop and mobile images, or only desktop — mobile falls back to it automatically.</small>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-group--full">
                                    <label for="image">Desktop Image</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                        <label class="custom-file-label" for="image">Choose desktop banner image...</label>
                                        <div class="invalid-feedback">Please select a valid image.</div>
                                    </div>
                                    <small class="form-text text-muted">Recommended: 1600 × 900 px landscape for background/split layouts.</small>
                                    <span class="text-danger">{{ $errors->first('image') }}</span>
                                </div>

                                @if(isset($banner->image) && $banner->image)
                                    <div class="form-group form-group--full">
                                        <label>Current Desktop Image</label>
                                        <div class="image-trap" style="max-width: 360px;">
                                            <a href="{{asset('uploads/SectionBanner/thumbnail/'.$banner->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="" class="img-responsive">
                                                <img class="img-thumbnail image_list" src="{{asset('uploads/SectionBanner/thumbnail/'.$banner->image)}}" alt="Banner image" style="width:100%; max-height:180px; object-fit:cover;">
                                            </a>
                                        </div>
                                        <div class="custom-control custom-checkbox mt-2">
                                            <input type="checkbox" class="custom-control-input" id="remove_image" name="remove_image" value="1" {{ old('remove_image') ? 'checked' : '' }}>
                                            <label class="custom-control-label text-danger" for="remove_image">Remove desktop image</label>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group form-group--full">
                                    <label for="mobile_image">Mobile Image <span class="text-muted">(optional)</span></label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="mobile_image" name="mobile_image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                        <label class="custom-file-label" for="mobile_image">Choose mobile banner image...</label>
                                        <div class="invalid-feedback">Please select a valid image.</div>
                                    </div>
                                    <small class="form-text text-muted">Shown on phones/tablets under 768px. Leave empty to reuse the desktop image.</small>
                                    <span class="text-danger">{{ $errors->first('mobile_image') }}</span>
                                </div>

                                @if(isset($banner->mobile_image) && $banner->mobile_image)
                                    <div class="form-group form-group--full">
                                        <label>Current Mobile Image</label>
                                        <div class="image-trap" style="max-width: 220px;">
                                            <img class="img-thumbnail" src="{{asset('uploads/SectionBanner/'.$banner->mobile_image)}}" alt="Mobile banner image" style="width:100%; max-height:220px; object-fit:cover;">
                                        </div>
                                        <div class="custom-control custom-checkbox mt-2">
                                            <input type="checkbox" class="custom-control-input" id="remove_mobile_image" name="remove_mobile_image" value="1" {{ old('remove_mobile_image') ? 'checked' : '' }}>
                                            <label class="custom-control-label text-danger" for="remove_mobile_image">Remove mobile image</label>
                                        </div>
                                    </div>
                                @endif

                                <div class="form-group form-group--full mb-0" id="wrap-image-link" style="display:none;">
                                    <label for="image_link">Image Link <span class="text-muted">(optional, Image Only layout)</span></label>
                                    <input type="text" class="form-control" name="image_link" id="image_link"
                                        value="{{ old('image_link', isset($banner->image_link) ? $banner->image_link : '') }}"
                                        placeholder="e.g. /products or https://...">
                                    <small class="form-text text-muted">If set, clicking the banner image opens this link.</small>
                                </div>
                                <span class="text-danger">{{ $errors->first('image_link') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Layout &amp; Display</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group form-group--full">
                                    <label for="layout">Banner Layout</label>
                                    <select class="form-control" id="layout" name="layout" required>
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\SectionBanner::layoutOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('layout', isset($banner->layout) ? $banner->layout : 'full_width')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger d-block">{{ $errors->first('layout') }}</span>
                                </div>

                                <div class="form-group form-group--full">
                                    <label for="banner_width">Banner Width</label>
                                    <select class="form-control" id="banner_width" name="banner_width" required>
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\SectionBanner::widthOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('banner_width', isset($banner->banner_width) ? $banner->banner_width : 'contained')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger d-block">{{ $errors->first('banner_width') }}</span>
                                </div>

                                <div class="form-group form-group--full" id="wrap-image-position" style="display:none;">
                                    <label for="image_position">Image Position (Split Banner)</label>
                                    <select class="form-control" id="image_position" name="image_position">
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\SectionBanner::imagePositionOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('image_position', isset($banner->image_position) ? $banner->image_position : 'left')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger d-block">{{ $errors->first('image_position') }}</span>
                                </div>

                                <div class="form-group form-group--full" id="wrap-text-align">
                                    <label for="text_align">Text Alignment</label>
                                    <select class="form-control" id="text_align" name="text_align">
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\SectionBanner::textAlignOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('text_align', isset($banner->text_align) ? $banner->text_align : 'left')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Also aligns the button.</small>
                                    <span class="text-danger d-block">{{ $errors->first('text_align') }}</span>
                                </div>

                                <div class="form-group form-group--full" id="wrap-vertical-align">
                                    <label for="vertical_align">Content Vertical Position</label>
                                    <select class="form-control" id="vertical_align" name="vertical_align">
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\SectionBanner::verticalAlignOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('vertical_align', isset($banner->vertical_align) ? $banner->vertical_align : 'center')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger d-block">{{ $errors->first('vertical_align') }}</span>
                                </div>

                                <div class="form-group form-group--full" id="wrap-bg-color">
                                    <label for="bg_color">Background Tint</label>
                                    <select class="form-control" id="bg_color" name="bg_color">
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\SectionBanner::bgColorOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('bg_color', isset($banner->bg_color) ? $banner->bg_color : 'cream')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Used for text panels and text-only banners.</small>
                                    <span class="text-danger d-block">{{ $errors->first('bg_color') }}</span>
                                </div>

                                <div class="form-group form-group--full">
                                    <label for="desktop_height">Desktop Height</label>
                                    <select class="form-control" id="desktop_height" name="desktop_height" required>
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\SectionBanner::heightOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('desktop_height', isset($banner->desktop_height) ? $banner->desktop_height : 'auto')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger d-block">{{ $errors->first('desktop_height') }}</span>
                                </div>

                                <div class="form-group form-group--full mb-0">
                                    <label for="mobile_height">Mobile Height</label>
                                    <select class="form-control" id="mobile_height" name="mobile_height" required>
                                        @foreach(\App\Models\Model\SuperAdmin\Banner\SectionBanner::heightOptions() as $value => $label)
                                            <option value="{{ $value }}" {{ old('mobile_height', isset($banner->mobile_height) ? $banner->mobile_height : 'auto')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Applies on screens under 768px. Auto uses the natural content/image height.</small>
                                    <span class="text-danger d-block">{{ $errors->first('mobile_height') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card" id="card-button">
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

                                <div class="form-group form-group--full mb-0">
                                    <label for="button_link">Button Link <span class="text-muted">(optional)</span></label>
                                    <input type="text" class="form-control" name="button_link" id="button_link"
                                        value="{{ old('button_link', isset($banner->button_link) ? $banner->button_link : '') }}"
                                        placeholder="e.g. /appointment">
                                    <small class="form-text text-muted">Use a path like <code>/appointment</code> or a full URL. The button follows the text alignment.</small>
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

                                <div class="form-group form-group--full">
                                    <label for="display_order">Display Order</label>
                                    <input type="number" min="0" step="1" class="form-control" name="order" id="display_order"
                                        value="{{ old('order', isset($banner->order) ? $banner->order : '') }}" placeholder="Leave blank for last position">
                                    <small class="form-text text-muted">Banners sharing the same placement appear from lowest to highest order. You can also drag rows in the Banners list to reorder.</small>
                                    <span class="text-danger d-block">{{ $errors->first('order') }}</span>
                                </div>

                                <div class="form-group form-group--full">
                                    <label for="start_date">Start Date <span class="text-muted">(optional)</span></label>
                                    <input type="date" class="form-control" name="start_date" id="start_date"
                                        value="{{ old('start_date', isset($banner->start_date) && $banner->start_date ? \Illuminate\Support\Carbon::parse($banner->start_date)->format('Y-m-d') : '') }}">
                                    <small class="form-text text-muted">Banner stays hidden before this date.</small>
                                    <span class="text-danger d-block">{{ $errors->first('start_date') }}</span>
                                </div>

                                <div class="form-group form-group--full">
                                    <label for="end_date">End Date <span class="text-muted">(optional)</span></label>
                                    <input type="date" class="form-control" name="end_date" id="end_date"
                                        value="{{ old('end_date', isset($banner->end_date) && $banner->end_date ? \Illuminate\Support\Carbon::parse($banner->end_date)->format('Y-m-d') : '') }}">
                                    <small class="form-text text-muted">Banner hides after this date. Leave both empty to always show.</small>
                                    <span class="text-danger d-block">{{ $errors->first('end_date') }}</span>
                                </div>

                                <div class="alert alert-light border">
                                    <small class="text-muted"><strong class="text-dark">Display order:</strong> drag rows in the Banners list to reorder banners sharing the same placement.</small>
                                </div>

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
    var pagesConfig = @json(\App\Models\Model\SuperAdmin\Banner\SectionBanner::pagesConfig());
    var zoneLabels = { top: 'Top of page', middle: 'Middle of page', bottom: 'Bottom of page' };
    var initialPage = @json($initialPage);
    var initialZone = @json($initialZone);
    var initialAnchor = @json($initialAnchor);
    var hasExistingImage = {{ (isset($banner->image) && $banner->image) ? 'true' : 'false' }};
    var imageLayouts = ['full_width', 'half_width', 'image_left', 'image_right', 'split', 'image_only'];

    function anchorsForZone(page, zone) {
        var anchors = (pagesConfig[page] && pagesConfig[page].anchors) || {};
        var result = {};
        Object.keys(anchors).forEach(function (key) {
            if (anchors[key].zone === zone) result[key] = anchors[key];
        });
        return result;
    }

    function populateAnchors() {
        var pageSelect = document.getElementById('banner_page');
        var zoneSelect = document.getElementById('banner_zone');
        var anchorSelect = document.getElementById('banner_anchor');
        if (!pageSelect || !zoneSelect || !anchorSelect) return;

        var page = pageSelect.value;
        var zone = zoneSelect.value;
        var anchors = anchorsForZone(page, zone);
        var current = anchorSelect.value;

        anchorSelect.innerHTML = '';
        Object.keys(anchors).forEach(function (key) {
            var option = document.createElement('option');
            option.value = key;
            option.textContent = anchors[key].label;
            anchorSelect.appendChild(option);
        });

        var wanted = current || initialAnchor;
        if (anchors[wanted]) {
            anchorSelect.value = wanted;
        } else if (anchorSelect.firstChild) {
            anchorSelect.value = anchorSelect.firstChild.value;
        }

        updatePlacementPreview();
    }

    function updatePlacementPreview() {
        var pageSelect = document.getElementById('banner_page');
        var zoneSelect = document.getElementById('banner_zone');
        var anchorSelect = document.getElementById('banner_anchor');
        var textEl = document.getElementById('placement-preview-text');
        if (!pageSelect || !anchorSelect || !textEl) return;

        var pageLabel = pagesConfig[pageSelect.value] ? pagesConfig[pageSelect.value].label : pageSelect.value;
        var anchors = (pagesConfig[pageSelect.value] && pagesConfig[pageSelect.value].anchors) || {};
        var anchorLabel = anchors[anchorSelect.value] ? anchors[anchorSelect.value].label : anchorSelect.value;
        var zoneLabel = zoneLabels[zoneSelect.value] || zoneSelect.value;

        textEl.textContent = 'This banner will appear on: ' + pageLabel + ' → ' + anchorLabel + ' (' + zoneLabel + ').';
    }

    function toggleLayoutFields() {
        var layoutSelect = document.getElementById('layout');
        var layout = layoutSelect ? layoutSelect.value : 'full_width';
        var isTextOnly = layout === 'text_only';
        var isImageOnly = layout === 'image_only';
        var needsImage = imageLayouts.indexOf(layout) !== -1;

        function toggle(id, show) {
            var el = document.getElementById(id);
            if (el) el.style.display = show ? '' : 'none';
        }

        toggle('card-images', !isTextOnly);
        toggle('card-button', !isImageOnly);
        toggle('wrap-image-link', isImageOnly);
        toggle('wrap-text-align', !isImageOnly);
        toggle('wrap-vertical-align', !isImageOnly);
        toggle('wrap-bg-color', !isImageOnly);
        toggle('wrap-image-position', layout === 'split');

        var titleInput = document.getElementById('title');
        var titleStar = document.getElementById('title-required-star');
        if (titleInput) {
            if (isImageOnly) { titleInput.removeAttribute('required'); }
            else { titleInput.setAttribute('required', 'required'); }
        }
        if (titleStar) titleStar.style.display = isImageOnly ? 'none' : '';

        var imageInput = document.getElementById('image');
        if (imageInput) {
            if (needsImage && !hasExistingImage) { imageInput.setAttribute('required', 'required'); }
            else { imageInput.removeAttribute('required'); }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var pageSelect = document.getElementById('banner_page');
        var zoneSelect = document.getElementById('banner_zone');
        var anchorSelect = document.getElementById('banner_anchor');
        var layoutSelect = document.getElementById('layout');

        // If the initially saved zone has no anchors for the page (edge case), fall back to first available zone.
        if (pageSelect && zoneSelect && Object.keys(anchorsForZone(pageSelect.value, zoneSelect.value)).length === 0) {
            var pageAnchors = (pagesConfig[pageSelect.value] && pagesConfig[pageSelect.value].anchors) || {};
            var firstKey = Object.keys(pageAnchors)[0];
            if (firstKey) zoneSelect.value = pageAnchors[firstKey].zone;
        }

        populateAnchors();
        toggleLayoutFields();

        if (pageSelect) pageSelect.addEventListener('change', function () {
            // Keep the same zone if it still has sections on the new page, otherwise reset via populate.
            populateAnchors();
        });
        if (zoneSelect) zoneSelect.addEventListener('change', populateAnchors);
        if (anchorSelect) anchorSelect.addEventListener('change', updatePlacementPreview);
        if (layoutSelect) layoutSelect.addEventListener('change', toggleLayoutFields);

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

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            var removing = form.querySelector('input[name="remove_image"]:checked, input[name="remove_mobile_image"]:checked');
            var fileInput = form.querySelector('input[type="file"][name="image"], input[type="file"][name="mobile_image"]');
            var replacing = fileInput && fileInput.files && fileInput.files.length;
            if (removing || replacing) {
                if (!window.confirm('This will remove or replace the current image. Files still used by other sections are kept. Continue?')) {
                    e.preventDefault();
                }
            }
        });
    });
});
</script>

