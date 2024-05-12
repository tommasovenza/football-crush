<?php

use App\Http\Controllers\CreateRealScoreboard;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\FirstRoundController;
use App\Http\Controllers\ThirdRoundController;
use App\Http\Controllers\ForgetPasswordManager;
use App\Http\Controllers\SecondRoundController;
use Illuminate\Mail\Transport\ResendTransport;

// FootballCrush => A FootBall App
Route::get('/', function () {
    return view('layout.home');
});

// Other Pages Route

// Rules
Route::get('/rules', function () {
    return view('layout.other-pages.rules');
})->name('rules');

// Team group
Route::get('/team-groups', function () {
    return view('layout.other-pages.groups');
})->name('team-groups');

// Route that show scoreboard
Route::get('/scoreboard', function () {
    return view('layout.other-pages.scoreboard');
})->name('scoreboard');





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


/**
 * All these following routes are protected same way as previous one inside ResultController
 */
// Route for inserting real results from admin
Route::get('/index-matches', [ResultController::class, 'see_all_matches'])->name('index-matches');
// First form for inserting real result => this case 14 June
Route::get('/insert-first-match', [ResultController::class, 'insert_first_match'])->name('14-june-matches');
// 15th June Matches
Route::get('/insert-15-june-match', [ResultController::class, 'june_15_matches'])->name('15-june-matches');
// 16 June Matches
Route::get('/insert-16-june-match', [ResultController::class, 'june_16_matches'])->name('16-june-matches');
// 17 June Matches
Route::get('/insert-17-june-match', [ResultController::class, 'june_17_matches'])->name('17-june-matches');
// 18 June Matches
Route::get('/insert-18-june-match', [ResultController::class, 'june_18_matches'])->name('18-june-matches');
// 19 June Matches
Route::get('/insert-19-june-match', [ResultController::class, 'june_19_matches'])->name('19-june-matches');
// 20 June Matches
Route::get('/insert-20-june-match', [ResultController::class, 'june_20_matches'])->name('20-june-matches');
// 21 June Matches
Route::get('/insert-21-june-match', [ResultController::class, 'june_21_matches'])->name('21-june-matches');
// 22 June Matches
Route::get('/insert-22-june-match', [ResultController::class, 'june_22_matches'])->name('22-june-matches');
// 23 June Matches
Route::get('/insert-23-june-match', [ResultController::class, 'june_23_matches'])->name('23-june-matches');
// 24 June Matches
Route::get('/insert-24-june-match', [ResultController::class, 'june_24_matches'])->name('24-june-matches');
// 25 June Matches
Route::get('/insert-25-june-match', [ResultController::class, 'june_25_matches'])->name('25-june-matches');
// 26 June Matches
Route::get('/insert-26-june-match', [ResultController::class, 'june_26_matches'])->name('26-june-matches');

/**
 * Inserting Real Results into DB
 *
 */
// saving 14 june result
Route::post('/save-14-june-result', [ResultController::class, 'storeFirstDayMatch']);
// saving 15 june result
Route::post('/save-15-june-result', [Resultcontroller::class, 'save15JuneResults']);
// saving 16 june result
Route::post('/save-16-june-result', [Resultcontroller::class, 'save16JuneResults']);
// saving 17 june result
Route::post('/save-17-june-result', [Resultcontroller::class, 'save17JuneResults']);
// saving 18 june result
Route::post('/save-18-june-result', [Resultcontroller::class, 'save18JuneResults']);
// saving 19 june result
Route::post('/save-19-june-result', [Resultcontroller::class, 'save19JuneResults']);
// saving 20 june result
Route::post('/save-20-june-result', [Resultcontroller::class, 'save20JuneResults']);
// saving 21 june result
Route::post('/save-21-june-result', [Resultcontroller::class, 'save21JuneResults']);
// saving 22 june result
Route::post('/save-22-june-result', [Resultcontroller::class, 'save22JuneResults']);
// saving 23 june result
Route::post('/save-23-june-result', [Resultcontroller::class, 'save23JuneResults']);
// saving 24 june result
Route::post('/save-24-june-result', [Resultcontroller::class, 'save24JuneResults']);
// saving 25 june result
Route::post('/save-25-june-result', [Resultcontroller::class, 'save25JuneResults']);
// saving 26 june result
Route::post('/save-26-june-result', [Resultcontroller::class, 'save26JuneResults']);


Route::get('/real-scoreboard', [CreateRealScoreboard::class, 'getTableData'])->name('real-scoreboard');

Route::get('/see-best-thirds', [CreateRealScoreboard::class, 'rankingBestThird'])->name('best-thirds');
