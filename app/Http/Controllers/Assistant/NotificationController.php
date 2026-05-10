<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Services\AssistantNotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request, AssistantNotificationService $assistantNotificationService): View
    {
        return view('assistant.notifications.index', $assistantNotificationService->getIndexData($request->user()));
    }

    public function show(
        Request $request,
        int $notification,
        AssistantNotificationService $assistantNotificationService
    ): View {
        return view('assistant.notifications.show', [
            'notification' => $assistantNotificationService->findForAssistant($request->user(), $notification),
        ]);
    }
}
