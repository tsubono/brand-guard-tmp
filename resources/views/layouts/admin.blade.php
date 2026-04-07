<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', '管理画面') - BrandGuard</title>
    @include('partials.favicon')
    @vite(['resources/js/admin.js'])
    <style>
        .admin-login-wrap {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #f7f7f7;
        }
        .admin-login-card-wrap {
            margin: 0 auto;
        }
        .admin-nav-title {
            border: 0;
        }
        .admin-nav-logout-form {
            flex-shrink: 0;
        }
        .admin-right-col {
            min-height: 100vh;
        }
    </style>
    @stack('styles')
</head>
<body class="{{ auth('admin')->check() ? 'nav-md' : '' }}">
<div class="container body">
    <div class="main_container">
    @auth('admin')
        <div class="col-md-3 left_col">
            <div class="left_col scroll-view">
                <div class="navbar nav_title admin-nav-title">
                    <a href="{{ route('admin.applications.index') }}" class="site_title">
                        <i class="fas fa-shield-halved"></i> <span>BrandGuard 管理</span>
                    </a>
                </div>
                <div class="clearfix"></div>

                <div id="sidebar-menu" class="main_menu_side hidden-print main_menu mt-3">
                    <div class="menu_section">
                        <h3>General</h3>
                        <ul class="nav side-menu">
                            <li>
                                <a href="{{ route('admin.applications.index') }}">
                                    <i class="fas fa-file-lines"></i> 出願申込管理
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="top_nav admin-top-nav-wrap">
            <div class="nav_menu">
                <nav class="nav navbar-nav admin-top-nav-inner d-flex flex-row flex-nowrap align-items-center justify-content-between w-100 px-2">
                    <div class="d-flex align-items-center">
                        <a id="menu_toggle" class="nav-link py-1 px-2 mb-0 d-flex align-items-center" href="javascript:;" aria-label="メニュー">
                            <i class="fas fa-bars"></i>
                        </a>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}" class="mb-0 admin-nav-logout-form">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary">ログアウト</button>
                    </form>
                </nav>
            </div>
        </div>

        <div class="right_col admin-right-col main_content" role="main">
            <div class="page-title border-0">
                @yield('content_header')
            </div>
            <div class="clearfix"></div>
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </div>

        <footer>
            <div class="pull-right">
                BrandGuard 管理画面
            </div>
            <div class="clearfix"></div>
        </footer>
    @else
        <div class="admin-login-wrap">
            <div class="admin-login-card-wrap">
                @yield('content')
            </div>
        </div>
    @endauth
    </div>
</div>
@stack('scripts')
</body>
</html>
