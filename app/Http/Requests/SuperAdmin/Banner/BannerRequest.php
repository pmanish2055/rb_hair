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
        return [
            'title'=>'required',
            'content'=>'required',
            'image'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'display_location'=>'required|in:home_slider,page_banner',
            'status'=>'required',
        ];
    }
}
