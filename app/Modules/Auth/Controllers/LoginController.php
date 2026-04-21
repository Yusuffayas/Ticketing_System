<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Services\AuthService;
use App\Modules\Auth\Requests\LoginRequest;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        if (auth()->check()) {
            return redirect('/dashboard');
        }
        return view('auth::login');
    }

    /**
     * Handle login attempt.
     */
    public function login(LoginRequest $request)
    {
        $user = $this->authService->login(
            $request->email,
            $request->password,
            $request->boolean('remember')
        );

        // Check if user needs to change password
        if ($user->force_password_change) {
            return redirect()->route('profile.edit')->with('warning', 'Please change your password before continuing.');
        }

        return redirect()->intended('/dashboard');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        $this->authService->logout();
        return redirect('/login');
    }
}
