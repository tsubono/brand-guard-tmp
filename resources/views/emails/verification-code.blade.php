<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .code { font-size: 24px; font-weight: bold; letter-spacing: 0.2em; padding: 12px; background: #eff6ff; border: 1px solid #3b82f6; border-radius: 8px; margin: 16px 0; }
        h1 { font-size: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>メール認証コード</h1>
        <p>この度は{{ config('app.name') }}のアカウントを作成いただき、ありがとうございます。</p>
        <p>下記の認証コードを入力してメールアドレスを認証してください。</p>
        <div class="code">{{ $code }}</div>
        <p>※有効期限は15分です</p>

        @include('emails._footer')
    </div>
</body>
</html>
