<?php

use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::pattern('application', '[0-9]+');

Route::get('/candidature', [ApplicationController::class, 'index'])->name('application.index');
Route::get('/candidature/{application}', [ApplicationController::class, 'show'])->name('application.show');

Route::resource('candidatures', ApplicationController::class)
    ->parameters(['candidatures' => 'application'])
    ->names('applications');
