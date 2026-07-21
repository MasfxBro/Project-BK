<?php

namespace App\Http\Requests\Admin\Reports;

use App\Http\Requests\Admin\SuperAdminRequest;
use App\Http\Requests\Concerns\ValidatesStudentFilters;

class StudentExportRequest extends SuperAdminRequest
{
    use ValidatesStudentFilters;

    public function rules(): array
    {
        return collect($this->studentFilterRules())->except('search')->all();
    }
}
