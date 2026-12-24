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
        // una nuova richiesta sostituisce quella precedente (email è chiave primaria)
        DB::table('password_reset_tokens')->updateOrInsert(['email' => $request->email], [
            'token' => $token,
            'created_at' => Carbon::now(),
        ]);

        // specified a view inside send method
        // first params inside send method will be a view representing the content of the mail,
        // then you have the compact with variables for the view,
        // and finally a function with message to the user email and the subject with a string as we wish
        Mail::send('emails.forget-password', compact('token'), function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reimposta la tua password di Football Crush');
        });

        return redirect()->to(route('forget-password'))->with('message', 'Ti abbiamo inviato un\'email con il link per reimpostare la password.');
    }
    // show form for reset password
    public function reset_password($token)
    {
        $reset = DB::table('password_reset_tokens')->where('token', $token)->first();

        if ($reset && $this->isExpired($reset)) {
            return $this->expiredLink();
        }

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
            return back()->withErrors([
                'email' => 'Il link non è valido per questa email o è già stato usato. Controlla l\'email o richiedi un nuovo link.',
            ]);
        }

        if ($this->isExpired($update_password)) {
            return $this->expiredLink();
        }

        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/login')->with('message', 'Password reimpostata: ora puoi accedere.');
    }

    /** Durata del link in minuti: "expire" in config/auth.php. */
    private function isExpired(object $reset): bool
    {
        return Carbon::parse($reset->created_at)->addMinutes(config('auth.passwords.users.expire'))->isPast();
    }

    private function expiredLink()
    {
        return redirect()->route('forget-password')->withErrors([
            'email' => 'Il link è scaduto: vale '.config('auth.passwords.users.expire').' minuti. Richiedine uno nuovo.',
        ]);
    }
}
