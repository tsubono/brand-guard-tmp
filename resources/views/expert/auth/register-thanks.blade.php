<x-guest-layout>
    <div class="text-center py-4">
        <h2 class="text-2xl font-bold text-slate-900 mb-6">ご登録ありがとうございます</h2>
        <p class="text-slate-600 mb-8">弁理士登録が完了しました。</p>
        <form method="POST" action="{{ route('expert.logout') }}" class="inline">
            @csrf
            <x-ui.secondary-button type="submit">ログアウト</x-ui.secondary-button>
        </form>
    </div>
</x-guest-layout>
