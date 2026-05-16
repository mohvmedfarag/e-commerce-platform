<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Services\Auth\AuthService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CreateAdminRequest;

class AuthController extends Controller
{
    private $authService;

    public function __construct(AuthService $authService){
        $this->authService = $authService;
        $this->middleware('guest:admin')->except('logout');
    }

    public function showLoginForm(){
        return view('dashboard.auth.login');
    }

    public function login(CreateAdminRequest $request)
    {
        $credentials = $request->only(['email', 'password']);

        $remember = $request->has('remember'); // true if checked false if not checked

        if ($this->authService->login($credentials, 'admin', $remember))
        {
            return redirect()->route('dashboard.welcome');
        }else
        {
            return redirect()->back()->withErrors(['email'=> __('auth.not_match')]);
        }
    }

    public function logout()
    {
        $this->authService->logout('admin');
        return redirect()->route('dashboard.login');
    }
}
