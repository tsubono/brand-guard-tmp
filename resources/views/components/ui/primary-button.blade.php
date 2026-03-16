@props(['type' => 'submit'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'w-full bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-semibold py-3 rounded-xl shadow-md hover:shadow-lg hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 transition-all']) }}>
    {{ $slot }}
</button>
