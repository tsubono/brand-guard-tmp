@extends('layouts.admin')

@section('title', 'チャット')

@section('content_header')
<div class="title_left">
    <h3>チャット（申込ID: {{ $application->id }}）</h3>
</div>
<div class="title_right">
    <div class="pull-right">
        <a href="{{ route('admin.applications.show', $application) }}" class="btn btn-sm btn-outline-secondary">申込詳細へ戻る</a>
    </div>
</div>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header py-2">
        <span class="fw-medium text-secondary">
            @if($application->expertUser)
                {{ $application->expertUser->name }}（担当弁理士）
            @else
                担当弁理士未アサイン
            @endif
        </span>
    </div>
    <div class="card-body admin-chat-scroll overflow-auto">
        @forelse($messages as $message)
            @php
                $isMe = $message->user_type === \App\Enums\ChatMessageUserType::AdminUsers;
                $senderLabel = $isMe ? '運営' : $message->sender_name;
            @endphp
            <div class="d-flex mb-3 {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                <div class="admin-chat-bubble-wrap {{ $isMe ? 'text-end' : 'text-start' }}" style="max-width: 85%;">
                    <div class="small text-muted mb-1">
                        {{ $senderLabel }} / {{ $message->created_at?->format('Y-m-d H:i') }}
                    </div>
                    <div class="px-3 py-2 rounded admin-chat-content {{ $isMe ? 'bg-success text-white' : 'bg-light border' }}">
                        @if(trim((string) $message->content) !== '')
                            <div class="text-break {{ $isMe ? 'text-end' : 'text-start' }}">{{ $message->content }}</div>
                        @endif
                    </div>
                    @if($message->chatMessageFiles->isNotEmpty())
                        <div class="mt-2 d-flex flex-wrap gap-2 {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                            @foreach($message->chatMessageFiles as $file)
                                <a href="{{ asset('storage/'.$file->path) }}" target="_blank">
                                    <img src="{{ asset('storage/'.$file->path) }}" alt="添付画像" class="admin-chat-image-thumb">
                                </a>
                            @endforeach
                        </div>
                    @endif
                    @if($isMe && $message->is_read && $message->read_at)
                        <div class="small text-muted mt-1">
                            既読 {{ $message->read_at->format('Y-m-d H:i') }}
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-muted">まだメッセージはありません。</p>
        @endforelse
    </div>
    <div class="card-footer">
        @if(session('success'))
            <div class="alert alert-success py-2">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger py-2">
                <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.applications.chat-send', $application) }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="content">メッセージ</label>
                <textarea class="form-control" id="content" name="content" rows="3" placeholder="メッセージを入力してください">{{ old('content') }}</textarea>
            </div>
            <div class="form-group">
                <label class="d-block mb-2">画像（最大3枚）</label>
                @foreach (['1枚目', '2枚目', '3枚目'] as $i => $label)
                    <div class="mb-2">
                        <label class="small text-muted d-block mb-1" for="admin-chat-image-{{ $i }}">{{ $label }}</label>
                        <input type="file" class="form-control-file" id="admin-chat-image-{{ $i }}" name="images[{{ $i }}]" accept="image/*">
                    </div>
                @endforeach
            </div>
            <button type="submit" class="btn btn-primary">送信</button>
        </form>
    </div>
</div>
@endsection
