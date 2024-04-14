<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FirstRoundMatches;
use App\Models\Prediction;

class FirstRoundController extends Controller
{
    // return first game
    public function start_game()
    {
        return view('layout.game.match.first-round');
    }
    // store first game
    public function store_first_game(Request $request)
    {
        $formFields = $request->validate([
            'prediction_name' => 'required|string|min:6|max:30',
            // group A
            'germany' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'scotland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'hungary' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'switzerland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            // group B
            'spain' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'croatia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'albania' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'italy' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            // group C
            'slovenia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'denmark' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'serbia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'england' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            // group D
            'poland' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'netherlands' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'austria' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'france' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            // group E
            'romania' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'ukraine' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'belgium' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'slovakia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            // group F
            'turkey' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'georgia' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'portugal' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
            'czech' => 'required|numeric|between:0,20|regex:/^(?!0\d)\d{1,2}$/',
        ]);

        // if validation passed
        if ($formFields) {
            // get user info from login
            $user_id = auth()->user()->user_id;
            $user_name = auth()->user()->name;

            // instance a new prediction from user
            $new_prediction = new Prediction();
            $new_prediction->user_id = $user_id;
            $new_prediction->prediction_name = $formFields['prediction_name'];
            $new_prediction->save();

            // instance a new model // incontro 1
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['germany'] > $request['scotland']) {
                // echo "Winner Germany. Final score {$request['germany']}";
                $new_first_matches_prediction->winning_team = 'germany';
                $new_first_matches_prediction->losing_team = 'scotland';
            } else if ($request['germany'] < $request['scotland']) {
                // echo "Winner Scotland. Final score {$request['scotland']}";
                $new_first_matches_prediction->winning_team = 'scotland';
                $new_first_matches_prediction->losing_team = 'germany';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "germany - scotland {$request['germany']}-{$request['scotland']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();

            // instance a new model // incontro 2
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['hungary'] > $request['switzerland']) {
                // echo "Winner Hungary. Final score {$request['hungary']}";
                $new_first_matches_prediction->winning_team = 'hungary';
                $new_first_matches_prediction->losing_team = 'switzerland';
            } else if ($request['hungary'] < $request['switzerland']) {
                // echo "Winner switzerland. Final score {$request['switzerland']}";
                $new_first_matches_prediction->winning_team = 'switzerland';
                $new_first_matches_prediction->losing_team = 'hungary';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "hungary - switzerland {$request['hungary']}-{$request['switzerland']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();

            // instance a new model // incontro 3
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['spain'] > $request['croatia']) {
                // echo "Winner spain. Final score {$request['spain']}";
                $new_first_matches_prediction->winning_team = 'spain';
                $new_first_matches_prediction->losing_team = 'croatia';
            } else if ($request['spain'] < $request['croatia']) {
                // echo "Winner croatia. Final score {$request['croatia']}";
                $new_first_matches_prediction->winning_team = 'croatia';
                $new_first_matches_prediction->losing_team = 'spain';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "spain - croatia {$request['spain']}-{$request['croatia']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();

            // instance a new model // incontro 4
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['italy'] > $request['albania']) {
                // echo "Winner italy. Final score {$request['italy']}";
                $new_first_matches_prediction->winning_team = 'italy';
                $new_first_matches_prediction->losing_team = 'albania';
            } else if ($request['italy'] < $request['albania']) {
                // echo "Winner albania. Final score {$request['albania']}";
                $new_first_matches_prediction->winning_team = 'albania';
                $new_first_matches_prediction->losing_team = 'italy';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "italy - albania {$request['italy']}-{$request['albania']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();

            // instance a new model // incontro 5
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['slovenia'] > $request['denmark']) {
                // echo "Winner slovenia. Final score {$request['slovenia']}";
                $new_first_matches_prediction->winning_team = 'slovenia';
                $new_first_matches_prediction->losing_team = 'denmark';
            } else if ($request['slovenia'] < $request['denmark']) {
                // echo "Winner denmark. Final score {$request['denmark']}";
                $new_first_matches_prediction->winning_team = 'denmark';
                $new_first_matches_prediction->losing_team = 'slovenia';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "slovenia - denmark {$request['slovenia']}-{$request['denmark']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();

            // instance a new model // incontro 6
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['serbia'] > $request['england']) {
                // echo "Winner serbia. Final score {$request['serbia']}";
                $new_first_matches_prediction->winning_team = 'serbia';
                $new_first_matches_prediction->losing_team = 'england';
            } else if ($request['serbia'] < $request['england']) {
                // echo "Winner england. Final score {$request['england']}";
                $new_first_matches_prediction->winning_team = 'england';
                $new_first_matches_prediction->losing_team = 'serbia';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "serbia - england {$request['serbia']}-{$request['england']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();


            // instance a new model // incontro 7
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['poland'] > $request['netherlands']) {
                // echo "Winner poland. Final score {$request['poland']}";
                $new_first_matches_prediction->winning_team = 'poland';
                $new_first_matches_prediction->losing_team = 'netherlands';
            } else if ($request['poland'] < $request['netherlands']) {
                // echo "Winner netherlands. Final score {$request['netherlands']}";
                $new_first_matches_prediction->winning_team = 'netherlands';
                $new_first_matches_prediction->losing_team = 'poland';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "poland - netherlands {$request['poland']}-{$request['netherlands']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();


            // instance a new model // incontro 7
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['austria'] > $request['france']) {
                // echo "Winner austria. Final score {$request['austria']}";
                $new_first_matches_prediction->winning_team = 'austria';
                $new_first_matches_prediction->losing_team = 'france';
            } else if ($request['austria'] < $request['france']) {
                // echo "Winner france. Final score {$request['france']}";
                $new_first_matches_prediction->winning_team = 'france';
                $new_first_matches_prediction->losing_team = 'austria';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "austria - france {$request['austria']}-{$request['france']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();

            // instance a new model // incontro 8
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['romania'] > $request['ukraine']) {
                // echo "Winner romania. Final score {$request['romania']}";
                $new_first_matches_prediction->winning_team = 'romania';
                $new_first_matches_prediction->losing_team = 'ukraine';
            } else if ($request['romania'] < $request['ukraine']) {
                // echo "Winner ukraine. Final score {$request['ukraine']}";
                $new_first_matches_prediction->winning_team = 'ukraine';
                $new_first_matches_prediction->losing_team = 'romania';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "romania - ukraine {$request['romania']}-{$request['ukraine']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();

            // instance a new model // incontro 9
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['belgium'] > $request['slovakia']) {
                // echo "Winner belgium. Final score {$request['belgium']}";
                $new_first_matches_prediction->winning_team = 'belgium';
                $new_first_matches_prediction->losing_team = 'slovakia';
            } else if ($request['belgium'] < $request['slovakia']) {
                // echo "Winner slovakia. Final score {$request['slovakia']}";
                $new_first_matches_prediction->winning_team = 'slovakia';
                $new_first_matches_prediction->losing_team = 'belgium';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "belgium - slovakia {$request['belgium']}-{$request['slovakia']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();

            // instance a new model // incontro 10
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['turkey'] > $request['georgia']) {
                // echo "Winner turkey. Final score {$request['turkey']}";
                $new_first_matches_prediction->winning_team = 'turkey';
                $new_first_matches_prediction->losing_team = 'georgia';
            } else if ($request['turkey'] < $request['georgia']) {
                // echo "Winner georgia. Final score {$request['georgia']}";
                $new_first_matches_prediction->winning_team = 'georgia';
                $new_first_matches_prediction->losing_team = 'turkey';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "turkey - georgia {$request['turkey']}-{$request['georgia']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();

            // instance a new model // incontro 11
            $new_first_matches_prediction = new FirstRoundMatches();

            if ($request['portugal'] > $request['czech']) {
                // echo "Winner portugal. Final score {$request['portugal']}";
                $new_first_matches_prediction->winning_team = 'portugal';
                $new_first_matches_prediction->losing_team = 'czech';
            } else if ($request['portugal'] < $request['czech']) {
                // echo "Winner czech. Final score {$request['czech']}";
                $new_first_matches_prediction->winning_team = 'czech';
                $new_first_matches_prediction->losing_team = 'portugal';
            } else {
                $new_first_matches_prediction->winning_team = 'draw';
                $new_first_matches_prediction->losing_team = 'draw';
            }
            $new_first_matches_prediction->match_results = "portugal - czech {$request['portugal']}-{$request['czech']}";
            $new_first_matches_prediction->user_id = $user_id;
            // test
            $new_first_matches_prediction->prediction_id = $new_prediction->prediction_id;
            // $new_first_matches_prediction->prediction_id_2 = null;
            $new_first_matches_prediction->save();

            return redirect('/play-second-round')->with('message', 'First Round Played Correctly');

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
        }
    }
}
