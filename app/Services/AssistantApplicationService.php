<?php

namespace App\Services;

use App\Models\Application;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AssistantApplicationService
{
    /**
     * @return array<string, mixed>
     */
    public function getIndexData(User $user): array
    {
        $assistant = $this->getAssistantOrFail($user);

        return [
            'applications' => $assistant->applications()
                ->with(['student.user', 'university'])
                ->latest()
                ->get(),
        ];
    }

    public function findForAssistant(User $user, int $applicationId): Application
    {
        $assistant = $this->getAssistantOrFail($user);

        return $assistant->applications()
            ->with(['student.user', 'university', 'documents'])
            ->findOrFail($applicationId);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(User $user, int $applicationId, array $data): Application
    {
        $application = $this->findForAssistant($user, $applicationId);

        $application->fill([
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
            'submitted_at' => $data['status'] === 'submitted'
                ? ($application->submitted_at ?? now()->toDateString())
                : $application->submitted_at,
        ]);

        $application->save();

        if ($application->student?->user instanceof User) {
            (new NotificationDispatchService())->notify(
                $application->student->user,
                'Application Status Updated',
                'Your application status was updated to '.str($application->status)->replace('_', ' ')->title().'.',
                'application_status'
            );
        }

        return $application->fresh(['student.user', 'university', 'assistant.user']);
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
