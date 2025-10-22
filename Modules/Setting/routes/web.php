<?php

use Illuminate\Support\Facades\Route;
use Modules\Setting\Http\Controllers\Admin\SettingController;

Route::middleware(['auth:admin', 'permission:view settings'])->prefix('admin')->group(function () {
    Route::get('settings', [SettingController::class, 'index'])
        ->name('admin.settings.index');
    Route::post('settings/{group}', [SettingController::class, 'store'])
        ->name('admin.settings.store');
    Route::get('settings/{setting}', [SettingController::class, 'edit'])
        ->name('admin.settings.edit');
    Route::patch('settings', [SettingController::class, 'update'])
        ->name('admin.settings.update');
    Route::delete('settings', [SettingController::class, 'destroy'])
        ->name('admin.settings.destroy');
    Route::delete('/settings/{setting}/file', [SettingController::class, 'deleteFile'])
        ->name('admin.settings.deleteFile');
});
