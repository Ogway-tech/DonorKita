@extends('layouts.app')

@section('title', 'Daftar Sebagai Pendonor — DonorKita')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        <a href="{{ route('donors.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-red-600">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Kembali ke daftar pendonor
        </a>

        <div class="mt-4">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-600">Profil Pendonor</p>
            <h1 class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Daftar Sebagai Pendonor</h1>
            <p class="mt-1.5 text-sm text-slate-500">
                Bagikan golongan darah dan ketersediaan Anda agar keluarga pasien dapat menghubungi Anda. Satu akun hanya memiliki satu profil pendonor.
            </p>
        </div>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-8">
            <div class="mb-6 flex items-start gap-3 rounded-xl bg-rose-50 p-4 text-xs leading-relaxed text-rose-800">
                <x-icon name="heart" class="mt-0.5 h-4 w-4 shrink-0 text-rose-600" />
                <p>Profil pendonor atas nama <span class="font-bold">{{ auth()->user()->name }}</span> akan tampil di daftar pendonor dan hanya dapat dilihat oleh pengguna yang sudah login.</p>
            </div>

            @include('donors._form', [
                'action' => route('donors.store'),
                'method' => 'POST',
                'cancelUrl' => route('donors.index'),
                'submitLabel' => 'Daftar Sebagai Pendonor',
                'isEdit' => false,
            ])
        </div>
    </div>
@endsection
