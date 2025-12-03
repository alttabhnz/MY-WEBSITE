<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleLoginController;
use App\Http\Controllers\LoginController;

// Login page
Route::get('/', function () {
    // Redirect to dashboard if already logged in
    if (auth()->check()) {
        return redirect('/dashboard');
    }
    return view('login');
})->name('login');

// Traditional login
Route::post('/login', [LoginController::class, 'authenticate'])->name('authenticate');

// Google OAuth routes
Route::get('/google/redirect', [GoogleLoginController::class, 'redirectToGoogle'])
    ->name('google.redirect');

Route::get('/google/callback', [GoogleLoginController::class, 'handleGoogleCallback'])
    ->name('google.callback');

// Protected routes - require authentication
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
