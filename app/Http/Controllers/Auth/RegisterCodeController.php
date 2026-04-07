<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterCodeController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if ($user->email_verified_at) {
            return redirect()->route('register.form');
        }

        return view('auth.register-code');
    }

    public function store(Request $request): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if ($user->email_verified_at) {
            return redirect()->route('register.form');
        }

        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ], [
            'code.required' => '認証コードを入力してください。',
            'code.size' => '認証コードは6文字で入力してください。',
        ]);

        if ($user->email_verification_code !== $request->code) {
            return back()->withErrors(['code' => '認証コードが正しくありません。']);
        }

        if ($user->email_verification_code_expires_at && $user->email_verification_code_expires_at->isPast()) {
            return back()->withErrors(['code' => '認証コードの有効期限が切れています。メールアドレス入力からやり直してください。']);
        }

        $user->email_verified_at = now();
        $user->email_verification_code = null;
        $user->email_verification_code_expires_at = null;
        $user->save();

        return redirect()->route('register.form');
    }
}
