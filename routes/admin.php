<?php

use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);

Route::middleware('auth:admin')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::get('applications/{application}/chat', [ApplicationController::class, 'chat'])->name('applications.chat');
    Route::post('applications/{application}/chat-send', [ApplicationController::class, 'chatSend'])->name('applications.chat-send');
    Route::put('applications/{application}', [ApplicationController::class, 'update'])->name('applications.update');
});
