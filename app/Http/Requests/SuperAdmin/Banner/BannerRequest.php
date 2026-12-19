<?php

namespace App\Http\Requests\SuperAdmin\Banner;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $this->merge([
            'hero_settings' => \App\Models\Model\SuperAdmin\Banner\Banner::normalizedHeroSettings(
                $this->input('hero_settings', [])
            ),
        ]);
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $bannerId = $this->route('banner') ?? $this->route('id');
        $existing = $bannerId ? \App\Models\Model\SuperAdmin\Banner\Banner::find($bannerId) : null;
        $mediaType = $this->input('media_type', $existing ? ($existing->media_type ?: 'image') : 'image');
        $safeUrl = function ($attribute, $value, $fail) {
            $scheme = parse_url(trim($value), PHP_URL_SCHEME);
            if ($scheme && !in_array(strtolower($scheme), ['http', 'https', 'mailto', 'tel'], true)) {
                $fail('The ' . str_replace('_', ' ', $attribute) . ' must use a safe URL scheme.');
            }
        };

        $rules = [
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'highlight_text' => 'nullable|string|max:255',
            'additional_text' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'hero_facts' => 'nullable|array|max:12',
            'hero_facts.*' => 'nullable|string|max:120',
            'hero_facts_present' => 'required|accepted',
            'hero_settings' => 'required|array:title,alignment,layout,buttons',
            'hero_settings.title' => 'required|array:font_family,font_size_desktop,font_size_tablet,font_size_mobile,font_weight,line_height,letter_spacing,color,highlight_color,highlight_font_family,highlight_style,highlight_weight,transform,max_width,margin_bottom',
            'hero_settings.alignment' => 'required|array:position,position_tablet,position_mobile,desktop_horizontal,desktop_vertical,desktop_text,tablet_horizontal,tablet_vertical,tablet_text,mobile_horizontal,mobile_vertical,mobile_text',
            'hero_settings.layout' => 'required|array:mode,section_height_desktop,section_height_tablet,section_height_mobile,min_height,max_content_width,content_width_desktop,content_width_tablet,content_width_mobile,padding_top_desktop,padding_bottom_desktop,padding_left_desktop,padding_right_desktop,padding_top_tablet,padding_bottom_tablet,padding_left_tablet,padding_right_tablet,padding_top_mobile,padding_bottom_mobile,padding_left_mobile,padding_right_mobile,background_position_desktop,background_position_tablet,background_position_mobile,background_size,mobile_button_layout,background_color,overlay_color,overlay_opacity,gradient_enabled,border_radius',
            'hero_settings.buttons' => 'required|array:primary,secondary',
            'hero_settings.buttons.primary' => 'required|array:style,visible,background,text,border,border_width,radius,font_size,font_weight,padding_y,padding_x,hover_background,hover_text',
            'hero_settings.buttons.secondary' => 'required|array:style,visible,background,text,border,border_width,radius,font_size,font_weight,padding_y,padding_x,hover_background,hover_text',
            'button_text' => 'nullable|string|max:100',
            'button_link' => ['nullable', 'string', 'max:500', $safeUrl],
            'button2_text' => 'nullable|string|max:100',
            'button2_link' => ['nullable', 'string', 'max:500', $safeUrl],
            'media_type' => 'required|in:image,video',
            'display_location' => 'required|in:home_slider,page_banner',
            'status' => 'required|in:active,in_active',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'video' => 'nullable|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200',
            'remove_image' => 'nullable|boolean',
            'remove_video' => 'nullable|boolean',
        ];

        $fontFamily = ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9 ,\'"-]+$/'];
        $color = ['required', 'string', 'regex:/^(#[0-9a-fA-F]{6}|transparent)$/'];
        foreach (['font_family', 'highlight_font_family'] as $field) {
            $rules['hero_settings.title.' . $field] = $fontFamily;
        }
        foreach (['font_size_desktop', 'font_size_tablet', 'font_size_mobile'] as $field) {
            $rules['hero_settings.title.' . $field] = 'required|numeric|min:12|max:180';
        }
        $rules['hero_settings.title.font_weight'] = 'required|in:300,400,500,600,700,800,900';
        $rules['hero_settings.title.line_height'] = 'required|numeric|min:0.7|max:2.5';
        $rules['hero_settings.title.letter_spacing'] = 'required|numeric|min:-10|max:20';
        $rules['hero_settings.title.color'] = $color;
        $rules['hero_settings.title.highlight_color'] = $color;
        $rules['hero_settings.title.highlight_style'] = 'required|in:normal,italic';
        $rules['hero_settings.title.highlight_weight'] = 'required|in:300,400,500,600,700,800,900';
        $rules['hero_settings.title.transform'] = 'required|in:none,uppercase,lowercase,capitalize';
        foreach (['max_width' => '100,1200', 'margin_bottom' => '0,120'] as $field => $range) {
            list($min, $max) = explode(',', $range);
            $rules['hero_settings.title.' . $field] = 'required|numeric|min:' . $min . '|max:' . $max;
        }

        $heroPositions = implode(',', array_keys(\App\Models\Model\SuperAdmin\Banner\Banner::heroPositionOptions()));
        $rules['hero_settings.alignment.position'] = 'required|in:' . $heroPositions;
        $rules['hero_settings.alignment.position_tablet'] = 'nullable|in:' . $heroPositions;
        $rules['hero_settings.alignment.position_mobile'] = 'nullable|in:' . $heroPositions;
        foreach (['desktop', 'tablet', 'mobile'] as $device) {
            $rules['hero_settings.alignment.' . $device . '_horizontal'] = 'required|in:left,center,right';
            $rules['hero_settings.alignment.' . $device . '_vertical'] = 'required|in:top,center,bottom';
            $rules['hero_settings.alignment.' . $device . '_text'] = 'required|in:left,center,right';
        }

        $layoutRanges = [
            'section_height_desktop' => '200,1600',
            'section_height_tablet' => '200,1400',
            'section_height_mobile' => '200,1200',
            'min_height' => '0,1200',
            'max_content_width' => '320,2000',
            'content_width_desktop' => '10,100',
            'content_width_tablet' => '10,100',
            'content_width_mobile' => '10,100',
            'overlay_opacity' => '0,100',
            'border_radius' => '0,100',
        ];
        foreach (['desktop', 'tablet', 'mobile'] as $device) {
            $layoutRanges['padding_top_' . $device] = '0,300';
            $layoutRanges['padding_bottom_' . $device] = '0,300';
            $layoutRanges['padding_left_' . $device] = '0,200';
            $layoutRanges['padding_right_' . $device] = '0,200';
        }
        $rules['hero_settings.layout.mode'] = 'required|in:full,boxed,split';
        foreach ($layoutRanges as $field => $range) {
            list($min, $max) = explode(',', $range);
            $rules['hero_settings.layout.' . $field] = 'required|numeric|min:' . $min . '|max:' . $max;
        }
        foreach (['background_position_desktop', 'background_position_tablet', 'background_position_mobile'] as $field) {
            $rules['hero_settings.layout.' . $field] = 'required|in:center center,center 42%,center top,center bottom,left center,right center,left top,right top';
        }
        $rules['hero_settings.layout.background_size'] = 'required|in:cover,contain,auto';
        $rules['hero_settings.layout.mobile_button_layout'] = 'required|in:horizontal,vertical';
        $rules['hero_settings.layout.background_color'] = $color;
        $rules['hero_settings.layout.overlay_color'] = 'required|regex:/^#[0-9a-fA-F]{6}$/';
        $rules['hero_settings.layout.gradient_enabled'] = 'required|boolean';

        foreach (['primary', 'secondary'] as $button) {
            $prefix = 'hero_settings.buttons.' . $button . '.';
            $rules[$prefix . 'style'] = 'required|in:solid,outline,minimal';
            $rules[$prefix . 'visible'] = 'required|boolean';
            foreach (['background', 'text', 'border', 'hover_background', 'hover_text'] as $field) {
                $rules[$prefix . $field] = $color;
            }
            foreach (['border_width' => '0,10', 'radius' => '0,80', 'font_size' => '8,32', 'padding_y' => '0,40', 'padding_x' => '0,60'] as $field => $range) {
                list($min, $max) = explode(',', $range);
                $rules[$prefix . $field] = 'required|numeric|min:' . $min . '|max:' . $max;
            }
            $rules[$prefix . 'font_weight'] = 'required|in:300,400,500,600,700,800,900';
        }

        if ($mediaType === 'video') {
            $hasExistingVideo = $existing && !empty($existing->video) && !$this->boolean('remove_video');
            $hasNewVideo = $this->hasFile('video');
            $rules['video'] = ($hasExistingVideo || $hasNewVideo ? 'nullable' : 'required') . '|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200';
            // image optional as poster
            $rules['image'] = 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120';
        } else {
            $hasExistingImage = $existing && !empty($existing->image) && !$this->boolean('remove_image');
            $hasNewImage = $this->hasFile('image');
            $rules['image'] = ($hasExistingImage || $hasNewImage || $this->boolean('remove_image') ? 'nullable' : 'required') . '|mimes:jpeg,jpg,png,gif,webp|max:5120';
            $rules['video'] = 'nullable|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200';
        }

        return $rules;
    }
}
