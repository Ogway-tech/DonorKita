@extends('layouts.app')

@section('title', 'Tambah Permintaan Darah — DonorKita')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        <a href="{{ route('blood-requests.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-red-600">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Kembali ke daftar permintaan
        </a>

        <div class="mt-4">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-600">Permintaan Baru</p>
            <h1 class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Tambah Permintaan Darah</h1>
            <p class="mt-1.5 text-sm text-slate-500">Lengkapi data berikut agar pendonor dapat menemukan dan menghubungi Anda.</p>
        </div>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-8">
            <div class="mb-6 flex items-start gap-3 rounded-xl bg-red-50 p-4 text-xs leading-relaxed text-red-800">
                <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-red-600" />
                <p>Permintaan baru otomatis tercatat atas nama akun <span class="font-bold">{{ auth()->user()->name }}</span> dan berstatus <span class="font-bold">Dibutuhkan</span>. Kontak Anda hanya terlihat oleh pengguna yang sudah login.</p>
            </div>

            @include('blood-requests._form', [
                'action' => route('blood-requests.store'),
                'method' => 'POST',
                'cancelUrl' => route('blood-requests.index'),
                'submitLabel' => 'Simpan Permintaan',
                'isEdit' => false,
            ])
        </div>
    </div>
@endsection
