<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class AdminOfficerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'officer_name' => ['required', 'string', 'max:255'],
            'officer_class' => ['required', 'string', 'max:100'],
            'officer_nis' => ['required', 'string', 'max:100'],
        ];
    }
}
