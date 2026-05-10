<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminDocumentService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function download(
        int $application,
        int $document,
        AdminDocumentService $adminDocumentService
    ): StreamedResponse {
        return $adminDocumentService->download($application, $document);
    }
}
