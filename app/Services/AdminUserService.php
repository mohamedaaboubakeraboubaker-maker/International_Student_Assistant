<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserService
{
    /**
     * @return array<string, mixed>
     */
    public function getIndexData(Request $request): array
    {
        $role = $request->string('role')->toString();

        $users = User::query()
            ->with(['student', 'assistant'])
            ->when($role !== '', function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return [
            'users' => $users,
            'roleOptions' => User::roles(),
            'selectedRole' => $role,
        ];
    }

    public function findOrFail(int $userId): User
    {
        return User::query()
            ->with([
                'student.applications.university',
                'student.assignments.assistant.user',
                'assistant.applications.university',
                'assistant.assignments.student.user',
                'notifications',
                'sentMessages',
                'receivedMessages',
            ])
            ->findOrFail($userId);
    }
}
