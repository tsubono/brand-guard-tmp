<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect(route('application.index'));
});

Route::get('/components', function () {
    return view('welcome');
});

/**
 * ユーザー用ルーティング
 */
// 認証関連
require __DIR__.'/auth.php';
// 申し込みフォーム
Route::prefix('application')->as('application.')->group(function () {
    // 情報入力・区分選択
    Route::get('/', [\App\Http\Controllers\ApplicationController::class, 'index'])->name('index');
    // 申し込み確認
    Route::post('/confirm', [\App\Http\Controllers\ApplicationController::class, 'confirm'])->name('confirm');
    // ログイン後に確認画面を復元
    Route::get('/confirm/restore', [\App\Http\Controllers\ApplicationController::class, 'restoreConfirm'])->middleware('auth')->name('confirm.restore');
    // 支払い遷移の準備（入力内容のセッション保存）
    Route::post('/payment/prepare', [\App\Http\Controllers\ApplicationController::class, 'preparePayment'])->name('payment.prepare');
    // 認証必須ルート
    Route::middleware(['auth', 'verified'])->group(function () {
        // 支払い画面
        Route::get('/payment', [\App\Http\Controllers\ApplicationController::class, 'payment'])->name('payment');
        // 登録処理
        Route::post('/', [\App\Http\Controllers\ApplicationController::class, 'store'])->name('store');
    });
});
// マイページ
Route::middleware('auth')->group(function () {
    Route::middleware(['verified'])->prefix('mypage')->as('mypage.')->group(function () {
        // 申し込み一覧
        Route::get('applications', [\App\Http\Controllers\Mypage\ApplicationController::class, 'index'])->name('applications.index');
        // 申し込みチャット
        Route::get('applications/{application}/chat', [\App\Http\Controllers\Mypage\ApplicationController::class, 'chat'])->name('applications.chat');
        Route::post('applications/{application}/chat-send', [\App\Http\Controllers\Mypage\ApplicationController::class, 'chatSend'])->name('applications.chat-send');
    });

    Route::get('/mypage', function () {
        $user = auth()->user();
        if (! $user->email_verified_at) {
            return redirect()->route('register.code');
        }
        if (is_null($user->password)) {
            return redirect()->route('register.form');
        }

        return redirect('mypage.applications.index');
    })->name('mypage');
});

/**
 * 専門家用ルーティング
 */
// 認証関連
require __DIR__.'/expert-auth.php';
// マイページ
Route::middleware('auth:expert')->prefix('expert')->as('expert.')->group(function () {
    // 申し込み一覧
    Route::get('applications', [\App\Http\Controllers\Expert\ApplicationController::class, 'index'])->name('applications.index');
    // 申し込みチャット
    Route::get('applications/{application}/chat', [\App\Http\Controllers\Expert\ApplicationController::class, 'chat'])->name('applications.chat');
    Route::post('applications/{application}/chat-send', [\App\Http\Controllers\Expert\ApplicationController::class, 'chatSend'])->name('applications.chat-send');
});

/**
 * 運営用ルーティング
 */
Route::prefix('admin')->as('admin.')->group(base_path('routes/admin.php'));
