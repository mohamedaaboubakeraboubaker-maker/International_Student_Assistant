<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUniversityRequest;
use App\Http\Requests\Admin\UpdateUniversityRequest;
use App\Services\AdminUniversityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UniversityController extends Controller
{
    public function index(AdminUniversityService $adminUniversityService): View
    {
        return view('admin.universities.index', $adminUniversityService->getIndexData());
    }

    public function create(): View
    {
        return view('admin.universities.create');
    }

    public function store(
        StoreUniversityRequest $request,
        AdminUniversityService $adminUniversityService
    ): RedirectResponse {
        $adminUniversityService->store($request->validated());

        return redirect()
            ->route('admin.universities.index')
            ->with('status', 'university-created');
    }

    public function edit(int $university, AdminUniversityService $adminUniversityService): View
    {
        return view('admin.universities.edit', [
            'university' => $adminUniversityService->findOrFail($university),
        ]);
    }

    public function update(
        UpdateUniversityRequest $request,
        int $university,
        AdminUniversityService $adminUniversityService
    ): RedirectResponse {
        $adminUniversityService->update($university, $request->validated());

        return redirect()
            ->route('admin.universities.index')
            ->with('status', 'university-updated');
    }
}
