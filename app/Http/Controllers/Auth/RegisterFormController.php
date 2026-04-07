<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserLanguage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StoreRegisterFormRequest;
use App\Mail\RegisteredCompleteNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RegisterFormController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if (! $user->email_verified_at) {
            return redirect()->route('register.code');
        }

        return view('auth.register-form', [
            'industries' => config('const.industries', []),
            'languages' => UserLanguage::cases(),
        ]);
    }

    public function store(StoreRegisterFormRequest $request): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if (! $user->email_verified_at) {
            return redirect()->route('register.code');
        }

        try {
            $validated = $request->validated();
            $user->fill([
                'company_name' => $validated['company_name'],
                'industry' => $validated['industry'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'first_name_kana' => $validated['first_name_kana'],
                'last_name_kana' => $validated['last_name_kana'],
                'tel' => $validated['tel'],
                'language' => (int) $validated['language'],
                'password' => Hash::make($validated['password']),
            ]);
            $user->save();

            Mail::to($user->email)->send(new RegisteredCompleteNotification($user));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->intended(route('register.thanks'));
    }

    public function thanks(): View|RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        return view('auth.register-thanks');
    }
}
