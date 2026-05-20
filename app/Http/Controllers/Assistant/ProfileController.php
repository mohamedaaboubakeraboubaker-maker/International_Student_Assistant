<?php

namespace App\Http\Controllers\Assistant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Assistant\AssistantProfileUpdateRequest;
use App\Services\AssistantProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request, AssistantProfileService $assistantProfileService): View
    {
        return view('assistant.profile.edit', $assistantProfileService->getEditData($request->user()));
    }

    public function update(
        AssistantProfileUpdateRequest $request,
        AssistantProfileService $assistantProfileService
    ): RedirectResponse {
        $assistantProfileService->update($request->user(), $request->validated());

        return redirect()
            ->route('assistant.profile.edit')
            ->with('status', 'assistant-profile-updated');
    }


    public function create():View{
        return view('assistant.profile.CreateProfile');
    } 
    


    
    public function store(
            Request $request,
            AssistantProfileService $assistantProfileService
        ): RedirectResponse {




        
        
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'specialization' => ['nullable', 'string', 'max:150'],
            'years_of_experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'profile_image' => [
            'nullable', // sadece bu opsiyonel kalsın
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',]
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

        $assistantProfileService->store($user, $data);

        return redirect()
        ->route('dashboard')
        ->with('success', 'Assistant profile created successfully.');
    }
}
