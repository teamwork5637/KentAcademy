@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
$variants = [
    'primary' => 'bg-blue-600 hover:bg-blue-700 text-white',
    'secondary' => 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50',
    'success' => 'bg-emerald-600 hover:bg-emerald-700 text-white',
    'danger' => 'bg-red-600 hover:bg-red-700 text-white',
    'ghost' => 'bg-transparent hover:bg-gray-100 text-gray-700',
];

$sizes = [
    'sm' => 'h-9 px-3 text-sm',
    'md' => 'h-11 px-4 text-sm',
    'lg' => 'h-12 px-6 text-base',
];
@endphp

<button
    type="{{ $type }}"
    {{
        $attributes->class([
            'inline-flex items-center justify-center gap-2 rounded-xl font-medium transition-all duration-200',
            $variants[$variant] ?? $variants['primary'],
            $sizes[$size] ?? $sizes['md'],
        ])
    }}
>
    {{ $slot }}
</button>