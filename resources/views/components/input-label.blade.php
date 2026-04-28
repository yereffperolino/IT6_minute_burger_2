@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-black text-xs text-gray-600 uppercase tracking-wide']) }}>
    {{ $value ?? $slot }}
</label>