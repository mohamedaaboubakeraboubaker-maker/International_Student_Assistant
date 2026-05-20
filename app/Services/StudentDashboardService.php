<?php

namespace App\Services;

use App\Models\Student;
use App\Models\User;

class StudentDashboardService
{
    /**
     * Build the student dashboard payload.
     *
     * @return array<string, mixed>
     */
    
    
    public function getDashboardData(User $user): array
    {
        $student = $user->student()
            ->with([
                'applications.university',
                'applications.assistant.user',
                'assignments.assistant.user',
            ])
            ->first();

        $recentMessages = $user->receivedMessages()
            ->with(['sender', 'application.university'])
            ->latest()
            ->take(5)
            ->get();

        $messageCount = $recentMessages->count();

        $recentNotifications = $user->notifications()
            ->latest()
            ->take(5)
            ->get();

            //bu array bir frontedn icin veriler doner
        return [
            //frontend'te student alanin veri
            'student' => $student,
            //profil hesaplama burada bir methoda cagiryoruz profil hesaplam
            'profileCompletion' => $this->calculateProfileCompletion($student),
            'assignedAssistant' => $student?->assignments
                ->sortByDesc('assigned_at')
                ->first()?->assistant,
            'applicationCount' => $student?->applications->count() ?? 0,
            'recentApplications' => $student?->applications
                ->sortByDesc('created_at')
                ->take(5)
                ->values() ?? collect(),
            'recentMessages' => $recentMessages,
            'recentNotifications' => $recentNotifications,
            'messageCount'=>$messageCount
        ];
    }

    private function calculateProfileCompletion(?Student $student): int
    {
        if (! $student instanceof Student) {
            return 0;
        }

        $fields = [
            $student->phone,
            $student->date_of_birth,
            $student->nationality,
            $student->passport_number,
            $student->current_country,
        ];

        $completedFields = collect($fields)
            ->filter(fn (mixed $value): bool => filled($value))
            ->count();

        return (int) round(($completedFields / count($fields)) * 100);
    }
}
