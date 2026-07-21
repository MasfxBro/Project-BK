<?php

namespace App\Http\Requests\Public;

use App\Http\Requests\Concerns\ValidatesStudentFilters;
use Illuminate\Foundation\Http\FormRequest;

class StudentDirectoryRequest extends FormRequest
{
    use ValidatesStudentFilters;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->studentFilterRules();
    }
}
