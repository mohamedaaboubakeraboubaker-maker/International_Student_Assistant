<?php

namespace App\Services;

use App\Models\Assistant;
use App\Models\User;

class AssistantProfileService
{
    /**
     * @return array<string, mixed>
     */
    public function getEditData(User $user): array
    {
        return [
            'assistant' => $user->assistant ?? new Assistant(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    // public function update(User $user, array $data): Assistant
    // {
    //     $assistant = $user->assistant()->firstOrNew();
    //     $assistant->user()->associate($user);
    //     $assistant->fill($data);
    //     $assistant->save();

    //     return $assistant;
    // }

    public function update(User $user, array $data): Assistant
    {
        return $user->assistant()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'phone' => $data['phone'] ?? null,
                'profile_image' => $data['profile_image'] ?? null,
                'specialization' => $data['specialization'] ?? null,
                'years_of_experience' => $data['years_of_experience'] ?? null,
                'bio' => $data['bio'] ?? null,
            ]
        );
    }




    public function store(User $user, array $data): Assistant
    {
    return Assistant::create([
        'user_id' => $user->id,
        'phone' => $data['phone'] ?? null,
        'profile_image' => $data['profile_image'] ?? null,
        'specialization'=>$data['specialization']??null,
        'years_of_experience'=>$data['years_of_experience']??null,
        'bio'=>$data['bio']??null
    ]);
    }
}
