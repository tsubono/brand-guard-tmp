<x-guest-layout>
    <h2 class="text-xl font-bold text-slate-900 mb-6 text-center">認証コード入力</h2>
    <p class="text-slate-600 text-center text-sm mb-6">{{ Auth::user()->email }} に送信した<br>認証コードを入力してください。</p>

    <form method="POST" action="{{ route('register.code') }}" class="space-y-5">
        @csrf

        <div>
            <x-form.input-label for="code">認証コード</x-form.input-label>
            <x-form.input
                type="text"
                id="code"
                name="code"
                value="{{ old('code') }}"
                placeholder="000000"
                maxlength="6"
                autofocus
                autocomplete="one-time-code"
            />
            <x-form.input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <x-ui.primary-button type="submit">次へ進む</x-ui.primary-button>
    </form>

    <div class="text-center mt-6">
        <p class="text-sm text-slate-600">
            コードが届かない場合は
            <x-ui.link href="{{ route('register.email') }}">
                メールアドレスを再入力
            </x-ui.link>
        </p>
    </div>
</x-guest-layout>
