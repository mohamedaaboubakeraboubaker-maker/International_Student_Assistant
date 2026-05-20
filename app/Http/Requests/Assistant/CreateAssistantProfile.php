<?php

namespace App\Http\Requests\Assistant;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateStudentProfile extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAssistant() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
        'phone' => ['required', 'string', 'max:30'],
        'specialization' => ['nullable', 'string', 'max:150'],
        'years_of_experience' => ['nullable', 'integer', 'min:0', 'max:60'],
        'bio' => ['nullable', 'string', 'max:2000'],
        'profile_image' => [
            'nullable', // sadece bu opsiyonel kalsın
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ];
    }
}