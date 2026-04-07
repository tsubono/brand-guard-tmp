@props([
    'applications',
    'pageTitle' => '申し込み一覧',
    'showExpertAssignee' => true,
    'showChatButton' => true,
    'chatRouteName' => 'mypage.applications.chat',
])

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $pageTitle }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div
                    class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 leading-relaxed shadow-sm"
                    role="status"
                >
                    {{ session('success') }}
                </div>
            @endif
            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                <div class="divide-y divide-gray-100">
                    @forelse($applications as $application)
                        <div class="px-4 sm:px-6 py-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="space-y-1 min-w-0">
                                @php
                                    $status = $application->status;
                                    $statusClasses = match ($status?->value) {
                                        1 => 'bg-amber-100 text-amber-800',
                                        2 => 'bg-blue-100 text-blue-800',
                                        3 => 'bg-emerald-100 text-emerald-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <div class="flex items-center gap-2">
                                    <div class="text-sm font-semibold text-slate-900">
                                        申込ID: {{ $application->id }}
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusClasses }}">
                                        {{ $status?->label() ?? '不明' }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ $application->created_at?->format('Y-m-d H:i') }}
                                </div>
                                @if($showExpertAssignee)
                                    <div class="text-xs text-slate-600">
                                        担当弁理士:
                                        @if($application->expertUser)
                                            <span class="font-medium">{{ $application->expertUser->name }}</span>
                                        @else
                                            <span class="text-slate-400">未アサイン</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-2 sm:gap-3 shrink-0 sm:justify-end">
                                <button
                                    type="button"
                                    class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 transition-colors"
                                    x-data
                                    x-on:click="$dispatch('open-modal', 'application-detail-{{ $application->id }}')"
                                >
                                    詳細
                                </button>
                                @if ($showChatButton && $application->expertUser)
                                    <a href="{{ route($chatRouteName, $application) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                                        チャット
                                    </a>
                                @endif
                            </div>
                        </div>

                        <x-modal name="application-detail-{{ $application->id }}" maxWidth="2xl">
                            <div class="space-y-5">
                                <h3 class="text-lg font-bold text-slate-900">申し込み詳細（ID: {{ $application->id }}）</h3>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <div class="text-slate-500 mb-1">ステータス</div>
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusClasses }}">
                                            {{ $status?->label() ?? '不明' }}
                                        </span>
                                    </div>
                                    <div>
                                        <div class="text-slate-500 mb-1">申込日時</div>
                                        <div class="text-slate-800">{{ $application->created_at?->format('Y-m-d H:i') }}</div>
                                    </div>
                                    <div class="md:col-span-2">
                                        <div class="text-slate-500 mb-1">商標の種別</div>
                                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold tracking-wide
                                            {{ $application->isLogoTrademark() ? 'bg-violet-100 text-violet-900' : ($application->isTextTrademark() ? 'bg-sky-100 text-sky-900' : 'bg-slate-100 text-slate-700') }}">
                                            {{ $application->trademarkKindLabel() }}
                                        </span>
                                    </div>
                                    @if($application->isTextTrademark())
                                        <div class="md:col-span-2">
                                            <div class="text-slate-500 mb-1">商標（文字）</div>
                                            <div class="text-slate-800 font-medium">{{ $application->word_text ?: '未入力' }}</div>
                                        </div>
                                        <div class="md:col-span-2">
                                            <div class="text-slate-500 mb-1">よみがな</div>
                                            <div class="text-slate-800">{{ $application->word_text_kana ?: '未入力' }}</div>
                                        </div>
                                    @elseif($application->isLogoTrademark())
                                        <div class="md:col-span-2">
                                            <div class="text-slate-500 mb-2">ロゴ画像</div>
                                            @if($application->image_path)
                                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 inline-block max-w-full">
                                                    <img src="{{ asset('storage/'.$application->image_path) }}" alt="ロゴ商標" class="max-h-48 max-w-full rounded-lg object-contain mx-auto">
                                                </div>
                                            @else
                                                <div class="text-slate-500">画像が登録されていません</div>
                                            @endif
                                        </div>
                                        <div class="md:col-span-2">
                                            <div class="text-slate-500 mb-1">ロゴ内の文字の有無</div>
                                            <div class="text-slate-800">
                                                @if($application->is_word_exists === null)
                                                    未入力
                                                @elseif($application->is_word_exists)
                                                    あり
                                                @else
                                                    なし
                                                @endif
                                            </div>
                                        </div>
                                        <div class="md:col-span-2">
                                            <div class="text-slate-500 mb-1">ロゴ内の文字</div>
                                            <div class="text-slate-800">{{ $application->image_text !== null && $application->image_text !== '' ? $application->image_text : '未入力' }}</div>
                                        </div>
                                        <div class="md:col-span-2">
                                            <div class="text-slate-500 mb-1">ロゴ内の文字（よみがな）</div>
                                            <div class="text-slate-800">{{ $application->image_text_kana !== null && $application->image_text_kana !== '' ? $application->image_text_kana : '未入力' }}</div>
                                        </div>
                                    @else
                                        <div class="md:col-span-2 text-sm text-slate-500">商標情報の種別を判別できませんでした。</div>
                                    @endif
                                    @if($showExpertAssignee)
                                        <div class="md:col-span-2">
                                            <div class="text-slate-500 mb-1">担当弁理士</div>
                                            <div class="text-slate-800">{{ $application->expertUser?->name ?: '未アサイン' }}</div>
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <div class="text-slate-500 text-sm mb-2">登録区分（カテゴリ）</div>
                                    <div class="space-y-2 max-h-60 overflow-auto pr-1">
                                        @forelse($application->products as $product)
                                            <div class="border border-slate-200 rounded-lg p-3 bg-slate-50">
                                                <div class="text-sm font-semibold text-slate-800">
                                                    第{{ $product->trademarkClass?->order }}類 {{ $product->trademarkClass?->name }}
                                                </div>
                                                <div class="text-sm text-slate-700">{{ $product->name }}</div>
                                            </div>
                                        @empty
                                            <div class="text-sm text-slate-500">登録区分はありません。</div>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="flex justify-end">
                                    <button
                                        type="button"
                                        class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 transition-colors"
                                        x-data
                                        x-on:click="$dispatch('close-modal', 'application-detail-{{ $application->id }}')"
                                    >
                                        閉じる
                                    </button>
                                </div>
                            </div>
                        </x-modal>
                    @empty
                        <div class="px-6 py-10 text-center text-slate-500 text-sm">
                            申込みはまだありません。
                        </div>
                    @endforelse
                </div>

                @if($applications->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $applications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
