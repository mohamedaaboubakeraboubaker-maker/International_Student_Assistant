<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssistantDocumentService
{
    public function download(User $user, int $applicationId, int $documentId): StreamedResponse
    {
        $application = (new AssistantApplicationService())->findForAssistant($user, $applicationId);

        $document = $application->documents()
            ->findOrFail($documentId);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
