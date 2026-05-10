<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;

class AssistantDashboardService
{
    /**
     * Build the assistant dashboard payload.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(User $user): array
    {
        $assistant = $user->assistant()
            ->with([
                'assignments.student.user',
                'applications.student.user',
                'applications.university',
            ])
            ->first();

        $recentMessages = $user->receivedMessages()
            ->with(['sender', 'application.university'])
            ->latest()
            ->take(5)
            ->get();

        $recentNotifications = $user->notifications()
            ->latest()
            ->take(5)
            ->get();

        $assignedStudents = $assistant?->assignments
            ->sortByDesc('assigned_at')
            ->values() ?? collect();

        $managedApplications = $assistant?->applications
            ->sortByDesc('created_at')
            ->values() ?? collect();

        return [
            'assistant' => $assistant,
            'assignedStudentCount' => $this->countUniqueAssignedStudents($assignedStudents),
            'applicationCount' => $managedApplications->count(),
            'recentAssignedStudents' => $assignedStudents->take(5),
            'recentApplications' => $managedApplications->take(5),
            'recentMessages' => $recentMessages,
            'recentNotifications' => $recentNotifications,
        ];
    }

    /**
     * @param  Collection<int, mixed>  $assignments
     */
    private function countUniqueAssignedStudents(Collection $assignments): int
    {
        return $assignments
            ->pluck('student_id')
            ->unique()
            ->count();
    }
}
