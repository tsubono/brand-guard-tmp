<x-guest-layout>
    <h2 class="text-xl font-bold text-slate-900 mb-6 text-center">弁理士登録</h2>

    <form method="POST" action="{{ route('expert.register') }}" class="space-y-5">
        @csrf

        <div>
            <x-form.input-label for="name">氏名 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="text" id="name" name="name" value="{{ old('name') }}" />
            <x-form.input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="email">メールアドレス <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="email" id="email" name="email" value="{{ old('email') }}" />
            <x-form.input-error :messages="$errors->get('email')" class="mt-2" />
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

        <div>
            <x-form.input-label for="register_number">登録番号 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="text" id="register_number" name="register_number" value="{{ old('register_number') }}" />
            <x-form.input-error :messages="$errors->get('register_number')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="office_name">所属事務所名 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="text" id="office_name" name="office_name" value="{{ old('office_name') }}" />
            <x-form.input-error :messages="$errors->get('office_name')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="tel">電話 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="tel" id="tel" name="tel" value="{{ old('tel') }}" />
            <x-form.input-error :messages="$errors->get('tel')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="country">国 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="text" id="country" name="country" value="{{ old('country') }}" />
            <x-form.input-error :messages="$errors->get('country')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="address">住所 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="text" id="address" name="address" value="{{ old('address') }}" />
            <x-form.input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="homepage">Webサイト <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="url" id="homepage" name="homepage" value="{{ old('homepage') }}" placeholder="https://" />
            <x-form.input-error :messages="$errors->get('homepage')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="specialty_type">専門区分 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.select id="specialty_type" name="specialty_type">
                <option value="">選択してください</option>
                @foreach($specialtyTypes as $type)
                    <option value="{{ $type->value }}" @selected((string) old('specialty_type') === (string) $type->value)>{{ $type->label() }}</option>
                @endforeach
            </x-form.select>
            <x-form.input-error :messages="$errors->get('specialty_type')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="language">対応言語 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.select id="language" name="language">
                @foreach($languages as $lang)
                    <option value="{{ $lang->value }}" @selected((string) old('language') === (string) $lang->value)>{{ $lang->label() }}</option>
                @endforeach
            </x-form.select>
            <x-form.input-error :messages="$errors->get('language')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="business_type">取扱い業種 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.textarea id="business_type" name="business_type" rows="4">{{ old('business_type') }}</x-form.textarea>
            <x-form.input-error :messages="$errors->get('business_type')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="price">料金情報 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.textarea id="price" name="price" rows="4">{{ old('price') }}</x-form.textarea>
            <x-form.input-error :messages="$errors->get('price')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="bank_name">銀行名 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name') }}" />
            <x-form.input-error :messages="$errors->get('bank_name')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="branch_name">支店名 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="text" id="branch_name" name="branch_name" value="{{ old('branch_name') }}" />
            <x-form.input-error :messages="$errors->get('branch_name')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="account_type">口座種別 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="text" id="account_type" name="account_type" value="{{ old('account_type') }}" placeholder="普通・当座など" />
            <x-form.input-error :messages="$errors->get('account_type')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="account_number">口座番号 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="text" id="account_number" name="account_number" value="{{ old('account_number') }}" />
            <x-form.input-error :messages="$errors->get('account_number')" class="mt-2" />
        </div>

        <div>
            <x-form.input-label for="account_name">口座名義 <span class="text-red-500">*</span></x-form.input-label>
            <x-form.input type="text" id="account_name" name="account_name" value="{{ old('account_name') }}" />
            <x-form.input-error :messages="$errors->get('account_name')" class="mt-2" />
        </div>

        <x-ui.primary-button type="submit">登録する</x-ui.primary-button>
    </form>

    <div class="text-center mt-6">
        <p class="text-sm text-slate-600">
            すでにアカウントをお持ちの方は
            <x-ui.link href="{{ route('expert.login') }}" class="font-semibold">ログイン</x-ui.link>
        </p>
    </div>
</x-guest-layout>
