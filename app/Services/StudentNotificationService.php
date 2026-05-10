<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class StudentNotificationService
{
    /**
     * @return array<string, mixed>
     */
    public function getIndexData(User $user): array
    {
        $this->getStudentOrFail($user);

        return [
            'notifications' => $user->notifications()
                ->latest()
                ->get(),
        ];
    }

    public function findForStudent(User $user, int $notificationId): Notification
    {
        $this->getStudentOrFail($user);

        $notification = $user->notifications()
            ->findOrFail($notificationId);

        if ($notification->read_at === null) {
            $notification->forceFill(['read_at' => now()])->save();
        }

        return $notification->fresh();
    }

    private function getStudentOrFail(User $user)
    {
        $student = $user->student;

        if ($student === null) {
            throw new ModelNotFoundException('Student profile not found.');
        }

        return $student;
    }
}
