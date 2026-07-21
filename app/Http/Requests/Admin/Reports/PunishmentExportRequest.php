<?php

namespace App\Http\Requests\Admin\Reports;

use App\Http\Requests\Admin\SuperAdminRequest;
use App\Http\Requests\Concerns\ValidatesStudentFilters;

class PunishmentExportRequest extends SuperAdminRequest
{
    use ValidatesStudentFilters;

    public function rules(): array
    {
        return [
            ...collect($this->studentFilterRules())->except('search')->all(),
            'punishment_type_id' => ['nullable', 'integer', 'exists:punishment_types,id'],
        ];
    }
}
