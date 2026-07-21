<?php

namespace App\Http\Requests\Admin\Reports;

use App\Http\Requests\Admin\SuperAdminRequest;
use App\Http\Requests\Concerns\ValidatesStudentFilters;

class RewardExportRequest extends SuperAdminRequest
{
    use ValidatesStudentFilters;

    public function rules(): array
    {
        return [
            ...collect($this->studentFilterRules())->except('search')->all(),
            'reward_type_id' => ['nullable', 'integer', 'exists:reward_types,id'],
        ];
    }
}
