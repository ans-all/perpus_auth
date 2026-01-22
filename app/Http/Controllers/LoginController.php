<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    //
    public function index(){
        if (!session('is_login')){
            return view('auth.login');
        }
        return redirect('/beranda');
    }
}