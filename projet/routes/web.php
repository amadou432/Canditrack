<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;

Route::get('/', function () {
    return view('welcome');
});

$application = [
    [
        'id' => 1,
        'company' => 'Orange',
        'position' => 'Développeur Laravel en Alternance',
        'status' => 'Envoyée',
    ],
    [
        'id' => 2,
        'company' => 'Capgemini',
        'position' => 'Développeur web junior',
        'status' => 'Entretien',
    ],
    [
        'id' => 3,
        'company' => 'Ubisoft',
        'position' => 'Développeur en Alternance',
        'status' => 'À préparer',
    ],
];

Route::get('/candidature', function () use ($application) {
    return view('application.index', compact('application'));
})->name('application.index');

Route::get('/candidature/{id}', function (string $id) use ($application) {
    foreach ($application as $candidature) {
        if ($candidature['id'] === (int) $id) {
            return view('application.show', compact('candidature'));
        }
    }

    abort(404);
})->whereNumber('id')->name('application.show');

Route::resource('candidatures', ApplicationController::class)
    ->parameters(['candidatures' => 'application'])
    ->names('applications');
