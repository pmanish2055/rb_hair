<div class="main-body">
    <div class="page-wrapper">
        @php
            $heroSettings = \App\Models\Model\SuperAdmin\Banner\Banner::normalizedHeroSettings(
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
            $heroTitle = $heroSettings['title'] ?? [];
            $heroLayout = $heroSettings['layout'] ?? [];
            $selectedFontPreset = \App\Models\Model\SuperAdmin\Banner\Banner::heroFontStylePresetFor($heroTitle);
            $selectedSizePreset = \App\Models\Model\SuperAdmin\Banner\Banner::heroSizePresetFor($heroTitle);
            $selectedShadePreset = \App\Models\Model\SuperAdmin\Banner\Banner::heroShadePresetFor($heroLayout['overlay_opacity'] ?? 55);
            // Exact/expert title fields, kept below the simple presets so saved
            // custom values are never lost when a slide is re-saved.
            $heroTitleExpertFields = [
                'font_family' => ['Font Family', 'text'],
                'font_size_desktop' => ['Desktop Font Size (px)', 'number'],
                'font_size_tablet' => ['Tablet Font Size (px)', 'number'],
                'font_size_mobile' => ['Mobile Font Size (px)', 'number'],
                'font_weight' => ['Font Weight', 'number'],
                'line_height' => ['Line Height', 'number'],
                'letter_spacing' => ['Letter Spacing (px)', 'number'],
                'highlight_font_family' => ['Highlight Font Family', 'text'],
                'highlight_weight' => ['Highlight Font Weight', 'number'],
                'max_width' => ['Maximum Title Width (px)', 'number'],
                'margin_bottom' => ['Title Margin Bottom (px)', 'number'],
            ];
            $heroLayoutAdvancedFields = [
                'section_height_desktop' => ['Hero Height — Desktop', 'number'],
                'section_height_tablet' => ['Hero Height — Tablet', 'number'],
                'section_height_mobile' => ['Hero Height — Mobile', 'number'],
                'min_height' => ['Minimum Hero Height', 'number'],
                'max_content_width' => ['Maximum Content Width', 'number'],
                'content_width_desktop' => ['Desktop Content Width (%)', 'number'],
                'content_width_tablet' => ['Tablet Content Width (%)', 'number'],
                'content_width_mobile' => ['Mobile Content Width (%)', 'number'],
                'border_radius' => ['Rounded Corners (px)', 'number'],
            ];
            $heroButtonEssentialFields = [
                'background' => ['Button Colour', 'color'],
                'text' => ['Text Colour', 'color'],
                'border' => ['Border Colour', 'color'],
                'hover_background' => ['Colour When Hovered', 'color'],
                'hover_text' => ['Text Colour When Hovered', 'color'],
            ];
            $heroButtonDetailFields = [
                'border_width' => ['Border Width (px)', 'number'],
                'radius' => ['Rounded Corners (px)', 'number'],
                'font_size' => ['Text Size (px)', 'number'],
                'font_weight' => ['Text Weight', 'number'],
                'padding_y' => ['Vertical Padding (px)', 'number'],
                'padding_x' => ['Horizontal Padding (px)', 'number'],
            ];
            $heroPositionOptions = \App\Models\Model\SuperAdmin\Banner\Banner::heroPositionOptions();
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
                    <div class="card-body">
                        <ul class="nav nav-tabs hero-settings-tabs" id="heroSettingsTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active text-uppercase" id="hero-content-tab" data-toggle="tab" href="#heroContent" role="tab" aria-controls="heroContent" aria-selected="true">Content</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-uppercase" id="hero-design-tab" data-toggle="tab" href="#heroDesign" role="tab" aria-controls="heroDesign" aria-selected="false">Design</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-uppercase" id="hero-buttons-tab" data-toggle="tab" href="#heroButtons" role="tab" aria-controls="heroButtons" aria-selected="false">Buttons</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-uppercase" id="hero-advanced-tab" data-toggle="tab" href="#heroAdvanced" role="tab" aria-controls="heroAdvanced" aria-selected="false">Spaces &amp; Sizes</a>
                            </li>
                        </ul>
                        <div class="tab-content pt-3" id="heroSettingsTabsContent">

                            {{-- ===================== CONTENT ===================== --}}
                            <div class="tab-pane fade show active" id="heroContent" role="tabpanel" aria-labelledby="hero-content-tab">
                                <div class="form-group">
                                    <label>Main Heading <small class="text-muted">(optional)</small></label>
                                    <input type="text" class="form-control" name="title" id="title" value="{{ old('title', isset($banner->title) ? $banner->title: '')}}" placeholder="e.g. Welcome to RB Hair & Beauty Lounge" parsley-trigger="change">
                                    <span class="text-danger">{{ $errors->first('title') }}</span>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Small Heading Above the Title <small class="text-muted">(optional)</small></label>
                                            <input type="text" class="form-control" name="subtitle" id="hero-subtitle" value="{{ old('subtitle', isset($banner->subtitle) ? $banner->subtitle : '') }}" maxlength="255" data-hero-copy="subtitle">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Highlighted Words <small class="text-muted">(optional)</small></label>
                                            <input type="text" class="form-control" name="highlight_text" id="hero-highlight" value="{{ old('highlight_text', isset($banner->highlight_text) ? $banner->highlight_text : '') }}" maxlength="255" placeholder="e.g. beautiful | your best">
                                            <small class="form-text text-muted">Exact words from the heading above (case does not matter). Separate multiple phrases with <strong>|</strong> to highlight more than one part — all matching phrases are highlighted in heading order. Colours and fonts for the highlight are in Expert settings.</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Small Label at the Very Top <small class="text-muted">(optional)</small></label>
                                    <input type="text" class="form-control" name="additional_text" id="hero-additional" value="{{ old('additional_text', isset($banner->additional_text) ? $banner->additional_text : '') }}" maxlength="255" data-hero-copy="additional">
                                </div>
                                <div class="form-group">
                                    <label for="content">Description Text <small class="text-muted">(optional)</small></label>
                                    <textarea name="content" id="editor" rows="6" class="form-control" placeholder="A sentence or two about this slide...">{{ $heroContentValue }}</textarea>
                                    <span class="text-danger">{{ $errors->first('content') }}</span>
                                </div>

                                <h6 class="mt-4 mb-2">Bullet Points <small class="text-muted">(optional)</small></h6>
                                <small class="text-muted d-block mb-2">One point per row. Use the arrows to change the order.</small>
                                <input type="hidden" name="hero_facts_present" value="1">
                                <div id="hero-facts-list">
                                    @forelse($heroFacts as $fact)
                                        <div class="input-group mb-2 hero-fact-row">
                                            <input type="text" name="hero_facts[]" class="form-control" maxlength="120" value="{{ $fact }}" placeholder="e.g. Personalised colour consultations">
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-outline-secondary hero-move-fact-up" aria-label="Move point up">&uarr;</button>
                                                <button type="button" class="btn btn-outline-secondary hero-move-fact-down" aria-label="Move point down">&darr;</button>
                                                <button type="button" class="btn btn-outline-danger hero-remove-fact" aria-label="Remove point">&times;</button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="input-group mb-2 hero-fact-row">
                                            <input type="text" name="hero_facts[]" class="form-control" maxlength="120" value="" placeholder="e.g. Personalised colour consultations">
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-outline-secondary hero-move-fact-up" aria-label="Move point up">&uarr;</button>
                                                <button type="button" class="btn btn-outline-secondary hero-move-fact-down" aria-label="Move point down">&darr;</button>
                                                <button type="button" class="btn btn-outline-danger hero-remove-fact" aria-label="Remove point">&times;</button>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                                <button type="button" id="hero-add-fact" class="btn btn-outline-primary btn-sm">Add a Point</button>

                                <h6 class="mt-4 mb-2">Buttons <small class="text-muted">(optional)</small></h6>
                                <small class="text-muted d-block mb-2">Leave the text empty to hide a button. Button colours and look are in the Buttons tab.</small>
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
                                            <label>First Button Text</label>
                                            <input type="text" class="form-control" id="hero-button-primary-text" name="button_text" value="{{ $btn1TextVal }}" placeholder="e.g. Book Appointment">
                                        </div>
                                        <span class="text-danger">{{ $errors->first('button_text') }}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>First Button Link</label>
                                            <input type="text" class="form-control" name="button_link" value="{{ $btn1LinkVal }}" placeholder="e.g. /appointment or https://...">
                                        </div>
                                        <span class="text-danger">{{ $errors->first('button_link') }}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Second Button Text</label>
                                            <input type="text" class="form-control" id="hero-button-secondary-text" name="button2_text" value="{{ $btn2TextVal }}" placeholder="e.g. Explore Services">
                                        </div>
                                        <span class="text-danger">{{ $errors->first('button2_text') }}</span>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Second Button Link</label>
                                            <input type="text" class="form-control" name="button2_link" value="{{ $btn2LinkVal }}" placeholder="e.g. /services or https://...">
                                        </div>
                                        <span class="text-danger">{{ $errors->first('button2_link') }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- ===================== DESIGN ===================== --}}
                            <div class="tab-pane fade" id="heroDesign" role="tabpanel" aria-labelledby="hero-design-tab">
                                <h6 class="mb-2">Where Should the Text Sit?</h6>
                                <small class="text-muted d-block mb-3">Pick where the heading and buttons appear over the photo. Tablet and mobile use the desktop choice unless you change them.</small>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="d-block">Desktop — tap a square or use the list</label>
                                            <div class="hero-position-grid mb-2" id="hero-position-grid" role="group" aria-label="Desktop text position">
                                                @foreach(array_keys($heroPositionOptions) as $positionValue)
                                                    <button type="button" class="hero-position-cell {{ data_get($heroSettings, 'alignment.position') === $positionValue ? 'is-active' : '' }}" data-position="{{ $positionValue }}" aria-label="{{ $heroPositionOptions[$positionValue] }}" title="{{ $heroPositionOptions[$positionValue] }}"></button>
                                                @endforeach
                                            </div>
                                            <select class="form-control" id="hero-position" name="hero_settings[alignment][position]" data-preview-setting="alignment.position" aria-label="Desktop text position">
                                                @foreach($heroPositionOptions as $value => $label)
                                                    <option value="{{ $value }}" {{ data_get($heroSettings, 'alignment.position') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="hero-position-tablet">On Tablet</label>
                                            <select class="form-control" id="hero-position-tablet" name="hero_settings[alignment][position_tablet]" data-preview-setting="alignment.position_tablet">
                                                <option value="" {{ data_get($heroSettings, 'alignment.position_tablet') === '' || data_get($heroSettings, 'alignment.position_tablet') === null ? 'selected' : '' }}>Same as Desktop</option>
                                                @foreach($heroPositionOptions as $value => $label)
                                                    <option value="{{ $value }}" {{ data_get($heroSettings, 'alignment.position_tablet') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Most slides can leave this as “Same as Desktop”.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="hero-position-mobile">On Mobile Phones</label>
                                            <select class="form-control" id="hero-position-mobile" name="hero_settings[alignment][position_mobile]" data-preview-setting="alignment.position_mobile">
                                                <option value="" {{ data_get($heroSettings, 'alignment.position_mobile') === '' || data_get($heroSettings, 'alignment.position_mobile') === null ? 'selected' : '' }}>Same as Desktop</option>
                                                @foreach($heroPositionOptions as $value => $label)
                                                    <option value="{{ $value }}" {{ data_get($heroSettings, 'alignment.position_mobile') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Most slides can leave this as “Same as Desktop”.</small>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="mt-3 mb-2">Heading Look</h6>
                                <small class="text-muted d-block mb-3">Font and size are handled for you — tablet and mobile sizes adjust automatically.</small>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="hero-font-style">Heading Style</label>
                                            <select class="form-control" id="hero-font-style">
                                                @foreach(\App\Models\Model\SuperAdmin\Banner\Banner::heroFontStylePresets() as $presetKey => $preset)
                                                    <option value="{{ $presetKey }}" {{ $selectedFontPreset === $presetKey ? 'selected' : '' }}>{{ $preset['label'] }}</option>
                                                @endforeach
                                                <option value="custom" {{ $selectedFontPreset === 'custom' ? 'selected' : '' }}>Custom (exact settings below)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="hero-heading-size">Heading Size</label>
                                            <select class="form-control" id="hero-heading-size">
                                                @foreach(\App\Models\Model\SuperAdmin\Banner\Banner::heroSizePresets() as $presetKey => $preset)
                                                    <option value="{{ $presetKey }}" {{ $selectedSizePreset === $presetKey ? 'selected' : '' }}>{{ $preset['label'] }}</option>
                                                @endforeach
                                                <option value="custom" {{ $selectedSizePreset === 'custom' ? 'selected' : '' }}>Custom (exact settings below)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Heading Colour</label>
                                            <input type="color" class="form-control" name="hero_settings[title][color]" value="{{ data_get($heroSettings, 'title.color') }}" data-preview-setting="title.color">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Highlighted Words Colour</label>
                                            <input type="color" class="form-control" name="hero_settings[title][highlight_color]" value="{{ data_get($heroSettings, 'title.highlight_color') }}" data-preview-setting="title.highlight_color">
                                        </div>
                                    </div>
                                </div>

                                <h6 class="mt-3 mb-2">Photo &amp; Background</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="hero-gradient-enabled">Dark Shade Over Photo</label>
                                            <select class="form-control" id="hero-gradient-enabled" name="hero_settings[layout][gradient_enabled]" data-preview-setting="layout.gradient_enabled">
                                                <option value="0" {{ !filter_var(data_get($heroSettings, 'layout.gradient_enabled'), FILTER_VALIDATE_BOOLEAN) ? 'selected' : '' }}>Off — no shade or gradient</option>
                                                <option value="1" {{ filter_var(data_get($heroSettings, 'layout.gradient_enabled'), FILTER_VALIDATE_BOOLEAN) ? 'selected' : '' }}>On — helps text stand out</option>
                                            </select>
                                            <small class="form-text text-muted">Turn on only if your heading is hard to read over the photo.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Hero Layout</label>
                                            <select class="form-control" name="hero_settings[layout][mode]" data-preview-setting="layout.mode">
                                                <option value="full" {{ data_get($heroSettings, 'layout.mode') === 'full' ? 'selected' : '' }}>Full width photo</option>
                                                <option value="boxed" {{ data_get($heroSettings, 'layout.mode') === 'boxed' ? 'selected' : '' }}>Centred box</option>
                                                <option value="split" {{ data_get($heroSettings, 'layout.mode') === 'split' ? 'selected' : '' }}>Photo on one side, text on the other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>How the Photo Fills the Space</label>
                                            <select class="form-control" name="hero_settings[layout][background_size]" data-preview-setting="layout.background_size">
                                                @foreach(['cover' => 'Fill the space (recommended)', 'contain' => 'Show the whole photo', 'auto' => 'Actual photo size'] as $value => $label)
                                                    <option value="{{ $value }}" {{ data_get($heroSettings, 'layout.background_size') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="hero-photo-shade">Shade Over the Photo</label>
                                            <select class="form-control" id="hero-photo-shade">
                                                @foreach(\App\Models\Model\SuperAdmin\Banner\Banner::heroShadePresets() as $presetKey => $preset)
                                                    <option value="{{ $presetKey }}" {{ $selectedShadePreset === $presetKey ? 'selected' : '' }}>{{ $preset['label'] }}</option>
                                                @endforeach
                                                <option value="custom" {{ $selectedShadePreset === 'custom' ? 'selected' : '' }}>Custom (exact settings below)</option>
                                            </select>
                                            <small class="form-text text-muted">A shade makes text easier to read over busy photos.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Background Colour</label>
                                            <input type="color" class="form-control" name="hero_settings[layout][background_color]" value="{{ data_get($heroSettings, 'layout.background_color') }}" data-preview-setting="layout.background_color">
                                            <small class="form-text text-muted">Shows while the photo is loading.</small>
                                        </div>
                                    </div>
                                </div>

                                <details class="hero-details border rounded p-3 mb-3 mt-3">
                                    <summary>Exact Design Settings <small class="text-muted">(advanced — most people never need these; your saved values are kept here)</small></summary>
                                    <div class="row mt-3">
                                        @foreach($heroTitleExpertFields as $field => $definition)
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
                                                        <input type="{{ $definition[1] }}" @if($definition[1] === 'number') step="{{ $field === 'line_height' ? '0.05' : '1' }}" @endif class="form-control" name="hero_settings[title][{{ $field }}]" value="{{ data_get($heroSettings, 'title.' . $field) }}" data-preview-setting="title.{{ $field }}">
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
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Shade Colour</label>
                                                <input type="color" class="form-control" name="hero_settings[layout][overlay_color]" value="{{ data_get($heroSettings, 'layout.overlay_color') }}" data-preview-setting="layout.overlay_color">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Shade Strength (%)</label>
                                                <input type="number" step="1" min="0" max="100" class="form-control" name="hero_settings[layout][overlay_opacity]" value="{{ data_get($heroSettings, 'layout.overlay_opacity') }}" data-preview-setting="layout.overlay_opacity">
                                            </div>
                                        </div>
                                    </div>
                                </details>
                            </div>

                            {{-- ===================== BUTTONS ===================== --}}
                            <div class="tab-pane fade" id="heroButtons" role="tabpanel" aria-labelledby="hero-buttons-tab">
                                <small class="text-muted d-block mb-3">Button words and links are set in the Content tab. Leave a button’s text empty there to hide it.</small>
                                @foreach(['primary' => 'First Button', 'secondary' => 'Second Button'] as $button => $buttonLabel)
                                    <div class="border rounded p-3 mb-3">
                                        <h6>{{ $buttonLabel }}</h6>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Button Look</label>
                                                    <select class="form-control" name="hero_settings[buttons][{{ $button }}][style]" data-preview-setting="buttons.{{ $button }}.style">
                                                        @foreach(['solid' => 'Filled', 'outline' => 'Outline only', 'minimal' => 'Simple underlined text'] as $value => $label)
                                                            <option value="{{ $value }}" {{ data_get($heroSettings, 'buttons.' . $button . '.style') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Show This Button?</label>
                                                    <select class="form-control" name="hero_settings[buttons][{{ $button }}][visible]" data-preview-setting="buttons.{{ $button }}.visible">
                                                        <option value="1" {{ filter_var(data_get($heroSettings, 'buttons.' . $button . '.visible'), FILTER_VALIDATE_BOOLEAN) ? 'selected' : '' }}>Yes, show it</option>
                                                        <option value="0" {{ !filter_var(data_get($heroSettings, 'buttons.' . $button . '.visible'), FILTER_VALIDATE_BOOLEAN) ? 'selected' : '' }}>No, hide it</option>
                                                    </select>
                                                </div>
                                            </div>
                                            @foreach($heroButtonEssentialFields as $field => $definition)
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>{{ $definition[0] }}</label>
                                                        <input type="{{ $definition[1] }}" step="1" class="form-control" name="hero_settings[buttons][{{ $button }}][{{ $field }}]" value="{{ data_get($heroSettings, 'buttons.' . $button . '.' . $field) }}" data-preview-setting="buttons.{{ $button }}.{{ $field }}">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <details class="hero-details mt-2">
                                            <summary>Button Size &amp; Spacing <small class="text-muted">(advanced)</small></summary>
                                            <div class="row mt-3">
                                                @foreach($heroButtonDetailFields as $field => $definition)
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
                                        </details>
                                    </div>
                                @endforeach
                            </div>

                            {{-- ===================== SPACES & SIZES (ADVANCED, PER DEVICE) ===================== --}}
                            <div class="tab-pane fade" id="heroAdvanced" role="tabpanel" aria-labelledby="hero-advanced-tab">
                                <div class="alert alert-light border" role="alert">
                                    <strong>Fine-tuning, only if needed.</strong> Heights, widths and space around the text for each screen size. Defaults are already set up to look right on desktop, tablet and phones — values you saved before are kept exactly.
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Buttons on Mobile Phones</label>
                                            <select class="form-control" name="hero_settings[layout][mobile_button_layout]" data-preview-setting="layout.mobile_button_layout">
                                                <option value="vertical" {{ data_get($heroSettings, 'layout.mobile_button_layout') === 'vertical' ? 'selected' : '' }}>Stacked one below the other</option>
                                                <option value="horizontal" {{ data_get($heroSettings, 'layout.mobile_button_layout') === 'horizontal' ? 'selected' : '' }}>Side by side</option>
                                            </select>
                                        </div>
                                    </div>
                                    @foreach($heroLayoutAdvancedFields as $field => $definition)
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>{{ $definition[0] }}</label>
                                                <input type="{{ $definition[1] }}" step="1" class="form-control" name="hero_settings[layout][{{ $field }}]" value="{{ data_get($heroSettings, 'layout.' . $field) }}" data-preview-setting="layout.{{ $field }}">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @foreach(['desktop' => 'Desktop', 'tablet' => 'Tablet', 'mobile' => 'Mobile Phones'] as $device => $label)
                                    <details class="hero-details border rounded p-3 mb-3" {{ $device === 'desktop' ? 'open' : '' }}>
                                        <summary>{{ $label }} — space around the text &amp; photo position</summary>
                                        <div class="row mt-3">
                                            @foreach(['padding_top' => 'Space Above Text', 'padding_bottom' => 'Space Below Text', 'padding_left' => 'Space on the Left', 'padding_right' => 'Space on the Right'] as $field => $spacingLabel)
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label>{{ $spacingLabel }}</label>
                                                        <input type="number" min="0" max="300" class="form-control" name="hero_settings[layout][{{ $field }}_{{ $device }}]" value="{{ data_get($heroSettings, 'layout.' . $field . '_' . $device) }}" data-preview-setting="layout.{{ $field }}_{{ $device }}">
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Which Part of the Photo to Focus On</label>
                                                    <select class="form-control" name="hero_settings[layout][background_position_{{ $device }}]" data-preview-setting="layout.background_position_{{ $device }}">
                                                        @foreach(['center center' => 'Centre of the photo', 'center 42%' => 'Centre, slightly higher', 'center top' => 'Top of the photo', 'center bottom' => 'Bottom of the photo', 'left center' => 'Left side', 'right center' => 'Right side', 'left top' => 'Top-left corner', 'right top' => 'Top-right corner'] as $value => $optionLabel)
                                                            <option value="{{ $value }}" {{ data_get($heroSettings, 'layout.background_position_' . $device) === $value ? 'selected' : '' }}>{{ $optionLabel }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </details>
                                @endforeach
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Hero Photo or Video</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $selectedMediaType = old('media_type', isset($banner->media_type) ? $banner->media_type : 'image');
                        @endphp
                        <div class="form-group">
                            <label class="d-block">Show a Photo or a Video?</label>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="media_type_image" name="media_type" value="image" class="custom-control-input media-type-toggle" {{ $selectedMediaType === 'image' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="media_type_image">Photo</label>
                            </div>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="media_type_video" name="media_type" value="video" class="custom-control-input media-type-toggle" {{ $selectedMediaType === 'video' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="media_type_video">Video</label>
                            </div>
                            <small class="form-text text-muted">You can switch anytime — the website updates straight away.</small>
                            <span class="text-danger d-block">{{ $errors->first('media_type') }}</span>
                        </div>

                        <div id="image-media-fields" class="media-fields">
                            <div class="form-group">
                                <label>{{ $selectedMediaType === 'video' ? 'Poster Photo (optional)' : 'Upload Photo' }}</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                    <label class="custom-file-label" for="image">Choose hero photo...</label>
                                    <div class="invalid-feedback">Please select a valid image.</div>
                                </div>
                                <small class="form-text text-muted" id="image-help-text">A large, wide photo works best (for example 1400×790). It becomes the hero background.</small>
                                <span class="text-danger">{{ $errors->first('image') }}</span>
                            </div>

                            @if(isset($banner->image) && $banner->image)
                                <div class="form-group">
                                    <label>Current Photo</label>
                                    <div class="image-trap" style="max-width: 360px;">
                                        <a href="{{asset('uploads/Banner/thumbnail/'.$banner->image)}}" data-toggle="lightbox" data-gallery="multiimages" data-title="Current hero photo" class="img-responsive">
                                            <img class="img-thumbnail image_list" src="{{asset('uploads/Banner/thumbnail/'.$banner->image)}}" alt="Current hero photo" style="width:100%; max-height:220px; object-fit:cover;">
                                        </a>
                                    </div>
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" class="custom-control-input" id="remove_image" name="remove_image" value="1" {{ old('remove_image') ? 'checked' : '' }}>
                                        <label class="custom-control-label text-danger" for="remove_image">Remove current photo</label>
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
                                <small class="form-text text-muted">MP4 video works best. Keep it under 20MB so the page loads quickly.</small>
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
                    <div class="card-header">
                        <h5>Publishing</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="display_location">Show This Slide On</label>
                            <select class="form-control" id="display_location" name="display_location" required>
                                @foreach(\App\Models\Model\SuperAdmin\Banner\Banner::displayLocationOptions() as $value => $label)
                                    <option value="{{ $value }}" {{ old('display_location', isset($banner->display_location) ? $banner->display_location : 'home_slider')==$value?'selected="selected"':'' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <span class="text-danger">{{ $errors->first('display_location') }}</span>

                        <div class="form-group">
                            <label for="status">Slide Status</label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="active" {{ old('status', isset($banner->status) ? $banner->status : '')=='active'?'selected="selected"':''}}>Active — visible on the website</option>
                                <option value="in_active" {{ old('status', isset($banner->status) ? $banner->status : '')=='in_active'?'selected="selected"':''}}>Hidden — not shown on the website</option>
                            </select>
                            <small class="form-text text-muted">Copied slides start hidden. Choose Active when you are ready to publish.</small>
                        </div>
                        <span class="text-danger">{{ $errors->first('status') }}</span>

                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Changes</button>
                        <a href="{{ route('banner.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Full-width live preview --}}
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h5 class="mb-1">Live Preview</h5>
                            <small class="text-muted">This is how the slide will look. It updates as you type — nothing is saved until you click Save Changes.</small>
                        </div>
                        <div class="btn-group btn-group-sm mt-2 mt-md-0" role="group" aria-label="Preview device">
                            <button type="button" class="btn btn-outline-secondary hero-preview-device active" data-preview-device="desktop"><i class="fas fa-desktop"></i> Desktop</button>
                            <button type="button" class="btn btn-outline-secondary hero-preview-device" data-preview-device="tablet"><i class="fas fa-tablet-alt"></i> Tablet</button>
                            <button type="button" class="btn btn-outline-secondary hero-preview-device" data-preview-device="mobile"><i class="fas fa-mobile-alt"></i> Mobile</button>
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
                        <button type="button" class="btn btn-outline-secondary mt-3" id="hero-reset-design">Reset to Recommended Look</button>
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
                ? 'Optional: upload a poster photo shown before the video loads (recommended 1400x790).'
                : 'A large, wide photo works best (for example 1400x790). It becomes the hero background.';
        }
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
    .hero-details summary { cursor: pointer; font-weight: 600; color: #343a40; }
    .hero-settings-tabs .nav-link { font-size: 12px; letter-spacing: .04em; }
    .hero-position-grid {
        display: grid;
        grid-template-columns: repeat(3, 38px);
        grid-gap: 6px;
        width: max-content;
        padding: 10px;
        background: #f7f4ec;
        border: 1px solid #e3ddcf;
        border-radius: 10px;
    }
    .hero-position-cell {
        width: 38px; height: 38px;
        border-radius: 7px;
        border: 1px solid #cfc7b2;
        background: #fff;
        cursor: pointer;
        padding: 0;
    }
    .hero-position-cell:hover { border-color: #0f9948; }
    .hero-position-cell.is-active { background: #0f9948; border-color: #0f9948; box-shadow: inset 0 0 0 2px #fff; }
    .hero-preview-frame {
        position: relative;
        display: flex;
        width: 100%;
        min-height: 400px;
        height: clamp(400px, var(--hero-height-desktop, 600px), 580px);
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
    .hero-preview-shade { background: rgba(var(--hero-overlay-rgb, 10,30,21), var(--hero-overlay-opacity, 0)); }

    .hero-preview-frame.hero-preview-tablet {
        max-width: 820px;
        height: clamp(440px, var(--hero-height-tablet, 560px), 600px);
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
        height: clamp(480px, var(--hero-height-mobile, 620px), 640px);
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
    #hero-preview-facts { margin: 10px 0 0; padding: 0; list-style: none; font-size: 14px; }
    #hero-preview-facts li { margin-top: 5px; }
    #hero-preview-facts li::before { content: "✦"; margin-right: 7px; color: var(--hero-highlight-color, #e5d19b); }
    .hero-preview-additional { color: var(--hero-highlight-color, #e5d19b); font-size: 12px; letter-spacing: .14em; text-transform: uppercase; }
    .hero-preview-subtitle { font-size: 13px; letter-spacing: .12em; text-transform: uppercase; }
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
    var fontPresets = @json(\App\Models\Model\SuperAdmin\Banner\Banner::heroFontStylePresets());
    var sizePresets = @json(\App\Models\Model\SuperAdmin\Banner\Banner::heroSizePresets());
    var shadePresets = @json(\App\Models\Model\SuperAdmin\Banner\Banner::heroShadePresets());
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

    // 9-point text position -> [justify-content, align-items, text-align]
    var heroPositions = {
        'top-left': ['flex-start', 'flex-start', 'left'],
        'top-center': ['center', 'flex-start', 'center'],
        'top-right': ['flex-end', 'flex-start', 'right'],
        'middle-left': ['flex-start', 'center', 'left'],
        'center': ['center', 'center', 'center'],
        'middle-right': ['flex-end', 'center', 'right'],
        'bottom-left': ['flex-start', 'flex-end', 'left'],
        'bottom-center': ['center', 'flex-end', 'center'],
        'bottom-right': ['flex-end', 'flex-end', 'right']
    };

    function applyHeroPosition(device, position) {
        var parts = heroPositions[position] || heroPositions['middle-left'];
        preview.style.setProperty('--hero-justify-' + device, parts[0]);
        preview.style.setProperty('--hero-align-' + device, parts[1]);
        preview.style.setProperty('--hero-text-align-' + device, parts[2]);
    }

    function desktopPositionValue() {
        var field = form.querySelector('[data-preview-setting="alignment.position"]');
        return field && field.value ? field.value : 'middle-left';
    }

    // Shade/gradient over the photo: only applied when the admin toggle is on.
    function applyOverlayOpacity() {
        var toggle = settingField('layout.gradient_enabled');
        var opacityField = settingField('layout.overlay_opacity');
        var enabled = toggle && (toggle.value === '1' || toggle.value === 'true');
        var opacity = opacityField ? Math.max(0, Math.min(100, parseFloat(opacityField.value) || 0)) / 100 : 0;
        preview.style.setProperty('--hero-overlay-opacity', enabled ? opacity : 0);
    }

    function syncShadePresetState() {
        var toggle = settingField('layout.gradient_enabled');
        var shadeSelect = document.getElementById('hero-photo-shade');
        if (shadeSelect && toggle) {
            shadeSelect.disabled = !(toggle.value === '1' || toggle.value === 'true');
        }
    }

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
        if (path === 'alignment.position') {
            applyHeroPosition('desktop', value);
            ['tablet', 'mobile'].forEach(function (device) {
                var override = form.querySelector('[data-preview-setting="alignment.position_' + device + '"]');
                if (!override || override.value === '') {
                    applyHeroPosition(device, value);
                }
            });
            syncPositionGrid();
            return;
        }
        if (path === 'alignment.position_tablet' || path === 'alignment.position_mobile') {
            var device = path === 'alignment.position_tablet' ? 'tablet' : 'mobile';
            applyHeroPosition(device, value === '' ? desktopPositionValue() : value);
            return;
        }
        if (path === 'layout.gradient_enabled') {
            applyOverlayOpacity();
            syncShadePresetState();
            return;
        }
        if (path === 'layout.overlay_opacity') {
            applyOverlayOpacity();
            return;
        }
        if (!property) return;

        if (path === 'layout.mobile_button_layout') {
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

    function settingField(path) {
        return form.querySelector('[data-preview-setting="' + path + '"]');
    }

    function settingValue(path) {
        var field = settingField(path);
        return field ? field.value : '';
    }

    var applyingPreset = false;

    function setSettingField(path, value) {
        var field = settingField(path);
        if (field) {
            field.value = value;
            setPreviewValue(field);
        }
    }

    // --- Simple preset dropdowns <-> exact settings sync ---
    function detectFontPreset() {
        var key = 'custom';
        Object.keys(fontPresets).forEach(function (name) {
            var p = fontPresets[name];
            if (key === 'custom'
                && settingValue('title.font_family') === p.font_family
                && String(settingValue('title.font_weight')) === String(p.font_weight)
                && settingValue('title.highlight_font_family') === p.highlight_font_family
                && String(settingValue('title.highlight_weight')) === String(p.highlight_weight)
                && settingValue('title.highlight_style') === p.highlight_style
                && settingValue('title.transform') === p.transform) {
                key = name;
            }
        });
        var sel = document.getElementById('hero-font-style');
        if (sel) sel.value = key;
    }

    function detectSizePreset() {
        var key = 'custom';
        Object.keys(sizePresets).forEach(function (name) {
            var p = sizePresets[name];
            if (key === 'custom'
                && parseInt(settingValue('title.font_size_desktop'), 10) === p.desktop
                && parseInt(settingValue('title.font_size_tablet'), 10) === p.tablet
                && parseInt(settingValue('title.font_size_mobile'), 10) === p.mobile) {
                key = name;
            }
        });
        var sel = document.getElementById('hero-heading-size');
        if (sel) sel.value = key;
    }

    function detectShadePreset() {
        var key = 'custom';
        var opacity = parseInt(settingValue('layout.overlay_opacity'), 10);
        Object.keys(shadePresets).forEach(function (name) {
            if (key === 'custom' && opacity === shadePresets[name].opacity) {
                key = name;
            }
        });
        var sel = document.getElementById('hero-photo-shade');
        if (sel) sel.value = key;
    }

    function detectPresets() {
        if (applyingPreset) return;
        detectFontPreset();
        detectSizePreset();
        detectShadePreset();
    }

    var fontStyleSelect = document.getElementById('hero-font-style');
    if (fontStyleSelect) {
        fontStyleSelect.addEventListener('change', function () {
            var preset = fontPresets[fontStyleSelect.value];
            if (!preset) return;
            applyingPreset = true;
            setSettingField('title.font_family', preset.font_family);
            setSettingField('title.font_weight', preset.font_weight);
            setSettingField('title.highlight_font_family', preset.highlight_font_family);
            setSettingField('title.highlight_weight', preset.highlight_weight);
            setSettingField('title.highlight_style', preset.highlight_style);
            setSettingField('title.transform', preset.transform);
            applyingPreset = false;
        });
    }

    var headingSizeSelect = document.getElementById('hero-heading-size');
    if (headingSizeSelect) {
        headingSizeSelect.addEventListener('change', function () {
            var preset = sizePresets[headingSizeSelect.value];
            if (!preset) return;
            applyingPreset = true;
            setSettingField('title.font_size_desktop', preset.desktop);
            setSettingField('title.font_size_tablet', preset.tablet);
            setSettingField('title.font_size_mobile', preset.mobile);
            applyingPreset = false;
        });
    }

    var photoShadeSelect = document.getElementById('hero-photo-shade');
    if (photoShadeSelect) {
        photoShadeSelect.addEventListener('change', function () {
            var preset = shadePresets[photoShadeSelect.value];
            if (!preset) return;
            applyingPreset = true;
            setSettingField('layout.overlay_opacity', preset.opacity);
            applyingPreset = false;
        });
    }

    // --- Visual 3x3 position picker (synced with the desktop dropdown) ---
    function syncPositionGrid() {
        var current = desktopPositionValue();
        preview.querySelectorAll('.hero-position-cell').forEach(function (cell) {
            cell.classList.toggle('is-active', cell.getAttribute('data-position') === current);
        });
    }

    var positionGrid = document.getElementById('hero-position-grid');
    if (positionGrid) {
        positionGrid.querySelectorAll('.hero-position-cell').forEach(function (cell) {
            cell.addEventListener('click', function () {
                var select = settingField('alignment.position');
                if (select) {
                    select.value = cell.getAttribute('data-position');
                    setPreviewValue(select);
                }
            });
        });
    }

    function updateTitlePreview() {
        var previewTitle = document.getElementById('hero-preview-title');
        var fullTitle = title && title.value.trim() ? title.value.trim() : 'Your hero title';
        var raw = highlight ? highlight.value.trim() : '';
        var phrases = raw.split('|').map(function (s) { return s.trim(); }).filter(function (s) { return s !== ''; });
        previewTitle.textContent = '';
        if (!phrases.length) {
            previewTitle.textContent = fullTitle;
            return;
        }
        var lowerTitle = fullTitle.toLowerCase();
        var matches = [];
        phrases.forEach(function (phrase) {
            var pos = lowerTitle.indexOf(phrase.toLowerCase());
            if (pos >= 0) {
                matches.push({ start: pos, length: phrase.length });
            }
        });
        matches.sort(function (a, b) { return a.start === b.start ? b.length - a.length : a.start - b.start; });
        var cursor = 0;
        matches.forEach(function (match) {
            if (match.start < cursor) return;
            previewTitle.appendChild(document.createTextNode(fullTitle.substring(cursor, match.start)));
            var span = document.createElement('span');
            span.textContent = fullTitle.substring(match.start, match.start + match.length);
            previewTitle.appendChild(span);
            cursor = match.start + match.length;
        });
        previewTitle.appendChild(document.createTextNode(fullTitle.substring(cursor)));
    }

    form.querySelectorAll('[data-preview-setting]').forEach(function (field) {
        setPreviewValue(field);
        field.addEventListener('input', function () { setPreviewValue(field); detectPresets(); });
        field.addEventListener('change', function () { setPreviewValue(field); detectPresets(); });
    });
    detectPresets();
    syncPositionGrid();
    syncShadePresetState();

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
            var path = field.getAttribute('data-preview-setting');
            var value = getDefault(path);
            if (path === 'layout.gradient_enabled') {
                value = (value === true || value === 1 || value === '1') ? '1' : '0';
            }
            field.value = value;
            setPreviewValue(field);
        });
        detectPresets();
        syncPositionGrid();
        syncShadePresetState();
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
            row.innerHTML = '<input type="text" name="hero_facts[]" class="form-control" maxlength="120" placeholder="Enter a point"><div class="input-group-append"><button type="button" class="btn btn-outline-secondary hero-move-fact-up" aria-label="Move point up">&uarr;</button><button type="button" class="btn btn-outline-secondary hero-move-fact-down" aria-label="Move point down">&darr;</button><button type="button" class="btn btn-outline-danger hero-remove-fact" aria-label="Remove point">&times;</button></div>';
            factsList.appendChild(row);
            updateFactPreview();
        });
    }
})();
</script>
