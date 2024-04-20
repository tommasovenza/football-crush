<?php

namespace App\Http\Controllers;

// use App\Models\GroupA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    // return form for inserting first Euro 2024 Match => june 14 match
    public function insert_first_match()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-14.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 15 Matches
    public function june_15_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-15.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 16 Matches
    public function june_16_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-16.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 17 Matches
    public function june_17_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-17.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 18 Matches
    public function june_18_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-18.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 19 Matches
    public function june_19_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-19.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 20 Matches
    public function june_20_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-20.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 21 Matches
    public function june_21_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-21.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 22 Matches
    public function june_22_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-22.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 23 Matches
    public function june_23_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-23.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 24 Matches
    public function june_24_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-24.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 25 Matches
    public function june_25_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-25.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }
    // June 26 Matches
    public function june_26_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {
            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.june.june-26.match');
        } else {
            // Restituisci un errore 404 se l'utente non è autorizzato
            abort(404);
        }
    }




    /**
     * Inserting results matches into DB
     */
    // Route for inserting 14 June, First Day Match 
    public function storeFirstDayMatch(Request $request)
    {
        $formFields = $request->validate([
            'germany' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'scotland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            $score_germany = $request->germany;
            $score_scotland = $request->scotland;

            // find winner and loser or if it's draw
            if ($score_germany > $score_scotland) {
                // $winner = 'germania';
                DB::table('group_a')->where([
                    'team_name' => 'germania'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_germany,
                    'goals_conceded' => $score_scotland,
                    'goal_difference' => $score_germany - $score_scotland,
                    'points' => 3,
                ]);

                // scozia perde
                DB::table('group_a')->where([
                    'team_name' => 'scozia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_scotland,
                    'goals_conceded' => $score_germany,
                    'goal_difference' => $score_scotland - $score_germany,
                    'points' => 0,
                ]);

                return redirect('/see-group-a')->with('message', 'Risultati aggiornati correttamente');
            } elseif ($score_germany < $score_scotland) {
                // $winner = 'scozia';
                DB::table('group_a')->where([
                    'team_name' => 'scozia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_scotland,
                    'goals_conceded' => $score_germany,
                    'goal_difference' => $score_scotland - $score_germany,
                    'points' => 3,
                ]);

                // germania perde
                DB::table('group_a')->where([
                    'team_name' => 'germania'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_germany,
                    'goals_conceded' => $score_scotland,
                    'goal_difference' => $score_germany - $score_scotland,
                    'points' => 0,
                ]);
                return redirect('/see-group-a')->with('message', 'Risultati aggiornati correttamente');
            } else {
                // $draw
                DB::table('group_a')->where([
                    'team_name' => 'scozia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_scotland,
                    'goals_conceded' => $score_germany,
                    'goal_difference' => $score_scotland - $score_germany,
                    'points' => 1,
                ]);

                DB::table('group_a')->where([
                    'team_name' => 'germania'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_germany,
                    'goals_conceded' => $score_scotland,
                    'goal_difference' => $score_germany - $score_scotland,
                    'points' => 1,
                ]);
                return redirect('/see-group-a')->with('message', 'Risultati aggiornati correttamente');
            }
        }
    }

    // Route for inserting 15 June Matches 
    public function save15JuneResults(Request $request)
    {
        $request->validate([
            'hungary' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'switzerland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'spain' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'croatia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'italy' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'albania' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);
    }
}
