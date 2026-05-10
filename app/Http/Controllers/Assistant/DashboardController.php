<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Services\AssistantDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AssistantDashboardService $assistantDashboardService): View
    {
        return view('assistant.dashboard', $assistantDashboardService->getDashboardData($request->user()));
    }
}
