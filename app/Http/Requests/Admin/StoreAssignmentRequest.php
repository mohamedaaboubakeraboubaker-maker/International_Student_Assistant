<?php

namespace App\Http\Requests\Admin;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        // return [
        //     'student_id' => ['required', 'integer', 'exists:students,id'],
        //     'assistant_id' => ['required', 'integer', 'exists:assistants,id'],
        //     'assigned_at' => ['nullable', 'date'],
        // ];

        
        return [
                'student_id' => [
                'required',
                'integer',
                'exists:students,id',
        Rule::unique('assignments')->where(function ($query) {
                return $query->where('assistant_id', $this->assistant_id);
            }),
        ],
                'assistant_id' => [
                'required',
                'integer',
                'exists:assistants,id',
            ],
        '   assigned_at' => [
            'nullable',
            'date',
        ],
    ];



    }

        public function messages(): array
    {
    return [
        'student_id.unique' =>
            'This student is already assigned to this assistant.',
    ];
    }
}
