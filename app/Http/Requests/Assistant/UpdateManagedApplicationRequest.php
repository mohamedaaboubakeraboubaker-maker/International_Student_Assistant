<?php

namespace App\Http\Requests\Assistant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateManagedApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAssistant() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['draft', 'submitted', 'in_review', 'accepted', 'rejected'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
