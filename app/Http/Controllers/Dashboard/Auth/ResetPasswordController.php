<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Auth\PasswordService;
use App\Http\Requests\ResetPasswordRequest;

class ResetPasswordController extends Controller
{
    protected $passwordService;

    public function __construct(PasswordService $passwordService)
    {
    
        $this->passwordService = $passwordService;
    }
    public function showResetForm($email){
        return view('dashboard.auth.password.reset', ['email' => $email]);
    }

    public function resetPassword(ResetPasswordRequest $request){
        $admin = $this->passwordService->resetPassword($request->email, $request->password);
        if (!$admin) {
            return redirect()->back()->with(['error' => 'try again later!']);
        }

        return redirect()->route('dashboard.login')->with('success', 'your password updated successfully');
    }
}
