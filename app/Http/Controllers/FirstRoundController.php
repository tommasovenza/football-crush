<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FirstRoundController extends Controller
{
    // return first game
    public function start_game()
    {
        return view('layout.game.match.first-round');
    }


    public function store_first_game(Request $request)
    {
        $formFields = $request->validate([
            'prediction_name' => 'required|max:30'
        ]);

        if ($formFields) {
            // get user info
            $user_id = auth()->user()->id;
            $user_name = auth()->user()->name;

            // get first match results
            $first_matches = [];
            // pushing results
            array_push(
                $first_matches,
                [
                    'germany' => $request['germany'],
                    'scotland' => $request['scotland']
                ],
                [
                    'hungary' => $request['hungary'],
                    'switzerland' => $request['switzerland']
                ],
                [
                    'spain' => $request['spain'],
                    'croatia' => $request['croatia']
                ],
                [
                    'italy' => $request['italy'],
                    'albania' => $request['albania']
                ],
                [
                    'slovenia' => $request['slovenia'],
                    'denmark' => $request['denmark']
                ],
                [
                    'poland' => $request['poland'],
                    'netherlands' => $request['netherlands']
                ],
                [
                    'spain' => $request['spain'],
                    'croatia' => $request['croatia']
                ],
                [
                    'italy' => $request['italy'],
                    'albania' => $request['albania']
                ],
                [
                    'austria' => $request['austria'],
                    'france' => $request['france']
                ],
                [
                    'romania' => $request['romania'],
                    'ukraine' => $request['ukraine']
                ],
                [
                    'belgium' => $request['belgium'],
                    'slovakia' => $request['slovakia']
                ],
                [
                    'turkey' => $request['turkey'],
                    'georgia' => $request['georgia']
                ],
                [
                    'portugal' => $request['portugal'],
                    'czech' => $request['czech']
                ],
                [
                    'user_id' => $user_id,
                    'user_name' => $user_name,
                    'prediction' => $request['prediction_name']
                ]
            );
            dd($first_matches);
        }
    }
}
