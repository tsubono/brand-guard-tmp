@extends('layouts.admin')

@section('title', '出願申込一覧')

@section('content_header')
<div class="title_left">
    <h3>出願申込管理</h3>
</div>
@endsection

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>申込者</th>
                    <th>商標名等</th>
                    <th>担当弁理士</th>
                    <!-- <th>商品</th> -->
                    <th>ステータス</th>
                    <th>申込日</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                <tr>
                    <td>{{ $app->id }}</td>
                    <td>{{ $app->user ? $app->user->company_name ?? $app->user->last_name . ' ' . $app->user->first_name : '-' }}</td>
                    <td>{{ $app->word_text ?: ($app->trademark_content ? Str::limit($app->trademark_content, 20) : '-') }}</td>
                    <td>{{ $app->expertUser?->name ?? '未アサイン' }}</td>
                    <!-- <td>{{ $app->products->isNotEmpty() ? $app->products->map(fn ($p) => $p->display_label)->join(', ') : '-' }}</td> -->
                    <td><span class="badge {{ $app->status->adminBadgeClass() }} admin-status-badge">{{ $app->status->label() }}</span></td>
                    <td>{{ $app->created_at->format('Y-m-d') }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.applications.show', $app) }}" class="btn btn-sm btn-outline-primary">詳細</a>
                        @if($app->expertUser)
                            <a href="{{ route('admin.applications.chat', $app) }}" class="btn btn-sm btn-success text-white">チャット</a>
                        @else
                            <button type="button" class="btn btn-sm btn-success text-white" disabled title="担当弁理士が未アサインのため利用できません">チャット</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">データがありません</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
    @if($applications->hasPages())
    <div class="card-footer">
        {{ $applications->links() }}
    </div>
    @endif
</div>
@endsection
