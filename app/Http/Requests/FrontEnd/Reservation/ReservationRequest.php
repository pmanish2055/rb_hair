<?php

namespace App\Http\Requests\FrontEnd\Reservation;

use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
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
            'name'=>'required',
            'email'=>'required',
            'group_size'=>'required',
            'country'=>'required',
            'captcha' => 'required|captcha',
        ];
    }
}
