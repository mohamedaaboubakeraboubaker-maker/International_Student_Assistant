<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            abort(403, 'Unauthorized');
        }
        
        if (
            $user->role === User::ROLE_STUDENT && !$user->student||
            $user->role === User::ROLE_ASSISTANT&&!$user->assistant
            ) {
            return match ($user->role) {
            User::ROLE_STUDENT => redirect()->route('student.profile.create'),
            User::ROLE_ASSISTANT => redirect()->route('assistant.profile.create'),
            default => abort(403, 'Unauthorized'),
        };
        }
        return match ($user->role) {
            User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
            User::ROLE_STUDENT => redirect()->route('student.dashboard'),
            User::ROLE_ASSISTANT => redirect()->route('assistant.dashboard'),
            default => abort(403, 'Unauthorized'),
        };
    }
}
