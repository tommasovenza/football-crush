<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route FootballCrush => A FootBall App
Route::get('/football-home', function () {
    return view('football.home');
});
