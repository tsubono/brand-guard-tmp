<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        h1 { font-size: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>弁理士登録が完了しました</h1>
        <p>{{ $expertUser->name }} 様</p>
        <p>この度は{{ config('app.name') }}をご利用いただきありがとうございます。弁理士会員登録が完了しました。</p>
        <p>今後、担当のお申し込みは以下にてご確認いただけます。</p>
        <a href="{{ route('expert.application.index') }}" class="button">申し込み一覧</a>
        @include('emails._footer')
    </div>
</body>
</html>
