<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>コンポーネント一覧 - Cotobox</title>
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
</head>
<body class="text-slate-900 text-base font-normal bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen font-ui_sans_serif">

<!-- Header -->
<header class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 w-full py-3 shadow-lg">
    <div class="items-center flex justify-between max-w-[900px] mx-auto px-6">
        <span class="text-white text-sm font-medium tracking-wide">Online Trademark Registration Service "Cotobox"</span>
        <div class="items-center gap-x-6 hidden md:flex">
            <a href="https://support.cotobox.com/" class="text-white items-center gap-x-1 flex hover:text-pink-200 transition-colors">
                <img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/icon-1.svg" alt="Icon" class="h-4 w-4" />
                <span class="text-sm font-medium">FAQ</span>
            </a>
            <div class="items-center gap-x-3 flex">
                <button class="text-white text-sm bg-transparent font-medium border px-5 py-1.5 rounded-full border-white hover:bg-white hover:text-purple-600 transition-all">Login</button>
                <button class="text-purple-600 text-sm bg-white font-medium px-5 py-1.5 rounded-full hover:bg-pink-100 transition-all">Sign Up</button>
            </div>
        </div>
    </div>
</header>

<!-- Navigation -->
<nav class="sticky bg-white/80 backdrop-blur-md shadow-lg w-full z-50 top-0">
    <div class="items-center flex justify-between max-w-[900px] mx-auto p-6">
        <a href="/" class="block">
            <img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/logo_black-ChI3HNR6.svg" alt="Cotobox" class="h-8 w-auto" />
        </a>
        <!-- Desktop Menu -->
        <div class="items-center gap-x-8 hidden md:flex">
            <a href="/app/search" class="text-sm font-medium hover:text-purple-600 transition-colors">Search &amp; Apply</a>
            <a href="/#price-simulation" class="text-sm font-medium hover:text-purple-600 transition-colors">Pricing</a>
            <a href="/#cases" class="text-sm font-medium hover:text-purple-600 transition-colors">Case Studies</a>
            <a href="/primer/" class="text-sm font-medium hover:text-purple-600 transition-colors">Trademark Guide</a>
            <div class="items-start gap-x-2 flex">
                <div class="items-center flex py-0.5">
                    <img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/icon-2.svg" alt="Icon" class="h-5 w-5" />
                </div>
                <div class="gap-x-1 flex flex-col">
                    <a href="tel://0120-959-551" class="text-purple-600 text-xl font-bold tracking-wide"> 0120-959-551 </a>
                    <span class="text-xs text-slate-600">Weekdays 10:00-18:00</span>
                </div>
            </div>
        </div>
        <!-- Mobile Hamburger Button -->
        <button id="mobile-menu-button" class="md:hidden text-purple-600 p-2" onclick="toggleMobileMenu()">
            <span class="text-3xl font-material_icons">menu</span>
        </button>
    </div>
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-purple-200">
        <div class="flex flex-col max-w-[900px] mx-auto px-6 py-4 space-y-4">
            <a href="/app/search" class="text-sm font-medium hover:text-purple-600 transition-colors py-2">Search &amp; Apply</a>
            <a href="/#price-simulation" class="text-sm font-medium hover:text-purple-600 transition-colors py-2">Pricing</a>
            <a href="/#cases" class="text-sm font-medium hover:text-purple-600 transition-colors py-2">Case Studies</a>
            <a href="/primer/" class="text-sm font-medium hover:text-purple-600 transition-colors py-2">Trademark Guide</a>
            <div class="items-start gap-x-2 flex py-2 border-t border-purple-100 mt-2 pt-4">
                <div class="items-center flex py-0.5">
                    <img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/icon-2.svg" alt="Icon" class="h-5 w-5" />
                </div>
                <div class="gap-x-1 flex flex-col">
                    <a href="tel://0120-959-551" class="text-purple-600 text-xl font-bold tracking-wide"> 0120-959-551 </a>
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
        <h1 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">コンポーネント一覧</h1>
        <p class="text-slate-600 mt-2">各種UIコンポーネントのサンプル集</p>
    </div>

    <!-- Alerts Section -->
    <div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8 mb-8">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">アラート</h2>

        <!-- Success Alert -->
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4 rounded-r-lg">
            <div class="flex items-center">
                <span class="text-green-600 text-2xl font-material_icons mr-3">check_circle</span>
                <div>
                    <p class="text-green-800 font-semibold">成功しました！</p>
                    <p class="text-green-700 text-sm">操作が正常に完了しました。</p>
                </div>
            </div>
        </div>

        <!-- Danger Alert -->
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
            <div class="flex items-center">
                <span class="text-red-600 text-2xl font-material_icons mr-3">error</span>
                <div>
                    <p class="text-red-800 font-semibold">エラーが発生しました</p>
                    <p class="text-red-700 text-sm">入力内容を確認してください。</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Buttons Section -->
    <div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8 mb-8">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">ボタン</h2>

        <div class="flex flex-wrap gap-4">
            <!-- Default Button -->
            <button class="px-6 py-2.5 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition-all">
                Default
            </button>

            <!-- Primary Button -->
            <button class="px-6 py-2.5 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium rounded-lg shadow-md hover:shadow-lg hover:from-purple-600 hover:to-pink-600 transition-all">
                Primary
            </button>

            <!-- Secondary Button -->
            <button class="px-6 py-2.5 bg-indigo-500 text-white font-medium rounded-lg shadow-md hover:bg-indigo-600 transition-all">
                Secondary
            </button>

            <!-- Danger Button -->
            <button class="px-6 py-2.5 bg-red-500 text-white font-medium rounded-lg shadow-md hover:bg-red-600 transition-all">
                Danger
            </button>

            <!-- Disabled Button -->
            <button class="px-6 py-2.5 bg-slate-300 text-slate-500 font-medium rounded-lg cursor-not-allowed opacity-60" disabled>
                Disabled
            </button>
        </div>
    </div>

    <!-- Form Section -->
    <div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8 mb-8">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">入力フォーム</h2>

        <form class="space-y-6">
            <!-- Text Input -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">テキスト入力</label>
                <input type="text" placeholder="名前を入力してください" class="w-full h-12 border-2 border-purple-200 p-4 rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all" />
            </div>

            <!-- Select -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">セレクトボックス</label>
                <div class="relative">
                    <select class="appearance-none w-full h-12 border-2 border-purple-200 p-3 rounded-xl focus:border-purple-500 outline-none transition-all">
                        <option>オプション1</option>
                        <option>オプション2</option>
                        <option>オプション3</option>
                    </select>
                    <span class="absolute text-purple-600 text-2xl block pointer-events-none right-4 top-3 font-material_symbols_outlined">expand_more</span>
                </div>
            </div>

            <!-- Checkboxes -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-3">チェックボックス</label>
                <div class="space-y-2">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" class="w-5 h-5 text-purple-600 border-purple-300 rounded focus:ring-purple-500" />
                        <span class="ml-3 text-slate-700">オプション1</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" class="w-5 h-5 text-purple-600 border-purple-300 rounded focus:ring-purple-500" />
                        <span class="ml-3 text-slate-700">オプション2</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" class="w-5 h-5 text-purple-600 border-purple-300 rounded focus:ring-purple-500" />
                        <span class="ml-3 text-slate-700">オプション3</span>
                    </label>
                </div>
            </div>

            <!-- Radio Buttons -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-3">ラジオボタン</label>
                <div class="space-y-2">
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" name="radio-group" class="w-5 h-5 text-purple-600 border-purple-300 focus:ring-purple-500" />
                        <span class="ml-3 text-slate-700">選択肢A</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" name="radio-group" class="w-5 h-5 text-purple-600 border-purple-300 focus:ring-purple-500" />
                        <span class="ml-3 text-slate-700">選択肢B</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" name="radio-group" class="w-5 h-5 text-purple-600 border-purple-300 focus:ring-purple-500" />
                        <span class="ml-3 text-slate-700">選択肢C</span>
                    </label>
                </div>
            </div>

            <!-- Textarea -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">テキストエリア</label>
                <textarea rows="4" placeholder="詳細を入力してください" class="w-full border-2 border-purple-200 p-4 rounded-xl focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all resize-none"></textarea>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium rounded-full shadow-md hover:shadow-lg hover:from-purple-600 hover:to-pink-600 transition-all">
                    送信する
                </button>
            </div>
        </form>
    </div>

    <!-- Table Section -->
    <div class="bg-white/90 backdrop-blur-sm shadow-xl p-6 rounded-2xl md:p-8 mb-8">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">データ一覧</h2>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                <tr class="bg-gradient-to-r from-indigo-100 to-purple-100">
                    <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">ID</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">名前</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">ステータス</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">日付</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-slate-700">操作</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                <tr class="hover:bg-purple-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-slate-700">001</td>
                    <td class="px-6 py-4 text-sm text-slate-700">商標A</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">承認済み</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-700">2026-03-01</td>
                    <td class="px-6 py-4">
                        <button class="text-purple-600 hover:text-purple-800 text-sm font-medium">詳細</button>
                    </td>
                </tr>
                <tr class="hover:bg-purple-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-slate-700">002</td>
                    <td class="px-6 py-4 text-sm text-slate-700">商標B</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-semibold rounded-full">審査中</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-700">2026-03-05</td>
                    <td class="px-6 py-4">
                        <button class="text-purple-600 hover:text-purple-800 text-sm font-medium">詳細</button>
                    </td>
                </tr>
                <tr class="hover:bg-purple-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-slate-700">003</td>
                    <td class="px-6 py-4 text-sm text-slate-700">商標C</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">却下</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-700">2026-03-08</td>
                    <td class="px-6 py-4">
                        <button class="text-purple-600 hover:text-purple-800 text-sm font-medium">詳細</button>
                    </td>
                </tr>
                <tr class="hover:bg-purple-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-slate-700">004</td>
                    <td class="px-6 py-4 text-sm text-slate-700">商標D</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">申請中</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-700">2026-03-09</td>
                    <td class="px-6 py-4">
                        <button class="text-purple-600 hover:text-purple-800 text-sm font-medium">詳細</button>
                    </td>
                </tr>
                <tr class="hover:bg-purple-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-slate-700">005</td>
                    <td class="px-6 py-4 text-sm text-slate-700">商標E</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">承認済み</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-700">2026-02-28</td>
                    <td class="px-6 py-4">
                        <button class="text-purple-600 hover:text-purple-800 text-sm font-medium">詳細</button>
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
            <button class="px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium rounded-lg shadow-md">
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

        <button onclick="openModal()" class="px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium rounded-lg shadow-md hover:shadow-lg hover:from-purple-600 hover:to-pink-600 transition-all">
            モーダルを開く
        </button>
    </div>

</div>

<!-- Modal -->
<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 relative">
        <button onclick="closeModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 transition-colors">
            <span class="text-2xl font-material_icons">close</span>
        </button>

        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-gradient-to-br from-purple-100 to-pink-100 mb-4">
                <span class="text-3xl text-purple-600 font-material_icons">info</span>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 mb-2">モーダルタイトル</h3>
            <p class="text-slate-600 mb-6">
                これはモーダルウィンドウのサンプルです。ユーザーに重要な情報を表示したり、確認を求めたりする際に使用します。
            </p>

            <div class="flex gap-3 justify-center">
                <button onclick="closeModal()" class="px-6 py-2.5 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition-all">
                    キャンセル
                </button>
                <button onclick="closeModal()" class="px-6 py-2.5 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-medium rounded-lg shadow-md hover:shadow-lg hover:from-purple-600 hover:to-pink-600 transition-all">
                    確認
                </button>
            </div>
        </div>
    </div>
</div>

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

  function openModal() {
    document.getElementById('modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    document.getElementById('modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
  }

  // Close modal when clicking outside
  document.getElementById('modal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeModal();
    }
  });
</script>
</body>
</html>
