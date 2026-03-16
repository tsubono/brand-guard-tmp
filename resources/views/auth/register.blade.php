<x-guest-layout>
    <h2 class="text-xl font-bold text-slate-900 mb-6 text-center">無料会員登録</h2>

    <div class="text-indigo-900 text-center">商標登録・無料相談には会員登録が必要です</div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-form.input-label for="name">お名前</x-form.input-label>
            <x-form.input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    autofocus
            />
            <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div>
            <x-form.input-label for="email">メールアドレス</x-form.input-label>
            <x-form.input
                    type="text"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"

            />
            <x-form.input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <x-form.input-label for="password">パスワード</x-form.input-label>
            <x-form.input
                    type="password"
                    id="password"
                    name="password"

            />
            <x-form.input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div>
            <x-form.input-label for="password_confirmation">パスワード (確認)</x-form.input-label>
            <x-form.input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"

            />
            <x-form.input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-ui.primary-button>登録</x-ui.primary-button>
    </form>

    <div class="relative my-6">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-purple-200"></div>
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
