<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\StudentDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, StudentDashboardService $studentDashboardService): View
    {
        return view('student.dashboard', $studentDashboardService->getDashboardData($request->user()));
    }
}
