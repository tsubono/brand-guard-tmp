<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')"/>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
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
            <x-form.input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>
        <x-ui.primary-button>パスワード再設定リンク送信</x-ui.primary-button>
    </form>
</x-guest-layout>
