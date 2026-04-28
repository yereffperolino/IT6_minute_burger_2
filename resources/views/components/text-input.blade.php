@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'block w-full rounded-xl border-gray-300 shadow-sm focus:border-red-600 focus:ring-red-600 font-bold placeholder:text-gray-300 disabled:opacity-50 disabled:bg-gray-100']) !!}>