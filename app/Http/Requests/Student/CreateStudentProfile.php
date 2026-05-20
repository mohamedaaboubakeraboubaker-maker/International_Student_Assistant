<?php

namespace App\Http\Requests\Student;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateStudentProfile extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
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
        'date_of_birth' => ['required', 'date', 'before:today'],
        'nationality' => ['required', 'string', 'max:100'],
        'passport_number' => ['required', 'string', 'max:100'],
        'current_country' => ['required', 'string', 'max:100'],

        'profile_image' => [
            'nullable', // sadece bu opsiyonel kalsın
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ];
    }
}
