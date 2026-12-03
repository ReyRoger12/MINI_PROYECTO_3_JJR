<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/acceso', [LoginController::class, 'create'])->name('login');
    Route::post('/acceso', [LoginController::class, 'store'])->middleware('throttle:login')->block()->name('login.store');
    Route::get('/verificar', [LoginController::class, 'showVerification'])->name('login.verify');
    Route::post('/verificar', [LoginController::class, 'verify'])->middleware('throttle:login-code')->block()->name('login.verify.store');
});

Route::middleware(['auth', 'auth.session'])->group(function (): void {
    Route::view('/', 'dashboard')->name('dashboard');
    Route::post('/salir', [LoginController::class, 'destroy'])->block()->name('logout');
});
