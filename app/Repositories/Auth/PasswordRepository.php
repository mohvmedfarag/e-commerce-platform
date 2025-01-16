<?php

namespace App\Repositories\Auth;

use App\Models\Admin;
use Ichtrojan\Otp\Otp;

class PasswordRepository
{
    protected $otp2;
    public function __construct(){
        $this->otp2 = new Otp();
    }
    public function getAdminByEmail($email){
       $admin = Admin::where('email', $email)->first();
       return $admin;
    }

    public function verifyOtp($data){
        $otp = $this->otp2->validate($data['email'], $data['code']);
        return $otp;
    }

    public function resetPassword($email, $password){
        $admin = self::getAdminByEmail($email);

        $admin = $admin->update([
            'password' => bcrypt($password),
        ]);

        return $admin;
    }
}
