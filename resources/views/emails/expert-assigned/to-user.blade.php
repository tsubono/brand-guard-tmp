<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .button { display: inline-block; padding: 12px 24px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; margin-top: 16px; }
        h1 { font-size: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>担当弁理士がアサインされました</h1>
        <p>{{ $application->user->last_name }} {{ $application->user->first_name }} 様</p>
        <p>出願申し込み（ID: {{ $application->id }}）に担当弁理士がアサインされました。</p>
        <p>チャットにて改めてご連絡させていただきます。</p>
        <a href="{{ route('mypage.applications.index') }}" class="button">申込一覧へ</a>
    </div>
</body>
</html>
