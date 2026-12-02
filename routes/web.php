<?php

use App\Http\Controllers\GameController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'create'])->name('register');
Route::post('/', [RegistrationController::class, 'store']);

Route::prefix('a/{link}')->name('link.')->group(function () {
    Route::get('/', [LinkController::class, 'show'])->name('show');
    Route::post('regenerate', [LinkController::class, 'regenerate'])->name('regenerate');
    Route::post('deactivate', [LinkController::class, 'deactivate'])->name('deactivate');
    Route::post('lucky', [GameController::class, 'play'])->name('lucky');
    Route::get('history', [GameController::class, 'history'])->name('history');
});
