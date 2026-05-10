<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreDocumentRequest;
use App\Services\StudentDocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function create(
        Request $request,
        int $application,
        StudentDocumentService $studentDocumentService
    ): View {
        return view('student.documents.create', $studentDocumentService->getCreateData($request->user(), $application));
    }

    public function store(
        StoreDocumentRequest $request,
        int $application,
        StudentDocumentService $studentDocumentService
    ): RedirectResponse {
        $studentDocumentService->store($request->user(), $application, $request->validated());

        return redirect()
            ->route('student.applications.show', $application)
            ->with('status', 'document-uploaded');
    }

    public function download(
        Request $request,
        int $application,
        int $document,
        StudentDocumentService $studentDocumentService
    ): StreamedResponse {
        return $studentDocumentService->download($request->user(), $application, $document);
    }
}
