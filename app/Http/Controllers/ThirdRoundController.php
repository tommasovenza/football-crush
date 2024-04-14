<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ThirdRoundController extends Controller
{
    // return form for third match
    public function play_third_match()
    {
        return view('layout.game.match.third-round');
    }
}
