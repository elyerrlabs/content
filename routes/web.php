<?php

use Content\App\Http\Controllers\web\FileController;
use Illuminate\Support\Facades\Route;

Route::middleware(["throttle:third-party:content:web"])->group(function () {

    Route::get('files/{id}/{filename?}', [FileController::class, 'renderFile'])
        ->where('filename', '.*')
        ->name('render.file');
});
