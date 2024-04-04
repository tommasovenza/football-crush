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
        $user_id = auth()->user()->id;
        $user_name = auth()->user()->name;

        dd($request->all());
        $formFields = $request->validate([
            'prediction_name' => 'required|max:30'
        ]);

        if ($formFields) {
            dd($formFields);
        }
    }
}
