<?php

namespace App\Http\Controllers\Expert;

use App\Enums\ChatMessageUserType;
use App\Http\Controllers\Controller;
use App\Http\Requests\ChatMessageSendRequest;
use App\Mail\ChatMessageNotification;
use App\Models\Application;
use App\Models\ChatMessage;
use App\Models\ChatMessageFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(
        private Application $application,
        private ChatMessage $chatMessage,
        private ChatMessageFile $chatMessageFile,
    ) {}

    public function index(): View
    {
        $expert = Auth::guard('expert')->user();

        $applications = $this->application
            ->where('expert_user_id', $expert->id)
            ->with(['expertUser', 'products.trademarkClass'])
            ->latest()
            ->paginate(10);

        return view('expert.applications.index', [
            'applications' => $applications,
        ]);
    }

    public function chat(Application $application): View
    {
        $expert = Auth::guard('expert')->user();
        if ((int) $application->expert_user_id !== (int) $expert->id) {
            abort(404);
        }

        // 専門家画面を開いた時点で、専門家宛（ユーザー送信）の未読を既読化
        $application->chatMessages()
            ->where('user_type', ChatMessageUserType::Users)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        $application->load([
            'expertUser',
            'chatMessages' => fn ($q) => $q->with(['chatMessageFiles'])->orderBy('created_at'),
        ]);
        $application->chatMessages->where('user_type', ChatMessageUserType::Users)->load('user');
        $application->chatMessages->where('user_type', ChatMessageUserType::ExpertUsers)->load('expertUser');
        $application->chatMessages->where('user_type', ChatMessageUserType::AdminUsers)->load('adminUser');

        return view('expert.applications.chat', [
            'application' => $application,
            'messages' => $application->chatMessages,
        ]);
    }

    public function chatSend(ChatMessageSendRequest $request, Application $application): RedirectResponse
    {
        $expert = Auth::guard('expert')->user();
        if ((int) $application->expert_user_id !== (int) $expert->id) {
            abort(404);
        }

        $validated = $request->validated();
        $body = trim((string) ($validated['content'] ?? ''));

        $chatMessage = $this->chatMessage->create([
            'application_id' => $application->id,
            'user_type' => ChatMessageUserType::ExpertUsers,
            'user_id' => $expert->id,
            'content' => $body,
            'is_read' => false,
            'read_at' => null,
        ]);

        foreach ($request->uploadedChatImages() as $uploadedFile) {
            $path = $uploadedFile->store('chat_messages', 'public');
            $this->chatMessageFile->create([
                'chat_message_id' => $chatMessage->id,
                'path' => $path,
            ]);
        }

        $application->loadMissing('user');
        if ($application->user?->email) {
            try {
                Mail::to($application->user->email)->send(
                    new ChatMessageNotification(
                        application: $application,
                        chatUrl: route('mypage.applications.chat', $application, absolute: true),
                        senderDescription: '担当弁理士',
                        messagePreview: Str::limit($body !== '' ? $body : '（画像のみ）', 200),
                    )
                );
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()
            ->route('expert.applications.chat', $application)
            ->with('success', 'メッセージを送信しました。');
    }
}
