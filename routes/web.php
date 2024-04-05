<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FirstRoundController;

// FootballCrush => A FootBall App
Route::get('/welcome', function () {
    return view('welcome');
});

// Show login form
Route::get('/login', [UserController::class, 'login'])->name('login');
// show register form
Route::get('/register', [UserController::class, 'register_user'])->name('register');
// store a new registered user
Route::post('/store-user', [UserController::class, 'store_user']);

// Login Authenticate Route
Route::post('/user/authenticate', [UserController::class, 'authenticate'])->middleware('auth');
// logout
Route::post('/logout', [UserController::class, 'logout']);
// first page
Route::get('/landing-page', [UserController::class, 'return_landing'])->middleware('auth');


// Start Game
// Crud
Route::get('/start-game', [FirstRoundController::class, 'start_game'])->name('start');
// Store First Match
Route::post('/save-first-round', [FirstRoundController::class, 'store_first_game'])->middleware('auth');;
