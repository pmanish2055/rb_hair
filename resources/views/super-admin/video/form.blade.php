<div class="main-body">
    <div class="page-wrapper">
        <div class="row">
            <div class="col-sm-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Video Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Video Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($video->title) ? $video->title : '') }}" placeholder="e.g. Balayage Transformation Reel" required>
                            <span class="text-danger">{{ $errors->first('title') }}</span>
                        </div>

                        <div class="form-group mb-0">
                            <label>Description <small class="text-muted">(optional, shown under the video)</small></label>
                            <textarea class="form-control" name="description" id="description" rows="3" maxlength="1000" placeholder="Short caption for this video...">{{ old('description', isset($video->description) ? $video->description : '') }}</textarea>
                            <span class="text-danger">{{ $errors->first('description') }}</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5>Video Source</h5>
                        <small class="text-muted d-block mt-1">Post the video on your social media, then paste its link here — or upload the video file directly. It will play on the homepage video section.</small>
                    </div>
                    <div class="card-body">
                        @php
                            $selectedSource = old('source_type', isset($video->source_type) ? $video->source_type : 'instagram');
                        @endphp
                        <div class="form-group">
                            <label for="source_type">Where is this video?</label>
                            <select class="form-control" id="source_type" name="source_type" required>
                                @foreach(\App\Models\Model\SuperAdmin\Video\Video::sourceTypeOptions() as $value => $label)
                                    <option value="{{ $value }}" {{ $selectedSource == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger">{{ $errors->first('source_type') }}</span>
                        </div>

                        <div id="video-file-fields" style="display: {{ $selectedSource === 'file' ? 'block' : 'none' }};">
                            <div class="form-group">
                                <label>Upload Video File</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="video" name="video" accept="video/mp4,video/webm,video/ogg,video/quicktime">
                                    <label class="custom-file-label" for="video">Choose video file...</label>
                                    <div class="invalid-feedback">Please select a valid video.</div>
                                </div>
                                <small class="form-text text-muted">MP4 (H.264) recommended, under 50MB. Large videos are better posted on social media and linked above instead — the website will stream them smoothly.</small>
                                <span class="text-danger">{{ $errors->first('video') }}</span>
                            </div>

                            @if(isset($video->video_file) && $video->video_file)
                                <div class="form-group">
                                    <label>Current Video</label>
                                    <div style="max-width: 420px;">
                                        <video controls muted playsinline preload="metadata" style="width:100%; max-height:240px; border-radius:8px; background:#000;">
                                            <source src="{{ asset('uploads/Video/video/'.$video->video_file) }}">
                                            Your browser does not support the video tag.
                                        </video>
                                        <p class="small text-muted mt-2 mb-1"><i class="fas fa-file-video"></i> {{ $video->video_file }}</p>
                                    </div>
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" class="custom-control-input" id="remove_video" name="remove_video" value="1" {{ old('remove_video') ? 'checked' : '' }}>
                                        <label class="custom-control-label text-danger" for="remove_video">Remove current video file</label>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div id="video-url-fields" style="display: {{ $selectedSource === 'file' ? 'none' : 'block' }};">
                            <div class="form-group">
                                <label id="video-url-label">Video Link</label>
                                <input type="url" class="form-control" name="video_url" id="video_url" value="{{ old('video_url', isset($video->video_url) ? $video->video_url : '') }}" placeholder="Paste the video link here...">
                                <small class="form-text text-muted" id="video-url-help"></small>
                                <span class="text-danger">{{ $errors->first('video_url') }}</span>
                            </div>

                            <div id="video-preview-box" class="alert alert-light border" style="display:none;">
                                <strong><i class="fas fa-play-circle"></i> Link looks good.</strong>
                                <span class="text-muted" id="video-preview-text"></span>
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label>“Watch on platform” Link <small class="text-muted">(optional)</small></label>
                            <input type="url" class="form-control" name="external_url" id="external_url" value="{{ old('external_url', isset($video->external_url) ? $video->external_url : '') }}" placeholder="https://...">
                            <small class="form-text text-muted">Optional. If blank, the video link above is used for the “Watch on …” button.</small>
                            <span class="text-danger">{{ $errors->first('external_url') }}</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5>Cover Image (Thumbnail)</h5>
                        <small class="text-muted d-block mt-1">This is the poster shown on the homepage before the video plays.</small>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Upload Cover Image <small class="text-muted">(optional)</small></label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                <label class="custom-file-label" for="thumbnail">Choose cover image...</label>
                                <div class="invalid-feedback">Please select a valid image.</div>
                            </div>
                            <small class="form-text text-muted">Recommended: portrait cover image (4:5), at least 900x1125 — this matches the large thumbnail on the homepage. YouTube covers are filled automatically when left empty — for Instagram, TikTok and uploaded files, adding a cover makes the section look its best.</small>
                            <span class="text-danger">{{ $errors->first('thumbnail') }}</span>
                        </div>

                        @if(isset($video->thumbnail) && $video->thumbnail)
                            <div class="form-group mb-0">
                                <label>Current Cover</label>
                                <div style="max-width: 180px;">
                                    <img class="img-thumbnail" src="{{ asset('uploads/Video/thumbnail/'.$video->thumbnail) }}" alt="Current video cover" style="width:100%;">
                                </div>
                                <div class="custom-control custom-checkbox mt-2">
                                    <input type="checkbox" class="custom-control-input" id="remove_thumbnail" name="remove_thumbnail" value="1" {{ old('remove_thumbnail') ? 'checked' : '' }}>
                                    <label class="custom-control-label text-danger" for="remove_thumbnail">Remove current cover image</label>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Publish Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="active" {{ old('status', isset($video->status) ? $video->status : 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="in_active" {{ old('status', isset($video->status) ? $video->status : '') == 'in_active' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <small class="form-text text-muted">Only active videos appear on the homepage.</small>
                            <span class="text-danger">{{ $errors->first('status') }}</span>
                        </div>

                        <div class="alert alert-light border mb-3">
                            <small class="text-muted">
                                <strong class="text-dark">Display order:</strong> drag rows in the Videos list to reorder. New videos are added at the end.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-success"><i class="fas fa-paper-plane"></i> Submit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var helpTexts = {
        youtube: {
            label: 'YouTube Video Link',
            placeholder: 'https://www.youtube.com/watch?v=...',
            help: 'Paste a normal YouTube link or a Shorts link (youtube.com/shorts/...). The video will play right on this website.'
        },
        instagram: {
            label: 'Instagram Reel / Post Link',
            placeholder: 'https://www.instagram.com/reel/.../',
            help: 'On Instagram, open the Reel, tap Share → Copy link, then paste it here.'
        },
        tiktok: {
            label: 'TikTok Video Link',
            placeholder: 'https://www.tiktok.com/@username/video/...',
            help: 'Paste the full TikTok video link from your browser address bar (links starting with vm.tiktok.com may not embed — open the video first, then copy the full URL).'
        },
        facebook: {
            label: 'Facebook Video / Reel Link',
            placeholder: 'https://www.facebook.com/.../videos/...',
            help: 'Paste the public Facebook video or Reel link. Make sure the post is set to Public so it can play on the website.'
        },
        url: {
            label: 'Direct Video Link',
            placeholder: 'https://example.com/video.mp4',
            help: 'Paste a direct link to an MP4/WebM video file hosted elsewhere.'
        }
    };

    function toggleVideoSourceFields() {
        var select = document.getElementById('source_type');
        var type = select ? select.value : 'instagram';
        var fileFields = document.getElementById('video-file-fields');
        var urlFields = document.getElementById('video-url-fields');
        var urlLabel = document.getElementById('video-url-label');
        var urlInput = document.getElementById('video_url');
        var urlHelp = document.getElementById('video-url-help');
        var hasExistingFile = {{ (isset($video->video_file) && $video->video_file) ? 'true' : 'false' }};

        if (fileFields) fileFields.style.display = (type === 'file') ? 'block' : 'none';
        if (urlFields) urlFields.style.display = (type === 'file') ? 'none' : 'block';

        if (helpTexts[type]) {
            if (urlLabel) urlLabel.textContent = helpTexts[type].label;
            if (urlInput) urlInput.placeholder = helpTexts[type].placeholder;
            if (urlHelp) urlHelp.textContent = helpTexts[type].help;
        }

        var videoInput = document.getElementById('video');
        if (videoInput) {
            if (type === 'file' && !hasExistingFile) { videoInput.setAttribute('required', 'required'); }
            else { videoInput.removeAttribute('required'); }
        }
        if (urlInput) {
            if (type !== 'file') { urlInput.setAttribute('required', 'required'); }
            else { urlInput.removeAttribute('required'); }
        }

        updatePreview();
    }

    function updatePreview() {
        var select = document.getElementById('source_type');
        var input = document.getElementById('video_url');
        var box = document.getElementById('video-preview-box');
        var text = document.getElementById('video-preview-text');
        if (!box || !input || !select || select.value === 'file' || !input.value) {
            if (box) box.style.display = 'none';
            return;
        }

        var labels = {
            youtube: 'This YouTube video will play in a popup on the homepage.',
            instagram: 'This Instagram video will play in a popup on the homepage.',
            tiktok: 'This TikTok video will play in a popup on the homepage.',
            facebook: 'This Facebook video will play in a popup on the homepage.',
            url: 'This video file link will play in a popup on the homepage.'
        };
        if (text) text.textContent = labels[select.value] || '';
        box.style.display = 'block';
    }

    document.addEventListener('DOMContentLoaded', function () {
        var select = document.getElementById('source_type');
        if (select) select.addEventListener('change', toggleVideoSourceFields);

        var urlInput = document.getElementById('video_url');
        if (urlInput) urlInput.addEventListener('input', updatePreview);

        toggleVideoSourceFields();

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
