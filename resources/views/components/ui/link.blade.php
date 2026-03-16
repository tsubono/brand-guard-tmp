@props(['href' => '#'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'text-sm text-purple-600 hover:text-pink-600 transition-colors font-medium']) }}>
    {{ $slot }}
</a>
