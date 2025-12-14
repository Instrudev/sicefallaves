<?php

namespace Modules\SIGAC\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KeyReturnRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'biometric_code' => ['required', 'string'],
            'key_id' => ['required', 'integer', 'exists:keys,id'],
            'slot_id' => ['required', 'integer', 'exists:wheel_slots,id'],
        ];
    }
}
