<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            出願申し込み
        </h2>
    </x-slot>

    <div class="pt-6 sm:pt-8 pb-28 md:pb-8">
        <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 md:px-0 min-w-0">
            <form action="{{ route('application.confirm') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="bg-white shadow-md p-4 sm:p-6 rounded-xl md:p-8 border border-gray-200 min-w-0">
                    <div class="hidden lg:flex justify-between items-center min-w-0">
                        <div class="items-center flex min-w-0">
                            <div class="font-bold items-center gap-x-3 flex min-w-0">
                                <h1 class="text-xl sm:text-2xl text-gray-900 break-words">商標登録までの全体の流れ</h1>
                                <div class="text-sm font-normal hidden md:block"></div>
                            </div>
                        </div>
                    </div>
                    <div class="hidden lg:block bg-gray-200 h-0.5 w-full my-6"></div>
                    <div class="flex flex-col gap-8 lg:flex-row lg:items-stretch min-w-0">
                        <div class="w-full min-w-0 flex-1">
                            {{-- スマホ: アコーディオン（開閉で縦長を抑制） --}}
                            <details class="lg:hidden application-flow-acc rounded-xl border border-slate-200 bg-slate-50/80 overflow-hidden shadow-sm">
                                <summary class="application-flow-acc-summary flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3.5 text-left hover:bg-slate-100/90 transition-colors">
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-lg font-bold text-gray-900 leading-snug">商標登録までの全体の流れ</span>
                                        <span class="mt-1 block text-xs font-normal text-slate-500">タップして詳細を表示・非表示</span>
                                    </span>
                                    <span class="flow-acc-chevron shrink-0 text-slate-500 text-3xl leading-none font-material_symbols_outlined select-none" aria-hidden="true">expand_more</span>
                                </summary>
                                <div class="space-y-0 border-t border-slate-200 bg-white px-3 py-4 font-arial">
                                {{-- 1. 弁理士へ… → 最短数分 → 出願費用（いずれも全幅） --}}
                                <div class="flex flex-col gap-2 w-full min-w-0">
                                    <div class="text-white text-sm font-semibold bg-blue-700 text-center py-2.5 rounded-lg px-2 leading-snug w-full">弁理士へ出願依頼の申込</div>
                                    <div class="text-slate-700 text-xs font-semibold bg-blue-100 text-center py-2 rounded-lg px-1 w-full">最短数分</div>
                                    <div class="w-full flex items-center justify-center gap-2 border border-gray-400 px-3 py-2.5 rounded-lg border-solid bg-gray-50 min-h-[44px]">
                                        <span class="text-xl leading-none shrink-0 font-material_symbols_outlined text-gray-600">payment</span>
                                        <span class="text-xs font-semibold text-gray-700 text-center leading-snug">お支払い (出願費用)</span>
                                    </div>
                                </div>
                                <div class="flex justify-center py-2 text-slate-400 text-xl leading-none select-none" aria-hidden="true">↓</div>

                                {{-- 2. 出願準備〜出願 --}}
                                <div class="flex flex-col gap-2">
                                    <div class="text-slate-700 text-sm font-semibold bg-slate-200 text-center py-2.5 rounded-lg px-2 leading-snug">出願準備〜出願</div>
                                    <div class="text-slate-700 text-xs font-semibold bg-gray-100 text-center py-2 rounded-lg px-1">最短1-2営業日</div>
                                </div>
                                <div class="flex justify-center py-2 text-slate-400 text-xl leading-none select-none" aria-hidden="true">↓</div>

                                {{-- 3. 審査 --}}
                                <div class="flex flex-col gap-2">
                                    <div class="text-slate-700 text-sm font-semibold bg-slate-200 text-center py-2.5 rounded-lg px-2">審査</div>
                                    <div class="text-slate-700 text-xs font-semibold bg-gray-200 text-center py-2 rounded-lg px-1">おおよそ半年〜1年</div>
                                </div>
                                <div class="flex justify-center py-2 text-slate-400 text-xl leading-none select-none" aria-hidden="true">↓</div>

                                {{-- 4. 登録 → 約1週間 → 登録費用（いずれも全幅） --}}
                                <div class="flex flex-col gap-2 w-full min-w-0">
                                    <div class="text-slate-700 text-sm font-semibold bg-slate-200 text-center py-2.5 rounded-lg px-2 w-full">登録</div>
                                    <div class="text-slate-700 text-xs font-semibold bg-gray-300 text-center py-2 rounded-lg px-1 w-full">約1週間</div>
                                    <div class="w-full flex items-center justify-center gap-2 border border-gray-400 px-3 py-2.5 rounded-lg border-solid bg-gray-50 min-h-[44px]">
                                        <span class="text-xl leading-none shrink-0 font-material_symbols_outlined text-gray-600">payment</span>
                                        <span class="text-xs font-semibold text-gray-700 text-center leading-snug">お支払い (登録費用)</span>
                                    </div>
                                </div>
                                <div class="flex justify-center py-2 text-slate-400 text-xl leading-none select-none" aria-hidden="true">↓</div>

                                {{-- 5. 有効期間 --}}
                                <div class="flex flex-col gap-2">
                                    <div class="text-slate-700 text-sm font-semibold bg-slate-200 text-center py-2.5 rounded-lg px-2">有効期間</div>
                                    <div class="text-slate-700 text-xs font-semibold bg-gray-100 text-center py-2 rounded-lg px-1">5/10年間有効</div>
                                </div>
                                </div>
                            </details>

                            {{-- PC: 従来どおり（矢印ピル・4列グリッド・支払い図） --}}
                            <div class="hidden lg:block text-sm font-semibold w-full font-arial">
                                <div class="flex after:clear-both after:block after:h-0">
                                    <div class="relative text-white items-center bg-blue-700 flex h-[36px] justify-center text-center w-[220px] mr-2.5 pl-2.5 rounded-r-full shadow-md before:text-white before:block before:text-sm before:font-semibold before:pointer-events-auto before:absolute before:text-center before:visible before:border-l-white before:border-l-[10px] before:border-r-transparent before:border-y-transparent before:border-y-[18px] before:border-solid before:left-0 before:top-0 ">
                                        <span class="block text-left font-medium">弁理士へ出願依頼の申込</span>
                                    </div>
                                    <div class="relative text-slate-600 items-center bg-slate-200 flex h-[36px] justify-center text-center w-[220px] mr-2.5 pl-2.5 rounded-r-full before:text-slate-600 before:block before:text-sm before:font-semibold before:pointer-events-auto before:absolute before:text-center before:visible before:border-l-white before:border-l-[10px] before:border-r-transparent before:border-y-transparent before:border-y-[18px] before:border-solid before:left-0 before:top-0 ">
                                        <span class="block text-left font-medium">出願準備〜出願</span>
                                    </div>
                                    <div class="relative text-slate-600 items-center bg-slate-200 flex h-[36px] justify-center text-center w-[220px] mr-2.5 pl-2.5 rounded-r-full before:text-slate-600 before:block before:text-sm before:font-semibold before:pointer-events-auto before:absolute before:text-center before:visible before:border-l-white before:border-l-[10px] before:border-r-transparent before:border-y-transparent before:border-y-[18px] before:border-solid before:left-0 before:top-0 ">
                                        <span class="block text-left font-medium">審査</span>
                                    </div>
                                    <div class="relative text-slate-600 items-center bg-slate-200 flex h-[36px] justify-center text-center w-[220px] mr-2.5 pl-2.5 rounded-r-full before:text-slate-600 before:block before:text-sm before:font-semibold before:pointer-events-auto before:absolute before:text-center before:visible before:border-l-white before:border-l-[10px] before:border-r-transparent before:border-y-transparent before:border-y-[18px] before:border-solid before:left-0 before:top-0 ">
                                        <span class="block text-left font-medium">登録</span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-4 gap-2 mt-3 w-full">
                                    <div class="text-slate-700 text-xs font-semibold bg-blue-100 text-center py-2 rounded-lg px-1">最短数分</div>
                                    <div class="text-slate-700 text-xs font-semibold bg-gray-100 text-center py-2 rounded-lg px-1">最短1-2営業日</div>
                                    <div class="text-slate-700 text-xs font-semibold bg-gray-200 text-center py-2 rounded-lg px-1">おおよそ半年〜1年</div>
                                    <div class="text-slate-700 text-xs font-semibold bg-gray-300 text-center py-2 rounded-lg px-1">約1週間</div>
                                </div>
                                <div class="mt-1 overflow-x-auto">
                                    <div class="min-w-[720px]">
                                        <div class="flex mt-1">
                                            <div class="w-3/12">
                                                <div class="flex justify-end mr-[-40px]">
                                                    <div>
                                                        <div class="relative bg-white border-b-gray-500 border-t-gray-500 h-[9px] w-[11px] border-x-transparent border-l border-r before:bg-white before:border-l-gray-400 before:border-t-gray-400 before:bottom-[-5px] before:block before:h-2.5 before:pointer-events-auto before:absolute before:rotate-[43.999997deg] before:visible before:w-2.5 before:border before:border-r-transparent before:border-b-transparent before:border-solid before:scale-x-[1.015426915708856] before:scale-y-[0.9541892199830229] before:left-[76px]"></div>
                                                        <div class="items-center inline-flex border border-gray-400 px-2 py-1 rounded-lg border-solid bg-gray-50 max-w-full">
                                                            <span class="text-2xl block shrink-0 font-material_symbols_outlined text-gray-600">payment</span>
                                                            <span class="text-xs font-semibold block ml-1 text-gray-700 break-words">お支払い (出願費用)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="w-3/12"></div>
                                            <div class="w-3/12">
                                                <div class="flex justify-end mr-[-152px]">
                                                    <div>
                                                        <div class="relative bg-white border-b-gray-500 border-t-gray-500 h-[9px] w-[11px] border-x-transparent border-l border-r before:bg-white before:border-l-gray-400 before:border-t-gray-400 before:bottom-[-5px] before:block before:h-2.5 before:pointer-events-auto before:absolute before:rotate-[43.999997deg] before:visible before:w-2.5 before:border before:border-r-transparent before:border-b-transparent before:border-solid before:scale-x-[1.015426915708856] before:scale-y-[0.9541892199830229] before:left-[76px]"></div>
                                                        <div class="items-center inline-flex border border-gray-400 px-2 py-1 rounded-lg border-solid bg-gray-50 max-w-full">
                                                            <span class="text-2xl block shrink-0 font-material_symbols_outlined text-gray-600">payment</span>
                                                            <span class="text-xs font-semibold block ml-1 text-gray-700 break-words">お支払い (登録費用)</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="w-3/12"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="hidden lg:block w-px shrink-0 border-r border-dashed border-gray-400 self-stretch min-h-[3.5rem] mx-1"></div>
                        <div class="hidden lg:block w-[174px] shrink-0 min-w-0">
                            <div class="text-sm font-semibold w-full font-arial">
                                <div class="flex after:clear-both after:block after:h-0">
                                    <div class="relative text-slate-600 items-center bg-slate-200 flex h-[36px] justify-center text-center w-[220px] mr-2.5 pl-2.5 rounded-r-full before:text-slate-600 before:block before:text-sm before:font-semibold before:pointer-events-auto before:absolute before:text-center before:visible before:border-l-white before:border-l-[10px] before:border-r-transparent before:border-y-transparent before:border-y-[18px] before:border-solid before:left-0 before:top-0 ">
                                        <span class="block text-left font-medium">有効期間</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex mt-3">
                                <div class="text-slate-700 text-xs w-full py-2 break-words">5/10年間有効</div>
                            </div>
                            <div class="flex mt-1">
                                <div class="w-full"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-[10px] mt-[30px] min-w-0">
                    <div class="min-w-0 flex-1 md:min-w-0">
                        <div class="bg-white shadow-md p-4 sm:p-6 rounded-xl md:p-8 border border-gray-200 min-w-0">
                            <div class="items-start gap-x-3 flex min-w-0">
                                <div class="text-white font-bold items-center bg-gray-900 flex shrink-0 h-8 justify-center text-center w-8 rounded-full">
                                    1
                                </div>
                                <div class="min-w-0">
                                    <h1 class="font-bold text-lg sm:text-xl text-gray-900 break-words">登録したい商標情報を入力してください</h1>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-2 border-gray-200 mt-6 border-b border-solid">
                                <button type="button" id="tab-text" data-tab="text" class="tab-btn text-blue-700 font-semibold tracking-wide border-blue-700 px-3 py-2 border-b-2 border-solid bg-blue-50 rounded-t-lg transition-colors">
                                    文字商標
                                </button>
                                <button type="button" id="tab-logo" data-tab="logo" class="tab-btn text-slate-500 font-semibold tracking-wide px-3 py-2 border-b-2 border-solid border-transparent hover:text-blue-700 transition-colors">
                                    ロゴ商標
                                </button>
                            </div>
                            <div id="panel-text" class="tab-panel mt-6">
                                <div class="gap-x-4 block grid-cols-none grid-rows-none md:grid md:grid-cols-2">
                                    <div>
                                        <x-form.input-label for="word_text">商標</x-form.input-label>
                                        <x-form.input type="text" id="word_text" name="word_text" placeholder="(例) BrandGuard" />
                                    </div>
                                    <div class="mt-4 md:mt-0">
                                        <x-form.input-label for="word_text_kana">よみがな</x-form.input-label>
                                        <x-form.input type="text" id="word_text_kana" name="word_text_kana" placeholder="(例) ぶらんどがーど" />
                                    </div>
                                </div>
                            </div>
                            <div id="panel-logo" class="tab-panel mt-6 hidden">
                                <div class="space-y-6">
                                    <div>
                                        <div class="text-sm font-medium text-slate-700 mb-2">画像アップロード</div>
                                        <div id="logo-dropzone" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-500 hover:bg-blue-50/50 transition-all cursor-pointer">
                                            <input type="file" name="image" accept="image/*" class="hidden" id="logo-image-input">
                                            <p class="text-slate-600 text-sm">ドラッグ＆ドロップで画像をアップロード、または<span class="text-blue-600 font-medium">クリックして選択</span></p>
                                            <div id="logo-preview" class="mt-3 hidden"><img src="" alt="Preview" class="max-h-32 mx-auto rounded-lg border border-gray-200"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-slate-700 mb-2">ロゴ内の文字</div>
                                        <div class="flex flex-wrap gap-4 sm:gap-6">
                                            <label class="flex items-center cursor-pointer">
                                                <input type="radio" name="is_word_exists" value="1" class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                                                <span class="ml-2 text-slate-700">あり</span>
                                            </label>
                                            <label class="flex items-center cursor-pointer">
                                                <input type="radio" name="is_word_exists" value="0" checked class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                                                <span class="ml-2 text-slate-700">なし</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <x-form.input-label for="image_text">文字</x-form.input-label>
                                        <x-form.input type="text" id="image_text" name="image_text" placeholder="ロゴ内の文字を入力" />
                                    </div>
                                    <div>
                                        <x-form.input-label for="image_text_kana">よみがな</x-form.input-label>
                                        <x-form.input type="text" id="image_text_kana" name="image_text_kana" placeholder="よみがなを入力" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white shadow-md mt-6 p-4 sm:p-6 rounded-xl md:p-8 border border-gray-200 min-w-0">
                            <div class="items-start flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between min-w-0">
                                <div class="flex min-w-0 gap-3">
                                    <div class="text-white font-bold items-center bg-gray-900 flex shrink-0 h-8 justify-center text-center w-8 rounded-full">
                                        2
                                    </div>
                                    <div class="font-bold text-lg sm:text-xl text-gray-900 break-words min-w-0">登録区分（カテゴリ）を選んでください</div>
                                </div>
                            </div>
                            <div>
                                <div class="bg-gray-50 my-0 p-5 rounded-xl md:my-6 border border-gray-200">
                                    <form method="get" action="{{ route('application.index') }}" class="search-class-form">
                                        <div class="flex flex-col gap-2 sm:flex-row sm:justify-between sm:items-start min-w-0">
                                            <div class="font-medium text-slate-700 mb-0 sm:mb-3 min-w-0 break-words">商標登録したい区分を検索できます</div>
                                            <a href="{{ route('application.index') }}" class="text-gray-500 bg-transparent hidden text-center p-0 hover:text-gray-800 transition-colors md:block shrink-0">クリア</a>
                                        </div>
                                        <div class="items-center block justify-between md:flex">
                                            <div class="relative items-center block basis-[0%] grow w-full rounded-xl md:flex">
                                                <div class="relative">
                                                    <select name="type" class="appearance-none h-12 outline-none text-start w-full border-2 border-gray-200 mr-2.5 p-3 rounded-xl focus:border-blue-500 transition-all md:w-[180px]">
                                                        <option value="all" {{ old('type', request('type')) === 'all' ? 'selected' : '' }}>商品・サービス</option>
                                                        <option value="{{ \App\Enums\TrademarkClassType::Goods->value }}" {{ old('type', request('type')) === \App\Enums\TrademarkClassType::Goods->value ? 'selected' : '' }}>商品</option>
                                                        <option value="{{ \App\Enums\TrademarkClassType::Services->value }}" {{ old('type', request('type')) === \App\Enums\TrademarkClassType::Services->value ? 'selected' : '' }}>サービス</option>
                                                    </select>
                                                </div>
                                                <div class="relative w-full mt-1 md:mt-0">
                                                    <input type="text" name="keyword" value="{{ old('keyword', request('keyword')) }}" placeholder="化粧品 教室 カフェ"
                                                           class="basis-[0%] grow h-12 outline-none w-full border-2 border-gray-200 p-4 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all"/>
                                                </div>
                                            </div>
                                            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 mt-2 md:mt-0 min-w-0">
                                                <a href="{{ route('application.index') }}" class="text-gray-500 bg-transparent block text-center w-full sm:w-auto p-2 hover:text-gray-800 transition-colors md:hidden">クリア</a>
                                                <button type="submit" class="text-white bg-blue-700 font-medium block h-12 text-center w-full sm:w-[200px] md:w-auto px-6 py-3 rounded-full shadow-md hover:bg-blue-800 transition-all md:ml-3">検索</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="text-slate-600 font-semibold ml-4 my-5 md:ml-0">選択中の区分数: <span class="text-blue-700 font-bold selected-count">0</span></div>
                                <div class="classes-list">
                                    @forelse($trademarkClasses ?? [] as $class)
                                        <div class="class-accordion bg-white border-2 border-gray-200 mb-3 rounded-xl hover:border-blue-500 hover:shadow-md transition-all duration-200" data-class-id="{{ $class->id }}">
                                            <button type="button" class="accordion-trigger items-center flex w-full pt-5 px-5 pb-5 text-left">
                                                <div class="basis-[0%] grow">
                                                    <div class="text-slate-800 font-bold mb-2 text-base">第{{ $class->order }}類: {{ $class->name }}</div>
                                                    <div class="text-slate-600 text-sm leading-5">{{ $class->description }}</div>
                                                </div>
                                                <div class="text-blue-700 w-10 transition-transform duration-300 accordion-chevron">
                                                    <span class="text-2xl inline-block text-center text-nowrap w-full font-material_symbols_outlined">expand_more</span>
                                                </div>
                                            </button>
                                            <div class="accordion-content hidden px-5 pb-5">
                                                <div class="border-t border-gray-100 pt-4">
                                                    @foreach($class->products as $product)
                                                        <label class="flex items-start gap-3 mb-3 cursor-pointer hover:bg-blue-50 p-3 rounded-lg transition-colors">
                                                            <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" class="product-checkbox mt-1 w-5 h-5 accent-blue-600 cursor-pointer rounded" {{ in_array($product->id, old('product_ids', [])) ? 'checked' : '' }}/>
                                                            <span class="text-sm text-slate-700">{{ $product->name }}</span>
                                                        </label>
                                                    @endforeach
                                                    @if($class->products->isEmpty())
                                                        <p class="text-slate-500 text-sm py-2">この区分に登録されている商品はありません。</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="bg-white border-2 border-gray-200 p-6 rounded-xl text-slate-600 text-center">
                                            検索条件に一致する区分がありません。条件を変えて検索してください。
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="hidden md:block w-full md:w-1/2 min-w-0">
                        <div class="bg-white shadow-md p-6 rounded-xl md:p-8 border border-gray-200 min-w-0">
                            <div class="items-start gap-x-3 flex">
                                <div class="text-white font-bold items-center bg-gray-900 flex shrink-0 h-8 justify-center text-center w-8 rounded-full">
                                    3
                                </div>
                                <div class="min-w-0">
                                    <h1 class="font-bold text-lg sm:text-xl text-gray-900 break-words">申し込み確認</h1>
                                </div>
                            </div>
                            <div class="mt-[20px]">
                                <x-ui.primary-button type="submit" class="js-confirm-application-submit" id="confirm-application-button" disabled>申し込み確認に進む</x-ui.primary-button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- スマホのみ：画面下固定で申し込み確認（カード3は非表示のため） --}}
                <div
                    class="fixed bottom-0 left-0 right-0 z-50 md:hidden border-t border-gray-200 bg-white/95 backdrop-blur-sm shadow-[0_-4px_24px_rgba(15,23,42,0.08)] px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))]"
                    role="region"
                    aria-label="申し込み確認"
                >
                    <x-ui.primary-button type="submit" class="js-confirm-application-submit !py-3.5" id="confirm-application-button-mobile" disabled>申し込み確認に進む</x-ui.primary-button>
                </div>
            </form>
        </div>
    </div>

    <script>
