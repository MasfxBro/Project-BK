<?php

namespace App\Http\Requests\Admin\MasterData;

use App\Http\Requests\Admin\SuperAdminRequest;
use Illuminate\Validation\Rule;

class UpdateRewardTypeRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('reward_types', 'name')->ignore($this->route('reward_type'))],
            'points' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
