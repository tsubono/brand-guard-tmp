<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .summary {
            margin: 16px 0;
            padding: 14px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }
        .summary-title { font-weight: bold; margin-bottom: 8px; }
        .summary-row { margin: 4px 0; }
        h1 { font-size: 18px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>出願申し込みを受け付けました</h1>
        <p>この度は{{ config('app.name') }}をご利用いただき、ありがとうございます。</p>
        <p>以下の内容でお申し込みを受け付けました。担当者より順次ご連絡いたします。</p>

        <div class="summary">
            <div class="summary-title">お申し込み内容</div>
            <div class="summary-row">申込ID: {{ $application->id }}</div>
            <div class="summary-row">
                区分数: {{ $application->products->pluck('trademark_class_id')->unique()->count() }}区分
            </div>
        </div>

        @include('emails._footer')
    </div>
</body>
</html>
