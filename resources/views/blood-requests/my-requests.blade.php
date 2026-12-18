@extends('layouts.app')

@section('title', 'Permintaan Saya — DonorKita')

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-600">Kelola Permintaan Anda</p>
                <h1 class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Permintaan Saya</h1>
                <p class="mt-1.5 text-sm text-slate-500">
                    Daftar permintaan darah yang Anda buat. Anda dapat mengubah data, memperbarui status, atau menghapusnya.
                </p>
            </div>
            <a href="{{ route('blood-requests.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Permintaan
            </a>
        </div>

        @if ($requests->total() > 0)
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-500">
                    Menampilkan <span class="font-semibold text-slate-700">{{ $requests->firstItem() }}&ndash;{{ $requests->lastItem() }}</span>
                    dari <span class="font-semibold text-slate-700">{{ $requests->total() }}</span> permintaan milik Anda
                </p>
                <a href="{{ route('blood-requests.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-red-600 transition hover:text-red-700">
                    <x-icon name="search" class="h-4 w-4" />
                    Jelajahi Semua Permintaan
                </a>
            </div>

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($requests as $bloodRequest)
                    @php
                        $isExpired = $bloodRequest->effective_status === 'expired';
                    @endphp

                    <article class="flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-red-200 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <x-blood-badge :type="$bloodRequest->blood_type" :rhesus="$bloodRequest->rhesus" />
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-900">{{ $bloodRequest->patient_name }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">Permintaan #{{ $bloodRequest->id }}</p>
                                </div>
                            </div>
                            <x-request-status :bloodRequest="$bloodRequest" />
                        </div>

                        <div class="mt-4 space-y-2 text-sm text-slate-600">
                            <p class="flex items-start gap-2 font-bold text-slate-900">
                                <x-icon name="building" class="mt-0.5 h-4 w-4 shrink-0 text-red-500" />
                                <span>{{ $bloodRequest->hospital_name }}</span>
                            </p>
                            <p class="flex items-center gap-2">
                                <x-icon name="droplet" class="h-4 w-4 shrink-0 text-slate-400" />
                                <span>Membutuhkan <span class="font-semibold text-slate-800">{{ $bloodRequest->bags_needed }} kantong</span></span>
                            </p>
                            <p class="flex items-start gap-2">
                                <x-icon name="calendar" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                                <span>
                                    Batas waktu
                                    <span @class(['font-semibold', 'text-red-600' => $isExpired, 'text-slate-800' => ! $isExpired])>{{ $bloodRequest->deadlineLabel() }}</span>
                                </span>
                            </p>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            <x-urgency-badge :urgency="$bloodRequest->urgency" />
                            @if ($bloodRequest->status === \App\Models\BloodRequest::STATUS_FULFILLED)
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                                    <x-icon name="check" class="h-3.5 w-3.5" />
                                    Sudah terpenuhi
                                </span>
                            @elseif ($isExpired)
                                <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                                    <x-icon name="clock" class="h-3.5 w-3.5" />
                                    Melewati batas waktu
                                </span>
                            @endif
                        </div>

                        <!-- Aksi -->
                        <div class="mt-5 space-y-3 border-t border-slate-100 pt-4">
                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('blood-requests.show', $bloodRequest) }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-red-600 px-3 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-red-700">
                                    <x-icon name="search" class="h-3.5 w-3.5" />
                                    Detail
                                </a>
                                <a href="{{ route('blood-requests.edit', $bloodRequest) }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                                    <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    Edit
                                </a>
                            </div>

                            <form method="POST" action="{{ route('blood-requests.status', $bloodRequest) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="status-{{ $bloodRequest->id }}" class="sr-only">Status permintaan {{ $bloodRequest->patient_name }}</label>
                                <select id="status-{{ $bloodRequest->id }}" name="status" class="block min-w-0 flex-1 rounded-xl border border-slate-300 bg-white py-2 pl-3 pr-8 text-xs font-semibold text-slate-700 shadow-xs focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                                    <option value="{{ \App\Models\BloodRequest::STATUS_NEEDED }}" @selected($bloodRequest->status === \App\Models\BloodRequest::STATUS_NEEDED)>Dibutuhkan</option>
                                    <option value="{{ \App\Models\BloodRequest::STATUS_FULFILLED }}" @selected($bloodRequest->status === \App\Models\BloodRequest::STATUS_FULFILLED)>Terpenuhi</option>
                                </select>
                                <button type="submit" class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl bg-slate-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-slate-800">
                                    <x-icon name="refresh" class="h-3.5 w-3.5" />
                                    Ubah Status
                                </button>
                            </form>

                            <form method="POST" action="{{ route('blood-requests.destroy', $bloodRequest) }}" data-confirm="Yakin ingin menghapus permintaan darah untuk {{ $bloodRequest->patient_name }}? Tindakan ini tidak dapat dibatalkan.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                    Hapus Permintaan
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($requests->hasPages())
                <div class="pt-2">
                    {{ $requests->links() }}
                </div>
            @endif
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                    <x-icon name="clipboard" class="h-7 w-7" />
                </div>
                <h2 class="mt-4 text-base font-bold text-slate-800">Belum ada permintaan darah</h2>
                <p class="mx-auto mt-1.5 max-w-md text-sm text-slate-500">
                    Anda belum membuat permintaan darah. Buat permintaan pertama Anda agar dapat ditemukan oleh para pendonor.
                </p>
                <a href="{{ route('blood-requests.create') }}" class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Permintaan
                </a>
            </div>
        @endif
    </div>
@endsection
