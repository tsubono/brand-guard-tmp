<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">出願申し込み</h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="w-full max-w-[900px] mx-auto px-4 sm:px-6 md:px-0 min-w-0">
            <div class="bg-white shadow-md p-4 sm:p-6 rounded-xl md:p-8 border border-gray-200 min-w-0">
                <h1 class="font-bold text-xl text-gray-900">クレジットカード決済</h1>
                <p class="text-slate-700 mt-3">{{ $selectedClassCount }}区分 / {{ number_format($amount) }}円（税込）</p>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-slate-700 mb-2">カード情報</label>
                    <div id="card-element" class="w-full border-2 border-gray-200 p-4 rounded-xl"></div>
                    <p id="payment-error" class="text-red-600 text-sm mt-3 hidden"></p>
                </div>

                <form id="payment-submit-form" action="{{ route('application.store') }}" method="post" class="mt-6">
                    @csrf
                    <input type="hidden" name="stripe_payment_intent_id" id="stripe_payment_intent_id">
                    <x-ui.primary-button id="pay-button" type="button">支払いを確定する</x-ui.primary-button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://js.stripe.com/v3/"></script>
    <script>
        (function () {
            var stripe = Stripe(@json($stripePublishableKey));
            var clientSecret = @json($clientSecret);
            var elements = stripe.elements();
            var card = elements.create('card');
            card.mount('#card-element');

            var button = document.getElementById('pay-button');
            var errorEl = document.getElementById('payment-error');
            var hiddenIntentId = document.getElementById('stripe_payment_intent_id');
            var form = document.getElementById('payment-submit-form');

            function showError(message) {
                errorEl.textContent = message || '決済に失敗しました。';
                errorEl.classList.remove('hidden');
            }

            function clearError() {
                errorEl.textContent = '';
                errorEl.classList.add('hidden');
            }

            button.addEventListener('click', async function () {
                clearError();
                button.disabled = true;
                button.textContent = '決済処理中...';

                var result = await stripe.confirmCardPayment(clientSecret, {
                    payment_method: { card: card }
                });

                if (result.error) {
                    showError(result.error.message);
                    button.disabled = false;
                    button.textContent = '支払いを確定する';
                    return;
                }

                if (!result.paymentIntent || result.paymentIntent.status !== 'succeeded') {
                    showError('決済が完了しませんでした。再度お試しください。');
                    button.disabled = false;
                    button.textContent = '支払いを確定する';
                    return;
                }

                hiddenIntentId.value = result.paymentIntent.id;
                form.submit();
            });
        })();
    </script>
</x-app-layout>
