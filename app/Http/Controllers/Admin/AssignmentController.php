<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAssignmentRequest;
use App\Services\AdminAssignmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(AdminAssignmentService $adminAssignmentService): View
    {
        return view('admin.assignments.index', $adminAssignmentService->getIndexData());
    }

    public function create(AdminAssignmentService $adminAssignmentService): View
    {
        return view('admin.assignments.create', $adminAssignmentService->getCreateData());
    }

    public function store(
        StoreAssignmentRequest $request,
        AdminAssignmentService $adminAssignmentService
    ): RedirectResponse {
        $adminAssignmentService->store($request->validated());

        return redirect()
            ->route('admin.assignments.index')
            ->with('status', 'assignment-created');
    }
}
