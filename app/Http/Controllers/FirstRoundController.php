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
}
