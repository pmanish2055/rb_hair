<?php

namespace App\Http\Requests\FrontEnd\Career;

use Illuminate\Foundation\Http\FormRequest;

class CareerRequest extends FormRequest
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
            'name'=>'required|string|max:255',
            'email'=>'required|email|max:255',
            'phone'=>'required|string|max:30',
            'address'=>'required|string|max:255',
            'cv'=>'nullable|file|mimes:pdf,doc,docx|max:5120',

        ];
    }
}
