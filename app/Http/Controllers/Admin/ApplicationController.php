<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChatMessageUserType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApplicationUpdateRequest;
use App\Http\Requests\ChatMessageSendRequest;
use App\Mail\ChatMessageNotification;
use App\Mail\ExpertAssignedNotification;
use App\Mail\UserExpertAssignedNotification;
use App\Models\Application;
use App\Models\ChatMessage;
use App\Models\ExpertUser;
use App\Models\TrademarkClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ApplicationController extends Controller
{
    public function __construct(
        private Application $application,
        private ExpertUser $expertUser,
        private TrademarkClass $trademarkClass,
        private ChatMessage $chatMessage,
    ) {}

    /**
     * 申し込み一覧
     */
    public function index(): View
    {
        $applications = $this->application
            ->with(['user', 'expertUser', 'products.trademarkClass'])
            ->orderByDesc('id')
            ->orderByDesc('created_at')
            ->paginate(config('const.paginateCount'));

        return view('admin.applications.index', compact('applications'));
    }

    /**
     * 申し込み詳細
     */
    public function show(Application $application): View
    {
        $application->load(['user', 'expertUser', 'products.trademarkClass', 'applicationFiles']);
        $expertUsers = $this->expertUser->orderBy('name')->get();
        $trademarkClasses = $this->trademarkClass
            ->with([
                'products' => fn ($q) => $q
                    ->whereNotNull('name')
                    ->where('name', '!=', '')
                    ->orderBy('order'),
            ])
            ->orderBy('order')
            ->get();

        return view('admin.applications.show', compact('application', 'expertUsers', 'trademarkClasses'));
    }

    /**
     * 申し込み更新
     */
    public function update(ApplicationUpdateRequest $request, Application $application): RedirectResponse
    {
        // 弁理士アサインフラグ
        $isFirstExpertAssignment = $application->expert_user_id === null;

        $validated = $request->validated();

        $productIds = array_filter($validated['product_ids'] ?? [], fn ($id) => $id !== '' && $id !== null);

        // 紐付け用カラム以外を mass update から除外
        unset($validated['product_ids']);

        // 既に弁理士が設定されている場合は上書き不可（リクエストからは外し現状維持）
        if ($application->expert_user_id !== null) {
            unset($validated['expert_user_id']);
        }

        $application->update($validated);
        $application->products()->sync($productIds);

        // 弁理士がアサインされた場合
        if ($isFirstExpertAssignment && $application->expert_user_id !== null) {
            // チャットメッセージ登録
            $this->chatMessage->create([
                'application_id' => $application->id,
                'user_type' => ChatMessageUserType::AdminUsers,
                'user_id' => null,
                'content' => '担当弁理士をアサインしました。こちらにてやり取りをお願いいたします。',
            ]);

            // メール通知
            $application->load(['user', 'expertUser']);
            $isMailError = null;
            try {
                //                if ($application->user?->email) {
                //                    Mail::to($application->user->email)->send(new UserExpertAssignedNotification($application));
                //                }
                if ($application->expertUser?->email) {
                    Mail::to($application->expertUser->email)->send(new ExpertAssignedNotification($application));
                }
            } catch (Throwable $e) {
                Log::error('弁理士アサイン通知メール送信失敗', ['application_id' => $application->id, 'exception' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
                $isMailError = $e->getMessage();
            }
        }

        $redirect = redirect()->route('admin.applications.show', $application);
        if (isset($isMailError)) {
            return $redirect->with('error', '更新しましたが、通知メールの送信に失敗しました: '.$isMailError);
        }

        return $redirect->with('success', '更新しました。');
    }

    /**
     * チャット
     */
    public function chat(Application $application): View
    {
        $application->load([
            'user',
            'expertUser',
            'chatMessages' => fn ($q) => $q->with(['chatMessageFiles'])->orderBy('created_at'),
        ]);
        $application->chatMessages->where('user_type', ChatMessageUserType::Users)->load('user');
        $application->chatMessages->where('user_type', ChatMessageUserType::ExpertUsers)->load('expertUser');
        $application->chatMessages->where('user_type', ChatMessageUserType::AdminUsers)->load('adminUser');

        return view('admin.applications.chat', [
            'application' => $application,
            'messages' => $application->chatMessages,
        ]);
    }

    /**
     * チャット送信
     */
    public function chatSend(ChatMessageSendRequest $request, Application $application): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        $validated = $request->validated();
        $body = trim((string) ($validated['content'] ?? ''));

        $chatMessage = $this->chatMessage->create([
            'application_id' => $application->id,
            'user_type' => ChatMessageUserType::AdminUsers,
            'user_id' => $admin?->id,
            'content' => $body,
        ]);

        foreach ($request->uploadedChatImages() as $uploadedFile) {
            $path = $uploadedFile->store("chat_files/{$application->id}", 'public');
            $chatMessage->chatMessageFiles()->create([
                'path' => $path,
            ]);
        }

        try {
            $application->loadMissing(['user', 'expertUser']);
            $preview = Str::limit($body !== '' ? $body : '（画像のみ）', 200);
            if ($application->user?->email) {
                Mail::to($application->user->email)->send(
                    new ChatMessageNotification(
                        application: $application,
                        chatUrl: route('mypage.applications.chat', $application, absolute: true),
                        senderDescription: '運営',
                        messagePreview: $preview,
                    )
                );
            }
            if ($application->expertUser?->email) {
                Mail::to($application->expertUser->email)->send(
                    new ChatMessageNotification(
                        application: $application,
                        chatUrl: route('expert.applications.chat', $application, absolute: true),
                        senderDescription: '運営',
                        messagePreview: $preview,
                    )
                );
            }
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('admin.applications.chat', $application)
            ->with('success', 'メッセージを送信しました。');
    }
}
