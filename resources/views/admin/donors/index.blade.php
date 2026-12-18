@extends('layouts.admin')

@section('title', 'Kelola Pendonor')

@php
    $filters = $filters ?? [];
    $hasActiveFilters = collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty();
    $inputBase = 'block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20';
    $selectBase = 'block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3.5 pr-9 text-sm text-slate-900 shadow-xs transition focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20';
@endphp

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Kelola Pendonor</h2>
                <p class="mt-1 text-sm text-slate-500">Pantau data seluruh pendonor terdaftar, perbarui profil pendonor, atau hapus data yang tidak lagi relevan.</p>
            </div>
            <a href="{{ route('admin.blood-requests.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-xs transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                <x-icon name="clipboard" class="h-4 w-4" />
                Kelola Permintaan
            </a>
        </div>

        <!-- Statistik pendonor -->
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                        <x-icon name="heart" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700">Terdaftar</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['total_donors'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Total pendonor</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <x-icon name="check-circle" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Siap mendonor</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['available_donors'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Bersedia donor</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                        <x-icon name="clock" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Sementara</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['unavailable_donors'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Tidak bersedia</p>
            </div>
        </div>

        <!-- Filter -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
            <form method="GET" action="{{ route('admin.donors.index') }}">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <div class="lg:col-span-2">
                        <label for="q" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Cari Nama / Kota</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Nama pendonor atau kota..." class="{{ $inputBase }} pl-10">
                        </div>
                    </div>

                    <div>
                        <label for="blood_type" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Golongan Darah</label>
                        <select id="blood_type" name="blood_type" class="{{ $selectBase }}">
                            <option value="">Semua Golongan</option>
                            @foreach (\App\Models\Donor::BLOOD_TYPES as $type)
                                <option value="{{ $type }}" @selected(($filters['blood_type'] ?? '') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="rhesus" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Rhesus</label>
                        <select id="rhesus" name="rhesus" class="{{ $selectBase }}">
                            <option value="">Semua Rhesus</option>
                            @foreach (\App\Models\Donor::RHESUS_TYPES as $rhesus)
                                <option value="{{ $rhesus }}" @selected(($filters['rhesus'] ?? '') === $rhesus)>{{ $rhesus }} ({{ $rhesus === '+' ? 'Positif' : 'Negatif' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="availability" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Ketersediaan</label>
                        <select id="availability" name="availability" class="{{ $selectBase }}">
                            <option value="">Semua Status</option>
                            <option value="{{ \App\Models\Donor::AVAILABILITY_AVAILABLE }}" @selected(($filters['availability'] ?? '') === \App\Models\Donor::AVAILABILITY_AVAILABLE)>Bersedia Donor</option>
                            <option value="{{ \App\Models\Donor::AVAILABILITY_UNAVAILABLE }}" @selected(($filters['availability'] ?? '') === \App\Models\Donor::AVAILABILITY_UNAVAILABLE)>Tidak Bersedia</option>
                        </select>
                    </div>
                </div>

                <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500">
                        @if ($hasActiveFilters)
                            Filter aktif diterapkan. Hasil tetap terbawa saat berpindah halaman.
                        @else
                            Gunakan filter untuk mempersempit daftar pendonor.
                        @endif
                    </p>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        @if ($hasActiveFilters)
                            <a href="{{ route('admin.donors.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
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

        <!-- Daftar pendonor -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h3 class="text-base font-bold text-slate-900">Daftar Pendonor</h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    @if ($donors->total() > 0)
                        Menampilkan {{ $donors->firstItem() }}&ndash;{{ $donors->lastItem() }} dari {{ $donors->total() }} pendonor
                    @else
                        Tidak ada pendonor yang ditemukan
                    @endif
                </p>
            </div>

            @if ($donors->isEmpty())
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                        <x-icon name="heart" class="h-7 w-7" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-800">Data pendonor tidak ditemukan</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        @if ($hasActiveFilters)
                            Coba ubah filter pencarian atau reset filter untuk melihat semua pendonor.
                        @else
                            Belum ada pengguna yang mendaftarkan diri sebagai pendonor.
                        @endif
                    </p>
                    @if ($hasActiveFilters)
                        <a href="{{ route('admin.donors.index') }}" class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            <x-icon name="refresh" class="h-4 w-4" />
                            Reset Filter
                        </a>
                    @endif
                </div>
            @else
                <!-- Tabel desktop -->
                <div class="hidden overflow-x-auto lg:block">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 sm:px-6">Pendonor</th>
                                <th scope="col" class="px-4 py-3">Gol. Darah</th>
                                <th scope="col" class="px-4 py-3">Kontak</th>
                                <th scope="col" class="px-4 py-3">Kota</th>
                                <th scope="col" class="px-4 py-3">Ketersediaan</th>
                                <th scope="col" class="px-5 py-3 text-right sm:px-6">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($donors as $donor)
                                @php
                                    $isAvailable = $donor->availability === \App\Models\Donor::AVAILABILITY_AVAILABLE;
                                @endphp
                                <tr class="align-top transition hover:bg-slate-50/70">
                                    <td class="px-5 py-4 sm:px-6">
                                        <p class="font-semibold text-slate-900">{{ $donor->user?->name ?? 'Pengguna tidak ditemukan' }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $donor->user?->email ?? '-' }}</p>
                                        @if ($donor->notes)
                                            <p class="mt-1.5 max-w-xs text-xs leading-relaxed text-slate-400">{{ \Illuminate\Support\Str::limit($donor->notes, 110) }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4">
                                        <x-blood-badge :type="$donor->blood_type" :rhesus="$donor->rhesus" size="sm" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="text-slate-700">{{ $donor->contact_phone }}</p>
                                        <a href="{{ $donor->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 transition hover:text-emerald-800">
                                            <x-icon name="chat" class="h-3.5 w-3.5" />
                                            Chat WhatsApp
                                        </a>
                                    </td>
                                    <td class="px-4 py-4">
                                        <p class="flex items-center gap-1.5 text-slate-700">
                                            <x-icon name="map-pin" class="h-4 w-4 shrink-0 text-slate-400" />
                                            {{ $donor->city }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-4">
                                        @if ($isAvailable)
                                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                {{ $donor->availability_label }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600 ring-1 ring-inset ring-slate-500/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                                {{ $donor->availability_label }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <div class="flex flex-wrap justify-end gap-1.5">
                                            <a href="{{ route('admin.donors.edit', $donor) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.donors.destroy', $donor) }}" class="inline-block" data-confirm="Yakin ingin menghapus data pendonor {{ $donor->user?->name ?? 'ini' }}? Tindakan ini tidak dapat dibatalkan.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Kartu mobile/tablet -->
                <div class="divide-y divide-slate-100 lg:hidden">
                    @foreach ($donors as $donor)
                        @php
                            $isAvailable = $donor->availability === \App\Models\Donor::AVAILABILITY_AVAILABLE;
                        @endphp
                        <article class="p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <x-blood-badge :type="$donor->blood_type" :rhesus="$donor->rhesus" size="sm" />
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-900">{{ $donor->user?->name ?? 'Pengguna' }}</p>
                                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $donor->user?->email ?? '-' }}</p>
                                    </div>
                                </div>
                                @if ($isAvailable)
                                    <span class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        {{ $donor->availability_label }}
                                    </span>
                                @else
                                    <span class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600 ring-1 ring-inset ring-slate-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                        {{ $donor->availability_label }}
                                    </span>
                                @endif
                            </div>

                            <dl class="mt-4 space-y-2 text-xs">
                                <div class="flex items-center gap-2">
                                    <dt class="w-24 shrink-0 font-bold uppercase tracking-wider text-slate-400">Kota</dt>
                                    <dd class="font-medium text-slate-700">{{ $donor->city }}</dd>
                                </div>
                                <div class="flex items-center gap-2">
                                    <dt class="w-24 shrink-0 font-bold uppercase tracking-wider text-slate-400">WhatsApp</dt>
                                    <dd class="font-medium text-slate-700">{{ $donor->contact_phone }}</dd>
                                </div>
                                @if ($donor->notes)
                                    <div class="flex items-start gap-2">
                                        <dt class="w-24 shrink-0 pt-0.5 font-bold uppercase tracking-wider text-slate-400">Catatan</dt>
                                        <dd class="leading-relaxed text-slate-600">{{ $donor->notes }}</dd>
                                    </div>
                                @endif
                            </dl>

                            <div class="mt-4 grid grid-cols-2 gap-2 border-t border-slate-100 pt-4">
                                <a href="{{ $donor->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2.5 text-xs font-bold text-white transition hover:bg-emerald-700">
                                    <x-icon name="chat" class="h-4 w-4" />
                                    WhatsApp
                                </a>
                                <a href="{{ route('admin.donors.edit', $donor) }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-bold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                                    <x-icon name="pencil" class="h-4 w-4" />
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.donors.destroy', $donor) }}" class="col-span-2" data-confirm="Yakin ingin menghapus data pendonor {{ $donor->user?->name ?? 'ini' }}? Tindakan ini tidak dapat dibatalkan.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                        <x-icon name="trash" class="h-4 w-4" />
                                        Hapus Data Pendonor
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            @if ($donors->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $donors->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
