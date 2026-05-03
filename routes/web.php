<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', [PropertyController::class, 'index'])->name('home');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
// Agent
Route::get('/register/agent', [AuthController::class, 'showAgentForm'])->name('agent.register');
Route::post('/register/agent', [AuthController::class, 'registerAgent'])->name('agent.register');

// Builder
Route::get('/register/builder', [AuthController::class, 'showBuilderForm'])->name('builder.register');
Route::post('/register/builder', [AuthController::class, 'registerBuilder'])->name('builder.register');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard Routes (auth protected)
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
});
