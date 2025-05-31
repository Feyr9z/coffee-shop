@props(['disabled' => false, 'type' => 'text'])

<input type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-coffee-500 dark:focus:border-coffee-600 focus:ring-coffee-500 dark:focus:ring-coffee-600 rounded-md shadow-sm']) !!}>
