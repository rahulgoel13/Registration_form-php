<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Only registration routes
Route::get('/', function () {
    return redirect()->route('register');
});

Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);