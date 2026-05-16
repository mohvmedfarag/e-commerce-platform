<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Services\Auth\PasswordService;

class ResetPasswordController extends Controller
{
    protected $passwordService;

    public function __construct(PasswordService $passwordService)
    {

        $this->passwordService = $passwordService;
    }

    public function showResetForm($email)
    {
        return view('dashboard.auth.password.reset', ['email' => $email]);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        if (! session('otp_verified')) {
            abort(403);
        }
        // return [$request->all(), session()->all()];
        $email = session('email');
        $admin = $this->passwordService->resetPassword($email, $request->password);
        if (! $admin) {
            return redirect()->back()->with(['error' => 'try again later!']);
        }

        session()->forget(['email', 'otp_verified']);

        return redirect()->route('dashboard.login')->with('success', 'your password updated successfully');
    }
}
