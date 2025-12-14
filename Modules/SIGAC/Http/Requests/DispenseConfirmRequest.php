<?php

namespace Modules\SIGAC\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DispenseConfirmRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'key_id' => ['required', 'integer', 'exists:keys,id'],
            'slot_id' => ['required', 'integer', 'exists:wheel_slots,id'],
        ];
    }
}
