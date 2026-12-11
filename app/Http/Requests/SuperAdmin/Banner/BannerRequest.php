<?php

namespace App\Http\Requests\SuperAdmin\Banner;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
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

        $rules = [
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:500',
            'button2_text' => 'nullable|string|max:100',
            'button2_link' => 'nullable|string|max:500',
            'media_type' => 'required|in:image,video',
            'display_location' => 'required|in:home_slider,page_banner',
            'status' => 'required',
            'image' => 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'video' => 'nullable|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200',
            'remove_image' => 'nullable|boolean',
            'remove_video' => 'nullable|boolean',
        ];

        if ($mediaType === 'video') {
            $hasExistingVideo = $existing && !empty($existing->video) && !$this->boolean('remove_video');
            $hasNewVideo = $this->hasFile('video');
            $rules['video'] = ($hasExistingVideo || $hasNewVideo ? 'nullable' : 'required') . '|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200';
            // image optional as poster
            $rules['image'] = 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120';
        } else {
            $hasExistingImage = $existing && !empty($existing->image) && !$this->boolean('remove_image');
            $hasNewImage = $this->hasFile('image');
            $rules['image'] = ($hasExistingImage || $hasNewImage ? 'nullable' : 'required') . '|mimes:jpeg,jpg,png,gif,webp|max:5120';
            $rules['video'] = 'nullable|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200';
        }

        return $rules;
    }
}
