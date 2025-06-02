@props(['disabled' => false])

<textarea {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-[#C8A27A] focus:ring-[#C8A27A] rounded-md shadow-sm']) !!}></textarea>
