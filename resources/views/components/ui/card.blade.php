@props([
    'padding' => true,
    'shadow' => 'md',
    'border' => true,
    'hover' => false,
])

@php
$shadowClass = match ($shadow) {
    'sm' => 'shadow-sm',
    'lg' => 'shadow-xl',
    default => 'shadow-md',
};
@endphp

<div
    {{
        $attributes->class([
            'bg-white',
            'rounded-2xl',
            $shadowClass,
            'border border-gray-200' => $border,
            'p-6' => $padding,
            'transition-all duration-300' => $hover,
            'hover:-translate-y-1 hover:shadow-xl' => $hover,
        ])
    }}
>
    {{ $slot }}
</div>