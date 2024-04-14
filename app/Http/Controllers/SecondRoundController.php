<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SecondRoundController extends Controller
{
    // return form for play second match to user
    public function play_second_match()
    {
        return view('layout.game.match.second-round');
    }
}