(function() {
    var tabText = document.getElementById('tab-text');
    var tabLogo = document.getElementById('tab-logo');
    var panelText = document.getElementById('panel-text');
    var panelLogo = document.getElementById('panel-logo');

    function setActiveTab(tab) {
        if (tab === 'text') {
            tabText.classList.add('text-blue-700', 'border-blue-700', 'bg-blue-50');
            tabText.classList.remove('text-slate-500', 'border-transparent');
            tabLogo.classList.remove('text-blue-700', 'border-blue-700', 'bg-blue-50');
            tabLogo.classList.add('text-slate-500', 'border-transparent');
            panelText.classList.remove('hidden');
            panelLogo.classList.add('hidden');
        } else {
            tabLogo.classList.add('text-blue-700', 'border-blue-700', 'bg-blue-50');
            tabLogo.classList.remove('text-slate-500', 'border-transparent');
            tabText.classList.remove('text-blue-700', 'border-blue-700', 'bg-blue-50');
            tabText.classList.add('text-slate-500', 'border-transparent');
            panelLogo.classList.remove('hidden');
            panelText.classList.add('hidden');
        }
    }

    tabText.addEventListener('click', function() { setActiveTab('text'); });
    tabLogo.addEventListener('click', function() { setActiveTab('logo'); });

    var dropzone = document.getElementById('logo-dropzone');
    var fileInput = document.getElementById('logo-image-input');
    var preview = document.getElementById('logo-preview');

    dropzone.addEventListener('click', function() { fileInput.click(); });
    dropzone.addEventListener('dragover', function(e) { e.preventDefault(); dropzone.classList.add('border-blue-500', 'bg-blue-50'); });
    dropzone.addEventListener('dragleave', function(e) { e.preventDefault(); dropzone.classList.remove('border-blue-500', 'bg-blue-50'); });
    dropzone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropzone.classList.remove('border-blue-500', 'bg-blue-50');
        if (e.dataTransfer.files.length) { fileInput.files = e.dataTransfer.files; showPreview(e.dataTransfer.files[0]); }
    });
    fileInput.addEventListener('change', function() { if (this.files.length) showPreview(this.files[0]); });

    function showPreview(file) {
        if (!file.type.startsWith('image/')) return;
        var reader = new FileReader();
        reader.onload = function(e) { preview.querySelector('img').src = e.target.result; preview.classList.remove('hidden'); };
        reader.readAsDataURL(file);
    }

    function getCheckedProducts() {
        return document.querySelectorAll('.product-checkbox:checked');
    }

    function updateSelectedCount() {
        var checked = getCheckedProducts();
        var classIds = new Set();
        checked.forEach(function(cb) {
            var accordion = cb.closest('.class-accordion');
            if (accordion) classIds.add(accordion.getAttribute('data-class-id'));
        });
        var el = document.querySelector('.selected-count');
        if (el) el.textContent = classIds.size;
        return classIds.size;
    }

    function isTrademarkInputReady() {
        var wordText = document.getElementById('word_text');
        var imageText = document.getElementById('image_text');
        var hasWordTrademark = !!(wordText && wordText.value.trim() !== '');
        var hasLogoTrademark = !!(fileInput && fileInput.files && fileInput.files.length > 0)
            && !!(imageText && imageText.value.trim() !== '');
        return hasWordTrademark || hasLogoTrademark;
    }

    function updateConfirmButtonState() {
        var confirmButtons = document.querySelectorAll('.js-confirm-application-submit');
        if (!confirmButtons.length) return;
        var selectedClassCount = updateSelectedCount();
        var canSubmit = isTrademarkInputReady() && selectedClassCount > 0;
        confirmButtons.forEach(function(btn) {
            btn.disabled = !canSubmit;
        });
    }
    document.addEventListener('click', function(e) {
        if (e.target.closest('.accordion-trigger')) {
            var btn = e.target.closest('.accordion-trigger');
            var wrap = btn.closest('.class-accordion');
            var content = wrap ? wrap.querySelector('.accordion-content') : null;
            var chevron = wrap ? wrap.querySelector('.accordion-chevron') : null;
            if (content) {
                content.classList.toggle('hidden');
                if (chevron) chevron.classList.toggle('rotate-180', !content.classList.contains('hidden'));
            }
        }
    });
    document.addEventListener('change', function(e) {
        if (e.target.matches('.product-checkbox') || e.target.matches('#logo-image-input')) {
            updateConfirmButtonState();
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target.matches('#word_text') || e.target.matches('#image_text')) {
            updateConfirmButtonState();
        }
    });

    updateConfirmButtonState();
})();
    </script>
</x-app-layout>
