<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\ValidatesStudentFilters;

class ListRewardRecordsRequest extends SuperAdminRequest
{
    use ValidatesStudentFilters;

    public function rules(): array
    {
        return [
            ...$this->studentFilterRules(),
            'reward_type_id' => ['nullable', 'integer', 'exists:reward_types,id'],
        ];
    }
}
