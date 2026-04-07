<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Http\Requests\ApplicationPaymentStoreRequest;
use App\Http\Requests\ApplicationPreparePaymentRequest;
use App\Http\Requests\ApplicationStoreRequest;
use App\Mail\ApplicationSubmittedAdminNotification;
use App\Mail\ApplicationSubmittedUserNotification;
use App\Models\Application;
use App\Models\Product;
use App\Models\TrademarkClass;
use App\Support\SessionKeys;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Stripe\Exception\ApiErrorException;
use Stripe\StripeClient;

class ApplicationController extends Controller
{
    /**
     * 出願申し込み画面
     */
    public function index(Request $request): View
    {
        $type = $request->query('type');
        $keyword = $request->query('keyword');

        $query = TrademarkClass::with([
            'products' => fn ($q) => $q
                ->whereNotNull('name')
                ->where('name', '!=', '')
                ->orderBy('order'),
        ])
            ->orderBy('order');

        if (! empty($type) && $type !== 'all') {
            $query->where('type', $type);
        }

        if (! empty($keyword)) {
            $keyword = trim($keyword);
            $query->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhereHas('products', function ($query) use ($keyword) {
                        $query->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        $trademarkClasses = $query->get();

        return view('application.index', [
            'trademarkClasses' => $trademarkClasses,
        ]);
    }

    public function confirm(ApplicationStoreRequest $request): View
    {
        $validated = $request->validated();
        $confirmData = $this->buildConfirmData($validated, $request);
        $request->session()->put(SessionKeys::APPLICATION_CONFIRM_PAYLOAD, $confirmData);

        return view('application.confirm', $confirmData);
    }

    public function restoreConfirm(Request $request): RedirectResponse|View
    {
        $payload = $request->session()->get(SessionKeys::APPLICATION_CONFIRM_PAYLOAD);
        if (! is_array($payload) || empty($payload['form']['product_ids'])) {
            return redirect()->route('application.index');
        }

        return view('application.confirm', $payload);
    }

    public function preparePayment(ApplicationPreparePaymentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $form = [
            'word_text' => (string) ($validated['word_text'] ?? ''),
            'word_text_kana' => (string) ($validated['word_text_kana'] ?? ''),
            'image_text' => (string) ($validated['image_text'] ?? ''),
            'image_text_kana' => (string) ($validated['image_text_kana'] ?? ''),
            'is_word_exists' => (string) ($validated['is_word_exists'] ?? ''),
            'product_ids' => array_values(array_filter((array) ($validated['product_ids'] ?? []), 'is_numeric')),
        ];

        $imagePreviewDataUrl = (string) ($validated['image_preview_data_url'] ?? '');
        $confirmData = $this->buildConfirmData($form, $request, $imagePreviewDataUrl);
        $request->session()->put(SessionKeys::APPLICATION_CONFIRM_PAYLOAD, $confirmData);

        if (! $request->user()) {
            $request->session()->put(SessionKeys::APPLICATION_POST_LOGIN_REDIRECT, route('application.confirm.restore'));
            $request->session()->put('url.intended', route('application.confirm.restore'));

            return redirect()->route('login');
        }

        return redirect()->route('application.payment');
    }

    public function payment(Request $request): RedirectResponse|View
    {
        $payload = $request->session()->get(SessionKeys::APPLICATION_CONFIRM_PAYLOAD);
        if (! is_array($payload) || empty($payload['form']['product_ids'])) {
            return redirect()->route('application.index');
        }

        $stripeKey = (string) config('services.stripe.key', '');
        $stripeSecret = (string) config('services.stripe.secret', '');
        if ($stripeKey === '' || $stripeSecret === '') {
            return redirect()->route('application.confirm.restore')
                ->withErrors(['stripe' => '決済設定が未設定です。管理者にお問い合わせください。']);
        }
        if (! str_starts_with($stripeKey, 'pk_') || ! str_starts_with($stripeSecret, 'sk_')) {
            return redirect()->route('application.confirm.restore')
                ->withErrors(['stripe' => 'Stripeキー設定が不正です。STRIPE_KEY は pk_、STRIPE_SECRET は sk_ で設定してください。']);
        }

        $amount = (int) ($payload['applicationFee'] ?? 0);
        if ($amount <= 0) {
            return redirect()->route('application.confirm.restore')
                ->withErrors(['payment' => '決済金額が不正です。区分を選び直してください。']);
        }

        try {
            $stripe = new StripeClient($stripeSecret);
            $intent = $stripe->paymentIntents->create([
                'amount' => $amount,
                'currency' => 'jpy',
                'automatic_payment_methods' => ['enabled' => true],
                'metadata' => [
                    'selected_class_count' => (string) ($payload['selectedClassCount'] ?? 0),
                    'user_id' => (string) ($request->user()?->id ?? 0),
                ],
            ]);
        } catch (ApiErrorException $e) {
            Log::error('Stripe PaymentIntent 作成失敗', ['message' => $e->getMessage()]);

            return redirect()->route('application.confirm.restore')
                ->withErrors(['stripe' => '決済初期化に失敗しました。時間をおいて再度お試しください。']);
        }

        return view('application.payment', [
            'stripePublishableKey' => $stripeKey,
            'clientSecret' => $intent->client_secret,
            'amount' => $amount,
            'selectedClassCount' => (int) ($payload['selectedClassCount'] ?? 0),
        ]);
    }

    public function store(ApplicationPaymentStoreRequest $request): RedirectResponse
    {
        $payload = $request->session()->get(SessionKeys::APPLICATION_CONFIRM_PAYLOAD);
        if (! is_array($payload) || empty($payload['form']['product_ids'])) {
            return redirect()->route('application.index')
                ->withErrors(['payment' => '入力内容が見つかりません。はじめからやり直してください。']);
        }

        $stripeSecret = (string) config('services.stripe.secret', '');
        if ($stripeSecret === '') {
            return redirect()->route('application.confirm.restore')
                ->withErrors(['stripe' => '決済設定が未設定です。管理者にお問い合わせください。']);
        }
        if (! str_starts_with($stripeSecret, 'sk_')) {
            return redirect()->route('application.confirm.restore')
                ->withErrors(['stripe' => 'Stripe秘密鍵の設定が不正です。STRIPE_SECRET は sk_ から始まる値を設定してください。']);
        }

        $intentId = (string) $request->validated('stripe_payment_intent_id');
        try {
            $stripe = new StripeClient($stripeSecret);
            $intent = $stripe->paymentIntents->retrieve($intentId, []);
        } catch (ApiErrorException $e) {
            Log::error('Stripe PaymentIntent 取得失敗', ['message' => $e->getMessage(), 'intent_id' => $intentId]);

            return redirect()->route('application.confirm.restore')
                ->withErrors(['stripe' => '決済情報の確認に失敗しました。']);
        }

        $expectedAmount = (int) ($payload['applicationFee'] ?? 0);
        if ($intent->status !== 'succeeded' || (int) $intent->amount !== $expectedAmount) {
            return redirect()->route('application.confirm.restore')
                ->withErrors(['payment' => '決済が完了していません。再度お手続きください。']);
        }

        $form = (array) ($payload['form'] ?? []);
        $productIds = array_values(array_filter((array) ($form['product_ids'] ?? []), 'is_numeric'));

        $imagePath = null;
        $imagePreviewDataUrl = (string) ($payload['imagePreviewDataUrl'] ?? '');
        if ($imagePreviewDataUrl !== '' && preg_match('/^data:(?<mime>image\/[a-zA-Z0-9.+-]+);base64,(?<data>.+)$/', $imagePreviewDataUrl, $matches)) {
            $binary = base64_decode($matches['data'], true);
            if ($binary !== false) {
                $extension = match ($matches['mime']) {
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/gif' => 'gif',
                    'image/webp' => 'webp',
                    default => 'bin',
                };
                $imagePath = 'applications/'.Str::uuid().'.'.$extension;
                Storage::disk('public')->put($imagePath, $binary);
            }
        }

        $application = Application::create([
            'user_id' => $request->user()->id,
            'types' => ($form['word_text'] ?? '') !== '' ? 'text' : 'logo',
            'word_text' => $form['word_text'] ?? null,
            'word_text_kana' => $form['word_text_kana'] ?? null,
            'image_path' => $imagePath,
            'is_word_exists' => isset($form['is_word_exists']) ? (int) $form['is_word_exists'] : null,
            'image_text' => $form['image_text'] ?? null,
            'image_text_kana' => $form['image_text_kana'] ?? null,
            'stripe_charge_id' => $intentId,
            'status' => ApplicationStatus::New,
        ]);
        $application->products()->sync($productIds);
        $application->load('products');

        try {
            if ($request->user()->email) {
                Mail::to($request->user()->email)->send(new ApplicationSubmittedUserNotification($application));
            }
            $adminEmail = (string) config('mail.admin.address', '');
            if ($adminEmail !== '') {
                Mail::to($adminEmail)->send(new ApplicationSubmittedAdminNotification($application));
            }
        } catch (\Throwable $e) {
            Log::error('申込完了メール送信失敗', ['application_id' => $application->id, 'message' => $e->getMessage()]);
        }

        $request->session()->forget(SessionKeys::APPLICATION_CONFIRM_PAYLOAD);

        return redirect()->route('mypage.applications.index')
            ->with('success', 'お申し込みありがとうございます。担当者より順次ご連絡いたします。');
    }

    private function buildConfirmData(array $validated, Request $request, ?string $presetImagePreviewDataUrl = null): array
    {
        $productIds = $validated['product_ids'] ?? [];
        $selectedProducts = $this->fetchSelectedProducts($productIds);
        $selectedClassCount = $selectedProducts->pluck('trademark_class_id')->unique()->count();
        $feePerClass = (int) config('const.application_fee_per_class', 1000);
        $applicationFee = $feePerClass * $selectedClassCount;

        $imagePreviewDataUrl = $presetImagePreviewDataUrl;
        if ($imagePreviewDataUrl === null) {
            $imagePreviewDataUrl = '';
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $mime = $file?->getMimeType();
                $contents = $file ? file_get_contents($file->getRealPath()) : false;
                if ($mime && $contents !== false) {
                    $imagePreviewDataUrl = 'data:'.$mime.';base64,'.base64_encode($contents);
                }
            }
        }

        // UploadedFile はセッションに保存できないため form から除外（プレビューは imagePreviewDataUrl のみ保持）
        $formForSession = $validated;
        unset($formForSession['image']);

        return [
            'form' => $formForSession,
            'selectedProducts' => $selectedProducts,
            'selectedClassCount' => $selectedClassCount,
            'applicationFee' => $applicationFee,
            'imagePreviewDataUrl' => $imagePreviewDataUrl,
        ];
    }

    /**
     * @param  array<int, mixed>  $productIds
     * @return Collection<int, Product>
     */
    private function fetchSelectedProducts(array $productIds): Collection
    {
        return Product::query()
            ->with('trademarkClass')
            ->whereIn('id', $productIds)
            ->orderBy('trademark_class_id')
            ->orderBy('order')
            ->get();
    }
}
