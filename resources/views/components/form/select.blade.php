@props(['disabled' => false])

<div class="relative">
    <select
        @disabled($disabled)
        style="-webkit-appearance:none;-moz-appearance:none;appearance:none;background-image:none;"
        {{ $attributes->merge([
            'class' => 'w-full h-12 border-2 border-gray-200 py-3 pl-3 pr-10 rounded-xl focus:border-blue-500 outline-none transition-all bg-white',
        ]) }}
    >
        {{ $slot }}
    </select>
    <span class="absolute text-blue-600 text-2xl pointer-events-none right-3 top-1/2 -translate-y-1/2 font-material_symbols_outlined leading-none select-none" aria-hidden="true">expand_more</span>
</div>
