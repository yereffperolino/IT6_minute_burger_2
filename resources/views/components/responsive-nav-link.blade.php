@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-red-600 text-start text-base font-black text-red-700 bg-yellow-50 focus:outline-none focus:text-red-800 focus:bg-yellow-100 focus:border-red-700 transition duration-150 ease-in-out uppercase italic'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-bold text-gray-600 hover:text-red-600 hover:bg-gray-50 hover:border-yellow-400 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out uppercase italic';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>