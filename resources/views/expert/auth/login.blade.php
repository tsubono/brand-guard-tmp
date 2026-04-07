<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h2 class="text-xl font-bold text-slate-900 mb-6 text-center">弁理士ログイン</h2>

    <form method="POST" action="{{ route('expert.login') }}" class="space-y-5">
        @csrf

        <div>
            <x-form.input-label for="email">メールアドレス</x-form.input-label>
            <x-form.input type="email" id="email" name="email" value="{{ old('email') }}" autofocus />
            <x-form.input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <x-form.input-label for="password">パスワード</x-form.input-label>
            <x-form.input type="password" id="password" name="password" />
            <x-form.input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-form.checkbox name="remember" value="1" :checked="(bool) old('remember')" label="ログイン状態を保持する" />
        </div>

        <x-ui.primary-button type="submit">ログイン</x-ui.primary-button>
    </form>

    <div class="text-center mt-6">
        <p class="text-sm text-slate-600">
            アカウントをお持ちでない方は
            <x-ui.link href="{{ route('expert.register') }}" class="font-semibold">弁理士登録</x-ui.link>
        </p>
    </div>
</x-guest-layout>
