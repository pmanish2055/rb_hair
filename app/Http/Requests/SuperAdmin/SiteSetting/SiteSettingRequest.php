<?php

namespace App\Http\Requests\SuperAdmin\SiteSetting;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends FormRequest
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
            'email'=>'required',
            'tel_no'=>'required',
            'address'=>'required',
            'image'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'footer_image'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'iso_image'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'image_1'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'image_2'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'cloud_1'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'cloud_2'=>'sometimes|mimes:jpeg,jpg,png,gif',
            'cloud_3'=>'sometimes|mimes:jpeg,jpg,png,gif',

        ];
    }
}
