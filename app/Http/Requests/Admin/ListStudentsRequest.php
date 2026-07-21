<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Concerns\ValidatesStudentFilters;

class ListStudentsRequest extends SuperAdminRequest
{
    use ValidatesStudentFilters;

    public function rules(): array
    {
        return $this->studentFilterRules();
    }
}
