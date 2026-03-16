@props(['label' => null, 'value' => null, 'checked' => false, 'disabled' => false])

<input @disabled($disabled) @checked($checked) type="checkbox" value="{{ $value }}"
        {{ $attributes->merge(['class' => 'w-4 h-4 text-purple-600 border-purple-300 rounded focus:ring-purple-500 focus:ring-2 cursor-pointer']) }}>
@if ($label)
<span class="ml-2 text-sm text-slate-700">{{ $label }}</span>
@endif
