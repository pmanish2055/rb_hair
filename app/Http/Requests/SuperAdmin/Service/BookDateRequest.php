<?php

namespace App\Http\Requests\SuperAdmin\Service;

use Illuminate\Foundation\Http\FormRequest;

class BookDateRequest extends FormRequest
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
            'service_id'=>'required',
            'start_date'=>'required',
            'end_date'=>'required',
            'service_time'=>'required',
            'status'=>'required',
        ];
    }
}
