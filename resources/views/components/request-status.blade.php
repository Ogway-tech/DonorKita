@props(['bloodRequest'])

@php
    $status = $bloodRequest->effective_status;

    $classes = match ($status) {
        'fulfilled' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'expired' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        default => 'bg-sky-50 text-sky-700 ring-sky-600/20',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ $bloodRequest->effective_status_label }}
</span>
