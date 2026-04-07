@props(['type' => 'submit', 'disabled' => false])

<button type="{{ $type }}" @disabled($disabled) {{ $attributes->merge(['class' => 'w-full py-3 bg-blue-600 text-white font-medium rounded-lg shadow-md hover:bg-blue-700 transition-all disabled:opacity-60 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:text-slate-500 disabled:hover:bg-slate-300']) }}>
    {{ $slot }}
</button>
