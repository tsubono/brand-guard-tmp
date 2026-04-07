@props([
    'application',
    'messages',
    'chatSendRoute',
    'currentUserType', // users | expert_users
    'currentUserId',
])

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            チャット（申込ID: {{ $application->id }}）
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 min-w-0">
            <div class="bg-white shadow-sm border border-gray-200 rounded-2xl flex flex-col min-h-[min(480px,70vh)] min-w-0 overflow-hidden">
                <div class="flex items-center gap-x-3 px-4 sm:px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-2xl min-w-0">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full bg-blue-700 text-white shrink-0">
                        <span class="text-xl material-symbols-outlined">support_agent</span>
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-gray-900 text-sm break-words">
                            @if($application->expertUser)
                                {{ $application->expertUser->name }}（担当弁理士）
                            @else
                                Cotobox サポート
                            @endif
                        </p>
                        <p class="text-xs text-blue-600 flex flex-wrap items-center gap-x-1 gap-y-0.5">
                            <span class="inline-block w-2 h-2 rounded-full bg-blue-500"></span>
                            オンライン（平日 10:00–18:00）
                        </p>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto px-4 sm:px-6 py-4 space-y-4">
                    @forelse($messages as $message)
                        @php
                            $isMe = ($currentUserType === 'users')
                                ? ($message->user_type === \App\Enums\ChatMessageUserType::Users && (int) $message->user_id === (int) $currentUserId)
                                : ($message->user_type === \App\Enums\ChatMessageUserType::ExpertUsers && (int) $message->user_id === (int) $currentUserId);
                            $senderLabel = $isMe ? 'あなた' : $message->sender_name;
                            $time = $message->created_at?->format('H:i');
                        @endphp

                        @if($isMe)
                            <div class="flex items-start gap-2 justify-end">
                                <span class="text-xs text-gray-400 shrink-0 self-end order-1 pb-0.5">{{ $time }}</span>
                                <div class="flex flex-col items-end gap-y-1 max-w-[min(88%,calc(100%-3.5rem))] sm:max-w-[72%] min-w-0 order-2">
                                    <div class="w-full bg-blue-700 text-white text-sm rounded-2xl rounded-tr-sm leading-relaxed pl-3 pr-3 py-2.5">
                                        @if(trim((string) $message->content) !== '')
                                            <div class="whitespace-pre-wrap text-right">{{ $message->content }}</div>
                                        @endif
                                        @if($message->chatMessageFiles->isNotEmpty())
                                            <div class="mt-1.5 flex gap-2 flex-wrap justify-end">
                                                @foreach($message->chatMessageFiles as $file)
                                                    <a href="{{ asset('storage/'.$file->path) }}" target="_blank" class="block shrink-0">
                                                        <img src="{{ asset('storage/'.$file->path) }}" alt="添付画像" class="max-w-[200px] w-full rounded-lg border border-blue-400/80 hover:opacity-90 transition-opacity">
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    @if($message->is_read && $message->read_at)
                                        <div class="text-[11px] text-gray-400 text-right w-full">
                                            既読 {{ $message->read_at->format('Y-m-d H:i') }}
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col items-center gap-y-1 shrink-0 order-3">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-gray-300 text-gray-700">
                                        <span class="text-base material-symbols-outlined">person</span>
                                    </div>
                                    <span class="text-[10px] text-gray-500 whitespace-nowrap">{{ $senderLabel }}</span>
                                </div>
                            </div>
                        @else
                            <div class="flex items-start gap-2 justify-start">
                                <div class="flex flex-col items-center gap-y-1 shrink-0">
                                    <div class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-700 text-white">
                                        <span class="text-base material-symbols-outlined">support_agent</span>
                                    </div>
                                    <span class="text-[10px] text-gray-500 whitespace-nowrap">{{ $senderLabel }}</span>
                                </div>
                                <div class="flex flex-col gap-y-1 max-w-[min(88%,calc(100%-3.5rem))] sm:max-w-[72%] min-w-0">
                                    <div class="w-full bg-blue-50 border border-blue-200 text-slate-700 text-sm rounded-2xl rounded-tl-sm leading-relaxed pl-3 pr-3 py-2.5">
                                        @if(trim((string) $message->content) !== '')
                                            <div class="whitespace-pre-wrap text-left">{{ $message->content }}</div>
                                        @endif
                                        @if($message->chatMessageFiles->isNotEmpty())
                                            <div class="mt-1.5 flex gap-2 flex-wrap justify-start">
                                                @foreach($message->chatMessageFiles as $file)
                                                    <a href="{{ asset('storage/'.$file->path) }}" target="_blank" class="block shrink-0">
                                                        <img src="{{ asset('storage/'.$file->path) }}" alt="添付画像" class="max-w-[200px] w-full rounded-lg border border-blue-200 hover:opacity-90 transition-opacity">
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <span class="text-xs text-gray-400 shrink-0 self-end pb-0.5">{{ $time }}</span>
                            </div>
                        @endif
                    @empty
                        <div class="text-center text-sm text-slate-500">
                            まだメッセージはありません。下のフォームから最初のメッセージを送信してください。
                        </div>
                    @endforelse
                </div>

                <div class="px-4 sm:px-6 pt-3 pb-4 border-t border-gray-200 bg-gray-50 rounded-b-2xl">
                    @if(session('success'))
                        <div class="mb-3 text-sm text-blue-700 bg-blue-50 border border-blue-200 rounded-lg px-3 py-2">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-3 text-sm text-red-700 bg-red-50 border border-red-200 rounded-lg px-3 py-2">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @php
                        $chatImageErrors = $errors->has('images') || $errors->has('images.0') || $errors->has('images.1') || $errors->has('images.2');
                    @endphp
                    <form method="POST" action="{{ route($chatSendRoute, $application) }}" enctype="multipart/form-data" class="space-y-3">
                        @csrf

                        <div>
                            <x-form.textarea id="content" name="content" rows="3" placeholder="メッセージを入力（画像のみの送信も可）">{{ old('content') }}</x-form.textarea>
                            <x-form.input-error :messages="$errors->get('content')" class="mt-2" />
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between min-w-0">
                            <div class="flex flex-col gap-2 min-w-0 flex-1">
                                <button
                                    type="button"
                                    id="chat-images-toggle-{{ $application->id }}"
                                    class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer min-w-0 select-none text-left rounded-xl hover:bg-slate-100/80 px-1 py-1 -mx-1 transition-colors"
                                    aria-expanded="{{ $chatImageErrors ? 'true' : 'false' }}"
                                    aria-controls="chat-images-panel-{{ $application->id }}"
                                >
                                    <span class="inline-flex items-center justify-center w-9 h-9 bg-white text-gray-500 border-2 border-gray-200 rounded-xl shrink-0">
                                        <span class="material-symbols-outlined text-2xl">image</span>
                                    </span>
                                    <span class="underline-offset-2">画像を添付（最大3枚）</span>
                                </button>
                                <div
                                    id="chat-images-panel-{{ $application->id }}"
                                    class="mt-1 space-y-2 w-full max-w-lg border border-slate-200 rounded-xl bg-white p-3 shadow-sm {{ $chatImageErrors ? '' : 'hidden' }}"
                                    role="region"
                                    aria-label="画像ファイルの選択"
                                >
                                    @foreach (['1枚目', '2枚目', '3枚目'] as $i => $label)
                                        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3 min-w-0">
                                            <span class="text-xs font-semibold text-slate-600 shrink-0 w-14">{{ $label }}</span>
                                            <input
                                                type="file"
                                                name="images[{{ $i }}]"
                                                accept="image/*"
                                                class="chat-image-input block w-full min-w-0 text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-800 hover:file:bg-blue-100"
                                            />
                                        </div>
                                    @endforeach
                                </div>
                                <span id="chat-images-filenames-{{ $application->id }}" class="text-xs text-slate-500 break-all min-w-0 hidden"></span>
                                <x-form.input-error :messages="$errors->get('images')" class="mt-1" />
                                <x-form.input-error :messages="$errors->get('images.0')" class="mt-1" />
                                <x-form.input-error :messages="$errors->get('images.1')" class="mt-1" />
                                <x-form.input-error :messages="$errors->get('images.2')" class="mt-1" />
                            </div>

                            <div class="w-full sm:w-32 shrink-0 sm:self-end">
                                <x-ui.primary-button type="submit">
                                    送信
                                </x-ui.primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        (function () {
            var appId = '{{ $application->id }}';
            var toggle = document.getElementById('chat-images-toggle-' + appId);
            var panel = document.getElementById('chat-images-panel-' + appId);
            var out = document.getElementById('chat-images-filenames-' + appId);
            if (!toggle || !panel || !out) return;

            function setPanelOpen(open) {
                panel.classList.toggle('hidden', !open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            toggle.addEventListener('click', function () {
                setPanelOpen(panel.classList.contains('hidden'));
            });

            function updateFilenames() {
                var inputs = panel.querySelectorAll('input[type=file].chat-image-input');
                var names = [];
                inputs.forEach(function (inp) {
                    if (inp.files && inp.files[0]) names.push(inp.files[0].name);
                });
                if (!names.length) {
                    out.classList.add('hidden');
                    out.textContent = '';
                    return;
                }
                out.textContent = '選択中: ' + names.join(' · ');
                out.classList.remove('hidden');
            }

            panel.querySelectorAll('input[type=file].chat-image-input').forEach(function (inp) {
                inp.addEventListener('change', updateFilenames);
            });
        })();
    </script>
</x-app-layout>
