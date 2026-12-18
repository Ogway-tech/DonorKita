@props(['type', 'rhesus', 'size' => 'md'])

@php
    $sizes = [
        'sm' => 'h-11 w-11 text-base',
        'md' => 'h-14 w-14 text-lg',
        'lg' => 'h-20 w-20 text-2xl',
        'xl' => 'h-24 w-24 text-3xl',
    ];
    $sizeClasses = $sizes[$size] ?? $sizes['md'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center justify-center rounded-2xl bg-red-600 font-extrabold tracking-tight text-white shadow-sm ring-4 ring-red-50 {$sizeClasses}"]) }}>
    {{ $type }}{{ $rhesus }}
</span>
