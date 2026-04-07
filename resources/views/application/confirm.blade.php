<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">出願申し込み（確認）</h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 md:px-0 min-w-0">
            <form action="{{ route('application.payment.prepare') }}" method="post">
                @csrf

                @if($errors->any())
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    $wordText = $form['word_text'] ?? '';
                    $wordTextKana = $form['word_text_kana'] ?? '';
                    $imageText = $form['image_text'] ?? '';
                    $imageTextKana = $form['image_text_kana'] ?? '';
                    $isTextTrademark = filled($wordText);
                    $isLogoTrademark = filled($imagePreviewDataUrl) || filled($imageText);
                @endphp

                <div class="flex flex-col md:flex-row gap-[10px] min-w-0">
                    <div class="w-full md:w-2/3 min-w-0">
                        <div class="bg-white shadow-md p-6 rounded-xl md:p-8 border border-gray-200">
                            <h1 class="font-bold text-xl text-gray-900">商標情報</h1>

                            @if($isTextTrademark)
                                <div class="mt-6">
                                    <div class="text-sm font-semibold text-blue-700 mb-3">文字商標</div>
                                    <div class="grid md:grid-cols-2 gap-4">
                                        <div>
                                            <x-form.input-label for="confirm_word_text">商標</x-form.input-label>
                                            <x-form.input id="confirm_word_text" type="text" :value="$wordText" readonly />
                                        </div>
                                        <div>
                                            <x-form.input-label for="confirm_word_text_kana">よみがな</x-form.input-label>
                                            <x-form.input id="confirm_word_text_kana" type="text" :value="$wordTextKana" readonly />
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if($isLogoTrademark)
                                <div class="mt-8">
                                    <div class="text-sm font-semibold text-blue-700 mb-3">ロゴ商標</div>
                                    <div class="space-y-4">
                                        <div>
                                            <div class="text-sm font-medium text-slate-700 mb-2">画像</div>
                                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 bg-gray-50">
                                                @if($imagePreviewDataUrl)
                                                    <img src="{{ $imagePreviewDataUrl }}" alt="ロゴ画像" class="max-h-40 rounded-lg border border-gray-200 mx-auto">
                                                @else
                                                    <p class="text-sm text-slate-500">画像は未選択です</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="grid md:grid-cols-2 gap-4">
                                            <div>
                                                <x-form.input-label for="confirm_image_text">文字</x-form.input-label>
                                                <x-form.input id="confirm_image_text" type="text" :value="$imageText" readonly />
                                            </div>
                                            <div>
                                                <x-form.input-label for="confirm_image_text_kana">よみがな</x-form.input-label>
                                                <x-form.input id="confirm_image_text_kana" type="text" :value="$imageTextKana" readonly />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="bg-white shadow-md mt-6 p-6 rounded-xl md:p-8 border border-gray-200">
                            <h1 class="font-bold text-xl text-gray-900">登録区分（カテゴリ）</h1>
                            <div class="mt-5 space-y-3">
                                @foreach($selectedProducts as $product)
                                    @php $class = $product->trademarkClass; @endphp
                                    <div class="bg-white border-2 border-gray-200 rounded-xl p-4">
                                        <div class="text-slate-800 font-bold mb-1">第{{ $class?->order }}類 {{ $class?->name }}</div>
                                        <div class="text-slate-700 text-sm">{{ $product->name }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="w-full md:w-1/3 min-w-0">
                        <div class="bg-white shadow-md p-6 rounded-xl md:p-8 border border-gray-200 min-w-0">
                            <h1 class="font-bold text-xl text-gray-900">申し込みへ</h1>
                            <div class="mt-6 text-slate-800 font-semibold">{{ $selectedClassCount }}区分を選択中</div>
                            <div class="mt-4 text-slate-700">出願費用：</div>
                            <div class="text-2xl font-bold text-blue-700">{{ number_format($applicationFee) }}円〜（税込）</div>

                            <div class="mt-6">
                                <x-ui.primary-button>申し込みに進む</x-ui.primary-button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 支払い画面へ引き継ぐ値 --}}
                <input type="hidden" name="word_text" value="{{ $wordText }}">
                <input type="hidden" name="word_text_kana" value="{{ $wordTextKana }}">
                <input type="hidden" name="image_text" value="{{ $imageText }}">
                <input type="hidden" name="image_text_kana" value="{{ $imageTextKana }}">
                <input type="hidden" name="is_word_exists" value="{{ $form['is_word_exists'] ?? '' }}">
                <input type="hidden" name="image_preview_data_url" value="{{ $imagePreviewDataUrl }}">
                @foreach(($form['product_ids'] ?? []) as $productId)
                    <input type="hidden" name="product_ids[]" value="{{ $productId }}">
                @endforeach
            </form>
        </div>
    </div>
</x-app-layout>
