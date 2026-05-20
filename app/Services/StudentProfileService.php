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







    public function store(User $user, array $data): Student
    {
    return Student::create([
        'user_id' => $user->id,
        'phone' => $data['phone'] ?? null,
        'date_of_birth' => $data['date_of_birth'] ?? null,
        'nationality' => $data['nationality'] ?? null,
        'passport_number' => $data['passport_number'] ?? null,
        'current_country' => $data['current_country'] ?? null,
        'profile_image' => $data['profile_image'] ?? null,
    ]);
    }



    /**
     * @param  array<string, mixed>  $data
     */
    // public function update(User $user, array $data): Student
    // {
    //     $student = $user->student()->firstOrNew();
    //     $student->user()->associate($user);
    //     $student->fill($data);
    //     $student->save();

    //     return $student;
    // }


        public function update(User $user, array $data): Student
        {
            return $user->student()->updateOrCreate(
                ['user_id' => $user->id],
                $data
            );
        }


}
