<?php

namespace App\Http\Requests\SuperAdmin\User;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'username'=>'required|unique:users',
            'name'=>'required',
            'email'=>'required',
            'role'=>'required|exists:roles,slug',
            'status'=>'required',
            'phone'=>'required',
            'address'=>'required',
            'image'=>'mimes:jpeg,jpg,png,gif',
            'password'=>'required|confirmed|min:6',
        ];
    }
}
