<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>BrandGuard</title>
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
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'BrandGuard') }}</title>
        @include('partials.favicon')

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="text-slate-900 text-base font-normal bg-gray-100 min-h-screen font-ui_sans_serif">
        <div class="min-h-screen bg-gray-100 flex flex-col">
            <x-nav></x-nav>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 min-w-0">
                        <div class="min-w-0 break-words">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endisset

            <!-- Page Content（子要素の min-width による横はみ出しを抑制） -->
            <main class="flex-1 min-w-0 w-full overflow-x-clip">
                {{ $slot }}
            </main>

            <x-footer></x-footer>
        </div>
        <script>
          function toggleAccordion(button) {
            const accordionItem = button.parentElement;
            const content = accordionItem.querySelector('.accordion-content');
            const icon = button.querySelector('.font-material_symbols_outlined').parentElement;

            content.classList.toggle('hidden');

            if (content.classList.contains('hidden')) {
              icon.style.transform = 'rotate(0deg)';
            } else {
              icon.style.transform = 'rotate(180deg)';
            }
          }

          function updateClassBorder(classContainer) {
            const checkboxes = classContainer.querySelectorAll('input[type="checkbox"]');
            const hasChecked = Array.from(checkboxes).some(cb => cb.checked);

            if (hasChecked) {
              classContainer.classList.remove('border-gray-200');
              classContainer.classList.add('border-blue-600', 'border-4', 'shadow-lg');
            } else {
              classContainer.classList.remove('border-blue-600', 'border-4', 'shadow-lg');
              classContainer.classList.add('border-gray-200');
            }

            updateSelectedCount();
          }

          function updateSelectedCount() {
            const allCheckboxes = document.querySelectorAll('input[type="checkbox"]');
            const checkedCount = Array.from(allCheckboxes).filter(cb => cb.checked).length;
            const countElement = document.querySelector('.selected-count');
            if (countElement) {
              countElement.textContent = checkedCount;
            }
          }

          document.addEventListener('DOMContentLoaded', function() {
            const allCheckboxes = document.querySelectorAll('input[type="checkbox"]');

            allCheckboxes.forEach(checkbox => {
              checkbox.addEventListener('change', function() {
                const classContainer = this.closest('.bg-white.border-2');
                if (classContainer) {
                  updateClassBorder(classContainer);
                }
              });
            });
          });

          function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            const menuButton = document.getElementById('mobile-menu-button');
            if (!mobileMenu || !menuButton) return;
            const icon = menuButton.querySelector('span');

            if (mobileMenu.classList.contains('hidden')) {
              mobileMenu.classList.remove('hidden');
              if (icon) icon.textContent = 'close';
              menuButton.setAttribute('aria-expanded', 'true');
            } else {
              mobileMenu.classList.add('hidden');
              if (icon) icon.textContent = 'menu';
              menuButton.setAttribute('aria-expanded', 'false');
            }
          }
        </script>
    </body>
</html>
