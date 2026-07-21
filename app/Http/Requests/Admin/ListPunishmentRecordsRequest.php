<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\ValidatesStudentFilters;

class ListPunishmentRecordsRequest extends SuperAdminRequest
{
    use ValidatesStudentFilters;

    public function rules(): array
    {
        return [
            ...$this->studentFilterRules(),
            'punishment_type_id' => ['nullable', 'integer', 'exists:punishment_types,id'],
        ];
    }
}
