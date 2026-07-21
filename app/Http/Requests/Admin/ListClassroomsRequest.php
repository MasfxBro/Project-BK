<?php

namespace App\Http\Requests\Admin;

class ListClassroomsRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'major_id' => ['nullable', 'integer', 'exists:majors,id'],
            'cohort' => ['nullable', 'string', 'max:50'],
        ];
    }
}
