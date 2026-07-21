<?php

namespace App\Http\Requests\Admin;

class SearchOnlyRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
        ];
    }
}
