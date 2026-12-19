<?php

namespace App\Http\Requests\SuperAdmin;

use Illuminate\Foundation\Http\FormRequest;

class HomepageSectionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $safeUrl = function ($attribute, $value, $fail) {
            $scheme = parse_url(trim((string) $value), PHP_URL_SCHEME);
            if ($scheme && !in_array(strtolower($scheme), ['http', 'https', 'mailto', 'tel'], true)) {
                $fail('The ' . str_replace('_', ' ', $attribute) . ' must use a safe URL scheme.');
            }
        };

        return [
            'eyebrow' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:5000',
            'content' => 'nullable|string',
            'points_text' => 'nullable|string|max:5000',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'remove_image' => 'nullable|boolean',
            'button_text' => 'nullable|string|max:100',
            'button_link' => ['nullable', 'string', 'max:255', $safeUrl],
            'button2_text' => 'nullable|string|max:100',
            'button2_link' => ['nullable', 'string', 'max:255', $safeUrl],
            'status' => 'required|in:active,in_active',
            'sort_order' => 'nullable|integer|min:0',
            'bg_opacity' => 'nullable|integer|min:0|max:100',
        ];
    }
}
