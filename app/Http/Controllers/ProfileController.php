<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Profilo del giocatore e cancellazione dell'account. */
class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        return view('profile.show', [
            'user' => $user,
            'entriesCount' => $user->entries()->count(),
            'isOnlyAdmin' => $user->isOnlyAdmin(),
        ]);
    }

    /** Si può fare anche a torneo iniziato: la classifica è calcolata al volo. */
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'current_password'],
            'confirm' => ['accepted'],
        ], ['confirm.accepted' => 'Spunta la casella per confermare.']);

        $user = $request->user();

        DB::transaction(function () use ($user) {
            // Blocca le righe degli admin: due admin che si cancellano insieme non passano entrambi.
            User::where('is_admin', true)->lockForUpdate()->pluck('id');

            if ($user->isOnlyAdmin()) {
                throw ValidationException::withMessages(['account' => "Sei l'unico admin: prima serve un altro admin."]);
            }

            // Prima del delete: il logout salva il remember token e reinserirebbe l'utente cancellato.
            Auth::logout();

            // Queste tabelle non hanno una chiave esterna verso users.
            DB::table(config('session.table'))->where('user_id', $user->id)->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();

            // Pronostici e risultati pronosticati vanno via in cascata.
            $user->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('message', 'Il tuo account e i tuoi pronostici sono stati eliminati.');
    }
}
