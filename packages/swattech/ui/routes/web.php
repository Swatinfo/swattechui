<?php

use Illuminate\Support\Facades\Route;
use SwatTech\UI\Http\Controllers\BuilderController;
use SwatTech\UI\Http\Controllers\ComponentController;

// Apply middleware based on configuration
$middleware = config('swattech-ui.auth.enabled', true)
    ? config('swattech-ui.auth.middleware', ['web', 'auth'])
    : ['web'];

Route::middleware($middleware)->prefix('swattech-ui')->name('swattech-ui.')->group(function () {
    // Builder routes
    Route::get('/', [BuilderController::class, 'index'])->name('builder');
    Route::post('/generate', [BuilderController::class, 'generate'])->name('generate');

    // Component routes
    Route::prefix('components')->name('components.')->group(function () {
        Route::get('/', [ComponentController::class, 'index'])->name('index');
        Route::get('/{type}', [ComponentController::class, 'show'])->name('show');
        Route::post('/{type}', [ComponentController::class, 'store'])->name('store');
    });
});
