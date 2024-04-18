<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\FirstRoundController;
use App\Http\Controllers\ThirdRoundController;
use App\Http\Controllers\ForgetPasswordManager;
use App\Http\Controllers\SecondRoundController;

// FootballCrush => A FootBall App
Route::get('/', function () {
    return view('layout.home');
});

// Other Pages Route

// Rules
Route::get('/rules', function () {
    return view('layout.other-pages.rules');
})->name('rules');

// 
Route::get('/team-groups', function () {
    return view('layout.other-pages.groups');
})->name('team-groups');


Route::get('/see-group-a', [GroupController::class, 'show_group_a'])->name('group-a');
Route::get('/see-group-b', [GroupController::class, 'show_group_b'])->name('group-b');
Route::get('/see-group-c', [GroupController::class, 'show_group_c'])->name('group-c');
Route::get('/see-group-d', [GroupController::class, 'show_group_d'])->name('group-d');
Route::get('/see-group-e', [GroupController::class, 'show_group_e'])->name('group-e');
Route::get('/see-group-f', [GroupController::class, 'show_group_f'])->name('group-f');




// Show login form
Route::get('/login', [UserController::class, 'login'])->name('login');
// show register form
Route::get('/register', [UserController::class, 'register_user'])->name('register');
// store a new registered user
Route::post('/store-user', [UserController::class, 'store_user']);

// Login Authenticate Route
Route::post('/user/authenticate', [UserController::class, 'authenticate']);
// logout
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth');
// first page
Route::get('/landing-page', [UserController::class, 'return_landing'])->middleware('auth');


/**
 * Reset Password's Routes
 */
// Forget password Routes
Route::get('/forget-password', [ForgetPasswordManager::class, 'forget_password'])->middleware('guest')->name('forget-password');
// Second routes
Route::post('/forget-password', [ForgetPasswordManager::class, 'forget_password_post'])->middleware('guest')->name('forget-password-post');
// Reset Password Route
Route::get('/reset-password/{token}', [ForgetPasswordManager::class, 'reset_password'])->name('reset-password');
// new route
Route::post('/reset-password', [ForgetPasswordManager::class, 'reset_password_post'])->name('reset-password-post');



// Start Game
// Crud
Route::get('/start-game', [FirstRoundController::class, 'start_game'])->name('start')->middleware('auth');
// Store First Match
Route::post('/save-first-round', [FirstRoundController::class, 'store_first_game'])->middleware('auth');

// Second Match Route
Route::get('/play-second-round', [SecondRoundController::class, 'play_second_match'])->middleware('auth');

// Third Match Route
Route::get('/play-third-round', [ThirdRoundController::class, 'play_third_match'])->middleware('guest');





// Route just for me
Route::get('/results-first-match', function () {
    $allowedEmail = 'tommasovenza@gmail.com';

    if (auth()->check() && auth()->user()->email === $allowedEmail) {
        // L'utente è autenticato e ha l'email corretta, quindi può accedere alla route
        return view('layout.real-results.first-match');
    } else {
        // Restituisci un errore 404 se l'utente non è autorizzato
        abort(404);
    }
});


/**
 * All these following routes are protected same way as previous one inside ResultController
 */
// Route for inserting real results from admin
Route::get('/index-matches', [ResultController::class, 'see_all_matches'])->name('index-matches');
// First form for inserting real result => this case 14 June
Route::get('/insert-first-match', [ResultController::class, 'insert_first_match'])->name('insert-first-match');
// 15th June Matches
Route::get('/insert-15-june-match', [ResultController::class, 'june_15_matches'])->name('15-june-matches');


/**
 * Inserting Real Results into DB
 *
 */
Route::post('/save-14-june-result', [ResultController::class, 'storeFirstDayMatch'])->name('15-june-matches');
