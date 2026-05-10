<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\StudentNotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request, StudentNotificationService $studentNotificationService): View
    {
        return view('student.notifications.index', $studentNotificationService->getIndexData($request->user()));
    }

    public function show(
        Request $request,
        int $notification,
        StudentNotificationService $studentNotificationService
    ): View {
        return view('student.notifications.show', [
            'notification' => $studentNotificationService->findForStudent($request->user(), $notification),
        ]);
    }
}
