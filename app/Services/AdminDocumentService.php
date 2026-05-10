<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDocumentService
{
    public function download(int $applicationId, int $documentId): StreamedResponse
    {
        $application = (new AdminApplicationService())->findOrFail($applicationId);

        $document = $application->documents()
            ->findOrFail($documentId);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
