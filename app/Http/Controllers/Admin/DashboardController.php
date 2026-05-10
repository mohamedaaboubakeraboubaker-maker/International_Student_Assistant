<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminDashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(AdminDashboardService $adminDashboardService): View
    {
        return view('admin.dashboard', $adminDashboardService->getDashboardData());
    }
}
