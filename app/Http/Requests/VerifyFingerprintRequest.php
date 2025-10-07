<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyFingerprintRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'probe'      => ['required','string'], // Base64 by default
            'mobile_no'  => ['nullable','regex:/^(?:\\+?88)?01[3-9]\\d{8}$/'],
            // no 'format' field in DB; we assume Base64 payload
        ];
    }
}

