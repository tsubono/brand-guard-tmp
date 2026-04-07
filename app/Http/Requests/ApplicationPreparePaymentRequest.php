<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationPreparePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'word_text' => ['nullable', 'string', 'max:255', 'required_without:image_text'],
            'word_text_kana' => ['nullable', 'string', 'max:255'],
            'image_text' => ['nullable', 'string', 'max:255', 'required_without:word_text'],
            'image_text_kana' => ['nullable', 'string', 'max:255'],
            'is_word_exists' => ['nullable', 'in:0,1'],
            'image_preview_data_url' => ['nullable', 'string'],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['integer', 'exists:products,id'],
        ];
    }
}
