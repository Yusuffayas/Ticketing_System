<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Tickets\Controllers\TicketApiController;

Route::prefix('v1')->middleware(['api', 'auth:sanctum'])->group(function () {
    Route::get('/tickets', [TicketApiController::class, 'index'])->name('api.tickets.index');
    Route::post('/tickets', [TicketApiController::class, 'store'])->name('api.tickets.store');
    Route::get('/tickets/{uuid}', [TicketApiController::class, 'show'])->name('api.tickets.show');
});
