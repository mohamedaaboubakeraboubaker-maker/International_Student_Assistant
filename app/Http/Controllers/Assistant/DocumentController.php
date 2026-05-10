<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Services\AssistantDocumentService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function download(
        Request $request,
        int $application,
        int $document,
        AssistantDocumentService $assistantDocumentService
    ): StreamedResponse {
        return $assistantDocumentService->download($request->user(), $application, $document);
    }
}
