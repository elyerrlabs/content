<?php

use Content\App\Http\Controllers\Admin\FileController;
use Illuminate\Support\Facades\Route; 
use Content\App\Http\Controllers\Admin\PoliciesController;
use Content\App\Http\Controllers\Admin\LayoutController; 
use Content\App\Http\Controllers\Admin\SettingsController;

/**
 * Register admin routes
 */

Route::middleware("throttle:third-party:content:admin")->group(function () { 

    Route::get('layouts', [LayoutController::class, 'form'])->name('layouts.schema');
    Route::put('layouts', [LayoutController::class, 'update'])->name('layouts.update');
    Route::get('policies', [PoliciesController::class, 'form'])->name('policies.schema'); 

    Route::resource('files', FileController::class)->only('index', 'store', 'destroy', 'update');

    Route::group([
        'prefix' => 'settings',
        'as' => 'settings.'
    ], function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::get('/update', [SettingsController::class, 'update'])->name('update');
    });
});
