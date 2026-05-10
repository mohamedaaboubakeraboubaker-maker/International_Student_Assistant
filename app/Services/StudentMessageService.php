<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class StudentMessageService
{
    /**
     * @return array<string, mixed>
     */
    public function getIndexData(User $user): array
    {
        $this->getStudentOrFail($user);

        return [
            'receivedMessages' => $user->receivedMessages()
                ->with(['sender', 'application.university'])
                ->latest()
                ->get(),
            'sentMessages' => $user->sentMessages()
                ->with(['receiver', 'application.university'])
                ->latest()
                ->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getCreateData(User $user, ?int $applicationId = null): array
    {
        $student = $this->getStudentOrFail($user);
        $applications = $student->applications()
            ->with(['assistant.user', 'university'])
            ->latest()
            ->get();

        $recipients = $student->assignments()
            ->with('assistant.user')
            ->get()
            ->map(fn ($assignment) => $assignment->assistant?->user)
            ->filter()
            ->unique('id')
            ->values();

        $selectedApplication = $applicationId !== null
            ? $this->getOwnedApplication($student, $applicationId)
            : null;

        return [
            'applications' => $applications,
            'recipients' => $recipients,
            'selectedApplicationId' => $selectedApplication?->id,
            'selectedReceiverId' => $selectedApplication?->assistant?->user_id,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function store(User $user, array $data): Message
    {
        $student = $this->getStudentOrFail($user);
        $allowedRecipientIds = $this->getAllowedRecipientIds($student);

        if (! in_array((int) $data['receiver_id'], $allowedRecipientIds, true)) {
            throw ValidationException::withMessages([
                'receiver_id' => 'Selected assistant is not available for this student.',
            ]);
        }

        $applicationId = $data['application_id'] ?? null;

        if ($applicationId !== null) {
            $application = $this->getOwnedApplication($student, (int) $applicationId);

            if ($application->assistant?->user_id !== null
                && $application->assistant->user_id !== (int) $data['receiver_id']) {
                throw ValidationException::withMessages([
                    'receiver_id' => 'Selected assistant does not manage the chosen application.',
                ]);
            }
        }

        $message = Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $data['receiver_id'],
            'application_id' => $applicationId,
            'subject' => $data['subject'] ?? null,
            'body' => $data['body'],
        ]);

        $receiver = User::find($data['receiver_id']);

        if ($receiver instanceof User) {
            (new NotificationDispatchService())->notify(
                $receiver,
                'New Message Received',
                'You have received a new message from a student.',
                'message'
            );
        }

        return $message;
    }

    public function findForStudent(User $user, int $messageId): Message
    {
        $this->getStudentOrFail($user);

        $message = Message::query()
            ->with(['sender', 'receiver', 'application.university'])
            ->whereKey($messageId)
            ->where(function ($query) use ($user) {
                $query->where('sender_id', $user->id)
                    ->orWhere('receiver_id', $user->id);
            })
            ->firstOrFail();

        if ($message->receiver_id === $user->id && $message->read_at === null) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return $message->fresh(['sender', 'receiver', 'application.university']);
    }

    /**
     * @return array<int, int>
     */
    private function getAllowedRecipientIds($student): array
    {
        return $student->assignments()
            ->with('assistant')
            ->get()
            ->pluck('assistant.user_id')
            ->filter()
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    private function getOwnedApplication($student, int $applicationId): Application
    {
        return $student->applications()
            ->with(['assistant.user', 'university'])
            ->findOrFail($applicationId);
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
