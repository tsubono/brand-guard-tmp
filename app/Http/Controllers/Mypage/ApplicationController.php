<?php

namespace App\Http\Controllers\Mypage;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChatMessageSendRequest;
use App\Mail\ChatMessageNotification;
use App\Models\Application;
use App\Models\ChatMessage;
use App\Models\ChatMessageFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function __construct(
        private Application $application,
        private ChatMessage $chatMessage,
        private ChatMessageFile $chatMessageFile,
    ) {}

    public function index(): View|RedirectResponse
    {
        $user = Auth::user();
        if (! $user->email_verified_at) {
            return redirect()->route('register.code');
        }
        if (is_null($user->password)) {
            return redirect()->route('register.form');
        }

        $applications = $this->application
            ->where('user_id', $user->id)
            ->with(['expertUser', 'products.trademarkClass'])
            ->latest()
            ->paginate(10);

        return view('mypage.applications.index', compact('applications'));
    }

    public function chat(Application $application): View|RedirectResponse
    {
        $user = Auth::user();
        if ($application->user_id !== $user->id) {
            abort(404);
        }

        if (! $user->email_verified_at) {
            return redirect()->route('register.code');
        }
        if (is_null($user->password)) {
            return redirect()->route('register.form');
        }

        // ユーザー画面を開いた時点で、ユーザー宛（ユーザー送信以外）の未読を既読化
        $application->chatMessages()
            ->where('user_type', '!=', \App\Enums\ChatMessageUserType::Users)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        $application->load([
            'expertUser',
            'chatMessages' => fn ($q) => $q->with(['chatMessageFiles'])->orderBy('created_at'),
        ]);
        $application->chatMessages->where('user_type', \App\Enums\ChatMessageUserType::Users)->load('user');
        $application->chatMessages->where('user_type', \App\Enums\ChatMessageUserType::ExpertUsers)->load('expertUser');
        $application->chatMessages->where('user_type', \App\Enums\ChatMessageUserType::AdminUsers)->load('adminUser');

        return view('mypage.applications.chat', [
            'application' => $application,
            'messages' => $application->chatMessages,
        ]);
    }

    public function chatSend(ChatMessageSendRequest $request, Application $application): RedirectResponse
    {
        $user = Auth::user();
        if ($application->user_id !== $user->id) {
            abort(404);
        }

        if (! $user->email_verified_at) {
            return redirect()->route('register.code');
        }
        if (is_null($user->password)) {
            return redirect()->route('register.form');
        }

        $validated = $request->validated();
        $body = trim((string) ($validated['content'] ?? ''));

        $chatMessage = $this->chatMessage->create([
            'application_id' => $application->id,
            'user_type' => \App\Enums\ChatMessageUserType::Users,
            'user_id' => $user->id,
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

        // 相手（弁理士）がいればメール通知
        $application->loadMissing('expertUser');
        if ($application->expertUser?->email) {
            try {
                Mail::to($application->expertUser->email)->send(
                    new ChatMessageNotification(
                        application: $application,
                        chatUrl: route('expert.applications.chat', $application, absolute: true),
                        senderDescription: 'お申込者',
                        messagePreview: Str::limit($body !== '' ? $body : '（画像のみ）', 200),
                    )
                );
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()
            ->route('mypage.applications.chat', $application)
            ->with('success', 'メッセージを送信しました。');
    }
}
