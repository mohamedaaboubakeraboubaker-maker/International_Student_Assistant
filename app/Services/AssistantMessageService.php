<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class AssistantMessageService
{
    /**
     * @return array<string, mixed>
     */
    public function getIndexData(User $user): array
    {
        $this->getAssistantOrFail($user);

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
        $assistant = $this->getAssistantOrFail($user);
        $applications = $assistant->applications()
            ->with(['student.user', 'university'])
            ->latest()
            ->get();

        $recipients = $assistant->assignments()
            ->with('student.user')
            ->get()
            ->map(fn ($assignment) => $assignment->student?->user)
            ->filter()
            ->unique('id')
            ->values();

        $selectedApplication = $applicationId !== null
            ? $this->getManagedApplication($assistant, $applicationId)
            : null;

        return [
            'applications' => $applications,
            'recipients' => $recipients,
            'selectedApplicationId' => $selectedApplication?->id,
            'selectedReceiverId' => $selectedApplication?->student?->user_id,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function store(User $user, array $data): Message
    {
        $assistant = $this->getAssistantOrFail($user);
        $allowedRecipientIds = $this->getAllowedRecipientIds($assistant);

        if (! in_array((int) $data['receiver_id'], $allowedRecipientIds, true)) {
            throw ValidationException::withMessages([
                'receiver_id' => 'Selected student is not available for this assistant.',
            ]);
        }

        $applicationId = $data['application_id'] ?? null;

        if ($applicationId !== null) {
            $application = $this->getManagedApplication($assistant, (int) $applicationId);

            if ($application->student->user_id !== (int) $data['receiver_id']) {
                throw ValidationException::withMessages([
                    'receiver_id' => 'Selected student does not own the chosen application.',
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
                'You have received a new message from an assistant.',
                'message'
            );
        }

        return $message;
    }

    public function findForAssistant(User $user, int $messageId): Message
    {
        $this->getAssistantOrFail($user);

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
    private function getAllowedRecipientIds($assistant): array
    {
        return $assistant->assignments()
            ->with('student')
            ->get()
            ->pluck('student.user_id')
            ->filter()
            ->unique()
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    private function getManagedApplication($assistant, int $applicationId): Application
    {
        return $assistant->applications()
            ->with(['student.user', 'university'])
            ->findOrFail($applicationId);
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
