<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResultController extends Controller
{
    // Index view for inserting all matches
    public function see_all_matches()
    {
        return view('layout.real-results.all-matches.see-all-matches');
    }
    // return form for inserting first Euro 2024 Match
    public function insert_first_match()
    {
        return view('layout.real-results.june-14.match');
    }
    public function june_15_matches()
    {
        return view('layout.real-results.june-15.match');
    }
}
