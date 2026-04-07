@props(['type' => 'button'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'px-6 py-2.5 bg-gray-600 text-white font-medium rounded-lg shadow-md hover:bg-gray-700 transition-all']) }}>
    {{ $slot }}
</button>
