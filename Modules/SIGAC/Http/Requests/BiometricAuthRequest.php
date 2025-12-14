<?php

namespace Modules\SIGAC\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BiometricAuthRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'biometric_code' => ['required', 'string'],
        ];
    }
}
