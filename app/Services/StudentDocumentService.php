<?php

namespace App\Services;

use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentDocumentService
{
    /**
     * @return array<string, mixed>
     */
    public function getCreateData(User $user, int $applicationId): array
    {
        return [
            'application' => $this->getOwnedApplication($user, $applicationId),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function store(User $user, int $applicationId, array $data): Document
    {
        $application = $this->getOwnedApplication($user, $applicationId);
        /** @var UploadedFile $file */
        $file = $data['file'];

        $filePath = $file->store(
            'documents/'.$application->student_id.'/applications/'.$application->id,
            'local'
        );

        $document = Document::create([
            'student_id' => $application->student_id,
            'application_id' => $application->id,
            'document_type' => $data['document_type'],
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);

        $notifications = new NotificationDispatchService();

        $notifications->notify(
            $user,
            'Document Uploaded',
            'Your document was uploaded successfully.',
            'document_uploaded'
        );

        if ($application->assistant?->user instanceof User) {
            $notifications->notify(
                $application->assistant->user,
                'New Document Uploaded',
                'A student uploaded a new document for an application you manage.',
                'document_uploaded'
            );
        }

        return $document;
    }

    public function download(User $user, int $applicationId, int $documentId): StreamedResponse
    {
        $application = $this->getOwnedApplication($user, $applicationId);

        $document = $application->documents()
            ->findOrFail($documentId);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    private function getOwnedApplication(User $user, int $applicationId)
    {
        return (new StudentApplicationService())->findForStudent($user, $applicationId);
    }
}
