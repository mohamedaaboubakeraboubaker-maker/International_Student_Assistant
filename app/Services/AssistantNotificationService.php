<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AssistantNotificationService
{
    /**
     * @return array<string, mixed>
     */
    public function getIndexData(User $user): array
    {
        $this->getAssistantOrFail($user);

        return [
            'notifications' => $user->notifications()
                ->latest()
                ->get(),
        ];
    }

    public function findForAssistant(User $user, int $notificationId): Notification
    {
        $this->getAssistantOrFail($user);

        $notification = $user->notifications()
            ->findOrFail($notificationId);

        if ($notification->read_at === null) {
            $notification->forceFill(['read_at' => now()])->save();
        }

        return $notification->fresh();
    }

    private function getAssistantOrFail(User $user)
    {
        $assistant = $user->assistant;

        if ($assistant === null) {
            throw new ModelNotFoundException('Assistant profile not found.');
        }

        return $assistant;
    }
}
