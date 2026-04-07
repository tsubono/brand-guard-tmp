<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeNotification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisterEmailController extends Controller
{
    private const CODE_LENGTH = 6;

    private const CODE_EXPIRE_MINUTES = 15;

    /**
     * 新規登録 - メールアドレス登録
     */
    public function showEmailForm(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->email_verified_at && is_null($user->password)) {
                return redirect()->route('register.form');
            }

            \auth()->logout();
        }

        return view('auth.register');
    }

    /**
     * 登録処理
     */
    public function storeEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
        ]);

        $user = User::withTrashed()->where('email', $request->email)->first();

        if ($user && $user->email_verified_at) {
            // 認証コードチェックまでは完了しているが、まだ本登録（パスワード未設定）の場合は
            // そのまま本登録フォームへ誘導する
            if (is_null($user->password)) {
                if ($user->trashed()) {
                    $user->restore();
                }
                Auth::login($user);

                return redirect()->route('register.form');
            }

            // パスワードも設定済みなら完全に登録済みなのでエラー
            throw ValidationException::withMessages([
                'email' => ['このメールアドレスは既に登録済みです。ログインしてください。'],
            ]);
        }

        if (! $user) {
            $user = User::create([
                'email' => $request->email,
                'email_verified_at' => null,
                'password' => null,
            ]);
        } else {
            if ($user->trashed()) {
                $user->restore();
            }
        }

        $code = $this->generateCode();
        $user->email_verification_code = $code;
        $user->email_verification_code_expires_at = now()->addMinutes(self::CODE_EXPIRE_MINUTES);
        $user->email_verified_at = null;
        $user->save();

        try {
            Mail::to($user->email)->send(new VerificationCodeNotification($code));
        } catch (\Throwable $e) {
            report($e);
            throw ValidationException::withMessages([
                'email' => ['認証コードの送信に失敗しました。しばらく経ってから再度お試しください。'],
            ]);
        }

        Auth::login($user);

        return redirect()->route('register.code');
    }

    /**
     * 認証コード送信
     *
     * @throws \Exception
     */
    private function generateCode(): string
    {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < self::CODE_LENGTH; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $code;
    }
}
