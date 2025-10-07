<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EnrollFingerprintRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'mobile_no' => ['required','regex:/^(?:\\+?88)?01[3-9]\\d{8}$/'],
            'fp_template' => ['required','string'],       // Base64/HEX/raw payload
            'device_id' => ['nullable','string','max:100'],
            'captured_at' => ['nullable','date'],
        ];
    }
}

