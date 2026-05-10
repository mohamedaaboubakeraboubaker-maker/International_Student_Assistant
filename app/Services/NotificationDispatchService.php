<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationDispatchService
{
    public function notify(User $user, string $title, string $body, string $type = 'system'): Notification
    {
        return Notification::create([
            'user_id' => $user->id,
            'title' => $title,
            'body' => $body,
            'type' => $type,
        ]);
    }
}
