<?php

namespace App\Http\Requests\Admin\Input;

use App\Http\Requests\Admin\AdminInputRequest;
use Illuminate\Validation\Validator;

class StoreRewardPunishmentInputRequest extends AdminInputRequest
{
    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:students,id'],
            'recorded_on' => ['required', 'date'],
            'reward_type_id' => ['nullable', 'exists:reward_types,id'],
            'reward_description' => ['nullable', 'required_with:reward_type_id', 'string', 'max:2000'],
            'punishment_type_id' => ['nullable', 'exists:punishment_types,id'],
            'punishment_description' => ['nullable', 'required_with:punishment_type_id', 'string', 'max:2000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->filled('reward_type_id') && ! $this->filled('punishment_type_id')) {
                    $validator->errors()->add('reward_type_id', 'Isi minimal reward atau punishment.');
                }
            },
        ];
    }
}
