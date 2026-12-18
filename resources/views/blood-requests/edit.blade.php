@extends('layouts.app')

@section('title', 'Edit Permintaan Darah — DonorKita')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        <a href="{{ route('blood-requests.show', $bloodRequest) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-red-600">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Kembali ke detail permintaan
        </a>

        <div class="mt-4">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-600">Perbarui Data</p>
            <h1 class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Edit Permintaan Darah</h1>
            <p class="mt-1.5 text-sm text-slate-500">Perbarui informasi permintaan untuk pasien <span class="font-semibold text-slate-700">{{ $bloodRequest->patient_name }}</span>.</p>
        </div>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-8">
            @if ($bloodRequest->effective_status === 'expired')
                <div class="mb-6 flex items-start gap-3 rounded-xl bg-amber-50 p-4 text-xs leading-relaxed text-amber-800">
                    <x-icon name="warning" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" />
                    <p>Permintaan ini sudah melewati batas waktu. Perpanjang batas waktu atau ubah status bila donor sudah ditemukan.</p>
                </div>
            @endif

            @include('blood-requests._form', [
                'action' => route('blood-requests.update', $bloodRequest),
                'method' => 'PUT',
                'cancelUrl' => route('blood-requests.show', $bloodRequest),
                'submitLabel' => 'Perbarui Permintaan',
                'isEdit' => true,
            ])
        </div>
    </div>
@endsection
