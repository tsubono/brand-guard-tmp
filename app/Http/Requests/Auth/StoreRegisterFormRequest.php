<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserLanguage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreRegisterFormRequest extends FormRequest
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
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:255', Rule::in(config('const.industries', []))],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'first_name_kana' => ['required', 'string', 'max:255'],
            'last_name_kana' => ['required', 'string', 'max:255'],
            'tel' => ['required', 'string', 'max:50'],
            'language' => [
                'required',
                'integer',
                'in:'.implode(',', array_map(fn ($c) => $c->value, UserLanguage::cases())),
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->mixedCase(),
            ],
            // 'terms' => ['required', 'accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'terms.required' => '利用規約とプライバシーポリシーに同意してください。',
            'terms.accepted' => '利用規約とプライバシーポリシーに同意してください。',
        ];
    }
}
