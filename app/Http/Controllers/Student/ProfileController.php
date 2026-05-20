<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Auth;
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
        $data = $request->validated();
        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')
                ->store('profile-photos', 'public');
            }

        $studentProfileService->update($request->user(), $data);

        return redirect()
            ->route('student.dashboard')
            ->with('status', 'student-profile-updated');
    }
    public function create():View{
        return view('student.profile.CreateProfile');
    } 

    public function store(
            Request $request,
            StudentProfileService $studentProfileService
        ): RedirectResponse {

        $data = $request->validate([
            'phone' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'passport_number' => ['nullable', 'string', 'max:100'],
            'current_country' => ['nullable', 'string', 'max:100'],
            'profile_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);
        
        $user = $request->user();

        // profil resmi varsa kaydet
        if ($request->hasFile('profile_image')) {

            $photo = $request->file('profile_image');

            
            $photoPath = $photo->store(
            'profile-photos/' . $user->id,
            'public'
            );
            $data['profile_image'] = $photoPath;
        }

        $studentProfileService->store($user, $data);
    
    return redirect()
    ->route('dashboard')
    ->with('success', 'Student profile created successfully.');
    }
 
}
