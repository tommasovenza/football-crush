<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    public function store_user(Request $request)
    {
        $formFields = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', Rule::unique('users', 'email')],
            'password' => 'required|confirmed|min:6',
        ]);

        // Hash password 
        // N.B => this is an array so you have to write this syntax $formFields['password']
        // and not $formFields->password
        $request['password'] = bcrypt($formFields['password']);

        // create and store a new user
        $user = User::create($formFields);

        // login
        auth()->login($user);

        // redirect
        return redirect('/login')->with('message', 'You registered to FootBall Crush Successfully');
    }
}
