<?php

namespace App\Http\Requests\Admin\MasterData;

use App\Http\Requests\Admin\SuperAdminRequest;
use Illuminate\Validation\Rule;

class UpdateMajorRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('majors', 'name')->ignore($this->route('major'))],
        ];
    }
}
