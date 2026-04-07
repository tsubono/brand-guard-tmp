@extends('layouts.admin')

@section('title', 'ログイン')

@push('styles')
    <style>
        .admin-login-card-wrap {
            width: 400px;
        }
    </style>
@endpush

@section('content')
<div class="admin-login-card-wrap">
    <div class="card card-primary card-outline mb-0 w-100">
            <div class="card-header">
                <h3 class="card-title mb-0">システム管理 ログイン</h3>
            </div>
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e)
                                    <li>{{ $e }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="form-group">
                        <label for="email">メールアドレス</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="form-group">
                        <label for="password">パスワード</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="remember">ログイン状態を保持する</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">ログイン</button>
                </div>
            </form>
    </div>
</div>
@endsection
