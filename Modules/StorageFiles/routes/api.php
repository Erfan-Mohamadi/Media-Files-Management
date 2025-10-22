<?php

use Illuminate\Support\Facades\Route;
use Modules\StorageFiles\Http\Controllers\StorageFilesController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('storagefiles', StorageFilesController::class)->names('storagefiles');
});
