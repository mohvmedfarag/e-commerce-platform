<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Models\Admin;
use Ichtrojan\Otp\Otp;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ForgetPasswordRequest;
use App\Notifications\SendOtpNotify;
use App\Services\Auth\PasswordService;

class ForgetPasswordController extends Controller
{
    protected $otp2;
    protected $passwordService;

    public function __construct(PasswordService $passwordService)
    {
        $this->otp2 = new Otp;
        $this->passwordService = $passwordService;
    }
    public function showEmailForm(){
        return view('dashboard.auth.password.email');
    }

    public function sendOtp(ForgetPasswordRequest $request){
        $admin = $this->passwordService->sendOtp($request->email);
        if (!$admin) {
            return redirect()->back()->withErrors(['email'=>__('passwords.email_is_not_registered')]);
        }
        return view('dashboard.auth.password.confirm', ['email' => $admin->email]);
    }

    public function showOtpForm($email){
        return view('dashboard.auth.password.confirm', ['email' => $email]);
    }

    public function verifyOtp(ForgetPasswordRequest $request){
        $data = $request->only('email', 'code');

        if (!$this->passwordService->verifyOtp($data)){
            return view('dashboard.auth.password.confirm', ['email' => $request->email])->with('error', 'otp is invalid');
        }

        session([
            'email' => $request->email,
            'otp_verified' => true,
        ]);

        return redirect()->route('dashboard.password.reset', ['email' => $request->email]);
    }
}
