@extends('layouts.super-admin.layouts')
@section('content')
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="page-header">
                        <div class="page-block">
                            <div class="row align-items-center">
                                <div class="col-md-12">
                                    <div class="page-header-title">
                                        <h5 class="m-b-10">Edit Homepage Section</h5>
                                    </div>
                                    <div class="button-card text-right">
                                        <a href="{{ route('homepage-section.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Homepage Sections
                                        </a>
                                    </div>
                                    <ul class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}"><i class="feather icon-home"></i></a></li>
                                        <li class="breadcrumb-item"><a href="{{route('superadmin.dashboard')}}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="{{ route('homepage-section.index') }}">Homepage Management</a></li>
                                        <li class="breadcrumb-item"><a href="javascript:">Edit {{ $section->label }}</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="main-body">
                        <div class="page-wrapper">
                            <div class="row">
                                <div class="col-sm-8">
                                    <form method="post" action="{{ route('homepage-section.update', $section->id) }}" enctype="multipart/form-data" autocomplete="off">
                                        {!! csrf_field() !!}
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>{{ $section->label }}</h5>
                                                <span class="text-muted">Section key: {{ $section->section_key }}</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <label>Eyebrow (small heading above the title)</label>
                                                    <input type="text" class="form-control" name="eyebrow" value="{{ old('eyebrow', $section->eyebrow) }}" maxlength="255">
                                                    <span class="text-danger">{{ $errors->first('eyebrow') }}</span>
                                                </div>

                                                <div class="form-group">
                                                    <label>Title</label>
                                                    <input type="text" class="form-control" name="title" value="{{ old('title', $section->title) }}" maxlength="255">
                                                    <small class="form-text text-muted">Services: the last word is shown emphasized. Experience: the first sentence is plain and the rest is emphasized.</small>
                                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                                </div>

                                                <div class="form-group">
                                                    <label>Subtitle / small text (this section's supporting line)</label>
                                                    <input type="text" class="form-control" name="subtitle" value="{{ old('subtitle', $section->subtitle) }}" maxlength="255">
                                                    <span class="text-danger">{{ $errors->first('subtitle') }}</span>
                                                </div>

                                                <div class="form-group">
                                                    <label>Description / Content</label>
                                                    <textarea class="form-control" name="content" rows="6">{{ old('content', $section->content) }}</textarea>
                                                    <span class="text-danger">{{ $errors->first('content') }}</span>
                                                </div>

                                                <div class="form-group">
                                                    <label>Experience points (Experience section only)</label>
                                                    <textarea class="form-control" name="points_text" rows="4" placeholder="Personal attention | We take time to understand what you are looking for.">{{ old('points_text', collect($section->settings['points'] ?? [])->map(function ($p) { return ($p['title'] ?? '') . ' | ' . ($p['text'] ?? ''); })->implode("\n")) }}</textarea>
                                                    <small class="form-text text-muted">One point per line in the format: <strong>Title | Text</strong>. Leave empty for other sections.</small>
                                                    <span class="text-danger">{{ $errors->first('points_text') }}</span>
                                                </div>

                                                <div class="form-group">
                                                    <label>Section Image</label>
                                                    @if($section->imageUrl())
                                                        <div class="mb-2">
                                                            <img src="{{ $section->imageUrl() }}" alt="{{ $section->label }}" style="max-width:320px;border-radius:8px;">
                                                        </div>
                                                    @endif
                                                    <input type="file" class="form-control" name="image" accept="image/*">
                                                    <small class="form-text text-muted">Uploading a new image replaces the current one.</small>
                                                    @if($section->image)
                                                        <div class="form-check mt-2">
                                                            <input type="checkbox" class="form-check-input" name="remove_image" value="1" id="remove_image">
                                                            <label class="form-check-label" for="remove_image">Remove current image</label>
                                                        </div>
                                                    @endif
                                                    <span class="text-danger">{{ $errors->first('image') }}</span>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Button Text</label>
                                                            <input type="text" class="form-control" name="button_text" value="{{ old('button_text', $section->button_text) }}" maxlength="100">
                                                            <span class="text-danger">{{ $errors->first('button_text') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Button Link (URL or path, e.g. /about)</label>
                                                            <input type="text" class="form-control" name="button_link" value="{{ old('button_link', $section->button_link) }}" maxlength="255">
                                                            <span class="text-danger">{{ $errors->first('button_link') }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Second Button Text (optional)</label>
                                                            <input type="text" class="form-control" name="button2_text" value="{{ old('button2_text', $section->button2_text) }}" maxlength="100">
                                                            <span class="text-danger">{{ $errors->first('button2_text') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Second Button Link (optional)</label>
                                                            <input type="text" class="form-control" name="button2_link" value="{{ old('button2_link', $section->button2_link) }}" maxlength="255">
                                                            <span class="text-danger">{{ $errors->first('button2_link') }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Status</label>
                                                            <select class="form-control" name="status" required>
                                                                <option value="active" {{ old('status', $section->status) == 'active' ? 'selected' : '' }}>Active (visible on homepage)</option>
                                                                <option value="in_active" {{ old('status', $section->status) == 'in_active' ? 'selected' : '' }}>Hidden (not shown on homepage)</option>
                                                            </select>
                                                            <span class="text-danger">{{ $errors->first('status') }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>Display Order</label>
                                                            <input type="number" min="0" step="1" class="form-control" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}">
                                                            <span class="text-danger">{{ $errors->first('sort_order') }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Changes</button>
                                                <a href="{{ route('homepage-section.index') }}" class="btn btn-secondary">Cancel</a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

@endsection
