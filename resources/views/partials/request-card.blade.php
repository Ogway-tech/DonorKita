@php
    $isAdminCard = $adminContext ?? false;
    $detailUrl = $isAdminCard
        ? route('admin.blood-requests.show', $bloodRequest)
        : route('blood-requests.show', $bloodRequest);
    $showOwnerName = $showOwner ?? true;
    $isExpired = $bloodRequest->effective_status === 'expired';
@endphp

<article class="flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-red-200 hover:shadow-md">
    <div class="flex items-start justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            <x-blood-badge :type="$bloodRequest->blood_type" :rhesus="$bloodRequest->rhesus" />
            <div class="min-w-0">
                <p class="truncate text-sm font-bold text-slate-900">{{ $bloodRequest->patient_name }}</p>
                @if ($showOwnerName && $bloodRequest->relationLoaded('user') && $bloodRequest->user)
                    <p class="mt-0.5 flex items-center gap-1 truncate text-xs text-slate-500">
                        <x-icon name="user" class="h-3.5 w-3.5 shrink-0" />
                        <span class="truncate">{{ $bloodRequest->user->name }}</span>
                    </p>
                @endif
            </div>
        </div>
        <x-request-status :bloodRequest="$bloodRequest" />
    </div>

    <h3 class="mt-4 flex items-start gap-2 text-sm font-bold leading-snug text-slate-900">
        <x-icon name="building" class="mt-0.5 h-4 w-4 shrink-0 text-red-500" />
        <span>{{ $bloodRequest->hospital_name }}</span>
    </h3>

    <dl class="mt-4 space-y-2.5 text-sm text-slate-600">
        <div class="flex items-center gap-2">
            <x-icon name="droplet" class="h-4 w-4 shrink-0 text-slate-400" />
            <dt class="sr-only">Jumlah kantong</dt>
            <dd>Membutuhkan <span class="font-semibold text-slate-800">{{ $bloodRequest->bags_needed }} kantong</span></dd>
        </div>
        <div class="flex items-start gap-2">
            <x-icon name="calendar" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
            <dt class="sr-only">Batas waktu</dt>
            <dd>
                Sebelum
                <span @class(['font-semibold', 'text-red-600' => $isExpired, 'text-slate-800' => ! $isExpired])>{{ $bloodRequest->deadlineLabel() }}</span>
            </dd>
        </div>
    </dl>

    <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
        <div class="flex flex-col gap-1.5">
            <x-urgency-badge :urgency="$bloodRequest->urgency" class="w-fit" />
        </div>
        <a href="{{ $detailUrl }}" class="inline-flex items-center gap-1.5 rounded-xl bg-red-600 px-3.5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-red-700">
            Detail
            <x-icon name="arrow-right" class="h-4 w-4" />
        </a>
    </div>
</article>
