<?php

namespace App\Services;

use App\Models\Application;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class StudentApplicationService
{
    /**
     * @return array<string, mixed>
     */
    public function getIndexData(User $user): array
    {
        $student = $this->getStudentOrFail($user);

        return [
            'applications' => $student->applications()
                ->with(['university', 'assistant.user'])
                ->latest()
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getCreateData(User $user): array
    {
        $this->getStudentOrFail($user);

        return [
            'universities' => University::query()
                ->orderBy('name')
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getEditData(User $user, int $applicationId): array
    {
        return [
            'application' => $this->findForStudent($user, $applicationId),
            'universities' => University::query()
                ->orderBy('name')
                ->get(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function store(User $user, array $data): Application
    {
        $student = $this->getStudentOrFail($user);

        $application = Application::create([
            'student_id' => $student->id,
            'assistant_id' => null,
            'university_id' => $data['university_id'],
            'program_name' => $data['program_name'],
            'intake_term' => $data['intake_term'],
            'status' => $data['status'],
            'submitted_at' => $data['status'] === 'submitted' ? now()->toDateString() : null,
            'notes' => $data['notes'] ?? null,
        ]);

        (new NotificationDispatchService())->notify(
            $user,
            'Application Created',
            'Your university application has been created successfully.',
            'application_created'
        );

        return $application;
    }

    public function findForStudent(User $user, int $applicationId): Application
    {
        $student = $this->getStudentOrFail($user);

        return $student->applications()
            ->with(['university', 'assistant.user', 'documents'])
            ->findOrFail($applicationId);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, int $applicationId, array $data): Application
    {
        $application = $this->findForStudent($user, $applicationId);

        $application->fill([
            'university_id' => $data['university_id'],
            'program_name' => $data['program_name'],
            'intake_term' => $data['intake_term'],
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
            'submitted_at' => $data['status'] === 'submitted'
                ? ($application->submitted_at ?? now()->toDateString())
                : null,
        ]);

        $application->save();

        return $application->fresh(['university', 'assistant.user']);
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
