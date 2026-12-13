<?php

namespace App\Http\Requests\SuperAdmin\Video;

use App\Models\Model\SuperAdmin\Video\Video;
use Illuminate\Foundation\Http\FormRequest;

class VideoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $videoId = $this->route('id');
        $existing = $videoId ? Video::find($videoId) : null;
        $sourceType = $this->input('source_type', $existing ? $existing->source_type : 'youtube');

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'source_type' => 'required|in:file,youtube,instagram,tiktok,facebook,url',
            'video_url' => 'nullable|url|max:500',
            'external_url' => 'nullable|url|max:500',
            'video' => 'nullable|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200',
            'thumbnail' => 'nullable|mimes:jpeg,jpg,png,gif,webp|max:5120',
            'remove_video' => 'nullable|boolean',
            'remove_thumbnail' => 'nullable|boolean',
            'status' => 'required|in:active,in_active',
        ];

        if ($sourceType === 'file') {
            $hasExistingFile = $existing && !empty($existing->video_file) && !$this->boolean('remove_video');
            $rules['video'] = ($hasExistingFile || $this->hasFile('video') ? 'nullable' : 'required')
                . '|mimetypes:video/mp4,video/webm,video/ogg,video/quicktime|max:51200';
            $rules['video_url'] = 'nullable|url|max:500';
        } else {
            $rules['video_url'] = 'required|url|max:500';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'video.required' => 'Please upload a video file, or choose a social / YouTube link instead.',
            'video_url.required' => 'Please paste the video link (YouTube, Instagram, TikTok or Facebook URL).',
            'video_url.url' => 'Please enter a valid video URL.',
        ];
    }
}
