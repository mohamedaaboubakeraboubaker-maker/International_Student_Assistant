<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminApplicationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request, AdminApplicationService $adminApplicationService): View
    {
        return view('admin.applications.index', $adminApplicationService->getIndexData($request));
    }

    public function show(int $application, AdminApplicationService $adminApplicationService): View
    {
        return view('admin.applications.show', [
            'application' => $adminApplicationService->findOrFail($application),
        ]);
    }
}
