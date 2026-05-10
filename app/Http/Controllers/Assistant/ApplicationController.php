<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Assistant\UpdateManagedApplicationRequest;
use App\Services\AssistantApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request, AssistantApplicationService $assistantApplicationService): View
    {
        return view('assistant.applications.index', $assistantApplicationService->getIndexData($request->user()));
    }

    public function show(
        Request $request,
        int $application,
        AssistantApplicationService $assistantApplicationService
    ): View {
        return view('assistant.applications.show', [
            'application' => $assistantApplicationService->findForAssistant($request->user(), $application),
        ]);
    }

    public function edit(
        Request $request,
        int $application,
        AssistantApplicationService $assistantApplicationService
    ): View {
        return view('assistant.applications.edit', [
            'application' => $assistantApplicationService->findForAssistant($request->user(), $application),
        ]);
    }

    public function update(
        UpdateManagedApplicationRequest $request,
        int $application,
        AssistantApplicationService $assistantApplicationService
    ): RedirectResponse {
        $application = $assistantApplicationService->update(
            $request->user(),
            $application,
            $request->validated()
        );

        return redirect()
            ->route('assistant.applications.show', $application)
            ->with('status', 'assistant-application-updated');
    }
}
