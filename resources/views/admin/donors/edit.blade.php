@extends('layouts.admin')

@section('title', 'Edit Data Pendonor')

@section('content')
    <div class="mx-auto max-w-4xl space-y-5">
        <div>
            <a href="{{ route('admin.donors.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-red-600">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke kelola pendonor
            </a>
            <h2 class="mt-3 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Edit Data Pendonor</h2>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui profil pendonor milik <span class="font-semibold text-slate-700">{{ $donor->user?->name ?? 'pengguna' }}</span>
                ({{ $donor->user?->email ?? '-' }}).
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-8">
            <div class="mb-6 flex flex-col gap-4 rounded-xl bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <x-blood-badge :type="$donor->blood_type" :rhesus="$donor->rhesus" size="md" />
                    <div>
                        <p class="text-sm font-bold text-slate-900">{{ $donor->user?->name ?? 'Pengguna' }}</p>
                        <p class="text-xs text-slate-500">{{ $donor->user?->email ?? '-' }}</p>
                    </div>
                </div>
                <p class="text-xs text-slate-500">
                    Terdaftar {{ $donor->created_at?->format('d/m/Y H:i') ?? '-' }}
                </p>
            </div>

            @include('donors._form', [
                'action' => route('admin.donors.update', $donor),
                'method' => 'PUT',
                'cancelUrl' => route('admin.donors.index'),
                'submitLabel' => 'Simpan Perubahan',
                'isEdit' => true,
            ])
        </div>
    </div>
@endsection
