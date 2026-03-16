<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Route::middleware(['auth', 'verified'])->group(function () {
Route::prefix('application')->as('application.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ApplicationController::class, 'index'])->name('index');
    Route::get('/confirm', [\App\Http\Controllers\ApplicationController::class, 'confirm'])->name('confirm');
    Route::get('/payment', [\App\Http\Controllers\ApplicationController::class, 'payment'])->name('payment');
    Route::post('/', [\App\Http\Controllers\ApplicationController::class, 'store'])->name('store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
//});

require __DIR__.'/auth.php';
