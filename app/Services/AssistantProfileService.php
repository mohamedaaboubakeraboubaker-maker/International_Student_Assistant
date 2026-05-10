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
    public function update(User $user, array $data): Assistant
    {
        $assistant = $user->assistant()->firstOrNew();
        $assistant->user()->associate($user);
        $assistant->fill($data);
        $assistant->save();

        return $assistant;
    }
}
