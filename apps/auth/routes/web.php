<?php

declare(strict_types=1);

use Apps\Auth\Http\Controllers\ConfirmPasswordController;
use Apps\Auth\Http\Controllers\ForgotPasswordController;
use Apps\Auth\Http\Controllers\LoginController;
use Apps\Auth\Http\Controllers\LogoutController;
use Apps\Auth\Http\Controllers\RegisterController;
use Apps\Auth\Http\Controllers\ResetPasswordController;
use Apps\Auth\Http\Controllers\VerifyEmailController;
use Heritage\Support\Facades\Route;

// Native Ugarit Authentication Routes (Zero Fortify dependency).
Route::middleware(['web', 'guest'])->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');

    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->name('register.store');

    Route::get('forgot-password', [ForgotPasswordController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'store'])->name('password.update');
});

Route::middleware(['web', 'auth'])->group(function () {
    Route::post('logout', [LogoutController::class, 'destroy'])->name('logout');

    Route::get('confirm-password', [ConfirmPasswordController::class, 'create'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmPasswordController::class, 'store'])->name('password.confirm.store');

    Route::get('email/verify', [VerifyEmailController::class, 'notice'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [VerifyEmailController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('email/verification-notification', [VerifyEmailController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});
