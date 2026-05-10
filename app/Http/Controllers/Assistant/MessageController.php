<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Assistant\StoreMessageRequest;
use App\Services\AssistantMessageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request, AssistantMessageService $assistantMessageService): View
    {
        return view('assistant.messages.index', $assistantMessageService->getIndexData($request->user()));
    }

    public function create(Request $request, AssistantMessageService $assistantMessageService): View
    {
        return view('assistant.messages.create', $assistantMessageService->getCreateData(
            $request->user(),
            $request->integer('application_id') ?: null
        ));
    }

    public function store(
        StoreMessageRequest $request,
        AssistantMessageService $assistantMessageService
    ): RedirectResponse {
        $message = $assistantMessageService->store($request->user(), $request->validated());

        return redirect()
            ->route('assistant.messages.show', $message)
            ->with('status', 'message-sent');
    }

    public function show(
        Request $request,
        int $message,
        AssistantMessageService $assistantMessageService
    ): View {
        return view('assistant.messages.show', [
            'message' => $assistantMessageService->findForAssistant($request->user(), $message),
        ]);
    }
}
