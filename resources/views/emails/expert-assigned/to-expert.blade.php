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
        <h1>出願申込の担当にアサインされました</h1>
        <p>出願申し込み（ID: {{ $application->id }}）の担当としてアサインされました。</p>
        <p>詳細は以下よりご確認ください。</p>
        <a href="{{ route('expert.applications.index') }}" class="button">担当申込一覧へ</a>
    </div>
</body>
</html>
