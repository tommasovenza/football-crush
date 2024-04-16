<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResultController extends Controller
{
    // Index view for inserting all matches
    public function see_all_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.all-matches.see-all-matches');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // return form for inserting first Euro 2024 Match
    public function insert_first_match()

    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june-14.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }

    public function june_15_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june-15.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
}
