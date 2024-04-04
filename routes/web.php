<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FirstRoundController;

// Route FootballCrush => A FootBall App
Route::get('/football-home', function () {
    return view('layout.home');
});

Route::get('/login', [UserController::class, 'login'])->name('login');
Route::post('/store-user', [UserController::class, 'store_user']);
Route::get('/register', [UserController::class, 'register_user'])->name('register');

// Authenticate Route
Route::post('/user/authenticate', [UserController::class, 'authenticate'])->middleware('guest');
Route::get('/landing-page', [UserController::class, 'return_landing']);

// logout
Route::post('/logout', [UserController::class, 'logout']);

// Start Game
// Crud
Route::get('/start-game', [FirstRoundController::class, 'start_game'])->name('start');
