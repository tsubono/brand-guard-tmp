<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BrandGuard') }}</title>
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
<body class="bg-gray-100 min-h-screen font-ui_sans_serif">
<x-nav />

<div class="min-h-[calc(100vh-88px)] flex items-center justify-center p-4">
<div class="w-full max-w-md min-w-0">
    <!-- Logo/Site Title -->
    <div class="text-center mb-8">
        <a href="{{ url('/') }}" class="inline-block">
            <img src="{{ asset('logo.svg') }}" alt="{{ config('app.name', 'BrandGuard') }}" class="h-10 w-auto max-h-12 mx-auto object-contain" width="180" height="40" decoding="async" />
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white/90 backdrop-blur-sm shadow-2xl rounded-2xl p-5 sm:p-8 min-w-0">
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
