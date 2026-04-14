@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center px-6 py-3 bg-blue-50 text-blue-700 border-r-4 border-blue-700 font-medium'
            : 'flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>