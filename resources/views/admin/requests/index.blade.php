@extends('layouts.admin')

@section('title', 'Kelola Permintaan Darah')

@php
    $filters = $filters ?? [];
    $hasActiveFilters = collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty();
    $selectBase = 'block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3.5 pr-9 text-sm text-slate-900 shadow-xs transition focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20';
    $inputBase = 'block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20';
@endphp

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Kelola Permintaan Darah</h2>
                <p class="mt-1 text-sm text-slate-500">Lihat, cari, tambah, edit, ubah status, dan hapus permintaan darah dari seluruh pengguna.</p>
            </div>
            <a href="{{ route('admin.blood-requests.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Permintaan
            </a>
        </div>

        <!-- Filter -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
            <form method="GET" action="{{ route('admin.blood-requests.index') }}">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="lg:col-span-2">
                        <label for="q" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Cari Pasien / Rumah Sakit</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Nama pasien atau rumah sakit" class="{{ $inputBase }} pl-10">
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
                            Filter aktif diterapkan. Hasil tetap terbawa saat berpindah halaman.
                        @else
                            Gunakan filter untuk mempersempit daftar permintaan.
                        @endif
                    </p>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        @if ($hasActiveFilters)
                            <a href="{{ route('admin.blood-requests.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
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

        <!-- Tabel -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Daftar Permintaan</h3>
                    <p class="text-xs text-slate-500">
                        @if ($requests->total() > 0)
                            Menampilkan {{ $requests->firstItem() }}&ndash;{{ $requests->lastItem() }} dari {{ $requests->total() }} permintaan
                        @else
                            Tidak ada permintaan yang ditemukan
                        @endif
                    </p>
                </div>
            </div>

            @if ($requests->isEmpty())
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                        <x-icon name="clipboard" class="h-7 w-7" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-800">Permintaan darah tidak ditemukan</h3>
                    <p class="mt-1 text-sm text-slate-500">Ubah filter pencarian atau tambahkan permintaan baru.</p>
                </div>
            @else
                <!-- Tabel desktop -->
                <div class="hidden overflow-x-auto lg:block">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 sm:px-6">Pasien &amp; Pemilik</th>
                                <th scope="col" class="px-4 py-3">Gol. Darah</th>
                                <th scope="col" class="px-4 py-3">Rumah Sakit</th>
                                <th scope="col" class="px-4 py-3">Kebutuhan</th>
                                <th scope="col" class="px-4 py-3">Batas Waktu</th>
                                <th scope="col" class="px-4 py-3">Status &amp; Urgensi</th>
                                <th scope="col" class="px-5 py-3 text-right sm:px-6">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($requests as $bloodRequest)
                                <tr class="align-top transition hover:bg-slate-50/70">
                                    <td class="px-5 py-4 sm:px-6">
                                        <p class="font-semibold text-slate-900">{{ $bloodRequest->patient_name }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $bloodRequest->user?->name ?? '-' }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-400">#{{ $bloodRequest->id }}</p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <x-blood-badge :type="$bloodRequest->blood_type" :rhesus="$bloodRequest->rhesus" size="sm" />
                                    </td>
                                    <td class="max-w-[13rem] px-4 py-4">
                                        <p class="font-medium text-slate-700">{{ $bloodRequest->hospital_name }}</p>
                                        @if ($bloodRequest->hospital_address)
                                            <p class="mt-0.5 line-clamp-2 text-xs text-slate-500">{{ $bloodRequest->hospital_address }}</p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-700">
                                        {{ $bloodRequest->bags_needed }} kantong
                                    </td>
                                    <td class="px-4 py-4">
                                        <p @class(['text-xs font-semibold', 'text-red-600' => $bloodRequest->effective_status === 'expired', 'text-slate-700' => $bloodRequest->effective_status !== 'expired'])>
                                            {{ $bloodRequest->deadlineLabel() }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex flex-col items-start gap-1.5">
                                            <x-request-status :bloodRequest="$bloodRequest" />
                                            <x-urgency-badge :urgency="$bloodRequest->urgency" />
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 sm:px-6">
                                        <div class="flex flex-wrap justify-end gap-1.5">
                                            <a href="{{ route('admin.blood-requests.show', $bloodRequest) }}" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">Detail</a>
                                            <a href="{{ route('admin.blood-requests.edit', $bloodRequest) }}" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">Edit</a>
                                            <form method="POST" action="{{ route('admin.blood-requests.destroy', $bloodRequest) }}" data-confirm="Yakin ingin menghapus permintaan darah untuk {{ $bloodRequest->patient_name }}? Tindakan ini tidak dapat dibatalkan.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">Hapus</button>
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
                    @foreach ($requests as $bloodRequest)
                        <article class="p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <x-blood-badge :type="$bloodRequest->blood_type" :rhesus="$bloodRequest->rhesus" size="sm" />
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-900">{{ $bloodRequest->patient_name }}</p>
                                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $bloodRequest->hospital_name }}</p>
                                    </div>
                                </div>
                                <x-request-status :bloodRequest="$bloodRequest" />
                            </div>

                            <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 text-xs">
                                <div>
                                    <dt class="font-bold uppercase tracking-wider text-slate-400">Pemilik</dt>
                                    <dd class="mt-1 font-medium text-slate-700">{{ $bloodRequest->user?->name ?? '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="font-bold uppercase tracking-wider text-slate-400">Kebutuhan</dt>
                                    <dd class="mt-1 font-medium text-slate-700">{{ $bloodRequest->bags_needed }} kantong</dd>
                                </div>
                                <div class="col-span-2">
                                    <dt class="font-bold uppercase tracking-wider text-slate-400">Batas Waktu</dt>
                                    <dd class="mt-1 font-medium {{ $bloodRequest->effective_status === 'expired' ? 'text-red-600' : 'text-slate-700' }}">{{ $bloodRequest->deadlineLabel() }}</dd>
                                </div>
                            </dl>

                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <x-urgency-badge :urgency="$bloodRequest->urgency" />
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                                <a href="{{ route('admin.blood-requests.show', $bloodRequest) }}" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-red-600 px-3 py-2 text-xs font-bold text-white transition hover:bg-red-700">
                                    <x-icon name="search" class="h-3.5 w-3.5" />
                                    Detail
                                </a>
                                <a href="{{ route('admin.blood-requests.edit', $bloodRequest) }}" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                                    <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.blood-requests.destroy', $bloodRequest) }}" data-confirm="Yakin ingin menghapus permintaan darah untuk {{ $bloodRequest->patient_name }}? Tindakan ini tidak dapat dibatalkan." class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                        <x-icon name="trash" class="h-3.5 w-3.5" />
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            @if ($requests->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $requests->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
