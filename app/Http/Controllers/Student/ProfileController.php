<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StudentProfileUpdateRequest;
use App\Services\StudentProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request, StudentProfileService $studentProfileService): View
    {
        return view('student.profile.edit', $studentProfileService->getEditData($request->user()));
    }

    public function update(
        StudentProfileUpdateRequest $request,
        StudentProfileService $studentProfileService
    ): RedirectResponse {
        $studentProfileService->update($request->user(), $request->validated());

        return redirect()
            ->route('student.profile.edit')
            ->with('status', 'student-profile-updated');
    }
}
