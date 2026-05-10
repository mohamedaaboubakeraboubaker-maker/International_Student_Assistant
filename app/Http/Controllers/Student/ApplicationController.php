<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreApplicationRequest;
use App\Http\Requests\Student\UpdateApplicationRequest;
use App\Services\StudentApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request, StudentApplicationService $studentApplicationService): View
    {
        return view('student.applications.index', $studentApplicationService->getIndexData($request->user()));
    }

    public function create(Request $request, StudentApplicationService $studentApplicationService): View
    {
        return view('student.applications.create', $studentApplicationService->getCreateData($request->user()));
    }

    public function store(
        StoreApplicationRequest $request,
        StudentApplicationService $studentApplicationService
    ): RedirectResponse {
        $application = $studentApplicationService->store($request->user(), $request->validated());

        return redirect()
            ->route('student.applications.show', $application)
            ->with('status', 'application-created');
    }

    public function show(
        Request $request,
        int $application,
        StudentApplicationService $studentApplicationService
    ): View {
        return view('student.applications.show', [
            'application' => $studentApplicationService->findForStudent($request->user(), $application),
        ]);
    }

    public function edit(
        Request $request,
        int $application,
        StudentApplicationService $studentApplicationService
    ): View {
        return view('student.applications.edit', $studentApplicationService->getEditData($request->user(), $application));
    }

    public function update(
        UpdateApplicationRequest $request,
        int $application,
        StudentApplicationService $studentApplicationService
    ): RedirectResponse {
        $application = $studentApplicationService->update(
            $request->user(),
            $application,
            $request->validated()
        );

        return redirect()
            ->route('student.applications.show', $application)
            ->with('status', 'application-updated');
    }
}
