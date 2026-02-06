<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Default route → redirect to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Login page
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Handle login form submission
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Welcome page (only after login)
Route::get('/welcome', [AuthController::class, 'welcome'])->name('welcome');

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
