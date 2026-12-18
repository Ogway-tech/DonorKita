@extends('layouts.app')

@section('title', 'Permintaan Darah — DonorKita')

@php
    $filters = $filters ?? [];
    $inputBase = 'block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20';
    $selectBase = 'block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3.5 pr-9 text-sm text-slate-900 shadow-xs transition focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20';
    $hasActiveFilters = collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty();
@endphp

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-600">Cari & Temukan</p>
                <h1 class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Permintaan Darah</h1>
                <p class="mt-1.5 text-sm text-slate-500">Temukan permintaan darah yang sesuai dan hubungi pemohon untuk membantu.</p>
            </div>
            <a href="{{ route('blood-requests.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Permintaan
            </a>
        </div>

        <!-- Filter -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <x-icon name="filter" class="h-4 w-4" />
                </span>
                <h2 class="text-base font-bold text-slate-900">Filter &amp; Pencarian</h2>
            </div>

            <form method="GET" action="{{ route('blood-requests.index') }}" class="mt-5">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="lg:col-span-2">
                        <label for="q" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Cari Rumah Sakit / Pasien</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Contoh: RSUD Dr. Soetomo" class="{{ $inputBase }} pl-10">
                        </div>
                    </div>

                    <div>
                        <label for="blood_type" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Golongan Darah</label>
                        <select id="blood_type" name="blood_type" class="{{ $selectBase }}">
                            <option value="">Semua Golongan</option>
                            @foreach (\App\Models\BloodRequest::BLOOD_TYPES as $type)
                                <option value="{{ $type }}" @selected(($filters['blood_type'] ?? '') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="rhesus" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Rhesus</label>
                        <select id="rhesus" name="rhesus" class="{{ $selectBase }}">
                            <option value="">Semua Rhesus</option>
                            @foreach (\App\Models\BloodRequest::RHESUS_TYPES as $rhesus)
                                <option value="{{ $rhesus }}" @selected(($filters['rhesus'] ?? '') === $rhesus)>{{ $rhesus }} ({{ $rhesus === '+' ? 'Positif' : 'Negatif' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="hospital" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Rumah Sakit</label>
                        <select id="hospital" name="hospital" class="{{ $selectBase }}">
                            <option value="">Semua Rumah Sakit</option>
                            @foreach ($hospitals as $hospital)
                                <option value="{{ $hospital }}" @selected(($filters['hospital'] ?? '') === $hospital)>{{ $hospital }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Status</label>
                        <select id="status" name="status" class="{{ $selectBase }}">
                            <option value="">Semua Status</option>
                            <option value="needed" @selected(($filters['status'] ?? '') === 'needed')>Aktif (Dibutuhkan)</option>
                            <option value="fulfilled" @selected(($filters['status'] ?? '') === 'fulfilled')>Terpenuhi</option>
                            <option value="expired" @selected(($filters['status'] ?? '') === 'expired')>Kedaluwarsa</option>
                        </select>
                    </div>

                    <div>
                        <label for="urgency" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Urgensi</label>
                        <select id="urgency" name="urgency" class="{{ $selectBase }}">
                            <option value="">Semua Urgensi</option>
                            <option value="normal" @selected(($filters['urgency'] ?? '') === 'normal')>Normal</option>
                            <option value="urgent" @selected(($filters['urgency'] ?? '') === 'urgent')>Mendesak</option>
                        </select>
                    </div>

                    <div>
                        <label for="sort" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Urutkan</label>
                        <select id="sort" name="sort" class="{{ $selectBase }}">
                            <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Terbaru</option>
                            <option value="deadline" @selected(($filters['sort'] ?? '') === 'deadline')>Deadline Terdekat</option>
                        </select>
                    </div>
                </div>

                <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500">
                        @if ($hasActiveFilters)
                            Filter aktif diterapkan. Hasil pencarian tetap terbawa saat berpindah halaman.
                        @else
                            Gunakan filter untuk mempersempit daftar permintaan darah.
                        @endif
                    </p>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        @if ($hasActiveFilters)
                            <a href="{{ route('blood-requests.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                <x-icon name="refresh" class="h-4 w-4" />
                                Reset Filter
                            </a>
                        @endif
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                            <x-icon name="search" class="h-4 w-4" />
                            Terapkan Filter
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <!-- Hasil -->
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500">
                @if ($requests->total() > 0)
                    Menampilkan <span class="font-semibold text-slate-700">{{ $requests->firstItem() }}&ndash;{{ $requests->lastItem() }}</span>
                    dari <span class="font-semibold text-slate-700">{{ $requests->total() }}</span> permintaan
                @else
                    Tidak ada permintaan yang ditemukan
                @endif
            </p>
            <a href="{{ route('blood-requests.my') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-red-600 transition hover:text-red-700">
                <x-icon name="clipboard" class="h-4 w-4" />
                Lihat Permintaan Saya
            </a>
        </div>

        @if ($requests->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                    <x-icon name="search" class="h-7 w-7" />
                </div>
                <h2 class="mt-4 text-base font-bold text-slate-800">Permintaan darah tidak ditemukan</h2>
                <p class="mx-auto mt-1.5 max-w-md text-sm text-slate-500">
                    @if ($hasActiveFilters)
                        Coba ubah kata kunci atau reset filter untuk melihat semua permintaan yang tersedia.
                    @else
                        Belum ada permintaan darah yang tercatat. Buat permintaan pertama Anda.
                    @endif
                </p>
                <div class="mt-5 flex flex-col justify-center gap-2 sm:flex-row">
                    @if ($hasActiveFilters)
                        <a href="{{ route('blood-requests.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            <x-icon name="refresh" class="h-4 w-4" />
                            Reset Filter
                        </a>
                    @endif
                    <a href="{{ route('blood-requests.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Permintaan
                    </a>
                </div>
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($requests as $bloodRequest)
                    @include('partials.request-card', ['bloodRequest' => $bloodRequest])
                @endforeach
            </div>

            @if ($requests->hasPages())
                <div class="pt-2">
                    {{ $requests->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
