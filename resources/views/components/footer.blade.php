<footer class="text-white bg-gray-900 pt-12 pb-10 px-4 sm:px-6 md:pb-12 md:px-8 mt-auto">
    <div class="w-full max-w-[900px] mx-auto min-w-0">
        <div class="block md:flex">
            <div class="basis-auto grow-0 mb-6 md:basis-[0%] md:grow md:mb-0"><p class="text-blue-500 font-bold mb-3">
                    Service</p>
                <div class=""><a href="{{ route('application.index') }}" class="text-sm block mb-2 hover:text-blue-400 transition-colors">出願申し込み</a>
                </div>
            </div>
            <div class="basis-auto grow-0 mb-6 md:basis-[0%] md:grow md:mb-0">
                <a href="{{ url('/') }}" class="inline-block mt-10 mb-2 md:mt-0">
                    <img src="{{ asset('logo.svg') }}" alt="{{ config('app.name', 'BrandGuard') }}" class="h-12 w-auto max-w-[200px] object-contain object-left" width="200" height="48" decoding="async"/>
                </a>
            </div>
        </div>
        <p class="text-slate-400 text-sm leading-[21px] text-center mt-10 md:mt-20"> Copyright 2026 brandguard Inc. Allrights Reserved. </p>
    </div>
</footer>
