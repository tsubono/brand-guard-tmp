@props(['type' => 'button', 'variant' => 'default', 'disabled' => false])

@php
$classes = [
    'default' => 'px-6 py-2.5 bg-slate-200 text-slate-700 font-medium rounded-lg hover:bg-slate-300 transition-all',
    'primary' => 'px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg shadow-md hover:bg-blue-700 transition-all',
    'secondary' => 'px-6 py-2.5 bg-gray-600 text-white font-medium rounded-lg shadow-md hover:bg-gray-700 transition-all',
    'danger' => 'px-6 py-2.5 bg-red-500 text-white font-medium rounded-lg shadow-md hover:bg-red-600 transition-all',
    'disabled' => 'px-6 py-2.5 bg-slate-300 text-slate-500 font-medium rounded-lg cursor-not-allowed opacity-60',
];
$class = $disabled ? $classes['disabled'] : ($classes[$variant] ?? $classes['default']);
@endphp

<button type="{{ $type }}" @disabled($disabled) {{ $attributes->merge(['class' => $class]) }}>
    {{ $slot }}
</button>
