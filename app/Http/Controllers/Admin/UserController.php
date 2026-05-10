<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminUserService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request, AdminUserService $adminUserService): View
    {
        return view('admin.users.index', $adminUserService->getIndexData($request));
    }

    public function show(int $user, AdminUserService $adminUserService): View
    {
        return view('admin.users.show', [
            'user' => $adminUserService->findOrFail($user),
        ]);
    }
}
