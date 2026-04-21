<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Notes\Controllers\NoteController;

Route::middleware('auth')->group(function () {
    Route::post('/tickets/{ticket}/notes', [NoteController::class, 'store'])->name('tickets.notes.store');
    Route::put('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy')
        ->middleware('role.level:40');
});
