@extends('layouts.admin')

@section('title', '出願申込詳細 #' . $application->id)

@section('content_header')
<div class="title_left">
    <h3>出願申込詳細 #{{ $application->id }}</h3>
</div>
<div class="title_right">
    <div class="pull-right">
        <a href="{{ route('admin.applications.index') }}" class="btn btn-sm btn-secondary">一覧へ</a>
    </div>
</div>
@endsection

@section('content')
@php
    $selectedProductIds = old('product_ids', $application->products->pluck('id')->all());
@endphp

<form method="POST" action="{{ route('admin.applications.update', $application) }}">
    @csrf
    @method('PUT')

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-header">
            <h4 class="card-title mb-0">申込内容</h4>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">申込者</dt>
                <dd class="col-sm-9 text-break">{{ $application->user?->company_name }} {{ $application->user?->last_name }} {{ $application->user?->first_name }}</dd>
                <dt class="col-sm-3">商標の種別</dt>
                <dd class="col-sm-9 text-break">
                    <span class="badge {{ $application->isLogoTrademark() ? 'bg-dark text-white' : ($application->isTextTrademark() ? 'bg-info text-white' : 'bg-secondary') }} me-1">
                        {{ $application->trademarkKindLabel() }}
                    </span>
                </dd>
                @if($application->isTextTrademark())
                    <dt class="col-sm-3">商標（文字）</dt>
                    <dd class="col-sm-9 text-break">{{ $application->word_text ?: '-' }}</dd>
                    <dt class="col-sm-3">よみがな</dt>
                    <dd class="col-sm-9 text-break">{{ $application->word_text_kana ?: '-' }}</dd>
                @elseif($application->isLogoTrademark())
                    <dt class="col-sm-3">ロゴ画像</dt>
                    <dd class="col-sm-9 text-break">
                        @if($application->image_path)
                            <div class="border rounded p-2 bg-light d-inline-block">
                                <img src="{{ asset('storage/'.$application->image_path) }}" alt="ロゴ商標" class="img-fluid rounded" style="max-height: 240px;">
                            </div>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </dd>
                    <dt class="col-sm-3">ロゴ内の文字の有無</dt>
                    <dd class="col-sm-9 text-break">
                        @if($application->is_word_exists === null)
                            <span class="text-muted">-</span>
                        @elseif($application->is_word_exists)
                            あり
                        @else
                            なし
                        @endif
                    </dd>
                    <dt class="col-sm-3">ロゴ内の文字</dt>
                    <dd class="col-sm-9 text-break">{{ $application->image_text !== null && $application->image_text !== '' ? $application->image_text : '-' }}</dd>
                    <dt class="col-sm-3">ロゴ内の文字（よみがな）</dt>
                    <dd class="col-sm-9 text-break">{{ $application->image_text_kana !== null && $application->image_text_kana !== '' ? $application->image_text_kana : '-' }}</dd>
                @else
                    <dt class="col-sm-3">商標（文字）</dt>
                    <dd class="col-sm-9 text-break">{{ $application->word_text ?: '-' }}</dd>
                    <dt class="col-sm-3">よみがな</dt>
                    <dd class="col-sm-9 text-break">{{ $application->word_text_kana ?: '-' }}</dd>
                    <dt class="col-sm-3">ロゴ画像</dt>
                    <dd class="col-sm-9 text-break">
                        @if($application->image_path)
                            <img src="{{ asset('storage/'.$application->image_path) }}" alt="" class="img-fluid rounded border" style="max-height: 200px;">
                        @else
                            -
                        @endif
                    </dd>
                    <dt class="col-sm-3">ロゴ内の文字 / よみがな</dt>
                    <dd class="col-sm-9 text-break">{{ $application->image_text ?: '-' }} / {{ $application->image_text_kana ?: '-' }}</dd>
                @endif
                <dt class="col-sm-3">商品（商標区分に紐づく商品）</dt>
                <dd class="col-sm-9 text-break">
                    @if($application->products->isEmpty())
                        <span class="text-muted">-</span>
                    @else
                        @php
                            $groupedForDisplay = $application->products
                                ->groupBy('trademark_class_id')
                                ->sortBy(fn ($group) => $group->first()?->trademarkClass?->order ?? 9999);
                        @endphp
                        <div class="admin-class-accordion-list border rounded overflow-hidden bg-light">
                            @foreach($groupedForDisplay as $groupProducts)
                                @php
                                    $tc = $groupProducts->first()?->trademarkClass;
                                @endphp
                                <div class="admin-class-block border-bottom">
                                    <div class="px-3 py-2 fw-semibold text-secondary bg-white border-bottom">
                                        @if($tc)
                                            第{{ $tc->order }}類: {{ $tc->name }}
                                        @else
                                            区分なし
                                        @endif
                                    </div>
                                    <ul class="list-unstyled mb-0 px-3 py-2 bg-white">
                                        @foreach($groupProducts->sortBy('order') as $product)
                                            <li class="py-1 d-flex align-items-start gap-2">
                                                <span class="text-success mt-1" aria-hidden="true">✓</span>
                                                <span>{{ $product->name }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </dd>
                <dt class="col-sm-3">ステータス</dt>
                <dd class="col-sm-9 text-break">
                    <select name="status" id="admin_status" class="form-select form-select-sm admin-form-select-status">
                        @foreach(\App\Enums\ApplicationStatus::cases() as $st)
                            <option value="{{ $st->value }}" @selected((int) old('status', $application->status->value) === $st->value)>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </dd>
                <dt class="col-sm-3">管理メモ</dt>
                <dd class="col-sm-9 text-break">
                    <textarea name="memo" id="admin_memo" class="form-control" rows="4">{{ old('memo', $application->memo) }}</textarea>
                    @error('memo')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </dd>
            </dl>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h4 class="card-title mb-0">弁理士・商品の更新</h4>
            <button type="submit" class="btn btn-primary btn-sm">更新する</button>
        </div>
        <div class="card-body">
            <div class="form-group mb-4">
                <label for="expert_user_id">担当弁理士</label>
                <select name="expert_user_id" id="expert_user_id" class="form-control" {{ $application->expert_user_id ? 'disabled' : '' }}>
                    <option value="">未アサイン</option>
                    @foreach($expertUsers as $expert)
                        <option value="{{ $expert->id }}" {{ old('expert_user_id', $application->expert_user_id) == $expert->id ? 'selected' : '' }}>{{ $expert->name }}</option>
                    @endforeach
                </select>
                @if($application->expert_user_id)
                    <input type="hidden" name="expert_user_id" value="{{ $application->expert_user_id }}">
                    <small class="text-muted">紐づけ後は変更できません</small>
                @endif
            </div>
            <div class="form-group mb-0">
                <label class="d-block mb-2">商品（商標区分に紐づく商品）</label>
                <p class="small text-muted mb-3">フロントの出願申込画面と同様、区分ごとに商品を選択できます。</p>
                <div class="admin-product-picker">
                    @foreach($trademarkClasses as $class)
                        <div class="card mb-3 border">
                            <div class="card-header py-2 px-3 bg-light">
                                <div class="fw-bold text-dark mb-0">第{{ $class->order }}類: {{ $class->name }}</div>
                                @if($class->description)
                                    <div class="small text-muted mt-1 mb-0">{{ $class->description }}</div>
                                @endif
                            </div>
                            <div class="card-body py-3 px-3">
                                @forelse($class->products as $product)
                                    <div class="form-check mb-2">
                                        <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" id="admin_product_{{ $product->id }}" class="form-check-input" {{ in_array($product->id, $selectedProductIds, true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="admin_product_{{ $product->id }}">{{ $product->name }}</label>
                                    </div>
                                @empty
                                    <p class="text-muted small mb-0">この区分に登録されている商品はありません。</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">更新する</button>
        </div>
    </div>
</form>
@endsection
