<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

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

    // store a new user
    public function store_user(Request $request)
    {
        $formFields = $request->validate([
            'name' => ['required', 'min:3'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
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
        return redirect('/landing-page')->with('message', 'Registrazione completata: ora puoi compilare i tuoi pronostici!');
    }

    // auth user
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect('/landing-page')->with('message', 'Accesso effettuato');
        }

        return back()->withErrors([
            'email' => 'Email o password non corrette.',
        ])->onlyInput('email');
    }

    // logout
    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('message', 'Hai effettuato l\'uscita');
    }

    public function return_landing()
    {
        return view('layout.landing-page');
    }
}
