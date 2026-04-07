<x-guest-layout>
    <h2 class="text-xl font-bold text-slate-900 mb-6 text-center">アカウント情報入力</h2>

    <form method="POST" action="{{ route('register.form') }}" class="space-y-5">
        @csrf

        <div>
            <x-form.input-label for="company_name">会社名 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input
                type="text"
                id="company_name"
                name="company_name"
                value="{{ old('company_name') }}"
            />
            <x-form.input-error :messages="$errors->get('company_name')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="industry">業種</x-form.input-label>
            <x-form.select id="industry" name="industry">
                <option value="">選択してください</option>
                @foreach($industries as $industry)
                    <option value="{{ $industry }}" @selected(old('industry') === $industry)>{{ $industry }}</option>
                @endforeach
            </x-form.select>
            <x-form.input-error :messages="$errors->get('industry')" class="mt-2" />
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <x-form.input-label for="last_name">担当者姓 <span class="text-red-500">*</span></x-form.input-label>
                <x-form.input type="text" id="first_name" name="last_name" value="{{ old('last_name') }}" />
                <x-form.input-error :messages="$errors->get('last_name')" class="mt-2" />
            </div>
            <div>
                <x-form.input-label for="first_name">担当者名 <span class="text-red-500">*</span></x-form.input-label>
                <x-form.input type="text" id="last_name" name="first_name" value="{{ old('first_name') }}" />
                <x-form.input-error :messages="$errors->get('first_name')" class="mt-2" />
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <x-form.input-label for="first_name_kana">担当者姓（ふりがな） <span class="text-red-500">*</span></x-form.input-label>
                <x-form.input type="text" id="first_name_kana" name="first_name_kana" value="{{ old('first_name_kana') }}" placeholder="ヤマダ" />
                <x-form.input-error :messages="$errors->get('first_name_kana')" class="mt-2" />
            </div>
            <div>
                <x-form.input-label for="last_name_kana">担当者名（ふりがな） <span class="text-red-500">*</span></x-form.input-label>
                <x-form.input type="text" id="last_name_kana" name="last_name_kana" value="{{ old('last_name_kana') }}" placeholder="タロウ" />
                <x-form.input-error :messages="$errors->get('last_name_kana')" class="mt-2" />
            </div>
        </div>

        <div>
            <x-form.input-label for="tel">電話番号 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="tel" id="tel" name="tel" value="{{ old('tel') }}" />
            <x-form.input-error :messages="$errors->get('tel')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="language">言語 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.select id="language" name="language">
                @foreach($languages as $lang)
                    <option value="{{ $lang->value }}" @selected((string) old('language') === (string) $lang->value)>{{ $lang->label() }}</option>
                @endforeach
            </x-form.select>
            <x-form.input-error :messages="$errors->get('language')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="password">パスワード <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="password" id="password" name="password" autocomplete="new-password" />
            <p class="text-xs text-slate-500 mt-1">8文字以上で、大文字と小文字をそれぞれ1文字以上含めてください</p>
            <x-form.input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="password_confirmation">パスワード（確認） <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" />
            <x-form.input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- TODO: ページができたら有効化 -->
{{--        <div>--}}
{{--            <x-form.checkbox name="terms" value="1" :checked="(bool) old('terms')" label="利用規約とプライバシーポリシーに同意する（必須）" />--}}
{{--            <x-form.input-error :messages="$errors->get('terms')" class="mt-2" />--}}
{{--        </div>--}}

        <x-ui.primary-button type="submit">登録する</x-ui.primary-button>
    </form>
</x-guest-layout>
