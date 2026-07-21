<?php

namespace App\Http\Requests\Admin\MasterData;

use App\Http\Requests\Admin\SuperAdminRequest;
use Illuminate\Validation\Rule;

class UpdatePunishmentTypeRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('punishment_types', 'name')->ignore($this->route('punishment_type'))],
            'points' => ['required', 'integer', 'max:-1'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
