@extends('layouts.admin')

@section('title', 'Edit Permintaan Darah')

@section('content')
    <div class="mx-auto max-w-4xl space-y-5">
        <div>
            <a href="{{ route('admin.blood-requests.show', $bloodRequest) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-red-600">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke detail permintaan
            </a>
            <h2 class="mt-3 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Edit Permintaan Darah</h2>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui data permintaan untuk pasien <span class="font-semibold text-slate-700">{{ $bloodRequest->patient_name }}</span>.
                Pemilik: <span class="font-semibold text-slate-700">{{ $bloodRequest->user?->name ?? '-' }}</span>.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-8">
            @if ($bloodRequest->effective_status === 'expired')
                <div class="mb-6 flex items-start gap-3 rounded-xl bg-amber-50 p-4 text-xs leading-relaxed text-amber-800">
                    <x-icon name="warning" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" />
                    <p>Permintaan ini sudah melewati batas waktu. Perpanjang batas waktu atau ubah status menjadi Terpenuhi bila donor sudah ditemukan.</p>
                </div>
            @endif

            @include('blood-requests._form', [
                'action' => route('admin.blood-requests.update', $bloodRequest),
                'method' => 'PUT',
                'cancelUrl' => route('admin.blood-requests.show', $bloodRequest),
                'submitLabel' => 'Perbarui Permintaan',
                'isEdit' => true,
            ])
        </div>
    </div>
@endsection
