<?php

namespace App\Repositories\Auth;

use Illuminate\Support\Facades\Auth;

class AuthRepository{

    public function login($credentials, $guard, $remember){
       return Auth::guard($guard)->attempt($credentials, $remember=false);
    }

    public function logout($guard){
        return Auth::guard($guard)->logout();
    }

}