<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'university_id' => ['required', 'integer', 'exists:universities,id'],
            'program_name' => ['required', 'string', 'max:255'],
            'intake_term' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['draft', 'submitted'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
