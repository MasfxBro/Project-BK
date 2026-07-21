<?php

namespace App\Http\Requests\Admin\Input;

use App\Http\Requests\Admin\SuperAdminRequest;

class UpdatePunishmentRecordRequest extends SuperAdminRequest
{
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'punishment_type_id' => ['required', 'exists:punishment_types,id'],
            'description' => ['required', 'string', 'max:2000'],
            'recorded_on' => ['required', 'date'],
        ];
    }
}
