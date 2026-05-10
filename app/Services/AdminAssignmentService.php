<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\Assistant;
use App\Models\Student;
use App\Models\User;

class AdminAssignmentService
{
    /**
     * @return array<string, mixed>
     */
    public function getIndexData(): array
    {
        return [
            'assignments' => Assignment::query()
                ->with(['student.user', 'assistant.user'])
                ->latest()
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getCreateData(): array
    {
        return [
            'students' => Student::query()
                ->with('user')
                ->orderBy('id')
                ->get(),
            'assistants' => Assistant::query()
                ->with('user')
                ->orderBy('id')
                ->get(),
                
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function store(array $data): Assignment
    {
        $assignment = Assignment::create([
            'student_id' => $data['student_id'],
            'assistant_id' => $data['assistant_id'],
            'assigned_at' => $data['assigned_at'] ?? now()->toDateString(),
        ]);

        $assignment->load(['student.user', 'assistant.user']);

        $notifications = new NotificationDispatchService();

        if ($assignment->student?->user instanceof User) {
            $notifications->notify(
                $assignment->student->user,
                'Assistant Assigned',
                'An assistant has been assigned to support your application process.',
                'assignment'
            );
        }

        if ($assignment->assistant?->user instanceof User) {
            $notifications->notify(
                $assignment->assistant->user,
                'New Student Assignment',
                'A new student has been assigned to you for application support.',
                'assignment'
            );
        }

        return $assignment;
    }
}
