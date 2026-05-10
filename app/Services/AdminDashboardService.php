<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Assignment;
use App\Models\Assistant;
use App\Models\Student;
use App\Models\University;
use App\Models\User;

class AdminDashboardService
{
    /**
     * Build the admin dashboard summary payload.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(): array
    {
        return [
            'stats' => [
                'users' => User::count(),
                'students' => Student::count(),
                'assistants' => Assistant::count(),
                'universities' => University::count(),
                'applications' => Application::count(),
                'assignments' => Assignment::count(),
                'unassignedApplications' => Application::query()
                    ->whereNull('assistant_id')
                    ->count(),
            ],
            'recentApplications' => Application::query()
                ->with(['student.user', 'assistant.user', 'university'])
                ->latest()
                ->take(5)
                ->get(),
            'recentAssignments' => Assignment::query()
                ->with(['student.user', 'assistant.user'])
                ->latest()
                ->take(5)
                ->get(),
            'recentUsers' => User::query()
                ->latest()
                ->take(5)
                ->get(),
            'quickLinks' => [
                [
                    'label' => 'Manage Users',
                    'description' => 'Review accounts and role-based profiles.',
                    'route' => route('admin.users.index'),
                ],
                [
                    'label' => 'Manage Universities',
                    'description' => 'Create and update university records.',
                    'route' => route('admin.universities.index'),
                ],
                [
                    'label' => 'Review Applications',
                    'description' => 'Monitor application progress and status.',
                    'route' => route('admin.applications.index'),
                ],
                [
                    'label' => 'Create Assignment',
                    'description' => 'Assign assistants to students quickly.',
                    'route' => route('admin.assignments.create'),
                ],
            ],
        ];
    }
}
