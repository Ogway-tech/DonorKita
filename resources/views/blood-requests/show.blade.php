@extends('layouts.app')

@section('title', $bloodRequest->patient_name.' — Permintaan Darah — DonorKita')

@section('content')
    @php
        $canManage = auth()->user()->isAdmin() || auth()->id() === $bloodRequest->user_id;
    @endphp

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        <a href="{{ route('blood-requests.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 transition hover:text-red-600">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Kembali ke daftar permintaan
        </a>

        <!-- Header kartu -->
        <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                <div class="flex items-start gap-4">
                    <x-blood-badge :type="$bloodRequest->blood_type" :rhesus="$bloodRequest->rhesus" size="lg" />
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-request-status :bloodRequest="$bloodRequest" />
                            <x-urgency-badge :urgency="$bloodRequest->urgency" />
                        </div>
                        <h1 class="mt-2.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">{{ $bloodRequest->patient_name }}</h1>
                        <p class="mt-1.5 flex items-center gap-1.5 text-sm text-slate-500">
                            <x-icon name="building" class="h-4 w-4 shrink-0 text-red-500" />
                            <span>{{ $bloodRequest->hospital_name }}</span>
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Dibuat {{ $bloodRequest->created_at?->format('d/m/Y H:i') }} WIB oleh {{ $bloodRequest->user?->name ?? '-' }}</p>
                    </div>
                </div>

                <div class="flex shrink-0 flex-wrap gap-2">
                    @if ($canManage)
                        <a href="{{ route('blood-requests.edit', $bloodRequest) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                            <x-icon name="pencil" class="h-4 w-4" />
                            Edit
                        </a>
                        <form method="POST" action="{{ route('blood-requests.destroy', $bloodRequest) }}" data-confirm="Yakin ingin menghapus permintaan darah untuk {{ $bloodRequest->patient_name }}? Tindakan ini tidak dapat dibatalkan.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100">
                                <x-icon name="trash" class="h-4 w-4" />
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                @include('blood-requests._details', ['bloodRequest' => $bloodRequest])
            </div>

            <div class="space-y-6">
                @include('blood-requests._contact', ['bloodRequest' => $bloodRequest])

                @if ($canManage)
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
                        <h2 class="text-base font-bold text-slate-900">Ubah Status Cepat</h2>
                        <p class="mt-1 text-xs text-slate-500">Tandai permintaan ini sudah terpenuhi atau masih dibutuhkan.</p>
                        <form method="POST" action="{{ route('blood-requests.status', $bloodRequest) }}" class="mt-4 space-y-3">
                            @csrf
                            @method('PATCH')
                            <label for="status" class="sr-only">Status permintaan</label>
                            <select id="status" name="status" class="block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3.5 pr-9 text-sm text-slate-900 shadow-xs focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                                <option value="needed" @selected($bloodRequest->status === 'needed')>Dibutuhkan</option>
                                <option value="fulfilled" @selected($bloodRequest->status === 'fulfilled')>Terpenuhi</option>
                            </select>
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                                <x-icon name="refresh" class="h-4 w-4" />
                                Simpan Status
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
