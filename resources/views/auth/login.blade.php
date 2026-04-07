<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-xl font-bold text-slate-900 mb-6 text-center">ログイン</h2>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-form.input-label for="email">メールアドレス</x-form.input-label>
            <x-form.input
                    type="text"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    autofocus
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

        <div class="flex items-center justify-between">
            <label class="flex items-center cursor-pointer">
                <x-form.checkbox id="remember" name="remember" label="ログイン状態を保持する" value="1" checked="{{ old('remember') }}" />
            </label>
        </div>

        <x-ui.primary-button>ログイン</x-ui.primary-button>

        <!-- Forgot Password Link -->
        <div class="text-center">
            <x-ui.link href="{{ route('password.request') }}">
                パスワードを忘れた方はこちら
            </x-ui.link>
        </div>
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
            アカウントをお持ちでない方は
            <x-ui.link href="{{ route('register.email') }}" class="font-semibold">
                新規登録
            </x-ui.link>
        </p>
    </div>
</x-guest-layout>
