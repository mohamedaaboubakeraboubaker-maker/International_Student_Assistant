<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Services\UserService;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request,UserService $userService): RedirectResponse
    {

        //gelen veri kontrol eder 
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:student,assistant,admin',
        ]);    
        $user=$userService->store([ 
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role'=>$request->role
            ]);
            event(new Registered($user));
        // if($user->role=='student'||$user->role=='assistant'){
        //     session([
        //     'pending_user_id' => $user->id
        // ]);
        // return redirect()->route($this->redirectByRole($user));
        // }

        Auth::login($user);
        //kullanici register oldu
        //kullanici giris yapmis kullanuici icin session olusturr        
        
    //   dd($this->redirectByRole($user));
        return redirect()->route('dashboard');
    }

   //kullanic veri tabana kaydi eder
        // $user = User::create([
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'password' => Hash::make($request->password),
        //     'role' => $request->role,
        // ]);


  // return $this->redirectByRole($user);
        //kullanici register sayfasina yonlendirir
        // return redirect(route($this->redirectByRole($user), absolute: false));

    // private function redirectByRole(User $user)
    //     {
    //         return match ($user->role) {
    //             'student' => redirect()->route('student.profile.create'),
    //             'assistant' => redirect()->route('assistant.profile.create'),
    //             default => redirect()->route('admin.dashboard'),
    //         };
    //     }


    // private function redirectByRole(User $user): string
    // {
    // return match ($user->role) {
    //     'student' =>'student.profile.create',
    //     'assistant' =>'assistant.profile.create'
    // };
    // }
}