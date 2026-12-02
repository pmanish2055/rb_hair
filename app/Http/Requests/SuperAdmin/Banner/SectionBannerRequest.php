<?php

namespace App\Http\Requests\SuperAdmin\Banner;

use Illuminate\Foundation\Http\FormRequest;

class SectionBannerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $routeName = $this->route() ? $this->route()->getName() : null;
        $imageRule = $routeName === 'section-banner.store' ? 'required' : 'sometimes';

        return [
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'content'     => 'nullable|string',
            'image'       => $imageRule . '|mimes:jpeg,jpg,png,gif,webp',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'placement'   => 'required|in:' . implode(',', array_keys(\App\Models\Model\SuperAdmin\Banner\SectionBanner::placementOptions())),
            'status'      => 'required|in:active,in_active',
        ];
    }
}
