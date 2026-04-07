<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>コンポーネント一覧 - Cotobox</title>
  @include('partials.favicon')
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      content: [],
      theme: {
        extend: {
          fontFamily: {
            ui_sans_serif: [
              'ui-sans-serif',
              'system-ui',
              '-apple-system',
              'BlinkMacSystemFont',
              'Segoe UI',
              'Roboto',
              'Helvetica Neue',
              'Arial',
              'Noto Sans',
              'sans-serif'
            ],
            material_symbols_outlined: [
              'Material Symbols Outlined'
            ],
            material_icons: [
              'Material Icons'
            ]
          }
        }
      }
    };
  </script>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
</head>
<body class="text-slate-900 text-base font-normal bg-gray-100 min-h-screen font-ui_sans_serif">
  
  <!-- Header -->
  <header class="bg-blue-600 w-full py-3 shadow-lg">
    <div class="items-center flex justify-between max-w-[900px] mx-auto px-6">
      <span class="text-white text-sm font-medium tracking-wide">Online Trademark Registration Service "Cotobox"</span>
      <div class="items-center gap-x-6 hidden md:flex">
        <a href="https://support.cotobox.com/" class="text-white items-center gap-x-1 flex hover:text-pink-200 transition-colors">
          <img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/icon-1.svg" alt="Icon" class="h-4 w-4" />
          <span class="text-sm font-medium">FAQ</span>
        </a>
        <div class="items-center gap-x-3 flex">
          <button class="text-white text-sm bg-transparent font-medium border px-5 py-1.5 rounded-full border-white hover:bg-white hover:text-blue-600 transition-all">Login</button>
          <button class="text-blue-600 text-sm bg-white font-medium px-5 py-1.5 rounded-full hover:bg-blue-100 transition-all">Sign Up</button>
        </div>
      </div>
    </div>
  </header>

  <!-- Navigation -->
  <nav class="sticky bg-white/80 backdrop-blur-md shadow-lg w-full z-50 top-0">
    <div class="items-center flex justify-between max-w-[900px] mx-auto p-6">
      <a href="/" class="block">
        <img src="{{ asset('logo.svg') }}" alt="{{ config('app.name', 'BrandGuard') }}" class="h-8 w-auto max-h-10 object-contain" width="160" height="32" decoding="async" />
      </a>
      <!-- Desktop Menu -->
      <div class="items-center gap-x-8 hidden md:flex">
        <a href="/app/search" class="text-sm font-medium hover:text-blue-600 transition-colors">Search &amp; Apply</a>
        <a href="/#price-simulation" class="text-sm font-medium hover:text-blue-600 transition-colors">Pricing</a>
        <a href="/#cases" class="text-sm font-medium hover:text-blue-600 transition-colors">Case Studies</a>
        <a href="/primer/" class="text-sm font-medium hover:text-blue-600 transition-colors">Trademark Guide</a>
        <div class="items-start gap-x-2 flex">
          <div class="items-center flex py-0.5">
            <img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/icon-2.svg" alt="Icon" class="h-5 w-5" />
          </div>
          <div class="gap-x-1 flex flex-col">
            <a href="tel://0120-959-551" class="text-blue-600 text-xl font-bold tracking-wide"> 0120-959-551 </a>
            <span class="text-xs text-slate-600">Weekdays 10:00-18:00</span>
          </div>
        </div>
      </div>
      <!-- Mobile Hamburger Button -->
      <button id="mobile-menu-button" class="md:hidden text-blue-600 p-2" onclick="toggleMobileMenu()">
        <span class="text-3xl font-material_icons">menu</span>
      </button>
    </div>
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
      <div class="flex flex-col max-w-[900px] mx-auto px-6 py-4 space-y-4">
        <a href="/app/search" class="text-sm font-medium hover:text-blue-600 transition-colors py-2">Search &amp; Apply</a>
        <a href="/#price-simulation" class="text-sm font-medium hover:text-blue-600 transition-colors py-2">Pricing</a>
        <a href="/#cases" class="text-sm font-medium hover:text-blue-600 transition-colors py-2">Case Studies</a>
        <a href="/primer/" class="text-sm font-medium hover:text-blue-600 transition-colors py-2">Trademark Guide</a>
        <div class="items-start gap-x-2 flex py-2 border-t border-gray-100 mt-2 pt-4">
          <div class="items-center flex py-0.5">
            <img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/icon-2.svg" alt="Icon" class="h-5 w-5" />
          </div>
          <div class="gap-x-1 flex flex-col">
            <a href="tel://0120-959-551" class="text-blue-600 text-xl font-bold tracking-wide"> 0120-959-551 </a>
            <span class="text-xs text-slate-600">Weekdays 10:00-18:00</span>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="w-auto mx-0 px-4 py-8 md:w-[900px] md:mx-auto md:pt-12 md:pb-24 md:px-0">
    
    <!-- Page Title -->
    <div class="bg-white/90 backdrop-blur-sm shadow-2xl p-6 rounded-2xl md:p-8 mb-8">
      <h1 class="text-3xl font-bold text-blue-600">コンポーネント一覧</h1>
      <p class="text-slate-600 mt-2">各種UIコンポーネントのサンプル集</p>
    </div>

    <!-- Alerts Section -->
    <div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8 mb-8">
      <h2 class="text-2xl font-bold text-slate-800 mb-6">アラート</h2>
      
      <x-alert type="success" title="成功しました！" class="mb-4">
        操作が正常に完了しました。
      </x-alert>
      <x-alert type="danger" title="エラーが発生しました">
        入力内容を確認してください。
      </x-alert>
    </div>

    <!-- Buttons Section -->
    <div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8 mb-8">
      <h2 class="text-2xl font-bold text-slate-800 mb-6">ボタン</h2>
      
      <div class="flex flex-wrap gap-4">
        <x-ui.button type="button" variant="default">Default</x-ui.button>
        <x-ui.primary-button type="button">Primary</x-ui.primary-button>
        <x-ui.secondary-button type="button">Secondary</x-ui.secondary-button>
        <x-danger-button type="button">Danger</x-danger-button>
        <x-ui.primary-button type="button" :disabled="true">Disabled</x-ui.primary-button>
      </div>
    </div>

    <!-- Form Section -->
    <div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8 mb-8">
      <h2 class="text-2xl font-bold text-slate-800 mb-6">入力フォーム</h2>
      
      <form class="space-y-6">
        <div>
          <x-form.input-label for="demo-name">テキスト入力</x-form.input-label>
          <x-form.input id="demo-name" type="text" name="name" placeholder="名前を入力してください" />
        </div>

        <div>
          <x-form.input-label for="demo-select">セレクトボックス</x-form.input-label>
          <x-form.select id="demo-select" name="select">
            <option>オプション1</option>
            <option>オプション2</option>
            <option>オプション3</option>
          </x-form.select>
        </div>

        <div>
          <x-form.input-label class="mb-3">チェックボックス</x-form.input-label>
          <div class="space-y-2">
            <x-form.checkbox name="opt[]" value="1" label="オプション1" />
            <x-form.checkbox name="opt[]" value="2" label="オプション2" />
            <x-form.checkbox name="opt[]" value="3" label="オプション3" />
          </div>
        </div>

        <div>
          <x-form.input-label class="mb-3">ラジオボタン</x-form.input-label>
          <div class="space-y-2">
            <x-form.radio name="radio-group" value="A" label="選択肢A" />
            <x-form.radio name="radio-group" value="B" label="選択肢B" />
            <x-form.radio name="radio-group" value="C" label="選択肢C" />
          </div>
        </div>

        <div>
          <x-form.input-label for="demo-textarea">テキストエリア</x-form.input-label>
          <x-form.textarea id="demo-textarea" name="detail" rows="4" placeholder="詳細を入力してください"></x-form.textarea>
        </div>

        <div class="flex justify-end">
          <x-ui.primary-button type="submit" class="!px-8 !py-3 !rounded-full">送信する</x-ui.primary-button>
        </div>
      </form>
    </div>

    <!-- Table Section -->
    <div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8 mb-8">
      <h2 class="text-2xl font-bold text-slate-800 mb-6">データ一覧</h2>
      
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="bg-gray-100">
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">ID</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">名前</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">ステータス</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">日付</th>
              <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">操作</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 text-sm text-slate-700">001</td>
              <td class="px-6 py-4 text-sm text-slate-700">商標A</td>
              <td class="px-6 py-4">
                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">承認済み</span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-700">2026-03-01</td>
              <td class="px-6 py-4">
                <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">詳細</button>
              </td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 text-sm text-slate-700">002</td>
              <td class="px-6 py-4 text-sm text-slate-700">商標B</td>
              <td class="px-6 py-4">
                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-full">審査中</span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-700">2026-03-05</td>
              <td class="px-6 py-4">
                <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">詳細</button>
              </td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 text-sm text-slate-700">003</td>
              <td class="px-6 py-4 text-sm text-slate-700">商標C</td>
              <td class="px-6 py-4">
                <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">却下</span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-700">2026-03-08</td>
              <td class="px-6 py-4">
                <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">詳細</button>
              </td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 text-sm text-slate-700">004</td>
              <td class="px-6 py-4 text-sm text-slate-700">商標D</td>
              <td class="px-6 py-4">
                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">申請中</span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-700">2026-03-09</td>
              <td class="px-6 py-4">
                <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">詳細</button>
              </td>
            </tr>
            <tr class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 text-sm text-slate-700">005</td>
              <td class="px-6 py-4 text-sm text-slate-700">商標E</td>
              <td class="px-6 py-4">
                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">承認済み</span>
              </td>
              <td class="px-6 py-4 text-sm text-slate-700">2026-02-28</td>
              <td class="px-6 py-4">
                <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">詳細</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Pagination Section -->
    <div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8 mb-8">
      <h2 class="text-2xl font-bold text-slate-800 mb-6">ページネーション</h2>
      
      <div class="flex items-center justify-center gap-2">
        <button class="px-4 py-2 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition-all">
          <span class="font-material_icons">chevron_left</span>
        </button>
        <button class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg shadow-md">
          1
        </button>
        <button class="px-4 py-2 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition-all">
          2
        </button>
        <button class="px-4 py-2 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition-all">
          3
        </button>
        <button class="px-4 py-2 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition-all">
          4
        </button>
        <button class="px-4 py-2 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition-all">
          5
        </button>
        <button class="px-4 py-2 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition-all">
          <span class="font-material_icons">chevron_right</span>
        </button>
      </div>
    </div>

    <!-- Modal Section -->
    <div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8 mb-8">
      <h2 class="text-2xl font-bold text-slate-800 mb-6">モーダル</h2>
      
      <button type="button" @click="$dispatch('open-modal', 'demo')" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg shadow-md hover:bg-blue-700 transition-all">
        モーダルを開く
      </button>
    </div>

  </div>

  <x-modal name="demo" :show="false" maxWidth="md">
    <div class="text-center">
      <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-4">
        <span class="text-3xl text-blue-600 font-material_icons">info</span>
      </div>
      <h3 class="text-2xl font-bold text-slate-800 mb-2">モーダルタイトル</h3>
      <p class="text-slate-600 mb-6">
        これはモーダルウィンドウのサンプルです。ユーザーに重要な情報を表示したり、確認を求めたりする際に使用します。
      </p>
      <div class="flex gap-3 justify-center">
        <button type="button" @click="$dispatch('close-modal', 'demo')" class="px-6 py-2.5 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition-all">
          キャンセル
        </button>
        <button type="button" @click="$dispatch('close-modal', 'demo')" class="px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg shadow-md hover:bg-blue-700 transition-all">
          確認
        </button>
      </div>
    </div>
  </x-modal>

  <script>
    function toggleMobileMenu() {
      const mobileMenu = document.getElementById('mobile-menu');
      const menuButton = document.getElementById('mobile-menu-button');
      const icon = menuButton.querySelector('span');
      
      if (mobileMenu.classList.contains('hidden')) {
        mobileMenu.classList.remove('hidden');
        icon.textContent = 'close';
      } else {
        mobileMenu.classList.add('hidden');
        icon.textContent = 'menu';
      }
    }
  </script>
</body>
</html>
