@props(['type' => 'success', 'title' => ''])

@php
$styles = [
    'success' => [
        'wrap' => 'bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg',
        'icon' => 'check_circle',
        'icon_class' => 'text-blue-600',
        'title_class' => 'text-blue-800 font-semibold',
        'text_class' => 'text-blue-700 text-sm',
    ],
    'danger' => [
        'wrap' => 'bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg',
        'icon' => 'error',
        'icon_class' => 'text-red-600',
        'title_class' => 'text-red-800 font-semibold',
        'text_class' => 'text-red-700 text-sm',
    ],
];
$s = $styles[$type] ?? $styles['success'];
@endphp

<div {{ $attributes->merge(['class' => $s['wrap']]) }}>
    <div class="flex items-center">
        <span class="text-2xl font-material_icons {{ $s['icon_class'] }} mr-3">{{ $s['icon'] }}</span>
        <div>
            @if($title)
                <p class="{{ $s['title_class'] }}">{{ $title }}</p>
            @endif
            <div class="{{ $s['text_class'] }}">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
