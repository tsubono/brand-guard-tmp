<?php

/**
 * ユーザー向け認証ルーティング
 */
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisterCodeController;
use App\Http\Controllers\Auth\RegisterEmailController;
use App\Http\Controllers\Auth\RegisterFormController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

// メールアドレス登録
Route::get('register/email', [RegisterEmailController::class, 'showEmailForm'])->name('register.email');
Route::post('register/email', [RegisterEmailController::class, 'storeEmail']);

Route::middleware('auth')->group(function () {
    // 認証コード入力
    Route::get('register/code', [RegisterCodeController::class, 'show'])->name('register.code');
    Route::post('register/code', [RegisterCodeController::class, 'store']);
    // アカウント情報入力
    Route::get('register/form', [RegisterFormController::class, 'show'])->name('register.form');
    Route::post('register/form', [RegisterFormController::class, 'store']);
    // 登録完了
    Route::get('register/thanks', [RegisterFormController::class, 'thanks'])->name('register.thanks');
});

Route::middleware('guest')->group(function () {
    // ログイン
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    // パスワード再設定
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
