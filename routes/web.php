<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\ProjectController;

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {

    // Portofolio
    Route::get('/', [PortofolioController::class, 'index'])
        ->name('home');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // CRUD Project
    Route::resource('projects', ProjectController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});