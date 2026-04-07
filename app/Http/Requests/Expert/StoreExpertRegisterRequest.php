<?php

namespace App\Http\Requests\Expert;

use App\Enums\ExpertSpecialtyType;
use App\Enums\ExpertUserLanguage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreExpertRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $languageValues = implode(',', array_map(fn ($c) => $c->value, ExpertUserLanguage::cases()));
        $specialtyValues = implode(',', array_map(fn ($c) => $c->value, ExpertSpecialtyType::cases()));

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:expert_users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()],
            'register_number' => ['required', 'string', 'max:255'],
            'office_name' => ['required', 'string', 'max:255'],
            'tel' => ['required', 'string', 'max:50'],
            'country' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'homepage' => ['required', 'string', 'url', 'max:255'],
            'specialty_type' => ['required', 'integer', 'in:'.$specialtyValues],
            'language' => ['required', 'integer', 'in:'.$languageValues],
            'business_type' => ['required', 'string', 'max:65535'],
            'price' => ['required', 'string', 'max:65535'],
            'bank_name' => ['required', 'string', 'max:255'],
            'branch_name' => ['required', 'string', 'max:255'],
            'account_type' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:255'],
            'account_name' => ['required', 'string', 'max:255'],
        ];
    }
}
