<nav class="sticky bg-gray-900 shadow-md w-full z-50 top-0 border-b border-gray-200">
    <div class="items-center flex justify-between gap-2 sm:gap-4 max-w-[900px] mx-auto px-4 sm:px-6 py-3 min-w-0">
        <a href="{{ url('/') }}" class="flex items-center min-w-0 max-w-[58%] sm:max-w-[220px] font-semibold text-white">
            <img src="{{ asset('logo.svg') }}" alt="{{ config('app.name', 'BrandGuard') }}" class="w-full h-auto max-h-10 sm:max-h-12 object-contain object-left" width="160" height="32" decoding="async"/>
        </a>
        <div class="ms-auto items-center gap-x-8 hidden md:flex">
            <a href="{{ route('application.index') }}" class="text-sm font-medium text-white transition-colors">出願申し込み</a>
            @if(auth()->guard('web')->check() || auth()->guard('expert')->check())
                <a href="{{ route('mypage.applications.index') }}" class="text-sm font-medium text-white transition-colors">申し込み一覧</a>
            @endif
        </div>
        <div class="ms-[30px] items-center gap-x-2 hidden md:flex">
            @if(auth()->guard('web')->check() || auth()->guard('expert')->check())
                @if(auth()->guard('expert')->check())
                    <form method="POST" action="{{ route('expert.logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-900 text-sm bg-blue-500 font-medium px-5 py-1.5 rounded-full hover:bg-blue-400 transition-all">ログアウト</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-900 text-sm bg-blue-500 font-medium px-5 py-1.5 rounded-full hover:bg-blue-400 transition-all">ログアウト</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="text-white text-sm bg-transparent font-medium border px-5 py-1.5 rounded-full border-white hover:bg-white hover:text-gray-900 transition-all">ログイン</a>
                <a href="{{ route('register.email') }}" class="text-gray-900 text-sm bg-blue-500 font-medium px-5 py-1.5 rounded-full hover:bg-blue-400 transition-all">会員登録</a>
            @endif
        </div>
        <button id="mobile-menu-button" type="button" class="md:hidden text-white p-2 shrink-0 rounded-lg hover:bg-white/10" aria-controls="mobile-menu" aria-expanded="false" onclick="toggleMobileMenu()">
            <span class="text-3xl font-material_icons">menu</span>
        </button>
    </div>
    <div id="mobile-menu" class="hidden md:hidden bg-gray-900 border-t border-gray-200">
        <div class="flex flex-col max-w-[900px] mx-auto px-6 py-4 space-y-4">
            <a href="{{ route('application.index') }}" class="text-sm font-medium text-white transition-colors py-2">出願申し込み</a>
            @if(auth()->guard('web')->check() || auth()->guard('expert')->check())
                <a href="{{ route('mypage.applications.index') }}" class="text-sm font-medium text-white transition-colors py-2">申し込み一覧</a>
                @if(auth()->guard('expert')->check())
                    <form method="POST" action="{{ route('expert.logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left text-sm font-medium text-white transition-colors py-2">ログアウト</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left text-sm font-medium text-white transition-colors py-2">ログアウト</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="text-sm font-medium text-white transition-colors py-2">ログイン</a>
                <a href="{{ route('register.email') }}" class="text-sm font-medium text-white transition-colors py-2">会員登録</a>
            @endif
        </div>
    </div>
</nav>
