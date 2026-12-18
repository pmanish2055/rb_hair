<div class="main-body">
    <div class="page-wrapper">
        @php
            $heroSettings = array_replace_recursive(
                \App\Models\Model\SuperAdmin\Banner\Banner::heroSettingsDefaults(),
                old('hero_settings', isset($banner) ? ($banner->hero_settings ?: []) : [])
            );
            $oldHeroFacts = old('hero_facts', null);
            $heroFacts = $oldHeroFacts !== null
                ? $oldHeroFacts
                : (isset($banner) && is_array($banner->hero_facts) ? $banner->hero_facts : []);
            if (old('hero_facts_present', null) === null && !$heroFacts && isset($banner->content) && preg_match_all('/<li\b[^>]*>(.*?)<\/li>/is', (string) $banner->content, $legacyFacts)) {
                $heroFacts = array_values(array_filter(array_map(function ($fact) {
                    return trim(html_entity_decode(strip_tags($fact), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                }, $legacyFacts[1])));
            }
            $oldHeroContent = old('content', null);
            $heroContentValue = $oldHeroContent !== null ? $oldHeroContent : (isset($banner->content) ? $banner->content : '');
            if ($oldHeroContent === null && isset($banner->content) && $heroFacts && preg_match('/<li\b/i', (string) $banner->content)) {
                $heroContentValue = preg_replace('/<li\b[^>]*>.*?<\/li>/is', '', $heroContentValue);
                $heroContentValue = preg_replace('/<\/?(ul|ol)\b[^>]*>/i', '', $heroContentValue);
            }
            $heroTitleFields = [
                'font_family' => ['Font Family', 'text'],
                'font_size_desktop' => ['Desktop Font Size (px)', 'number'],
                'font_size_tablet' => ['Tablet Font Size (px)', 'number'],
                'font_size_mobile' => ['Mobile Font Size (px)', 'number'],
                'font_weight' => ['Font Weight', 'number'],
                'line_height' => ['Line Height', 'number'],
                'letter_spacing' => ['Letter Spacing (px)', 'number'],
                'color' => ['Text Color', 'color'],
                'highlight_color' => ['Highlight Text Color', 'color'],
                'highlight_font_family' => ['Highlight Font Family', 'text'],
                'highlight_weight' => ['Highlight Font Weight', 'number'],
                'max_width' => ['Maximum Title Width (px)', 'number'],
                'margin_bottom' => ['Title Margin Bottom (px)', 'number'],
            ];
            $heroLayoutFields = [
                'section_height_desktop' => ['Desktop Section Height (px)', 'number'],
                'section_height_tablet' => ['Tablet Section Height (px)', 'number'],
                'section_height_mobile' => ['Mobile Section Height (px)', 'number'],
                'min_height' => ['Minimum Height (px)', 'number'],
                'max_content_width' => ['Maximum Content Width (px)', 'number'],
                'content_width_desktop' => ['Desktop Content Width (%)', 'number'],
                'content_width_tablet' => ['Tablet Content Width (%)', 'number'],
                'content_width_mobile' => ['Mobile Content Width (%)', 'number'],
                'overlay_opacity' => ['Overlay Opacity (%)', 'number'],
                'border_radius' => ['Border Radius (px)', 'number'],
            ];
            $heroButtonFields = [
                'border_width' => ['Border Width (px)', 'number'],
                'radius' => ['Border Radius (px)', 'number'],
                'font_size' => ['Font Size (px)', 'number'],
                'font_weight' => ['Font Weight', 'number'],
                'padding_y' => ['Vertical Padding (px)', 'number'],
                'padding_x' => ['Horizontal Padding (px)', 'number'],
                'background' => ['Background Color', 'color'],
                'text' => ['Text Color', 'color'],
                'border' => ['Border Color', 'color'],
                'hover_background' => ['Hover Background', 'color'],
                'hover_text' => ['Hover Text Color', 'color'],
            ];
        @endphp
        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Unable to save this hero slide. Please correct the following:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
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
                                    <label>Subtitle / Small Heading</label>
                                    <input type="text" class="form-control" name="subtitle" id="hero-subtitle" value="{{ old('subtitle', isset($banner->subtitle) ? $banner->subtitle : '') }}" maxlength="255" data-hero-copy="subtitle">
                                </div>
                                <div class="form-group">
                                    <label>Highlight Phrase</label>
                                    <input type="text" class="form-control" name="highlight_text" id="hero-highlight" value="{{ old('highlight_text', isset($banner->highlight_text) ? $banner->highlight_text : '') }}" maxlength="255" placeholder="Exact words from the title to style">
                                    <small class="form-text text-muted">The first matching phrase in the title receives the highlight style above.</small>
                                </div>
                                <div class="form-group">
                                    <label>Additional Text / Small Label</label>
                                    <input type="text" class="form-control" name="additional_text" id="hero-additional" value="{{ old('additional_text', isset($banner->additional_text) ? $banner->additional_text : '') }}" maxlength="255" data-hero-copy="additional">
                                </div>

                                <div class="form-group">
                                    <label for="content">Description / Content <small class="text-muted">(optional)</small></label>
                                    <textarea name="content" id="editor" rows="8" class="form-control" placeholder="Enter banner content (optional)...">{{ $heroContentValue }}</textarea>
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
                                    <input type="text" class="form-control" id="hero-button-primary-text" name="button_text" value="{{ $btn1TextVal }}" placeholder="e.g. Book Appointment">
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
                                    <input type="text" class="form-control" id="hero-button-secondary-text" name="button2_text" value="{{ $btn2TextVal }}" placeholder="e.g. Explore Services">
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
                        <h5>Title Design</h5>
                        <small class="text-muted">Highlight a phrase by entering it as plain text; no HTML is needed.</small>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($heroTitleFields as $field => $definition)
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ $definition[0] }}</label>
                                        @if(in_array($field, ['font_weight', 'highlight_weight']))
                                            <select class="form-control" name="hero_settings[title][{{ $field }}]" data-preview-setting="title.{{ $field }}">
                                                @foreach([300, 400, 500, 600, 700, 800, 900] as $weight)
                                                    <option value="{{ $weight }}" {{ (string) data_get($heroSettings, 'title.' . $field) === (string) $weight ? 'selected' : '' }}>{{ $weight }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input
                                                type="{{ $definition[1] }}"
                                                @if($definition[1] === 'number') step="{{ $field === 'line_height' ? '0.05' : '1' }}" @endif
                                                class="form-control"
                                                name="hero_settings[title][{{ $field }}]"
                                                value="{{ data_get($heroSettings, 'title.' . $field) }}"
                                                data-preview-setting="title.{{ $field }}"
                                            >
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Highlight Font Style</label>
                                    <select class="form-control" name="hero_settings[title][highlight_style]" data-preview-setting="title.highlight_style">
                                        <option value="normal" {{ data_get($heroSettings, 'title.highlight_style') === 'normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="italic" {{ data_get($heroSettings, 'title.highlight_style') === 'italic' ? 'selected' : '' }}>Italic</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Text Transform</label>
                                    <select class="form-control" name="hero_settings[title][transform]" data-preview-setting="title.transform">
                                        @foreach(['none' => 'None', 'uppercase' => 'Uppercase', 'lowercase' => 'Lowercase', 'capitalize' => 'Capitalize'] as $value => $label)
                                            <option value="{{ $value }}" {{ data_get($heroSettings, 'title.transform') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5>Layout, Background &amp; Responsive Alignment</h5></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Layout</label>
                                    <select class="form-control" name="hero_settings[layout][mode]" data-preview-setting="layout.mode">
                                        <option value="full" {{ data_get($heroSettings, 'layout.mode') === 'full' ? 'selected' : '' }}>Full Width</option>
                                        <option value="boxed" {{ data_get($heroSettings, 'layout.mode') === 'boxed' ? 'selected' : '' }}>Boxed Content</option>
                                        <option value="split" {{ data_get($heroSettings, 'layout.mode') === 'split' ? 'selected' : '' }}>Split Layout</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Background Image Size</label>
                                    <select class="form-control" name="hero_settings[layout][background_size]" data-preview-setting="layout.background_size">
                                        @foreach(['cover' => 'Cover', 'contain' => 'Contain', 'auto' => 'Original'] as $value => $label)
                                            <option value="{{ $value }}" {{ data_get($heroSettings, 'layout.background_size') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @foreach(['background_color' => 'Background Color', 'overlay_color' => 'Overlay Color'] as $field => $label)
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ $label }}</label>
                                        <input type="color" class="form-control" name="hero_settings[layout][{{ $field }}]" value="{{ data_get($heroSettings, 'layout.' . $field) }}" data-preview-setting="layout.{{ $field }}">
                                    </div>
                                </div>
                            @endforeach
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Mobile Button Layout</label>
                                    <select class="form-control" name="hero_settings[layout][mobile_button_layout]" data-preview-setting="layout.mobile_button_layout">
                                        <option value="vertical" {{ data_get($heroSettings, 'layout.mobile_button_layout') === 'vertical' ? 'selected' : '' }}>Vertical</option>
                                        <option value="horizontal" {{ data_get($heroSettings, 'layout.mobile_button_layout') === 'horizontal' ? 'selected' : '' }}>Horizontal</option>
                                    </select>
                                </div>
                            </div>
                            @foreach($heroLayoutFields as $field => $definition)
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>{{ $definition[0] }}</label>
                                        <input type="{{ $definition[1] }}" step="1" class="form-control" name="hero_settings[layout][{{ $field }}]" value="{{ data_get($heroSettings, 'layout.' . $field) }}" data-preview-setting="layout.{{ $field }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @foreach(['desktop' => 'Desktop', 'tablet' => 'Tablet', 'mobile' => 'Mobile'] as $device => $label)
                            <div class="border rounded p-3 mb-3">
                                <h6>{{ $label }} Alignment &amp; Spacing</h6>
                                <div class="row">
                                    @foreach(['horizontal' => ['Content Position', ['left' => 'Left Side', 'center' => 'Center', 'right' => 'Right']], 'vertical' => ['Vertical Alignment', ['top' => 'Top', 'center' => 'Center', 'bottom' => 'Bottom']], 'text' => ['Text Alignment', ['left' => 'Left', 'center' => 'Center', 'right' => 'Right']]] as $align => $options)
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>{{ $options[0] }}</label>
                                                <select class="form-control" name="hero_settings[alignment][{{ $device }}_{{ $align }}]" data-preview-setting="alignment.{{ $device }}_{{ $align }}">
                                                    @foreach($options[1] as $value => $optionLabel)
                                                        <option value="{{ $value }}" {{ data_get($heroSettings, 'alignment.' . $device . '_' . $align) === $value ? 'selected' : '' }}>{{ $optionLabel }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    @endforeach
                                    @foreach(['padding_top' => 'Top Spacing (px)', 'padding_bottom' => 'Bottom Spacing (px)', 'padding_left' => 'Left Spacing (px)', 'padding_right' => 'Right Spacing (px)'] as $field => $spacingLabel)
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>{{ $spacingLabel }}</label>
                                                <input type="number" min="0" max="300" class="form-control" name="hero_settings[layout][{{ $field }}_{{ $device }}]" value="{{ data_get($heroSettings, 'layout.' . $field . '_' . $device) }}" data-preview-setting="layout.{{ $field }}_{{ $device }}">
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Background Image Position</label>
                                            <select class="form-control" name="hero_settings[layout][background_position_{{ $device }}]" data-preview-setting="layout.background_position_{{ $device }}">
                                                @foreach(['center center' => 'Center', 'center 42%' => 'Center (42%)', 'center top' => 'Top Center', 'center bottom' => 'Bottom Center', 'left center' => 'Left Center', 'right center' => 'Right Center', 'left top' => 'Top Left', 'right top' => 'Top Right'] as $value => $optionLabel)
                                                    <option value="{{ $value }}" {{ data_get($heroSettings, 'layout.background_position_' . $device) === $value ? 'selected' : '' }}>{{ $optionLabel }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5>Button Design</h5></div>
                    <div class="card-body">
                        @foreach(['primary' => 'Primary Button', 'secondary' => 'Secondary Button'] as $button => $buttonLabel)
                            <div class="border rounded p-3 mb-3">
                                <h6>{{ $buttonLabel }}</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Style</label>
                                            <select class="form-control" name="hero_settings[buttons][{{ $button }}][style]" data-preview-setting="buttons.{{ $button }}.style">
                                                @foreach(['solid' => 'Solid', 'outline' => 'Outline', 'minimal' => 'Minimal / Text Link'] as $value => $label)
                                                    <option value="{{ $value }}" {{ data_get($heroSettings, 'buttons.' . $button . '.style') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Visibility</label>
                                            <select class="form-control" name="hero_settings[buttons][{{ $button }}][visible]" data-preview-setting="buttons.{{ $button }}.visible">
                                                <option value="1" {{ filter_var(data_get($heroSettings, 'buttons.' . $button . '.visible'), FILTER_VALIDATE_BOOLEAN) ? 'selected' : '' }}>Visible</option>
                                                <option value="0" {{ !filter_var(data_get($heroSettings, 'buttons.' . $button . '.visible'), FILTER_VALIDATE_BOOLEAN) ? 'selected' : '' }}>Hidden</option>
                                            </select>
                                        </div>
                                    </div>
                                    @foreach($heroButtonFields as $field => $definition)
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>{{ $definition[0] }}</label>
                                                @if($field === 'font_weight')
                                                    <select class="form-control" name="hero_settings[buttons][{{ $button }}][{{ $field }}]" data-preview-setting="buttons.{{ $button }}.{{ $field }}">
                                                        @foreach([300, 400, 500, 600, 700, 800, 900] as $weight)
                                                            <option value="{{ $weight }}" {{ (string) data_get($heroSettings, 'buttons.' . $button . '.' . $field) === (string) $weight ? 'selected' : '' }}>{{ $weight }}</option>
                                                        @endforeach
                                                    </select>
                                                @else
                                                    <input type="{{ $definition[1] }}" step="1" class="form-control" name="hero_settings[buttons][{{ $button }}][{{ $field }}]" value="{{ data_get($heroSettings, 'buttons.' . $button . '.' . $field) }}" data-preview-setting="buttons.{{ $button }}.{{ $field }}">
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Live Preview</h5>
                            <small class="text-muted">Updates as you edit; preview changes are not saved until you save the slide.</small>
                        </div>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Preview device">
                            <button type="button" class="btn btn-outline-secondary hero-preview-device active" data-preview-device="desktop">Desktop</button>
                            <button type="button" class="btn btn-outline-secondary hero-preview-device" data-preview-device="tablet">Tablet</button>
                            <button type="button" class="btn btn-outline-secondary hero-preview-device" data-preview-device="mobile">Mobile</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="hero-live-preview" class="hero-preview-frame hero-preview-desktop">
                            <img id="hero-preview-image" class="hero-preview-image" src="{{ isset($banner->image) && $banner->image ? asset('uploads/Banner/' . $banner->image) : '' }}" alt="">
                            <div class="hero-preview-shade"></div>
                            <div class="hero-preview-copy">
                                <p class="hero-preview-additional" id="hero-preview-additional">A little note</p>
                                <p class="hero-preview-subtitle" id="hero-preview-subtitle">Your subtitle</p>
                                <h3 id="hero-preview-title">Your hero title</h3>
                                <p id="hero-preview-description">Your description will appear here.</p>
                                <ul id="hero-preview-facts"></ul>
                                <div class="hero-preview-actions">
                                    <span id="hero-preview-primary">Primary Button</span>
                                    <span id="hero-preview-secondary">Secondary Button</span>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-secondary mt-3" id="hero-reset-design">Reset Design to Defaults</button>
                    </div>
                </div>




            </div>

            <div class="col-sm-4">
                <div class="rd">

                    <div class="card-header">
                        <h5>Hero Media</h5>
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
                                <small class="form-text text-muted">Recommended: MP4 (H.264), landscape, under 20MB for best performance. </small>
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


                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><h5>Hero Facts / Features</h5><small class="text-muted">One feature per row. Use the arrows to change display order.</small></div>
                    <div class="card-body">
                        <input type="hidden" name="hero_facts_present" value="1">
                        <div id="hero-facts-list">
                            @forelse($heroFacts as $fact)
                                <div class="input-group mb-2 hero-fact-row">
                                    <input type="text" name="hero_facts[]" class="form-control" maxlength="120" value="{{ $fact }}" placeholder="e.g. Personalised colour consultations">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary hero-move-fact-up" aria-label="Move feature up">&uarr;</button>
                                        <button type="button" class="btn btn-outline-secondary hero-move-fact-down" aria-label="Move feature down">&darr;</button>
                                        <button type="button" class="btn btn-outline-danger hero-remove-fact" aria-label="Remove feature">&times;</button>
                                    </div>
                                </div>
                            @empty
                                <div class="input-group mb-2 hero-fact-row">
                                    <input type="text" name="hero_facts[]" class="form-control" maxlength="120" value="" placeholder="e.g. Personalised colour consultations">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary hero-move-fact-up" aria-label="Move feature up">&uarr;</button>
                                        <button type="button" class="btn btn-outline-secondary hero-move-fact-down" aria-label="Move feature down">&darr;</button>
                                        <button type="button" class="btn btn-outline-danger hero-remove-fact" aria-label="Remove feature">&times;</button>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        <button type="button" id="hero-add-fact" class="btn btn-outline-primary btn-sm">Add Feature</button>
                    </div>
                </div>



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
                                    <small class="form-text text-muted">Only active slides appear on the website. Duplicated slides start inactive; choose Active to publish them.</small>
                                </div>
                                <span class="text-danger">{{ $errors->first('status') }}</span>

                                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Changes</button>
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
<style>
    .hero-preview-frame {
        position: relative;
        display: flex;
        min-height: 300px;
        height: clamp(300px, var(--hero-height-desktop, 360px), 460px);
        overflow: hidden;
        align-items: var(--hero-align-desktop, center);
        justify-content: var(--hero-justify-desktop, flex-start);
        padding: var(--hero-content-padding-top-desktop, 32px) var(--hero-content-padding-right-desktop, 32px) var(--hero-content-padding-bottom-desktop, 32px) var(--hero-content-padding-left-desktop, 32px);
        border-radius: var(--hero-border-radius, 0);
        background-color: var(--hero-background-color, #25372d);
        color: #fff;
        transition: height .2s ease, max-width .2s ease;
    }

    .hero-preview-image,
    .hero-preview-shade {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }

    .hero-preview-image { object-fit: var(--hero-bg-size, cover); object-position: var(--hero-bg-position-desktop, center); }
    .hero-preview-shade { background: rgba(var(--hero-overlay-rgb, 10,30,21), var(--hero-overlay-opacity, .55)); }

    .hero-preview-frame.hero-preview-tablet {
        max-width: 720px;
        height: clamp(340px, var(--hero-height-tablet, 420px), 460px);
        margin: 0 auto;
        align-items: var(--hero-align-tablet, center);
        justify-content: var(--hero-justify-tablet, flex-start);
    }

    .hero-preview-tablet .hero-preview-image { object-position: var(--hero-bg-position-tablet, center); }

    .hero-preview-mobile .hero-preview-image {
        object-position: var(--hero-bg-position-mobile, center);
    }

    .hero-preview-frame.hero-preview-mobile {
        max-width: 390px;
        height: clamp(440px, var(--hero-height-mobile, 580px), 620px);
        margin: 0 auto;
        align-items: var(--hero-align-mobile, center);
        justify-content: var(--hero-justify-mobile, flex-start);
        background-position: var(--hero-bg-position-mobile, center);
    }

    .hero-preview-frame[data-layout="boxed"] {
        max-width: var(--hero-max-content-width, 720px);
        margin-right: auto;
        margin-left: auto;
    }

    .hero-preview-frame[data-layout="split"] .hero-preview-image,
    .hero-preview-frame[data-layout="split"] .hero-preview-shade {
        left: 48%;
        width: 52%;
    }

    .hero-preview-frame.hero-preview-mobile[data-layout="split"] .hero-preview-image,
    .hero-preview-frame.hero-preview-mobile[data-layout="split"] .hero-preview-shade {
        left: 0;
        width: 100%;
    }

    .hero-preview-copy {
        position: relative;
        z-index: 1;
        width: var(--hero-content-width-desktop, 65%);
        text-align: var(--hero-text-align-desktop, left);
    }

    .hero-preview-tablet .hero-preview-copy {
        width: var(--hero-content-width-tablet, 75%);
        text-align: var(--hero-text-align-tablet, left);
    }

    .hero-preview-mobile .hero-preview-copy {
        width: var(--hero-content-width-mobile, 100%);
        text-align: var(--hero-text-align-mobile, left);
    }

    .hero-preview-copy h3 {
        max-width: var(--hero-title-max-width, 760px);
        margin: 0 0 var(--hero-title-margin-bottom, 24px);
        color: var(--hero-title-color, #fff);
        font-family: var(--hero-title-font, Georgia, serif);
        font-size: var(--hero-title-size-desktop, 56px);
        font-weight: var(--hero-title-weight, 600);
        letter-spacing: var(--hero-title-letter-spacing, -1px);
        line-height: var(--hero-title-line-height, 1.05);
        text-transform: var(--hero-title-transform, none);
    }

    .hero-preview-tablet .hero-preview-copy h3 {
        font-size: var(--hero-title-size-tablet, 42px);
    }

    .hero-preview-mobile .hero-preview-copy h3 {
        font-size: var(--hero-title-size-mobile, 34px);
    }

    .hero-preview-copy h3 span { color: var(--hero-highlight-color, #e5d19b); font-family: var(--hero-highlight-font, Georgia, serif); font-style: var(--hero-highlight-style, italic); font-weight: var(--hero-highlight-weight, 400); }
    .hero-preview-copy p { margin: 0 0 10px; }
    #hero-preview-facts { margin: 10px 0 0; padding: 0; list-style: none; font-size: 12px; }
    #hero-preview-facts li { margin-top: 5px; }
    #hero-preview-facts li::before { content: "✦"; margin-right: 7px; color: var(--hero-highlight-color, #e5d19b); }
    .hero-preview-additional { color: var(--hero-highlight-color, #e5d19b); font-size: 11px; letter-spacing: .14em; text-transform: uppercase; }
    .hero-preview-subtitle { font-size: 12px; letter-spacing: .12em; text-transform: uppercase; }
    .hero-preview-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }
    .hero-preview-actions span { display: inline-flex; align-items: center; padding: var(--hero-primary-padding-y, 10px) var(--hero-primary-padding-x, 18px); border: var(--hero-primary-border-width, 1px) solid var(--hero-primary-border, #fff); border-radius: var(--hero-primary-radius, 30px); background: var(--hero-primary-background, #fff); color: var(--hero-primary-text, #24362d); font-size: var(--hero-primary-font-size, 13px); font-weight: var(--hero-primary-font-weight, 600); }
    #hero-preview-secondary { padding: var(--hero-secondary-padding-y, 10px) var(--hero-secondary-padding-x, 18px); border: var(--hero-secondary-border-width, 1px) solid var(--hero-secondary-border, #fff); border-radius: var(--hero-secondary-radius, 30px); background: var(--hero-secondary-background, transparent); color: var(--hero-secondary-text, #fff); font-size: var(--hero-secondary-font-size, 13px); font-weight: var(--hero-secondary-font-weight, 600); }
    #hero-preview-primary { display: var(--hero-primary-display, inline-flex); }
    #hero-preview-secondary { display: var(--hero-secondary-display, inline-flex); }
    .hero-preview-mobile .hero-preview-actions { flex-direction: var(--hero-mobile-button-layout, column); }
    .hero-preview-actions [data-button-style="outline"] { background: transparent; }
    .hero-preview-actions [data-button-style="minimal"] { border-color: transparent; background: transparent; text-decoration: underline; }
    #hero-preview-primary:hover { background: var(--hero-primary-hover-background, #e5d19b); color: var(--hero-primary-hover-text, #24362d); }
    #hero-preview-secondary:hover { background: var(--hero-secondary-hover-background, #fff); color: var(--hero-secondary-hover-text, #24362d); }
</style>
<script>
(function () {
    var form = document.querySelector('form[action*="/banner/"]');
    var preview = document.getElementById('hero-live-preview');
    var title = document.getElementById('title');
    var highlight = document.getElementById('hero-highlight');
    var imageInput = document.getElementById('image');
    if (!form || !preview) return;

    var defaults = @json(\App\Models\Model\SuperAdmin\Banner\Banner::heroSettingsDefaults());
    var variables = {
        'title.font_family': '--hero-title-font',
        'title.font_weight': '--hero-title-weight',
        'title.line_height': '--hero-title-line-height',
        'title.letter_spacing': '--hero-title-letter-spacing',
        'title.color': '--hero-title-color',
        'title.highlight_color': '--hero-highlight-color',
        'title.highlight_font_family': '--hero-highlight-font',
        'title.highlight_style': '--hero-highlight-style',
        'title.highlight_weight': '--hero-highlight-weight',
        'title.transform': '--hero-title-transform',
        'title.max_width': '--hero-title-max-width',
        'title.margin_bottom': '--hero-title-margin-bottom',
        'layout.background_color': '--hero-background-color',
        'layout.background_size': '--hero-bg-size',
        'layout.overlay_color': '--hero-overlay-rgb',
        'layout.overlay_opacity': '--hero-overlay-opacity',
        'layout.border_radius': '--hero-border-radius',
        'layout.max_content_width': '--hero-max-content-width',
        'layout.min_height': '--hero-min-height',
        'layout.mobile_button_layout': '--hero-mobile-button-layout'
    };
    ['desktop', 'tablet', 'mobile'].forEach(function (device) {
        variables['title.font_size_' + device] = '--hero-title-size-' + device;
        variables['layout.section_height_' + device] = '--hero-height-' + device;
        variables['layout.content_width_' + device] = '--hero-content-width-' + device;
        variables['layout.background_position_' + device] = '--hero-bg-position-' + device;
        variables['alignment.' + device + '_horizontal'] = '--hero-justify-' + device;
        variables['alignment.' + device + '_vertical'] = '--hero-align-' + device;
        variables['alignment.' + device + '_text'] = '--hero-text-align-' + device;
        ['top', 'bottom', 'left', 'right'].forEach(function (edge) {
            variables['layout.padding_' + edge + '_' + device] = '--hero-content-padding-' + edge + '-' + device;
        });
    });
    ['primary', 'secondary'].forEach(function (button) {
        ['background', 'text', 'border', 'hover_background', 'hover_text'].forEach(function (field) {
            variables['buttons.' + button + '.' + field] = '--hero-' + button + '-' + field.replace(/_/g, '-');
        });
        ['border_width', 'radius', 'font_size', 'font_weight', 'padding_y', 'padding_x'].forEach(function (field) {
            variables['buttons.' + button + '.' + field] = '--hero-' + button + '-' + field.replace(/_/g, '-');
        });
        variables['buttons.' + button + '.visible'] = '--hero-' + button + '-display';
    });

    function getDefault(path) {
        return path.split('.').reduce(function (value, key) {
            return value && Object.prototype.hasOwnProperty.call(value, key) ? value[key] : '';
        }, defaults);
    }

    function setPreviewValue(field) {
        var path = field.getAttribute('data-preview-setting');
        var value = field.value;
        var property = variables[path];
        if (path === 'buttons.primary.style' || path === 'buttons.secondary.style') {
            var buttonId = path.indexOf('primary') !== -1 ? 'hero-preview-primary' : 'hero-preview-secondary';
            preview.querySelector('#' + buttonId).setAttribute('data-button-style', value);
            return;
        }
        if (path === 'layout.mode') {
            preview.setAttribute('data-layout', value);
            return;
        }
        if (!property) return;

        if (/^alignment\./.test(path)) {
            value = path.indexOf('_horizontal') !== -1
                ? ({left: 'flex-start', center: 'center', right: 'flex-end'}[value] || 'flex-start')
                : (path.indexOf('_vertical') !== -1
                    ? ({top: 'flex-start', center: 'center', bottom: 'flex-end'}[value] || 'center')
                    : value);
        } else if (path === 'layout.mobile_button_layout') {
            value = value === 'horizontal' ? 'row' : 'column';
        } else if (/\.visible$/.test(path)) {
            value = value === '1' ? 'inline-flex' : 'none';
        } else if (/font_size(?:_|$)|section_height_|content_width_|padding_|max_width|margin_bottom|border_width|\.radius$|border_radius|max_content_width|min_height/.test(path)) {
            value += /content_width_/.test(path) ? '%' : 'px';
        }

        if (path === 'layout.background_size' && value === 'auto') {
            value = 'none';
        } else if (path === 'layout.overlay_color') {
            var match = value.match(/^#([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i);
            value = match ? parseInt(match[1], 16) + ',' + parseInt(match[2], 16) + ',' + parseInt(match[3], 16) : '10,30,21';
            preview.style.setProperty('--hero-overlay-rgb', value);
        } else if (path === 'layout.overlay_opacity') {
            preview.style.setProperty('--hero-overlay-opacity', Math.max(0, Math.min(100, parseFloat(value) || 0)) / 100);
        } else if (path === 'title.font_family' || path === 'title.highlight_font_family') {
            preview.style.setProperty(property, '"' + value.replace(/[^A-Za-z0-9 ,'"-]/g, '') + '", Georgia, serif');
        } else {
            preview.style.setProperty(property, value);
        }
    }

    function updateTitlePreview() {
        var previewTitle = document.getElementById('hero-preview-title');
        var fullTitle = title && title.value.trim() ? title.value.trim() : 'Your hero title';
        var phrase = highlight ? highlight.value.trim() : '';
        previewTitle.textContent = '';
        var position = phrase ? fullTitle.indexOf(phrase) : -1;
        if (position < 0) {
            previewTitle.textContent = fullTitle;
            return;
        }
        previewTitle.appendChild(document.createTextNode(fullTitle.substring(0, position)));
        var span = document.createElement('span');
        span.textContent = phrase;
        previewTitle.appendChild(span);
        previewTitle.appendChild(document.createTextNode(fullTitle.substring(position + phrase.length)));
    }

    form.querySelectorAll('[data-preview-setting]').forEach(function (field) {
        setPreviewValue(field);
        field.addEventListener('input', function () { setPreviewValue(field); });
        field.addEventListener('change', function () { setPreviewValue(field); });
    });

    function updateText(inputId, targetId, fallback) {
        var input = document.getElementById(inputId);
        var target = document.getElementById(targetId);
        if (!input || !target) return;
        var update = function () { target.textContent = input.value.trim() || fallback; };
        input.addEventListener('input', update);
        input.addEventListener('change', update);
        update();
    }
    updateTitlePreview();
    if (title) title.addEventListener('input', updateTitlePreview);
    if (highlight) highlight.addEventListener('input', updateTitlePreview);
    updateText('hero-subtitle', 'hero-preview-subtitle', 'Your subtitle');
    updateText('hero-additional', 'hero-preview-additional', '');
    updateText('hero-button-primary-text', 'hero-preview-primary', 'Primary Button');
    updateText('hero-button-secondary-text', 'hero-preview-secondary', 'Secondary Button');
    var content = document.getElementById('editor');
    var description = document.getElementById('hero-preview-description');
    if (content && description) {
        var updateDescription = function () {
            var parsed = new DOMParser().parseFromString(content.value, 'text/html');
            description.textContent = parsed.body.textContent.trim() || 'Your description will appear here.';
        };
        content.addEventListener('input', updateDescription);
        content.addEventListener('change', updateDescription);
        updateDescription();
    }

    document.querySelectorAll('.hero-preview-device').forEach(function (button) {
        button.addEventListener('click', function () {
            preview.classList.remove('hero-preview-desktop', 'hero-preview-tablet', 'hero-preview-mobile');
            preview.classList.add('hero-preview-' + button.getAttribute('data-preview-device'));
            document.querySelectorAll('.hero-preview-device').forEach(function (item) { item.classList.remove('active'); });
            button.classList.add('active');
        });
    });

    document.getElementById('hero-reset-design').addEventListener('click', function () {
        form.querySelectorAll('[data-preview-setting]').forEach(function (field) {
            field.value = getDefault(field.getAttribute('data-preview-setting'));
            setPreviewValue(field);
        });
        updateTitlePreview();
    });

    if (imageInput) {
        imageInput.addEventListener('change', function () {
            if (imageInput.files && imageInput.files[0]) {
                document.getElementById('hero-preview-image').src = URL.createObjectURL(imageInput.files[0]);
            }
        });
    }

    var factsList = document.getElementById('hero-facts-list');
    if (factsList) {
        var updateFactPreview = function () {
            var previewFacts = document.getElementById('hero-preview-facts');
            previewFacts.textContent = '';
            factsList.querySelectorAll('input[name="hero_facts[]"]').forEach(function (input) {
                var fact = input.value.trim();
                if (!fact) return;
                var item = document.createElement('li');
                item.textContent = fact;
                previewFacts.appendChild(item);
            });
        };
        factsList.addEventListener('input', updateFactPreview);
        factsList.addEventListener('click', function (event) {
            var row = event.target.closest('.hero-fact-row');
            if (!row) return;
            if (event.target.closest('.hero-remove-fact')) {
                row.remove();
            } else if (event.target.closest('.hero-move-fact-up') && row.previousElementSibling) {
                factsList.insertBefore(row, row.previousElementSibling);
            } else if (event.target.closest('.hero-move-fact-down') && row.nextElementSibling) {
                factsList.insertBefore(row.nextElementSibling, row);
            }
            updateFactPreview();
        });
        updateFactPreview();
    }
    var addFact = document.getElementById('hero-add-fact');
    if (addFact && factsList) {
        addFact.addEventListener('click', function () {
            if (factsList.querySelectorAll('.hero-fact-row').length >= 12) return;
            var row = document.createElement('div');
            row.className = 'input-group mb-2 hero-fact-row';
            row.innerHTML = '<input type="text" name="hero_facts[]" class="form-control" maxlength="120" placeholder="Enter a feature"><div class="input-group-append"><button type="button" class="btn btn-outline-secondary hero-move-fact-up" aria-label="Move feature up">&uarr;</button><button type="button" class="btn btn-outline-secondary hero-move-fact-down" aria-label="Move feature down">&darr;</button><button type="button" class="btn btn-outline-danger hero-remove-fact" aria-label="Remove feature">&times;</button></div>';
            factsList.appendChild(row);
            updateFactPreview();
        });
    }
})();
</script>
