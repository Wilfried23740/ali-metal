<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');

// Planche de style : outil de travail, jamais exposé en production.
if (app()->environment('local', 'testing')) {
    Route::view('/_design', 'design.public');
    Route::get('/_design/photo/{name}', fn (string $name) => response()->file(database_path("demo/images/$name.jpg")))
        ->whereIn('name', ['couverture', 'prestation-aluminium', 'prestation-metallique', 'prestation-vitrerie', 'realisation-garde-corps', 'realisation-cloison', 'realisation-portail']);
    Route::view('/_design/admin', 'design.admin');
    Route::view('/_design/connexion', 'design.auth');
}
