<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreMessageRequest;
use App\Services\StudentMessageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request, StudentMessageService $studentMessageService): View
    {
        return view('student.messages.index', $studentMessageService->getIndexData($request->user()));
    }

    public function create(Request $request, StudentMessageService $studentMessageService): View
    {
        return view('student.messages.create', $studentMessageService->getCreateData(
            $request->user(),
            $request->integer('application_id') ?: null
        ));
    }

    public function store(
        StoreMessageRequest $request,
        StudentMessageService $studentMessageService
    ): RedirectResponse {
        $message = $studentMessageService->store($request->user(), $request->validated());

        return redirect()
            ->route('student.messages.show', $message)
            ->with('status', 'message-sent');
    }

    public function show(
        Request $request,
        int $message,
        StudentMessageService $studentMessageService
    ): View {
        return view('student.messages.show', [
            'message' => $studentMessageService->findForStudent($request->user(), $message),
        ]);
    }
}
