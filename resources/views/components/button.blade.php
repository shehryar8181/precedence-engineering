@props([
    'variant' => 'solid',
])

@php
    $baseClasses = 'inline-flex items-center justify-center px-7 py-2 rounded-[30px] font-semibold cursor-pointer transition-all duration-300';

    $variantClasses = match ($variant) {
        'outline' => 'border border-white bg-transparent text-white hover:bg-white hover:text-black',
        default => 'bg-white text-black border border-transparent hover:bg-transparent hover:border-white hover:text-white',
    };
@endphp

<button
    {{ $attributes->merge([
        'class' => "{$baseClasses} {$variantClasses}",
    ]) }}
>
    {{ $slot }}
</button>