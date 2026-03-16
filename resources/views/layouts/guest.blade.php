<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BrandGuard') }}</title>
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
                'sans-serif',
                'Apple Color Emoji',
                'Segoe UI Emoji',
                'Segoe UI Symbol',
                'Noto Color Emoji'
              ],
              avenir: [
                'Avenir',
                'Helvetica',
                'Arial',
                'sans-serif'
              ],
              material_symbols_outlined: [
                'Material Symbols Outlined'
              ],
              arial: [
                'Arial'
              ],
              material_icons: [
                'Material Icons'
              ],
              apple_system: [
                '-apple-system',
                'BlinkMacSystemFont',
                'Helvetica Neue',
                'Segoe UI',
                'Roboto',
                'system-ui',
                'sans-serif'
              ]
            }
          }
        }
      };
    </script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
          rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen font-ui_sans_serif flex items-center justify-center p-4">
<div class="w-full max-w-md">
    <!-- Logo/Site Title -->
    <div class="text-center mb-8">
        <!-- TODO: ロゴ -->
{{--        <img src="https://c.animaapp.com/mmg06e45ShyqHB/assets/logo_black-ChI3HNR6.svg" alt="Cotobox"--}}
{{--             class="h-10 w-auto mx-auto mb-4"/>--}}
{{--        <h1 class="text-2xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">--}}
{{--            商標登録サービス「BrandGuard」--}}
{{--        </h1>--}}
    </div>

    <!-- Form Card -->
    <div class="bg-white/90 backdrop-blur-sm shadow-2xl rounded-2xl p-8">
        {{ $slot }}
    </div>


    <!-- Back to Home -->
    <div class="text-center mt-6">
        <a href="/" class="text-sm text-slate-600 hover:text-purple-600 transition-colors">
            ← TOPに戻る
        </a>
    </div>
</div>
</body>
</html>
