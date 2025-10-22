<?php

use Illuminate\Support\Facades\Route;
use Modules\StorageFiles\Http\Controllers\Admin\StorageFilesController;

Route::middleware(['auth:admin', 'role:super_admin'])->prefix('admin')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | File Manager Routes
    |--------------------------------------------------------------------------
    */
    Route::get('storagefiles', [StorageFilesController::class, 'index'])->name('storagefiles.index');
    Route::post('storagefiles/upload', [StorageFilesController::class, 'upload'])->name('storagefiles.upload');
    Route::post('storagefiles/create-folder', [StorageFilesController::class, 'createFolder'])->name('storagefiles.create-folder');

    /*
    |--------------------------------------------------------------------------
    | Media Library Routes
    |--------------------------------------------------------------------------
    */
    Route::get('storagefiles/media', [StorageFilesController::class, 'mediaLibrary'])->name('storagefiles.media');

    /*
    |--------------------------------------------------------------------------
    | File Operations
    |--------------------------------------------------------------------------
    */
    Route::delete('storagefiles/{file}', [StorageFilesController::class, 'destroy'])->name('storagefiles.destroy');
    Route::get('storagefiles/{file}/download', [StorageFilesController::class, 'download'])->name('storagefiles.download');
    Route::get('storagefiles/{file}/preview', [StorageFilesController::class, 'preview'])->name('storagefiles.preview');

    /*
    |--------------------------------------------------------------------------
    | Bulk Operations
    |--------------------------------------------------------------------------
    */
    Route::post('storagefiles/bulk-delete', [StorageFilesController::class, 'bulkDelete'])->name('storagefiles.bulk-delete');

});
