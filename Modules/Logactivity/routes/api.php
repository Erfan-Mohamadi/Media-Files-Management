<?php

use Illuminate\Support\Facades\Route;
use Modules\Logactivity\Http\Controllers\LogactivityController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('logactivities', LogactivityController::class)->names('logactivity');
});
