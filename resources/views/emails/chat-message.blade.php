<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .button { display: inline-block; padding: 12px 24px; background: #2563eb; color: #fff !important; text-decoration: none; border-radius: 6px; margin: 16px 0; font-weight: 600; }
        .preview { margin: 16px 0; padding: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; white-space: pre-wrap; word-break: break-word; font-size: 14px; color: #475569; }
        .meta { font-size: 14px; color: #64748b; margin-top: 8px; }
        h1 { font-size: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>新しいチャットメッセージが届きました</h1>
        <p>{{ $senderDescription }}より、出願申し込み（申込ID: <strong>#{{ $application->id }}</strong>）のチャットに新しいメッセージが届きました。</p>
{{--        @if(!empty($messagePreview))--}}
{{--            <p class="meta">メッセージ内容（抜粋）</p>--}}
{{--            <div class="preview">{{ $messagePreview }}</div>--}}
{{--        @endif--}}
        <p>以下のボタンからチャット画面を開き、内容をご確認ください。</p>
        <p><a href="{{ $chatUrl }}" class="button">チャット画面を開く</a></p>
        <p class="meta">ボタンが機能しない場合は、次のURLをブラウザに貼り付けてアクセスしてください。<br>
            <span style="word-break: break-all;">{{ $chatUrl }}</span>
        </p>

        @include('emails._footer')
    </div>
</body>
</html>
