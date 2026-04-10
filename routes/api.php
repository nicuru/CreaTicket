<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/tickets',                      [TicketController::class, 'apiIndex'])->name('tickets.api.index');
Route::post('/tickets',                     [TicketController::class, 'apiStore'])->name('tickets.api.store');
Route::get('/projects/{id}/tickets',        [TicketController::class, 'apiByProject'])->name('tickets.api.byProject');