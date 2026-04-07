<?php

namespace App\Http\Controllers\Expert\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Expert\Auth\ExpertLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * ログイン画面を表示する。
     */
    public function create(): View
    {
        return view('expert.auth.login');
    }

    /**
     * ログイン処理。
     */
    public function store(ExpertLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('expert.applications.index', absolute: false));
    }

    /**
     * ログアウト処理。
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('expert')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('expert.login');
    }
}
