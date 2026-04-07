@props(['type' => 'button'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'px-6 py-2.5 bg-red-500 text-white font-medium rounded-lg shadow-md hover:bg-red-600 transition-all']) }}>
    {{ $slot }}
</button>
