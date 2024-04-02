<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // show login form
    public function login()
    {
        return view('layout.user.login');
    }

    // show register form
    public function register_user()
    {
        return view('layout.user.register');
    }
}
