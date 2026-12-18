@extends('layouts.app')

@section('title', 'Edit Profil Pendonor — DonorKita')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        <a href="{{ route('donors.index') }}#profil-pendonor-saya" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-red-600">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Kembali ke daftar pendonor
        </a>

        <div class="mt-4">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-600">Perbarui Profil</p>
            <h1 class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Edit Profil Pendonor</h1>
            <p class="mt-1.5 text-sm text-slate-500">
                Perbarui golongan darah, kontak, kota, atau status ketersediaan Anda untuk mendonor.
            </p>
        </div>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-8">
            @include('donors._form', [
                'action' => route('donors.update', $donor),
                'method' => 'PUT',
                'cancelUrl' => route('donors.index'),
                'submitLabel' => 'Perbarui Profil Pendonor',
                'isEdit' => true,
            ])
        </div>
    </div>
@endsection
