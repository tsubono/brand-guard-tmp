<!doctype html>
<html lang="ja">
<body style="font-family: Arial, sans-serif; color: #222;">
<h2>商標出願申し込みがありました</h2>
<ul>
    <li>申込ID: {{ $application->id }}</li>
    <li>ユーザーID: {{ $application->user_id }}</li>
    <li>区分数: {{ $application->products->pluck('trademark_class_id')->unique()->count() }}区分</li>
    <li>決済ID: {{ $application->stripe_charge_id }}</li>
</ul>
<p>以下から詳細をご確認ください。</p>
<a href="{{ route('admin.applications.show', $application) }}" class="button">申し込み詳細</a>
</body>
</html>
