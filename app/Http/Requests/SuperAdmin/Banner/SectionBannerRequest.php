<?php

namespace App\Http\Requests\SuperAdmin\Banner;

use App\Models\Model\SuperAdmin\Banner\SectionBanner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SectionBannerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $routeName = $this->route() ? $this->route()->getName() : null;
        $bannerId = $this->route('id');
        $existing = $bannerId ? SectionBanner::find($bannerId) : null;

        $layout = $this->input('layout', $existing ? ($existing->layout ?: 'full_width') : 'full_width');
        $page = $this->input('page', $existing ? $existing->page : 'home');
        $needsImage = in_array($layout, SectionBanner::layoutsRequiringImage(), true);
        $hasExistingImage = $existing && !empty($existing->image) && !$this->boolean('remove_image');
        $imageRequired = $needsImage && !$hasExistingImage && !$this->hasFile('image') && !$this->boolean('remove_image');

        $anchorKeys = array_keys(SectionBanner::anchorsForPage($page));

        return [
            'title' => ($layout === 'image_only' ? 'nullable' : 'required') . '|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'image' => ($imageRequired ? 'required' : 'nullable') . '|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'mobile_image' => 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'remove_image' => 'nullable|boolean',
            'remove_mobile_image' => 'nullable|boolean',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'image_link' => 'nullable|string|max:255',
            'page' => 'required|in:' . implode(',', array_keys(SectionBanner::pageOptions())),
            'anchor' => ['required', Rule::in($anchorKeys)],
            'layout' => 'required|in:' . implode(',', array_keys(SectionBanner::layoutOptions())),
            'banner_width' => 'required|in:' . implode(',', array_keys(SectionBanner::widthOptions())),
            'text_align' => 'required|in:' . implode(',', array_keys(SectionBanner::textAlignOptions())),
            'vertical_align' => 'required|in:' . implode(',', array_keys(SectionBanner::verticalAlignOptions())),
            'image_position' => 'required|in:' . implode(',', array_keys(SectionBanner::imagePositionOptions())),
            'bg_color' => 'required|in:' . implode(',', array_keys(SectionBanner::bgColorOptions())),
            'desktop_height' => 'required|in:' . implode(',', array_keys(SectionBanner::heightOptions())),
            'mobile_height' => 'required|in:' . implode(',', array_keys(SectionBanner::heightOptions())),
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,in_active',
            'order' => 'nullable|integer|min:0',
        ];
    }

    public function messages()
    {
        return [
            'image.required' => 'Please upload a banner image for this layout, or choose the Text Only layout.',
            'anchor.in' => 'Please choose a valid section for the selected page and position.',
            'end_date.after_or_equal' => 'End date must be on or after the start date.',
        ];
    }
}
