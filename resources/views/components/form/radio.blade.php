@props(['name' => null, 'value' => null, 'checked' => false, 'disabled' => false, 'label' => null])

<label class="flex items-center cursor-pointer">
    <input @disabled($disabled) @checked($checked) type="radio" name="{{ $name }}" value="{{ $value }}"
        {{ $attributes->merge(['class' => 'w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500']) }}>
    @if ($label)
        <span class="ml-3 text-slate-700">{{ $label }}</span>
    @else
        <span class="ml-3 text-slate-700">{{ $slot }}</span>
    @endif
</label>
