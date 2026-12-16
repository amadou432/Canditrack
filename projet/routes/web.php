<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::pattern('application', '[0-9]+');

Route::middleware('guest')->group(function () {
    Route::view('/connexion', 'auth.login')->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])
        ->middleware('throttle:10,1,login')->name('login.store');

    Route::view('/inscription', 'auth.register')->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])
        ->middleware('throttle:5,1,register')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');

    Route::get('/candidature', [ApplicationController::class, 'index'])->name('application.index');
    Route::get('/candidature/{application}', [ApplicationController::class, 'show'])->name('application.show');

    Route::resource('candidatures', ApplicationController::class)
        ->parameters(['candidatures' => 'application'])
        ->names('applications');
});
