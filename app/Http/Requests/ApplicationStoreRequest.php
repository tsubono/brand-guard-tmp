<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationStoreRequest extends FormRequest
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
            'word_text' => ['nullable', 'string', 'max:255', 'required_without_all:image,image_text'],
            'word_text_kana' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120', 'required_without:word_text'],
            'image_text' => ['nullable', 'string', 'max:255', 'required_without:word_text', 'required_with:image'],
            'image_text_kana' => ['nullable', 'string', 'max:255'],
            'is_word_exists' => ['nullable', 'in:0,1'],
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['integer', 'exists:products,id'],
        ];
    }
}
