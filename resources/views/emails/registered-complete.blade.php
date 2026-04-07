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
        <h1>会員登録が完了しました</h1>
        <p>{{ $user->last_name }} {{ $user->first_name }} 様</p>
        <p>この度は{{ config('app.name') }}をご利用いただきありがとうございます。会員登録が完了しました。</p>
        <p>お申し込みは以下のリンクからお進みください。</p>
        <a href="{{ route('application.index') }}" class="button">出願申込みはこちら</a>
        @include('emails._footer')
    </div>
</body>
</html>
