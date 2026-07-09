@props([
    'src' => null,
    'name' => '',
    'size' => 'lg',
])

@php
$sizes = [
    'sm' => 'w-10 h-10 text-sm',
    'md' => 'w-12 h-12 text-base',
    'lg' => 'w-16 h-16 text-xl',
    'xl' => 'w-20 h-20 text-2xl',
];

$initial = mb_substr(trim($name), 0, 1);
@endphp

@if($src)
    <img
        src="{{ $src }}"
        alt="{{ $name }}"
        class="rounded-full object-cover {{ $sizes[$size] }}"
    >
@else
    <div
        class="rounded-full bg-blue-600 text-white font-bold flex items-center justify-center {{ $sizes[$size] }}"
    >
        {{ strtoupper($initial) }}
    </div>
@endif