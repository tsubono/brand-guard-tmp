<?php

/**
 * 専門家向け認証ルーティング
 */
use App\Http\Controllers\Expert\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Expert\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:expert')->prefix('expert')->as('expert.')->group(function () {
    // ログイン
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    // 登録
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store']);
    Route::get('register/thanks', [RegisterController::class, 'thanks'])->name('register.thanks');
});

Route::middleware('auth:expert')->prefix('expert')->as('expert.')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
