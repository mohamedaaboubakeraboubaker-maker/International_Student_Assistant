<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Assistant\AssistantProfileUpdateRequest;
use App\Services\AssistantProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request, AssistantProfileService $assistantProfileService): View
    {
        return view('assistant.profile.edit', $assistantProfileService->getEditData($request->user()));
    }

    public function update(
        AssistantProfileUpdateRequest $request,
        AssistantProfileService $assistantProfileService
    ): RedirectResponse {
        $assistantProfileService->update($request->user(), $request->validated());

        return redirect()
            ->route('assistant.profile.edit')
            ->with('status', 'assistant-profile-updated');
    }
}
