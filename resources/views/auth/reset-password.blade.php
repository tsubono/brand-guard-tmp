<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-form.input-label for="email">メールアドレス</x-form.input-label>
            <x-form.input
                    type="text"
                    id="email"
                    name="email"
                    value="{{ "old('email', $request->email) }}"
                    autofocus
            />
            <x-form.input-error :messages="$errors->get('email')" class="mt-2"/>
        </div>
        <div>
            <x-form.input-label for="password">パスワード</x-form.input-label>
            <x-form.input
                    type="password"
                    id="password"
                    name="password"
            />
            <x-form.input-error :messages="$errors->get('password')" class="mt-2"/>
        </div>
        <div>
            <x-form.input-label for="password_confirmation">パスワード (確認用)</x-form.input-label>
            <x-form.input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
            />
            <x-form.input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>
        </div>

        <x-ui.primary-button>パスワード再設定</x-ui.primary-button>
    </form>
</x-guest-layout>
