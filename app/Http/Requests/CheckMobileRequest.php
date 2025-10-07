<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckMobileRequest extends FormRequest
{
    public function rules(): array
    {
        return ['mobile_no' => ['required','regex:/^(?:\\+?88)?01[3-9]\\d{8}$/']];
    }
}

