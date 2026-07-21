<?php

namespace App\Http\Requests\Admin\MasterData;

use App\Http\Requests\Admin\SuperAdminRequest;

class StoreMajorRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:majors,name'],
        ];
    }
}
