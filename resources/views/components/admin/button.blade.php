@props(['type' => 'button', 'variant' => 'primary'])

@php
$classes = match ($variant) {
    'primary' => 'bg-coffee-600 text-white hover:bg-coffee-700 focus-visible:outline-coffee-600',
    'secondary' => 'bg-white text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50',
    'danger' => 'bg-red-600 text-white hover:bg-red-700 focus-visible:outline-red-600',
    default => 'bg-coffee-600 text-white hover:bg-coffee-700 focus-visible:outline-coffee-600'
};
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'rounded-md px-3 py-2 text-sm font-semibold shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 ' . $classes]) }}>
    {{ $slot }}
</button>
