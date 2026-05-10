<?php

namespace App\Services;

use App\Models\Student;
use App\Models\User;

class StudentProfileService
{
    /**
     * @return array<string, mixed>
     */
    public function getEditData(User $user): array
    {
        return [
            'student' => $user->student ?? new Student(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, array $data): Student
    {
        $student = $user->student()->firstOrNew();
        $student->user()->associate($user);
        $student->fill($data);
        $student->save();

        return $student;
    }
}
