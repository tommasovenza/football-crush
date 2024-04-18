<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class ForgetPasswordManager extends Controller
{
    //
    public function forget_password()
    {
        return view('layout.reset-password.reset');
    }

    public function forget_password_post(Request $request)
    {
        // validate email
        $request->validate([
            'email' => 'required|email|exists:users',
        ]);

        // create a token
        $token = Str::random(64);

        // this is a new method for writing inside database
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now(),
        ]);

        // specified a view inside send method
        // first params inside send method will be a view representing the content of the mail,
        // then you have the compact with variables for the view,
        // and finally a function with message to the user email and the subject with a string as we wish
        Mail::send('emails.forget-password', compact('token'), function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reset Password');
        });

        return redirect()->to(route('forget-password'))->with('message', 'We have successfully send an email to reset password.');
    }
    // show form for reset password
    public function reset_password($token)
    {
        return view('password.new-password', compact('token'));
    }

    public function reset_password_post(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        $update_password = DB::table('password_reset_tokens')
            ->where([
                'email' => $request->email,
                'token' => $request->token,
            ])->first();

        // error
        if (!$update_password) {
            return redirect()->to(route('reset-password'))->with('message', 'An error occurred');
        }

        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/login')->with('message', 'Password has been reset successfully!');
    }
}
