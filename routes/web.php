<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminMatchController;
use App\Http\Controllers\AdminQualifiersController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ForgetPasswordManager;

// FootballCrush => A FootBall App
Route::get('/', function () {
    return view('layout.home');
});

// Other Pages Route

// Rules
Route::get('/regole', [PublicController::class, 'rules'])->name('rules');
Route::redirect('/rules', '/regole', 301);
Route::get('/privacy', [PublicController::class, 'privacy'])->name('privacy');
Route::get('/torneo', [PublicController::class, 'tournament'])->name('tournament');
Route::get('/classifica', [PublicController::class, 'leaderboard'])->name('leaderboard');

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

// Profilo e cancellazione dell'account
Route::middleware('auth')->group(function () {
    Route::get('/profilo', [ProfileController::class, 'show'])->name('profile.show');
    Route::delete('/profilo', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Schedine (pronostici)
Route::middleware('auth')->group(function () {
    Route::get('/pronostici', [EntryController::class, 'index'])->name('entries.index');
    Route::get('/pronostici/nuovo', [EntryController::class, 'create'])->name('entries.create');
    Route::post('/pronostici', [EntryController::class, 'store'])->name('entries.store');
    Route::get('/pronostici/{entry}/gironi', [EntryController::class, 'groups'])->name('entries.groups');
    Route::get('/pronostici/{entry}/riepilogo', [EntryController::class, 'summary'])->name('entries.summary');
    Route::get('/pronostici/{entry}/tabellone', [EntryController::class, 'bracket'])->name('entries.bracket');
    Route::post('/pronostici/{entry}/tabellone/{round}', [EntryController::class, 'saveRound'])->name('entries.bracket.save');
    Route::post('/pronostici/{entry}/gironi/{group}', [EntryController::class, 'saveGroup'])->name('entries.groups.save');
});


// Area admin: un giocatore riceve un errore 403
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/ottavi', [AdminQualifiersController::class, 'show'])->name('qualifiers.show');
    Route::put('/ottavi', [AdminQualifiersController::class, 'update'])->name('qualifiers.update');
    Route::get('/partite', [AdminMatchController::class, 'index'])->name('matches.index');
    Route::get('/partite/{match}', [AdminMatchController::class, 'show'])->name('matches.show');
    Route::put('/partite/{match}', [AdminMatchController::class, 'update'])->name('matches.update');
    Route::delete('/partite/{match}', [AdminMatchController::class, 'destroy'])->name('matches.destroy');
});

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
