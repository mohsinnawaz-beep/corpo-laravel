<?php

namespace Modules\Corporate\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateContactUsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "first_name"                =>  'required | max:32',
            "last_name"                 =>  'required | max:32',
            'phone_number'              =>  'required | min:10 | max:16 | regex:/^[0-9]+$/',
            "email"                     =>  'required | email | max:256',
            "correctional_facility"     =>  'required | max:256',
            "position"                  =>  'required | max:256',
            "subject"                   =>  'required',
            "schedule_one"              =>  'required | date |after_or_equal:today',
            "schedule_two"              =>  'required | date |after_or_equal:today',
            "presentation_type"         =>  'required',
            "virtual_platform"          =>  'required',
            "contact_message"           =>  'required | max: 256',
            "recaptcha"                 =>  'required'
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
}
