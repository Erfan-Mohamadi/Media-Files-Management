<?php

use Illuminate\Support\Facades\Route;
use Modules\Logactivity\Http\Controllers\Admin\ActivityLogController;

Route::middleware(['auth:admin', 'permission:view logs'])->prefix('admin')->group(function () {
    Route::get('Logactivity', [ActivityLogController::class, 'index'])->name('Logactivity.index');
});
