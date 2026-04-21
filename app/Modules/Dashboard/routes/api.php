<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Dashboard\Controllers\DashboardController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard/widgets/{slug}', [DashboardController::class, 'widgetData']);
});
