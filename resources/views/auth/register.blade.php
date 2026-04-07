<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <h2 class="text-xl font-bold text-slate-900 mb-6 text-center">新規登録</h2>
    <form method="POST" action="{{ route('register.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-form.input-label for="email">メールアドレス</x-form.input-label>
            <x-form.input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                autofocus
            />
            <x-form.input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-ui.primary-button type="submit">認証コードを送信</x-ui.primary-button>
    </form>

    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-200"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="px-4 bg-white text-slate-500">または</span>
        </div>
    </div>

    <div class="text-center">
        <p class="text-sm text-slate-600">
            すでにアカウントをお持ちの方は
            <x-ui.link href="{{ route('login') }}" class="font-semibold">
                ログイン
            </x-ui.link>
        </p>
    </div>
</x-guest-layout>
