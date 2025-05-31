@props(['active'])

@php
$classes = ($active ?? false)
            ? 'bg-gray-50 dark:bg-gray-800 text-coffee-600 dark:text-coffee-400 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold'
            : 'text-gray-700 dark:text-gray-300 hover:text-coffee-600 dark:hover:text-coffee-400 hover:bg-gray-50 dark:hover:bg-gray-800 group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
