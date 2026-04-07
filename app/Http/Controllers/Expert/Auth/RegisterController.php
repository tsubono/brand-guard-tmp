<?php

namespace App\Http\Controllers\Expert\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Expert\StoreExpertRegisterRequest;
use App\Mail\ExpertRegisteredNotification;
use App\Models\ExpertUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('expert.auth.register', [
            'specialtyTypes' => \App\Enums\ExpertSpecialtyType::cases(),
            'languages' => \App\Enums\ExpertUserLanguage::cases(),
        ]);
    }

    public function store(StoreExpertRegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = ExpertUser::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'register_number' => $validated['register_number'],
            'office_name' => $validated['office_name'],
            'tel' => $validated['tel'],
            'country' => $validated['country'],
            'address' => $validated['address'],
            'homepage' => $validated['homepage'],
            'specialty_type' => (int) $validated['specialty_type'],
            'language' => (int) $validated['language'],
            'business_type' => $validated['business_type'],
            'price' => $validated['price'],
            'bank_name' => $validated['bank_name'],
            'branch_name' => $validated['branch_name'],
            'account_type' => $validated['account_type'],
            'account_number' => $validated['account_number'],
            'account_name' => $validated['account_name'],
        ]);

        try {
            Mail::to($user->email)->send(new ExpertRegisteredNotification($user));
        } catch (\Throwable $e) {
            report($e);
        }

        Auth::guard('expert')->login($user);

        return redirect()->route('expert.register.thanks');
    }

    public function thanks(): View
    {
        return view('expert.auth.register-thanks');
    }
}
