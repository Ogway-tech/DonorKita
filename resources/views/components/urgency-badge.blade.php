@props(['urgency'])

@if ($urgency === \App\Models\BloodRequest::URGENCY_URGENT)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20']) }}>
        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-red-600"></span>
        Mendesak
    </span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-500/20']) }}>
        <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
        Normal
    </span>
@endif
