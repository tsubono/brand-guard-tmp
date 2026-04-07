@props(['href' => '#'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'text-sm font-medium text-blue-600 hover:text-blue-800 transition-colors']) }}>
    {{ $slot }}
</a>
