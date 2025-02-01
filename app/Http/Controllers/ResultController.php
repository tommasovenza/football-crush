<?php

namespace App\Http\Controllers;

use App\Models\PlayedMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    // Index view for inserting all matches
    public function see_all_matches()
    {
        $allowedEmail = 'tommasovenza@gmail.com';

        if (auth()->check() && auth()->user()->email === $allowedEmail) {

            // $matches = PlayedMatch::all();
            $to_play_matches = PlayedMatch::where('played', '=', 'false')->get();

            // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
            return view('layout.real-results.all-matches.see-all-matches', compact('to_play_matches'));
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

                // scotland loose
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

                // return redirect('/see-group-a')->with('message', 'Risultati aggiornati correttamente');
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

                // germany loose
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
                // return redirect('/see-group-a')->with('message', 'Risultati aggiornati correttamente');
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
            }

            DB::table('played_matches')->where([
                'match' => '14June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-a')->with('message', 'Risultati aggiornati correttamente');
        }
    }

    // Route for inserting 15 June Matches 
    public function save15JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'hungary' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'switzerland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'spain' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'croatia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'italy' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'albania' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            // first match
            $score_hungary = $request->hungary;
            $score_switzerland = $request->switzerland;
            // second match
            $score_spain = $request->spain;
            $score_croatia = $request->croatia;
            // third match
            $score_italy = $request->italy;
            $score_albania = $request->albania;

            // first match between those three
            // find winner and loser or if it's draw

            // Hungary vs Switzerland
            if ($score_hungary > $score_switzerland) {
                // $winner = 'hungary';
                DB::table('group_a')->where([
                    'team_name' => 'ungheria'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_hungary,
                    'goals_conceded' => $score_switzerland,
                    'goal_difference' => $score_hungary - $score_switzerland,
                    'points' => 3,
                ]);

                // switzerland loose
                DB::table('group_a')->where([
                    'team_name' => 'svizzera'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_switzerland,
                    'goals_conceded' => $score_hungary,
                    'goal_difference' => $score_switzerland - $score_hungary,
                    'points' => 0,
                ]);
            } elseif ($score_hungary < $score_switzerland) {
                // $winner = 'switzerland';
                DB::table('group_a')->where([
                    'team_name' => 'svizzera'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_switzerland,
                    'goals_conceded' => $score_hungary,
                    'goal_difference' => $score_switzerland - $score_hungary,
                    'points' => 3,
                ]);

                // hungary loose
                DB::table('group_a')->where([
                    'team_name' => 'ungheria'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_hungary,
                    'goals_conceded' => $score_switzerland,
                    'goal_difference' => $score_hungary - $score_switzerland,
                    'points' => 0,
                ]);
            } else {
                // $draw
                DB::table('group_a')->where([
                    'team_name' => 'ungheria'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_hungary,
                    'goals_conceded' => $score_switzerland,
                    'goal_difference' => $score_hungary - $score_switzerland,
                    'points' => 1,
                ]);

                DB::table('group_a')->where([
                    'team_name' => 'svizzera'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_switzerland,
                    'goals_conceded' => $score_hungary,
                    'goal_difference' => $score_switzerland - $score_hungary,
                    'points' => 1,
                ]);
            }


            // second match
            // Spain vs Croatia
            if ($score_spain > $score_croatia) {
                // $winner = 'spain';
                DB::table('group_b')->where([
                    'team_name' => 'spagna'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_spain,
                    'goals_conceded' => $score_croatia,
                    'goal_difference' => $score_spain - $score_croatia,
                    'points' => 3,
                ]);

                // croatia loose
                DB::table('group_b')->where([
                    'team_name' => 'croazia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_croatia,
                    'goals_conceded' => $score_spain,
                    'goal_difference' => $score_croatia - $score_spain,
                    'points' => 0,
                ]);
            } elseif ($score_spain < $score_croatia) {
                // $winner = 'croatia';
                DB::table('group_b')->where([
                    'team_name' => 'croazia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_croatia,
                    'goals_conceded' => $score_spain,
                    'goal_difference' => $score_croatia - $score_spain,
                    'points' => 3,
                ]);

                // spain loose
                DB::table('group_b')->where([
                    'team_name' => 'spagna'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_spain,
                    'goals_conceded' => $score_croatia,
                    'goal_difference' => $score_spain - $score_croatia,
                    'points' => 0,
                ]);
            } else {
                // $draw
                DB::table('group_b')->where([
                    'team_name' => 'spagna'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_spain,
                    'goals_conceded' => $score_croatia,
                    'goal_difference' => $score_spain - $score_croatia,
                    'points' => 1,
                ]);

                DB::table('group_b')->where([
                    'team_name' => 'croazia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_croatia,
                    'goals_conceded' => $score_spain,
                    'goal_difference' => $score_croatia - $score_spain,
                    'points' => 1,
                ]);
            }


            // Third match
            // Italy vs Albania
            if ($score_italy > $score_albania) {
                // $winner = 'italy';
                DB::table('group_b')->where([
                    'team_name' => 'italia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_italy,
                    'goals_conceded' => $score_albania,
                    'goal_difference' => $score_italy - $score_albania,
                    'points' => 3,
                ]);

                // albania loose
                DB::table('group_b')->where([
                    'team_name' => 'albania'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_albania,
                    'goals_conceded' => $score_italy,
                    'goal_difference' => $score_albania - $score_italy,
                    'points' => 0,
                ]);
            } elseif ($score_italy < $score_albania) {
                // $winner = 'albania';
                DB::table('group_b')->where([
                    'team_name' => 'albania'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_albania,
                    'goals_conceded' => $score_italy,
                    'goal_difference' => $score_albania - $score_italy,
                    'points' => 3,
                ]);

                // italy loose
                DB::table('group_b')->where([
                    'team_name' => 'italia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_italy,
                    'goals_conceded' => $score_albania,
                    'goal_difference' => $score_italy - $score_albania,
                    'points' => 0,
                ]);
            } else {
                // $draw
                DB::table('group_b')->where([
                    'team_name' => 'italia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_italy,
                    'goals_conceded' => $score_albania,
                    'goal_difference' => $score_italy - $score_albania,
                    'points' => 1,
                ]);

                DB::table('group_b')->where([
                    'team_name' => 'albania'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_albania,
                    'goals_conceded' => $score_italy,
                    'goal_difference' => $score_albania - $score_italy,
                    'points' => 1,
                ]);
            }

            DB::table('played_matches')->where([
                'match' => '15June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-b')->with('message', 'Risultati aggiornati correttamente');
        }
    }

    // 
    public function save16JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'slovenia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'denmark' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'serbia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'england' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'poland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'netherlands' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            // group C => first match
            $score_slovenia = $request->slovenia;
            $score_denmark = $request->denmark;
            // group C => second match
            $score_serbia = $request->serbia;
            $score_england = $request->england;
            // group D => first match
            $score_poland = $request->poland;
            $score_netherlands = $request->netherlands;

            // first match
            if ($score_slovenia > $score_denmark) {
                // slovenia wins
                DB::table('group_c')->where([
                    'team_name' => 'slovenia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_slovenia,
                    'goals_conceded' => $score_denmark,
                    'goal_difference' => $score_slovenia - $score_denmark,
                    'points' => 3,
                ]);
                // denmark loose
                DB::table('group_c')->where([
                    'team_name' => 'danimarca'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_denmark,
                    'goals_conceded' => $score_slovenia,
                    'goal_difference' => $score_denmark - $score_slovenia,
                    'points' => 0,
                ]);
            } elseif ($score_slovenia < $score_denmark) {
                // denmark wins
                DB::table('group_c')->where([
                    'team_name' => 'danimarca'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_denmark,
                    'goals_conceded' => $score_slovenia,
                    'goal_difference' => $score_denmark - $score_slovenia,
                    'points' => 3,
                ]);

                // slovenia loose
                DB::table('group_c')->where([
                    'team_name' => 'slovenia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_slovenia,
                    'goals_conceded' => $score_denmark,
                    'goal_difference' => $score_slovenia - $score_denmark,
                    'points' => 0,
                ]);
            } else {
                // draw
                DB::table('group_c')->where([
                    'team_name' => 'slovenia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_slovenia,
                    'goals_conceded' => $score_denmark,
                    'goal_difference' => $score_slovenia - $score_denmark,
                    'points' => 1,
                ]);

                DB::table('group_c')->where([
                    'team_name' => 'danimarca'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_denmark,
                    'goals_conceded' => $score_slovenia,
                    'goal_difference' => $score_denmark - $score_slovenia,
                    'points' => 1,
                ]);
            }

            // second match
            if ($score_serbia > $score_england) {
                // serbia wins
                DB::table('group_c')->where([
                    'team_name' => 'serbia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_serbia,
                    'goals_conceded' => $score_england,
                    'goal_difference' => $score_serbia - $score_england,
                    'points' => 3,
                ]);
                // england loose
                DB::table('group_c')->where([
                    'team_name' => 'inghilterra'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_england,
                    'goals_conceded' => $score_serbia,
                    'goal_difference' => $score_england - $score_serbia,
                    'points' => 0,
                ]);
            } elseif ($score_serbia < $score_england) {
                // england wins
                DB::table('group_c')->where([
                    'team_name' => 'inghilterra'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_england,
                    'goals_conceded' => $score_serbia,
                    'goal_difference' => $score_england - $score_serbia,
                    'points' => 3,
                ]);
                // serbia loose
                DB::table('group_c')->where([
                    'team_name' => 'serbia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_serbia,
                    'goals_conceded' => $score_england,
                    'goal_difference' => $score_serbia - $score_england,
                    'points' => 0,
                ]);
            } else {
                // draw
                DB::table('group_c')->where([
                    'team_name' => 'serbia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_serbia,
                    'goals_conceded' => $score_england,
                    'goal_difference' => $score_serbia - $score_england,
                    'points' => 1,
                ]);

                DB::table('group_c')->where([
                    'team_name' => 'inghilterra'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_england,
                    'goals_conceded' => $score_serbia,
                    'goal_difference' => $score_england - $score_serbia,
                    'points' => 1,
                ]);
            }

            // Third match => Group D
            if ($score_poland > $score_netherlands) {
                // polonia wins
                DB::table('group_d')->where([
                    'team_name' => 'poland'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_poland,
                    'goals_conceded' => $score_netherlands,
                    'goal_difference' => $score_poland - $score_netherlands,
                    'points' => 3,
                ]);
                // netherlands loose
                DB::table('group_d')->where([
                    'team_name' => 'olanda'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_netherlands,
                    'goals_conceded' => $score_poland,
                    'goal_difference' => $score_netherlands - $score_poland,
                    'points' => 0,
                ]);
            } elseif ($score_poland < $score_netherlands) {
                // netherlands wins
                DB::table('group_d')->where([
                    'team_name' => 'olanda'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_netherlands,
                    'goals_conceded' => $score_poland,
                    'goal_difference' => $score_netherlands - $score_poland,
                    'points' => 3,
                ]);
                // poland loose
                DB::table('group_d')->where([
                    'team_name' => 'polonia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_poland,
                    'goals_conceded' => $score_netherlands,
                    'goal_difference' => $score_poland - $score_netherlands,
                    'points' => 0,
                ]);
            } else {
                // draw
                DB::table('group_d')->where([
                    'team_name' => 'polonia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_poland,
                    'goals_conceded' => $score_netherlands,
                    'goal_difference' => $score_poland - $score_netherlands,
                    'points' => 1,
                ]);

                DB::table('group_c')->where([
                    'team_name' => 'olanda'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_netherlands,
                    'goals_conceded' => $score_poland,
                    'goal_difference' => $score_netherlands - $score_poland,
                    'points' => 1,
                ]);
            }

            DB::table('played_matches')->where([
                'match' => '16June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-c')->with('message', 'Risultati aggiornati correttamente');
        }
    }

    // 
    public function save17JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'austria' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'france' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'romania' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'ukraine' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'belgium' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'slovakia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            // Group D match
            $score_austria = $request->austria;
            $score_france = $request->france;
            // Group E match
            $score_romania = $request->romania;
            $score_ukraine = $request->ukraine;
            // Group E last match
            $score_belgium = $request->belgium;
            $score_slovakia = $request->slovakia;


            // Group D
            if ($score_austria > $score_france) {

                // austria wins
                DB::table('group_d')->where([
                    'team_name' => 'austria'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_austria,
                    'goals_conceded' => $score_france,
                    'goal_difference' => $score_austria - $score_france,
                    'points' => 3,
                ]);

                // france loose
                DB::table('group_d')->where([
                    'team_name' => 'francia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_france,
                    'goals_conceded' => $score_austria,
                    'goal_difference' => $score_france - $score_austria,
                    'points' => 0,
                ]);
            } elseif ($score_austria < $score_france) {
                // france wins
                DB::table('group_d')->where([
                    'team_name' => 'francia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_france,
                    'goals_conceded' => $score_austria,
                    'goal_difference' => $score_france - $score_austria,
                    'points' => 3,
                ]);
                // austria loose
                DB::table('group_d')->where([
                    'team_name' => 'austria'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_austria,
                    'goals_conceded' => $score_france,
                    'goal_difference' => $score_austria - $score_france,
                    'points' => 0,
                ]);
            } else {
                // draw
                DB::table('group_d')->where([
                    'team_name' => 'austria'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_austria,
                    'goals_conceded' => $score_france,
                    'goal_difference' => $score_austria - $score_france,
                    'points' => 1,
                ]);

                DB::table('group_d')->where([
                    'team_name' => 'francia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_france,
                    'goals_conceded' => $score_austria,
                    'goal_difference' => $score_france - $score_austria,
                    'points' => 1,
                ]);
            }

            // second match
            if ($score_romania > $score_ukraine) {
                // romania wins
                DB::table('group_e')->where([
                    'team_name' => 'romania'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_romania,
                    'goals_conceded' => $score_ukraine,
                    'goal_difference' => $score_romania - $score_ukraine,
                    'points' => 3,
                ]);

                // ucraina loose
                DB::table('group_e')->where([
                    'team_name' => 'ucraina'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_ukraine,
                    'goals_conceded' => $score_romania,
                    'goal_difference' => $score_ukraine - $score_romania,
                    'points' => 0,
                ]);
            } elseif ($score_romania < $score_ukraine) {

                // ukraine wins
                DB::table('group_e')->where([
                    'team_name' => 'ucraina'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_ukraine,
                    'goals_conceded' => $score_romania,
                    'goal_difference' => $score_ukraine - $score_romania,
                    'points' => 3,
                ]);

                // romania loose
                DB::table('group_e')->where([
                    'team_name' => 'romania'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_romania,
                    'goals_conceded' => $score_ukraine,
                    'goal_difference' => $score_romania - $score_ukraine,
                    'points' => 0,
                ]);
            } else {
                // draw
                DB::table('group_e')->where([
                    'team_name' => 'romania'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_romania,
                    'goals_conceded' => $score_ukraine,
                    'goal_difference' => $score_romania - $score_ukraine,
                    'points' => 1,
                ]);

                DB::table('group_e')->where([
                    'team_name' => 'ucraina'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_ukraine,
                    'goals_conceded' => $score_romania,
                    'goal_difference' => $score_ukraine - $score_romania,
                    'points' => 1,
                ]);
            }

            // third match
            if ($score_belgium > $score_slovakia) {
                // belgium wins
                DB::table('group_e')->where([
                    'team_name' => 'belgio'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_belgium,
                    'goals_conceded' => $score_slovakia,
                    'goal_difference' => $score_belgium - $score_slovakia,
                    'points' => 3,
                ]);

                // slovakia loose
                DB::table('group_e')->where([
                    'team_name' => 'slovacchia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_slovakia,
                    'goals_conceded' => $score_belgium,
                    'goal_difference' => $score_slovakia - $score_belgium,
                    'points' => 0,
                ]);
            } elseif ($score_belgium < $score_slovakia) {
                // slovakia wins
                DB::table('group_e')->where([
                    'team_name' => 'slovacchia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_slovakia,
                    'goals_conceded' => $score_belgium,
                    'goal_difference' => $score_slovakia - $score_belgium,
                    'points' => 3,
                ]);

                // belgium loose
                DB::table('group_e')->where([
                    'team_name' => 'belgio'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_belgium,
                    'goals_conceded' => $score_slovakia,
                    'goal_difference' => $score_belgium - $score_slovakia,
                    'points' => 0,
                ]);
            } else {
                // draw
                DB::table('group_e')->where([
                    'team_name' => 'belgio'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_belgium,
                    'goals_conceded' => $score_slovakia,
                    'goal_difference' => $score_belgium - $score_slovakia,
                    'points' => 1,
                ]);

                DB::table('group_e')->where([
                    'team_name' => 'ucraina'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_slovakia,
                    'goals_conceded' => $score_belgium,
                    'goal_difference' => $score_slovakia - $score_belgium,
                    'points' => 1,
                ]);
            }


            DB::table('played_matches')->where([
                'match' => '17June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-e')->with('message', 'Risultati aggiornati correttamente');
        }
    }

    // 
    public function save18JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'turkey' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'georgia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'portugal' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'czech' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            $score_turkey = $request->turkey;
            $score_georgia = $request->georgia;
            $score_portugal = $request->portugal;
            $score_czech = $request->czech;

            // first match
            if ($score_turkey > $score_georgia) {
                // turkey wins
                DB::table('group_f')->where([
                    'team_name' => 'turchia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_turkey,
                    'goals_conceded' => $score_georgia,
                    'goal_difference' => $score_turkey - $score_georgia,
                    'points' => 3,
                ]);

                // georgia loose
                DB::table('group_f')->where([
                    'team_name' => 'georgia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_georgia,
                    'goals_conceded' => $score_turkey,
                    'goal_difference' => $score_georgia - $score_turkey,
                    'points' => 0,
                ]);
            } elseif ($score_turkey < $score_georgia) {
                // georgia wins
                DB::table('group_f')->where([
                    'team_name' => 'georgia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_georgia,
                    'goals_conceded' => $score_turkey,
                    'goal_difference' => $score_georgia - $score_turkey,
                    'points' => 3,
                ]);

                // turkey loose
                DB::table('group_f')->where([
                    'team_name' => 'turchia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_turkey,
                    'goals_conceded' => $score_georgia,
                    'goal_difference' => $score_turkey - $score_georgia,
                    'points' => 0,
                ]);
            } else {
                // draw
                DB::table('group_f')->where([
                    'team_name' => 'turchia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_turkey,
                    'goals_conceded' => $score_georgia,
                    'goal_difference' => $score_turkey - $score_georgia,
                    'points' => 1,
                ]);

                DB::table('group_f')->where([
                    'team_name' => 'georgia'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_georgia,
                    'goals_conceded' => $score_turkey,
                    'goal_difference' => $score_georgia - $score_turkey,
                    'points' => 1,
                ]);
            }

            // last match
            if ($score_portugal > $score_czech) {
                // portugal wins
                DB::table('group_f')->where([
                    'team_name' => 'portogallo'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_portugal,
                    'goals_conceded' => $score_czech,
                    'goal_difference' => $score_portugal - $score_czech,
                    'points' => 3,
                ]);

                // czech loose
                DB::table('group_f')->where([
                    'team_name' => 'rep. ceca'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_czech,
                    'goals_conceded' => $score_portugal,
                    'goal_difference' => $score_czech - $score_portugal,
                    'points' => 0,
                ]);
            } elseif ($score_portugal < $score_czech) {
                // czech wins
                DB::table('group_f')->where([
                    'team_name' => 'rep. ceca'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 1,
                    'draws' => 0,
                    'losses' => 0,
                    'goals_scored' => $score_czech,
                    'goals_conceded' => $score_portugal,
                    'goal_difference' => $score_czech - $score_portugal,
                    'points' => 3,
                ]);

                // portugal loose
                DB::table('group_f')->where([
                    'team_name' => 'portogallo'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 0,
                    'losses' => 1,
                    'goals_scored' => $score_portugal,
                    'goals_conceded' => $score_czech,
                    'goal_difference' => $score_portugal - $score_czech,
                    'points' => 0,
                ]);
            } else {
                // draw
                DB::table('group_f')->where([
                    'team_name' => 'portogallo'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_portugal,
                    'goals_conceded' => $score_czech,
                    'goal_difference' => $score_portugal - $score_czech,
                    'points' => 1,
                ]);

                DB::table('group_f')->where([
                    'team_name' => 'rep. ceca'
                ])->update([
                    'matches_played' => 1,
                    'wins' => 0,
                    'draws' => 1,
                    'losses' => 0,
                    'goals_scored' => $score_czech,
                    'goals_conceded' => $score_portugal,
                    'goal_difference' => $score_czech - $score_portugal,
                    'points' => 1,
                ]);
            }

            DB::table('played_matches')->where([
                'match' => '18June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-f')->with('message', 'Risultati aggiornati correttamente');
        }
    }

    // 
    public function save19JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'germany' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'hungary' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'scotland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'switzerland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'croatia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'albania' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            $score_germany = $request->germany;
            $score_hungary = $request->hungary;
            $score_scotland = $request->scotland;
            $score_switzerland = $request->switzerland;
            $score_croatia = $request->croatia;
            $score_albania = $request->albania;

            // first match
            if ($score_germany > $score_hungary) {
                // germany wins
                DB::table('group_a')->where([
                    'team_name' => 'germania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_germany),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_hungary),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_germany - $score_hungary)),
                    'points' => DB::raw('points + 3'),
                ]);
                // hungary loose
                DB::table('group_a')->where([
                    'team_name' => 'ungheria'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_hungary),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_germany),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_hungary - $score_germany)),
                ]);
            } else if ($score_germany < $score_hungary) {
                // hungary wins
                DB::table('group_a')->where([
                    'team_name' => 'ungheria'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_hungary),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_germany),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_hungary - $score_germany)),
                    'points' => DB::raw('points + 3'),
                ]);

                // germany loose
                DB::table('group_a')->where([
                    'team_name' => 'germania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_germany),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_hungary),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_germany - $score_hungary)),
                ]);
            } else {
                // draw
                DB::table('group_a')->where([
                    'team_name' => 'ungheria'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_hungary),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_germany),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_hungary - $score_germany)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_a')->where([
                    'team_name' => 'germania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_germany),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_hungary),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_germany - $score_hungary)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            if ($score_scotland > $score_switzerland) {
                // scotland wins
                DB::table('group_a')->where([
                    'team_name' => 'scozia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_scotland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_switzerland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_scotland - $score_switzerland)),
                    'points' => DB::raw('points + 3'),
                ]);

                // switzerland loose
                DB::table('group_a')->where([
                    'team_name' => 'svizzera'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_switzerland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_scotland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_switzerland - $score_scotland)),
                ]);
            } else if ($score_scotland < $score_switzerland) {

                // switzerland wins
                DB::table('group_a')->where([
                    'team_name' => 'svizzera'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_switzerland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_scotland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_switzerland - $score_scotland)),
                    'points' => DB::raw('points + 3'),
                ]);

                // scotland loose
                DB::table('group_a')->where([
                    'team_name' => 'scozia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_scotland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_switzerland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_scotland - $score_switzerland)),
                ]);
            } else {
                // draw
                DB::table('group_a')->where([
                    'team_name' => 'scozia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_scotland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_switzerland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_scotland - $score_switzerland)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_a')->where([
                    'team_name' => 'svizzera'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_switzerland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_scotland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_switzerland - $score_scotland)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            if ($score_croatia > $score_albania) {
                // croatia wins
                DB::table('group_b')->where([
                    'team_name' => 'croazia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_croatia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_albania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_croatia - $score_albania)),
                    'points' => DB::raw('points + 3'),
                ]);

                // albania loose
                DB::table('group_b')->where([
                    'team_name' => 'albania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_albania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_croatia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_albania - $score_croatia)),
                ]);
            } else if ($score_croatia < $score_albania) {
                // albania wins
                DB::table('group_b')->where([
                    'team_name' => 'albania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_albania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_croatia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_albania - $score_croatia)),
                    'points' => DB::raw('points + 3'),
                ]);

                // croatia loose
                DB::table('group_b')->where([
                    'team_name' => 'croazia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_croatia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_albania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_croatia - $score_albania)),
                ]);
            } else {
                // draw
                DB::table('group_b')->where([
                    'team_name' => 'albania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_albania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_croatia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_albania - $score_croatia)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_b')->where([
                    'team_name' => 'croazia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_croatia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_albania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_croatia - $score_albania)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            DB::table('played_matches')->where([
                'match' => '19June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-a')->with('message', 'Risultati aggiornati correttamente');
        }
    }

    // 
    public function save20JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'spain' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'italy' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'slovenia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'serbia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'denmark' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'england' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            $score_spain = $request->spain;
            $score_italy = $request->italy;
            $score_slovenia = $request->slovenia;
            $score_serbia = $request->serbia;
            $score_denmark = $request->denmark;
            $score_england = $request->england;

            // first match
            if ($score_spain > $score_italy) {
                // spain wins
                DB::table('group_b')->where([
                    'team_name' => 'spagna'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_spain),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_italy),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_spain - $score_italy)),
                    'points' => DB::raw('points + 3'),
                ]);
                // italy loose
                DB::table('group_b')->where([
                    'team_name' => 'italia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_italy),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_spain),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_italy - $score_spain)),
                ]);
            } else if ($score_spain < $score_italy) {
                // italy wins
                DB::table('group_b')->where([
                    'team_name' => 'italia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_italy),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_spain),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_italy - $score_spain)),
                    'points' => DB::raw('points + 3'),
                ]);
                // spain loose
                DB::table('group_b')->where([
                    'team_name' => 'spagna'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_spain),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_italy),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_spain - $score_italy)),
                ]);
            } else {
                // draw
                DB::table('group_b')->where([
                    'team_name' => 'italia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_italy),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_spain),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_italy - $score_spain)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_b')->where([
                    'team_name' => 'spagna'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_spain),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_italy),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_spain - $score_italy)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            // second match
            if ($score_slovenia > $score_serbia) {
                // slovenia wins
                DB::table('group_c')->where([
                    'team_name' => 'slovenia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_slovenia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_serbia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_slovenia - $score_serbia)),
                    'points' => DB::raw('points + 3'),
                ]);
                // serbia loose
                DB::table('group_c')->where([
                    'team_name' => 'serbia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_serbia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovenia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_serbia - $score_slovenia)),
                ]);
            } else if ($score_slovenia < $score_serbia) {
                // serbia wins
                DB::table('group_c')->where([
                    'team_name' => 'serbia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_serbia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovenia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_serbia - $score_slovenia)),
                    'points' => DB::raw('points + 3'),
                ]);
                // slovenia loose
                DB::table('group_c')->where([
                    'team_name' => 'slovenia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_slovenia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_serbia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_slovenia - $score_serbia)),
                ]);
            } else {
                // draw
                DB::table('group_c')->where([
                    'team_name' => 'slovenia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_slovenia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_serbia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_slovenia - $score_serbia)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_c')->where([
                    'team_name' => 'serbia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_serbia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovenia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_serbia - $score_slovenia)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            // third match
            if ($score_denmark > $score_england) {
                // denmark wins
                DB::table('group_c')->where([
                    'team_name' => 'danimarca'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_denmark),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_england),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_denmark - $score_england)),
                    'points' => DB::raw('points + 3'),
                ]);
                // england loose
                DB::table('group_c')->where([
                    'team_name' => 'inghilterra'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_england),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_denmark),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_england - $score_denmark)),
                ]);
            } else if ($score_denmark < $score_england) {
                // england wins
                DB::table('group_c')->where([
                    'team_name' => 'inghilterra'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_england),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_denmark),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_england - $score_denmark)),
                    'points' => DB::raw('points + 3'),
                ]);
                // spain loose
                DB::table('group_c')->where([
                    'team_name' => 'danimarca'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_denmark),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_england),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_denmark - $score_england)),
                ]);
            } else {
                // draw
                DB::table('group_c')->where([
                    'team_name' => 'danimarca'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_denmark),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_england),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_denmark - $score_england)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_c')->where([
                    'team_name' => 'inghilterra'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_england),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_denmark),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_england - $score_denmark)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            DB::table('played_matches')->where([
                'match' => '20June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-c')->with('message', 'Risultati aggiornati correttamente');
        }
    }


    public function save21JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'poland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'austria' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'netherlands' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'france' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'slovakia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'ukraine' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            $score_poland = $request->poland;
            $score_austria = $request->austria;
            $score_netherlands = $request->netherlands;
            $score_france = $request->france;
            $score_slovakia = $request->slovakia;
            $score_ukraine = $request->ukraine;


            // first match
            if ($score_poland > $score_austria) {
                // poland wins
                DB::table('group_d')->where([
                    'team_name' => 'polonia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_poland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_austria),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_poland - $score_austria)),
                    'points' => DB::raw('points + 3'),
                ]);
                // austria loose
                DB::table('group_d')->where([
                    'team_name' => 'austria'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_austria),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_poland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_austria - $score_poland)),
                ]);
            } else if ($score_poland < $score_austria) {
                // austria wins
                DB::table('group_d')->where([
                    'team_name' => 'austria'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_austria),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_poland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_austria - $score_poland)),
                    'points' => DB::raw('points + 3'),
                ]);
                // poland loose
                DB::table('group_d')->where([
                    'team_name' => 'polonia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_poland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_austria),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_poland - $score_austria)),
                ]);
            } else {
                // draw
                DB::table('group_d')->where([
                    'team_name' => 'polonia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_poland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_austria),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_poland - $score_austria)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_d')->where([
                    'team_name' => 'austria'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_austria),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_poland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_austria - $score_poland)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            // second match
            if ($score_netherlands > $score_france) {
                // netherlands wins
                DB::table('group_d')->where([
                    'team_name' => 'olanda'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_netherlands),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_france),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_netherlands - $score_france)),
                    'points' => DB::raw('points + 3'),
                ]);
                // france loose
                DB::table('group_d')->where([
                    'team_name' => 'francia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_france),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_netherlands),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_france - $score_netherlands)),
                ]);
            } else if ($score_netherlands < $score_france) {
                // france wins
                DB::table('group_d')->where([
                    'team_name' => 'francia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_france),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_netherlands),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_france - $score_netherlands)),
                    'points' => DB::raw('points + 3'),
                ]);
                // netherlands loose
                DB::table('group_d')->where([
                    'team_name' => 'olanda'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_netherlands),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_france),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_netherlands - $score_france)),
                ]);
            } else {
                // draw
                DB::table('group_d')->where([
                    'team_name' => 'olanda'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_netherlands),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_france),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_netherlands - $score_france)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_d')->where([
                    'team_name' => 'francia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_france),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_netherlands),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_france - $score_netherlands)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            // third match
            if ($score_slovakia > $score_ukraine) {
                // slovakia wins
                DB::table('group_e')->where([
                    'team_name' => 'slovacchia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_slovakia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_ukraine),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_slovakia - $score_ukraine)),
                    'points' => DB::raw('points + 3'),
                ]);
                // ukraine loose
                DB::table('group_e')->where([
                    'team_name' => 'ucraina'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_ukraine),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovakia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_ukraine - $score_slovakia)),
                ]);
            } else if ($score_slovakia < $score_ukraine) {
                // ukraine wins
                DB::table('group_e')->where([
                    'team_name' => 'ucraina'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_ukraine),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovakia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_ukraine - $score_slovakia)),
                    'points' => DB::raw('points + 3'),
                ]);
                // slovakia loose
                DB::table('group_e')->where([
                    'team_name' => 'slovacchia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_slovakia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_ukraine),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_slovakia - $score_ukraine)),
                ]);
            } else {
                // draw
                DB::table('group_e')->where([
                    'team_name' => 'slovacchia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_slovakia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_ukraine),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_slovakia - $score_ukraine)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_e')->where([
                    'team_name' => 'ucraina'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_ukraine),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovakia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_ukraine - $score_slovakia)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            DB::table('played_matches')->where([
                'match' => '21June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-d')->with('message', 'Risultati aggiornati correttamente');
        }
    }

    public function save22JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'belgium' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'romania' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'georgia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'czech' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'turkey' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'portugal' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            $score_belgium = $request->belgium;
            $score_romania = $request->romania;
            $score_georgia = $request->georgia;
            $score_czech = $request->czech;
            $score_turkey = $request->turkey;
            $score_portugal = $request->portugal;

            // first match
            if ($score_belgium > $score_romania) {
                // belgium wins
                DB::table('group_e')->where([
                    'team_name' => 'belgio'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_belgium),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_romania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_belgium - $score_romania)),
                    'points' => DB::raw('points + 3'),
                ]);
                // romania loose
                DB::table('group_e')->where([
                    'team_name' => 'romania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_romania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_belgium),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_romania - $score_belgium)),
                ]);
            } else if ($score_belgium < $score_romania) {
                // romania wins
                DB::table('group_e')->where([
                    'team_name' => 'romania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_romania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_belgium),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_romania - $score_belgium)),
                    'points' => DB::raw('points + 3'),
                ]);
                // belgium loose
                DB::table('group_e')->where([
                    'team_name' => 'belgio'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_belgium),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_romania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_belgium - $score_romania)),
                ]);
            } else {
                // draw
                DB::table('group_e')->where([
                    'team_name' => 'belgio'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_belgium),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_romania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_belgium - $score_romania)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_e')->where([
                    'team_name' => 'romania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_romania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_belgium),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_romania - $score_belgium)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            // second match
            if ($score_georgia > $score_czech) {
                // georgia wins
                DB::table('group_f')->where([
                    'team_name' => 'georgia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_georgia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_czech),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_georgia - $score_czech)),
                    'points' => DB::raw('points + 3'),
                ]);
                // czech loose
                DB::table('group_f')->where([
                    'team_name' => 'rep. ceca'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_czech),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_georgia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_czech - $score_georgia)),
                ]);
            } else if ($score_georgia < $score_czech) {
                // czech wins
                DB::table('group_f')->where([
                    'team_name' => 'rep. ceca'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_czech),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_georgia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_czech - $score_georgia)),
                    'points' => DB::raw('points + 3'),
                ]);
                // georgia loose
                DB::table('group_f')->where([
                    'team_name' => 'georgia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_georgia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_czech),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_georgia - $score_czech)),
                ]);
                // georgia loose
            } else {
                // draw
                DB::table('group_f')->where([
                    'team_name' => 'georgia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_georgia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_czech),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_georgia - $score_czech)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_f')->where([
                    'team_name' => 'rep. ceca'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_czech),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_georgia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_czech - $score_georgia)),
                    'points' => DB::raw('points + 1'),
                ]);

                // third match
                if ($score_turkey > $score_portugal) {
                    // turkey wins
                    DB::table('group_f')->where([
                        'team_name' => 'turchia'
                    ])->update([
                        'matches_played' => DB::raw('matches_played + 1'),
                        'wins' => DB::raw('wins + 1'),
                        'goals_scored' => DB::raw('goals_scored + ' . $score_turkey),
                        'goals_conceded' => DB::raw('goals_conceded + ' . $score_portugal),
                        'goal_difference' => DB::raw('goal_difference + ' . ($score_turkey - $score_portugal)),
                        'points' => DB::raw('points + 3'),
                    ]);
                    // portugal loose
                    DB::table('group_f')->where([
                        'team_name' => 'portogallo'
                    ])->update([
                        'matches_played' => DB::raw('matches_played + 1'),
                        'losses' => DB::raw('losses + 1'),
                        'goals_scored' => DB::raw('goals_scored + ' . $score_portugal),
                        'goals_conceded' => DB::raw('goals_conceded + ' . $score_turkey),
                        'goal_difference' => DB::raw('goal_difference + ' . ($score_portugal - $score_turkey)),
                    ]);
                } else if ($score_turkey < $score_portugal) {

                    // dd('portogallo vince');
                    // portugal wins
                    DB::table('group_f')->where([
                        'team_name' => 'portogallo'
                    ])->update([
                        'matches_played' => DB::raw('matches_played + 1'),
                        'wins' => DB::raw('wins + 1'),
                        'goals_scored' => DB::raw('goals_scored + ' . $score_portugal),
                        'goals_conceded' => DB::raw('goals_conceded + ' . $score_turkey),
                        'goal_difference' => DB::raw('goal_difference + ' . ($score_portugal - $score_turkey)),
                        'points' => DB::raw('points + 3'),
                    ]);
                    // turkey loose
                    DB::table('group_f')->where([
                        'team_name' => 'turchia'
                    ])->update([
                        'matches_played' => DB::raw('matches_played + 1'),
                        'losses' => DB::raw('losses + 1'),
                        'goals_scored' => DB::raw('goals_scored + ' . $score_turkey),
                        'goals_conceded' => DB::raw('goals_conceded + ' . $score_portugal),
                        'goal_difference' => DB::raw('goal_difference + ' . ($score_turkey - $score_portugal)),
                    ]);
                } else {
                    // draw
                    DB::table('group_f')->where([
                        'team_name' => 'turchia'
                    ])->update([
                        'matches_played' => DB::raw('matches_played + 1'),
                        'draws' => DB::raw('draws + 1'),
                        'goals_scored' => DB::raw('goals_scored + ' . $score_turkey),
                        'goals_conceded' => DB::raw('goals_conceded + ' . $score_portugal),
                        'goal_difference' => DB::raw('goal_difference + ' . ($score_turkey - $score_portugal)),
                        'points' => DB::raw('points + 1'),
                    ]);

                    DB::table('group_f')->where([
                        'team_name' => 'portogallo'
                    ])->update([
                        'matches_played' => DB::raw('matches_played + 1'),
                        'draws' => DB::raw('draws + 1'),
                        'goals_scored' => DB::raw('goals_scored + ' . $score_portugal),
                        'goals_conceded' => DB::raw('goals_conceded + ' . $score_turkey),
                        'goal_difference' => DB::raw('goal_difference + ' . ($score_portugal - $score_turkey)),
                        'points' => DB::raw('points + 1'),
                    ]);
                }
            }

            DB::table('played_matches')->where([
                'match' => '22June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-f')->with('message', 'Risultati aggiornati correttamente');
        }
    }

    public function save23JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'switzerland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'germany' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'scotland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'hungary' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            $score_switzerland = $request->switzerland;
            $score_germany = $request->germany;
            $score_scotland = $request->scotland;
            $score_hungary = $request->hungary;

            if ($score_switzerland > $score_germany) {
                // switz wins
                DB::table('group_a')->where([
                    'team_name' => 'svizzera'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_switzerland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_germany),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_switzerland - $score_germany)),
                    'points' => DB::raw('points + 3'),
                ]);
                // germany loose
                DB::table('group_a')->where([
                    'team_name' => 'germania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_germany),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_switzerland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_germany - $score_switzerland)),
                ]);
            } else if ($score_switzerland < $score_germany) {
                DB::table('group_a')->where([
                    'team_name' => 'germania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_germany),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_switzerland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_germany - $score_switzerland)),
                    'points' => DB::raw('points + 3'),
                ]);
                // switz loose
                DB::table('group_a')->where([
                    'team_name' => 'svizzera'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_switzerland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_germany),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_switzerland - $score_germany)),
                ]);
            } else {
                // draw
                DB::table('group_a')->where([
                    'team_name' => 'svizzera'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_switzerland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_germany),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_switzerland - $score_germany)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_a')->where([
                    'team_name' => 'germania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_germany),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_switzerland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_germany - $score_switzerland)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            // second match
            if ($score_scotland > $score_hungary) {
                // scotland wins
                DB::table('group_a')->where([
                    'team_name' => 'scozia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_scotland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_hungary),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_scotland - $score_hungary)),
                    'points' => DB::raw('points + 3'),
                ]);
                // hungary loose
                DB::table('group_a')->where([
                    'team_name' => 'ungheria'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_hungary),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_scotland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_hungary - $score_scotland)),
                ]);
            } else if ($score_scotland < $score_hungary) {
                // hungary wins
                DB::table('group_a')->where([
                    'team_name' => 'ungheria'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_hungary),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_scotland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_hungary - $score_scotland)),
                    'points' => DB::raw('points + 3'),
                ]);
                // scotland loose
                DB::table('group_a')->where([
                    'team_name' => 'scozia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_scotland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_hungary),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_scotland - $score_hungary)),
                ]);
            } else {
                // draw
                DB::table('group_a')->where([
                    'team_name' => 'scozia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_scotland),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_hungary),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_scotland - $score_hungary)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_a')->where([
                    'team_name' => 'ungheria'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_hungary),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_scotland),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_hungary - $score_scotland)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            DB::table('played_matches')->where([
                'match' => '23June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-a')->with('message', 'Risultati aggiornati correttamente');
        }
    }

    public function save24JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'albania' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'spain' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'croatia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'italy' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            $score_albania = $request->albania;
            $score_spain = $request->spain;
            $score_croatia = $request->croatia;
            $score_italy = $request->italy;

            // first match
            if ($score_albania > $score_spain) {
                // albania wins
                DB::table('group_b')->where([
                    'team_name' => 'albania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_albania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_spain),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_albania - $score_spain)),
                    'points' => DB::raw('points + 3'),
                ]);
                // spain loose
                DB::table('group_b')->where([
                    'team_name' => 'spagna'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_spain),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_albania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_spain - $score_albania)),
                ]);
            } else if ($score_albania < $score_spain) {
                // spain wins
                DB::table('group_b')->where([
                    'team_name' => 'spagna'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_spain),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_albania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_spain - $score_albania)),
                    'points' => DB::raw('points + 3'),
                ]);
                // albania loose
                DB::table('group_b')->where([
                    'team_name' => 'albania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_albania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_spain),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_albania - $score_spain)),
                ]);
            } else {
                // draw
                DB::table('group_b')->where([
                    'team_name' => 'albania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_albania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_spain),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_albania - $score_spain)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_b')->where([
                    'team_name' => 'spagna'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_spain),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_albania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_spain - $score_albania)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            // Second match
            if ($score_croatia > $score_italy) {
                // croatia wins
                DB::table('group_b')->where([
                    'team_name' => 'croazia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_croatia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_italy),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_croatia - $score_italy)),
                    'points' => DB::raw('points + 3'),
                ]);
                // italy loose
                DB::table('group_b')->where([
                    'team_name' => 'italia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_italy),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_croatia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_italy - $score_croatia)),
                ]);
            } else if ($score_croatia < $score_italy) {
                // italy wins
                DB::table('group_b')->where([
                    'team_name' => 'italia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_italy),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_croatia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_italy - $score_croatia)),
                    'points' => DB::raw('points + 3'),
                ]);
                // croatia loose
                DB::table('group_b')->where([
                    'team_name' => 'croazia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_croatia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_italy),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_croatia - $score_italy)),
                ]);
            } else {
                // draw
                DB::table('group_b')->where([
                    'team_name' => 'croazia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_croatia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_italy),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_croatia - $score_italy)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_b')->where([
                    'team_name' => 'italia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_italy),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_croatia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_italy - $score_croatia)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            DB::table('played_matches')->where([
                'match' => '24June',
            ])->update(['played' => 'true']);

            return redirect('/see-group-b')->with('message', 'Risultati aggiornati correttamente!');
        }
    }

    public function save25JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'england' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'slovenia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'denmark' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'serbia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'netherlands' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'austria' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'france' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'poland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            $score_england = $request->england;
            $score_slovenia = $request->slovenia;
            $score_denmark = $request->denmark;
            $score_serbia = $request->serbia;
            $score_netherlands = $request->netherlands;
            $score_austria = $request->austria;
            $score_france = $request->france;
            $score_poland = $request->poland;
        }

        // first match
        if ($score_england > $score_slovenia) {
            // england wins
            DB::table('group_c')->where([
                'team_name' => 'inghilterra'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'wins' => DB::raw('wins + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_england),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovenia),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_england - $score_slovenia)),
                'points' => DB::raw('points + 3'),
            ]);
            // slovenia loose
            DB::table('group_c')->where([
                'team_name' => 'slovenia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'losses' => DB::raw('losses + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_slovenia),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_england),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_slovenia - $score_england)),
            ]);
        } else if ($score_england < $score_slovenia) {
            // slovenia wins
            DB::table('group_c')->where([
                'team_name' => 'slovenia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'wins' => DB::raw('wins + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_slovenia),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_england),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_slovenia - $score_england)),
                'points' => DB::raw('points + 3'),
            ]);
            // england loose
            DB::table('group_c')->where([
                'team_name' => 'inghilterra'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'losses' => DB::raw('losses + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_england),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovenia),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_england - $score_slovenia)),
            ]);
        } else {
            // draw
            DB::table('group_c')->where([
                'team_name' => 'inghilterra'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'draws' => DB::raw('draws + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_england),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovenia),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_england - $score_slovenia)),
                'points' => DB::raw('points + 1'),
            ]);

            DB::table('group_c')->where([
                'team_name' => 'slovenia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'draws' => DB::raw('draws + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_slovenia),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_england),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_slovenia - $score_england)),
                'points' => DB::raw('points + 1'),
            ]);
        }

        // second match
        if ($score_denmark > $score_serbia) {
            // denmark wins
            DB::table('group_c')->where([
                'team_name' => 'danimarca'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'wins' => DB::raw('wins + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_denmark),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_serbia),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_denmark - $score_serbia)),
                'points' => DB::raw('points + 3'),
            ]);
            // serbia loose
            DB::table('group_c')->where([
                'team_name' => 'serbia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'losses' => DB::raw('losses + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_serbia),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_denmark),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_serbia - $score_denmark)),
            ]);
        } else if ($score_denmark < $score_serbia) {
            // serbia wins
            DB::table('group_c')->where([
                'team_name' => 'serbia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'wins' => DB::raw('wins + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_serbia),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_denmark),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_serbia - $score_denmark)),
                'points' => DB::raw('points + 3'),
            ]);
            // denmark loose
            DB::table('group_c')->where([
                'team_name' => 'danimarca'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'losses' => DB::raw('losses + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_denmark),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_serbia),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_denmark - $score_serbia)),
            ]);
        } else {
            // draw
            DB::table('group_c')->where([
                'team_name' => 'danimarca'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'draws' => DB::raw('draws + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_denmark),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_serbia),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_denmark - $score_serbia)),
                'points' => DB::raw('points + 1'),
            ]);

            DB::table('group_c')->where([
                'team_name' => 'serbia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'draws' => DB::raw('draws + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_serbia),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_denmark),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_serbia - $score_denmark)),
                'points' => DB::raw('points + 1'),
            ]);
        }

        // third match
        if ($score_netherlands > $score_austria) {
            // netherlands wins
            DB::table('group_d')->where([
                'team_name' => 'olanda'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'wins' => DB::raw('wins + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_netherlands),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_austria),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_netherlands - $score_austria)),
                'points' => DB::raw('points + 3'),
            ]);
            // austria loose
            DB::table('group_d')->where([
                'team_name' => 'austria'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'losses' => DB::raw('losses + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_austria),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_netherlands),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_austria - $score_netherlands)),
            ]);
        } else if ($score_netherlands < $score_austria) {
            // austria wins
            DB::table('group_d')->where([
                'team_name' => 'austria'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'wins' => DB::raw('wins + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_austria),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_netherlands),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_austria - $score_netherlands)),
                'points' => DB::raw('points + 3'),
            ]);
            // netherlands loose
            DB::table('group_d')->where([
                'team_name' => 'olanda'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'losses' => DB::raw('losses + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_netherlands),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_austria),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_netherlands - $score_austria)),
            ]);
        } else {
            // draw
            DB::table('group_d')->where([
                'team_name' => 'olanda'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'draws' => DB::raw('draws + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_netherlands),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_austria),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_netherlands - $score_austria)),
                'points' => DB::raw('points + 1'),
            ]);

            DB::table('group_d')->where([
                'team_name' => 'austria'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'draws' => DB::raw('draws + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_austria),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_netherlands),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_austria - $score_netherlands)),
                'points' => DB::raw('points + 1'),
            ]);
        }

        // fourth match
        if ($score_france > $score_poland) {
            // france wins
            DB::table('group_d')->where([
                'team_name' => 'francia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'wins' => DB::raw('wins + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_france),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_poland),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_france - $score_poland)),
                'points' => DB::raw('points + 3'),
            ]);
            // poland loose
            DB::table('group_d')->where([
                'team_name' => 'polonia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'losses' => DB::raw('losses + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_poland),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_france),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_poland - $score_france)),
            ]);
        } else if ($score_france < $score_poland) {
            // poland wins
            DB::table('group_d')->where([
                'team_name' => 'polonia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'losses' => DB::raw('wins + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_poland),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_france),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_poland - $score_france)),
            ]);
            // france loose
            DB::table('group_d')->where([
                'team_name' => 'francia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'losses' => DB::raw('losses + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_france),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_poland),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_france - $score_poland)),
            ]);
        } else {
            DB::table('group_d')->where([
                'team_name' => 'francia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'draws' => DB::raw('draws + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_france),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_poland),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_france - $score_poland)),
                'points' => DB::raw('points + 1'),
            ]);

            DB::table('group_d')->where([
                'team_name' => 'polonia'
            ])->update([
                'matches_played' => DB::raw('matches_played + 1'),
                'draws' => DB::raw('draws + 1'),
                'goals_scored' => DB::raw('goals_scored + ' . $score_poland),
                'goals_conceded' => DB::raw('goals_conceded + ' . $score_france),
                'goal_difference' => DB::raw('goal_difference + ' . ($score_poland - $score_france)),
                'points' => DB::raw('points + 1'),
            ]);
        }

        DB::table('played_matches')->where([
            'match' => '25June',
        ])->update(['played' => 'true']);

        return redirect('/see-group-d')->with('message', 'Risultati aggiornati correttamente');
    }

    public function save26JuneResults(Request $request)
    {
        $formFields = $request->validate([
            'slovakia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'romania' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'ukraine' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'belgium' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'georgia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'portugal' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'czech' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'turkey' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        if ($formFields) {
            $score_slovakia = $request->slovakia;
            $score_romania = $request->romania;
            $score_ukraine = $request->ukraine;
            $score_belgium = $request->belgium;
            $score_georgia = $request->georgia;
            $score_portugal = $request->portugal;
            $score_czech = $request->czech;
            $score_turkey = $request->turkey;

            // first match
            if ($score_slovakia > $score_romania) {
                // slovakia wins
                DB::table('group_e')->where([
                    'team_name' => 'slovacchia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_slovakia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_romania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_slovakia - $score_romania)),
                    'points' => DB::raw('points + 3'),
                ]);
                // romania loose
                DB::table('group_e')->where([
                    'team_name' => 'romania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_romania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovakia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_romania - $score_slovakia)),
                ]);
            } else if ($score_slovakia < $score_romania) {
                // romania wins
                DB::table('group_e')->where([
                    'team_name' => 'romania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_romania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovakia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_romania - $score_slovakia)),
                    'points' => DB::raw('points + 3'),
                ]);
                // slovakia loose
                DB::table('group_e')->where([
                    'team_name' => 'slovacchia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_slovakia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_romania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_slovakia - $score_romania)),
                ]);
            } else {
                // draw
                DB::table('group_e')->where([
                    'team_name' => 'slovacchia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_slovakia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_romania),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_slovakia - $score_romania)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_e')->where([
                    'team_name' => 'romania'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_romania),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_slovakia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_romania - $score_slovakia)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            // second match
            if ($score_ukraine > $score_belgium) {
                // ukraine wins
                DB::table('group_e')->where([
                    'team_name' => 'ucraina'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_ukraine),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_belgium),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_ukraine - $score_belgium)),
                    'points' => DB::raw('points + 3'),
                ]);
                // belgium loose
                DB::table('group_e')->where([
                    'team_name' => 'belgio'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_belgium),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_ukraine),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_belgium - $score_ukraine)),
                ]);
            } else if ($score_ukraine < $score_belgium) {
                // belgium wins
                DB::table('group_e')->where([
                    'team_name' => 'belgio'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_belgium),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_ukraine),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_belgium - $score_ukraine)),
                    'points' => DB::raw('points + 3'),
                ]);
                // ukraine loose
                DB::table('group_e')->where([
                    'team_name' => 'ucraina'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_ukraine),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_belgium),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_ukraine - $score_belgium)),
                ]);
            } else {
                // draw
                DB::table('group_e')->where([
                    'team_name' => 'ucraina'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_ukraine),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_belgium),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_ukraine - $score_belgium)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_e')->where([
                    'team_name' => 'belgio'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_belgium),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_ukraine),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_belgium - $score_ukraine)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            // third match
            if ($score_georgia > $score_portugal) {
                // georgia wins
                DB::table('group_f')->where([
                    'team_name' => 'georgia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_georgia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_portugal),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_georgia - $score_portugal)),
                    'points' => DB::raw('points + 3'),
                ]);
                // portugal loose
                DB::table('group_f')->where([
                    'team_name' => 'portogallo'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_portugal),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_georgia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_portugal - $score_georgia)),
                ]);
            } else if ($score_georgia < $score_portugal) {
                // portugal wins
                DB::table('group_f')->where([
                    'team_name' => 'portogallo'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_portugal),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_georgia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_portugal - $score_georgia)),
                    'points' => DB::raw('points + 3'),
                ]);
                // ukraine loose
                DB::table('group_f')->where([
                    'team_name' => 'georgia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_georgia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_portugal),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_georgia - $score_portugal)),
                ]);
            } else {
                // draw
                DB::table('group_f')->where([
                    'team_name' => 'georgia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_georgia),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_portugal),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_georgia - $score_portugal)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_f')->where([
                    'team_name' => 'portogallo'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_portugal),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_georgia),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_portugal - $score_georgia)),
                    'points' => DB::raw('points + 1'),
                ]);
            }

            // fourth match
            if ($score_czech > $score_turkey) {
                // czech wins
                DB::table('group_f')->where([
                    'team_name' => 'rep. ceca'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_czech),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_turkey),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_czech - $score_turkey)),
                    'points' => DB::raw('points + 3'),
                ]);
                // turkey loose
                DB::table('group_f')->where([
                    'team_name' => 'turchia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_turkey),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_czech),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_turkey - $score_czech)),
                ]);
            } else if ($score_czech < $score_turkey) {
                // turkey wins
                DB::table('group_f')->where([
                    'team_name' => 'turchia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'wins' => DB::raw('wins + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_turkey),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_czech),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_turkey - $score_czech)),
                    'points' => DB::raw('points + 3'),
                ]);
                // czech loose
                DB::table('group_f')->where([
                    'team_name' => 'rep. ceca'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'losses' => DB::raw('losses + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_czech),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_turkey),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_czech - $score_turkey)),
                ]);
            } else {
                // draw
                DB::table('group_f')->where([
                    'team_name' => 'rep. ceca'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_czech),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_turkey),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_czech - $score_turkey)),
                    'points' => DB::raw('points + 1'),
                ]);

                DB::table('group_f')->where([
                    'team_name' => 'turchia'
                ])->update([
                    'matches_played' => DB::raw('matches_played + 1'),
                    'draws' => DB::raw('draws + 1'),
                    'goals_scored' => DB::raw('goals_scored + ' . $score_turkey),
                    'goals_conceded' => DB::raw('goals_conceded + ' . $score_czech),
                    'goal_difference' => DB::raw('goal_difference + ' . ($score_turkey - $score_czech)),
                    'points' => DB::raw('points + 1'),
                ]);
            }
        }

        DB::table('played_matches')->where([
            'match' => '26June',
        ])->update(['played' => 'true']);

        return redirect('/see-group-f')->with('message', 'Risultati aggiornati correttamente');
    }
}
