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
                                                <span class="text-muted">Page: {{ config('banner_placements.pages.' . ($section->page ?? 'home') . '.label', $section->page ?? 'home') }} &middot; Section key: {{ $section->section_key }}</span>
                                            </div>
                                            <div class="card-body">
                                                @php
                                                    $showPoints = ($section->page === 'home' && $section->section_key === 'experience')
                                                        || ($section->page === 'about' && $section->section_key === 'pillars')
                                                        || ($section->page === 'careers' && $section->section_key === 'hero')
                                                        || ($section->page === 'product' && $section->section_key === 'badges');
                                                    $imageSections = ['home:welcome', 'home:products', 'about:hero', 'about:founders', 'services:hero', 'products:hero', 'product_categories:hero', 'gallery:hero', 'careers:hero', 'career_single:hero', 'contact:hero'];
                                                    $showImage = in_array(($section->page ?? 'home') . ':' . $section->section_key, $imageSections, true);
                                                    $defaultBgOpacity = $section->page === 'career_single' ? 45 : 35;
                                                    $sectionId = ($section->page ?? 'home') . ':' . $section->section_key;
                                                    $showTitle = $sectionId !== 'about:hero';
                                                    $showSubtitle = !in_array($sectionId, ['home:welcome', 'home:experience', 'gallery:cta', 'contact:hero', 'contact:form', 'careers:listings', 'services:hero', 'service_categories:hero', 'products:hero', 'product_categories:hero', 'product:about', 'product:related', 'career_single:apply'], true);
                                                    $showContent = in_array($sectionId, ['home:welcome', 'home:products', 'home:experience', 'gallery:cta', 'product:about', 'about:hero', 'about:founders'], true);
                                                @endphp
                                                <div class="form-group">
                                                    <label>Eyebrow (small heading above the title)</label>
                                                    <input type="text" class="form-control" name="eyebrow" value="{{ old('eyebrow', $section->eyebrow) }}" maxlength="255">
                                                    <span class="text-danger">{{ $errors->first('eyebrow') }}</span>
                                                </div>

                                                @if($showTitle)
                                                <div class="form-group">
                                                    <label>Title</label>
                                                    <input type="text" class="form-control" name="title" value="{{ old('title', $section->title) }}" maxlength="255">
                                                    <small class="form-text text-muted">Services: the last word is shown emphasized. Experience: the first sentence is plain and the rest is emphasized.</small>
                                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                                </div>
                                                @endif

                                                @if($showSubtitle)
                                                <div class="form-group">
                                                    <label>Subtitle / small text (this section's supporting line)</label>
                                                    @if($section->page === 'about' && in_array($section->section_key, ['hero', 'founders'], true))
                                                        <textarea class="form-control ckeditor" id="editor-subtitle" name="subtitle" rows="3">{{ old('subtitle', $section->subtitle) }}</textarea>
                                                    @else
                                                        <input type="text" class="form-control" name="subtitle" value="{{ old('subtitle', $section->subtitle) }}" maxlength="255">
                                                    @endif
                                                    <span class="text-danger">{{ $errors->first('subtitle') }}</span>
                                                </div>
                                                @endif

                                                @if($showContent)
                                                <div class="form-group">
                                                    <label>Description / Content</label>
                                                    <textarea class="form-control ckeditor" id="editor" name="content" rows="6">{{ old('content', $section->content) }}</textarea>
                                                    <span class="text-danger">{{ $errors->first('content') }}</span>
                                                </div>
                                                @endif

                                                @if($showPoints)
                                                <div class="form-group">
                                                    <label>List points (one per line: Title | Text)</label>
                                                    <textarea class="form-control" name="points_text" rows="4" placeholder="Personal attention | We take time to understand what you are looking for.">{{ old('points_text', collect($section->settings['points'] ?? [])->map(function ($p) { return ($p['title'] ?? '') . ' | ' . ($p['text'] ?? ''); })->implode("\n")) }}</textarea>
                                                    <span class="text-danger">{{ $errors->first('points_text') }}</span>
                                                </div>
                                                @endif

                                                @if($showImage)
                                                <div class="form-group">
                                                    <label>Section Image</label>
                                                    @if($section->imageUrl())
                                                        <div class="media-preview-wrap mb-2">
                                                            <img src="{{ $section->imageUrl() }}" alt="{{ $section->label }}" style="max-width:320px;border-radius:8px;">
                                                            <button type="button" class="media-remove-btn" data-entity="homepage-section" data-id="{{ $section->id }}" data-field="image" aria-label="Remove image" title="Remove image">&times;</button>
                                                        </div>
                                                    @endif
                                                    <input type="file" class="form-control" name="image" accept="image/*">
                                                    <small class="form-text text-muted">Uploading a new image replaces the current one. Use the &times; on the preview to remove it.</small>
                                                    <span class="text-danger">{{ $errors->first('image') }}</span>
                                                </div>

                                                <div class="form-group">
                                                    <label>Background Overlay Opacity: <span id="bgOpacityValue">{{ old('bg_opacity', $section->settings['bg_opacity'] ?? $defaultBgOpacity) }}%</span></label>
                                                    <input type="range" class="form-control-range" name="bg_opacity" min="0" max="100" step="5" value="{{ old('bg_opacity', $section->settings['bg_opacity'] ?? $defaultBgOpacity) }}" oninput="document.getElementById('bgOpacityValue').textContent = this.value + '%'">
                                                    <small class="form-text text-muted">0% = photo fully clear, 100% = photo hidden behind solid tint. Only applies when a background image is set.</small>
                                                    <span class="text-danger">{{ $errors->first('bg_opacity') }}</span>
                                                </div>
                                                @endif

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
@endsection
