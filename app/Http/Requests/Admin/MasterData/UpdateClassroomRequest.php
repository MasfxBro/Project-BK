<?php

namespace App\Http\Requests\Admin\MasterData;

use App\Http\Requests\Admin\SuperAdminRequest;
use Illuminate\Validation\Rule;

class UpdateClassroomRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'major_id' => ['required', 'exists:majors,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('classrooms', 'name')
                    ->where(fn ($query) => $query
                        ->where('major_id', $this->input('major_id'))
                        ->where('cohort', $this->input('cohort')))
                    ->ignore($this->route('classroom')),
            ],
            'cohort' => ['required', 'string', 'max:50'],
        ];
    }
}
