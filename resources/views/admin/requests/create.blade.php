@extends('layouts.admin')

@section('title', 'Tambah Permintaan Darah')

@section('content')
    <div class="mx-auto max-w-4xl space-y-5">
        <div>
            <a href="{{ route('admin.blood-requests.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-red-600">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke kelola permintaan
            </a>
            <h2 class="mt-3 text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Tambah Permintaan Darah</h2>
            <p class="mt-1 text-sm text-slate-500">Buat permintaan darah baru. Permintaan akan tercatat atas nama akun admin yang sedang login.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-8">
            <div class="mb-6 flex items-start gap-3 rounded-xl bg-sky-50 p-4 text-xs leading-relaxed text-sky-800">
                <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-sky-600" />
                <p>Permintaan baru otomatis berstatus <span class="font-bold">Dibutuhkan</span>. Setelah disimpan, Anda dapat mengelola statusnya dari halaman detail.</p>
            </div>

            @include('blood-requests._form', [
                'action' => route('admin.blood-requests.store'),
                'method' => 'POST',
                'cancelUrl' => route('admin.blood-requests.index'),
                'submitLabel' => 'Simpan Permintaan',
                'isEdit' => false,
            ])
        </div>
    </div>
@endsection
