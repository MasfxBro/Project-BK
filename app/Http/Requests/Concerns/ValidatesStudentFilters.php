<?php

namespace App\Http\Requests\Concerns;

trait ValidatesStudentFilters
{
    protected function studentFilterRules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'classroom_id' => ['nullable', 'integer', 'exists:classrooms,id'],
            'major_id' => ['nullable', 'integer', 'exists:majors,id'],
            'cohort' => ['nullable', 'string', 'max:50'],
        ];
    }
}
