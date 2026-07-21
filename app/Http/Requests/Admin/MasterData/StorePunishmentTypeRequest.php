<?php

namespace App\Http\Requests\Admin\MasterData;

use App\Http\Requests\Admin\SuperAdminRequest;

class StorePunishmentTypeRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:punishment_types,name'],
            'points' => ['required', 'integer', 'max:-1'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
