<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AuthController;

// Auth
Route::get('/',               [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',         [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',        [AuthController::class, 'logout'])->name('logout');
Route::get('/register',       [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',      [AuthController::class, 'register'])->name('register.post');
Route::get('/lost-password',  [AuthController::class, 'showLostPassword'])->name('lostpswd.request');

// Pages protégées — uniquement si connecté
Route::middleware('auth')->group(function () {

    // Accessible à tous les rôles connectés
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/settings',  [SettingsController::class, 'index'])->name('settings');
    Route::get('/profile',   fn() => view('profile'))->name('profile');

    // Collaborateur et Admin — consultation et création de tickets
    Route::middleware('role:collaborateur,admin')->group(function () {
        Route::get('/tickets/create',     [TicketController::class, 'create'])->name('tickets.create');
        Route::post('/tickets',           [TicketController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{id}',       [TicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{id}/time', [TicketController::class, 'addTime'])->name('tickets.addTime');
    });

    // Admin seulement — gestion complète
    Route::middleware('role:admin')->group(function () {
        Route::get('/projects/create',  [ProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects',        [ProjectController::class, 'store'])->name('projects.store');
        Route::delete('/projects/{id}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::put('/tickets/{id}',     [TicketController::class, 'update'])->name('tickets.update');
        Route::delete('/tickets/{id}',  [TicketController::class, 'destroy'])->name('tickets.destroy');
    });

    // Accessible à tous (admin, collaborateur, client)
    Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');
});