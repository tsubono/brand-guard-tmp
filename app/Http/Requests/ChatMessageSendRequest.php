<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Validator;

class ChatMessageSendRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content' => ['nullable', 'string', 'max:2000'],
            'images' => ['nullable', 'array'],
            'images.0' => ['nullable', 'file', 'image', 'max:5120'],
            'images.1' => ['nullable', 'file', 'image', 'max:5120'],
            'images.2' => ['nullable', 'file', 'image', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'content.required' => 'メッセージを入力してください。',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $text = trim((string) $this->input('content', ''));
            $hasImage = false;
            foreach ($this->collectUploadedChatImages() as $file) {
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $hasImage = true;
                    break;
                }
            }
            if ($text === '' && ! $hasImage) {
                $validator->errors()->add('content', 'メッセージを入力するか、画像を1枚以上添付してください。');
            }
        });
    }

    /**
     * 検証済みリクエストから有効な画像ファイルだけを配列で返す（images[0]〜[2] の個別 input 用）
     *
     * @return array<int, UploadedFile>
     */
    public function uploadedChatImages(): array
    {
        return $this->collectUploadedChatImages();
    }

    /**
     * @return array<int, UploadedFile>
     */
    private function collectUploadedChatImages(): array
    {
        $out = [];
        foreach ([0, 1, 2] as $i) {
            $f = $this->file("images.$i");
            if ($f instanceof UploadedFile && $f->isValid()) {
                $out[] = $f;
            }
        }

        return $out;
    }
}
