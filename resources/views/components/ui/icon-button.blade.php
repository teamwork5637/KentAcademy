@props([
    'variant' => 'secondary',
])

@php
$variants = [
    'primary' => 'bg-blue-600 text-white hover:bg-blue-700',
    'secondary' => 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-100',
    'danger' => 'bg-red-600 text-white hover:bg-red-700',
];
@endphp

<button
    {{
        $attributes->class([
            'w-11 h-11 rounded-xl flex items-center justify-center transition-all duration-200',
            $variants[$variant] ?? $variants['secondary'],
        ])
    }}
>
    {{ $slot }}
</button>