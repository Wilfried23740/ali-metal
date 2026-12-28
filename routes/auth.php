<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('connexion', [LoginController::class, 'create'])->name('login');
        Route::post('connexion', [LoginController::class, 'store']);

        Route::get('mot-de-passe-oublie', [PasswordResetController::class, 'request'])->name('password.request');
        Route::post('mot-de-passe-oublie', [PasswordResetController::class, 'email'])->middleware('throttle:5,1,password-email')->name('password.email');
        Route::get('reinitialisation/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
        Route::post('reinitialisation', [PasswordResetController::class, 'update'])->middleware('throttle:5,1,password-reset')->name('password.update');
    });

    Route::post('deconnexion', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
});
