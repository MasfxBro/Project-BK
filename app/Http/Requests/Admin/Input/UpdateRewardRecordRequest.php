<?php

namespace App\Http\Requests\Admin\Input;

use App\Http\Requests\Admin\SuperAdminRequest;

class UpdateRewardRecordRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'reward_type_id' => ['required', 'exists:reward_types,id'],
            'description' => ['required', 'string', 'max:2000'],
            'recorded_on' => ['required', 'date'],
        ];
    }
}
