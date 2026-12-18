@extends('layouts.app')

@section('title', 'Pendonor Darah — DonorKita')

@php
    $filters = $filters ?? [];
    $inputBase = 'block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20';
    $selectBase = 'block w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-3.5 pr-9 text-sm text-slate-900 shadow-xs transition focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20';
    $hasActiveFilters = collect($filters)->filter(fn ($value) => filled($value))->isNotEmpty();
    $myDonor = $myDonor ?? null;
@endphp

@section('content')
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-600">Relawan Kemanusiaan</p>
                <h1 class="mt-1.5 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Pendonor Darah</h1>
                <p class="mt-1.5 text-sm text-slate-500">Temukan pendonor yang bersedia di kota Anda, atau daftarkan diri Anda sebagai pendonor.</p>
            </div>
            @if ($myDonor)
                <a href="{{ route('donors.edit', $myDonor) }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
                    <x-icon name="pencil" class="h-4 w-4" />
                    Edit Profil Pendonor
                </a>
            @else
                <a href="{{ route('donors.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
                    <x-icon name="plus" class="h-4 w-4" />
                    Daftar Sebagai Pendonor
                </a>
            @endif
        </div>

        <!-- Profil pendonor saya -->
        <section id="profil-pendonor-saya" class="overflow-hidden rounded-2xl border {{ $myDonor ? 'border-rose-200 bg-rose-50/50' : 'border-dashed border-slate-300 bg-white' }} p-5 shadow-xs sm:p-6">
            @if ($myDonor)
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-start gap-4">
                        <x-blood-badge :type="$myDonor->blood_type" :rhesus="$myDonor->rhesus" size="md" />
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-base font-bold text-slate-900">Profil Pendonor Saya</h2>
                                @if ($myDonor->availability === \App\Models\Donor::AVAILABILITY_AVAILABLE)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        {{ $myDonor->availability_label }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                        {{ $myDonor->availability_label }}
                                    </span>
                                @endif
                            </div>
                            <p class="mt-1.5 text-sm text-slate-600">
                                {{ auth()->user()->name }} &middot; {{ $myDonor->city }} &middot; {{ $myDonor->contact_phone }}
                            </p>
                            @if ($myDonor->notes)
                                <p class="mt-1.5 max-w-2xl text-xs leading-relaxed text-slate-500">{{ $myDonor->notes }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex shrink-0 flex-col gap-2 sm:flex-row">
                        <a href="{{ route('donors.edit', $myDonor) }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                            <x-icon name="pencil" class="h-4 w-4" />
                            Edit Profil
                        </a>
                        <form method="POST" action="{{ route('donors.destroy', $myDonor) }}" data-confirm="Yakin ingin menghapus profil pendonor Anda? Anda dapat mendaftar ulang kapan saja.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-50 sm:w-auto">
                                <x-icon name="trash" class="h-4 w-4" />
                                Hapus Profil
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-4">
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
                            <x-icon name="heart" class="h-7 w-7" />
                        </span>
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Anda belum terdaftar sebagai pendonor</h2>
                            <p class="mt-1 max-w-2xl text-sm leading-relaxed text-slate-500">
                                Daftarkan diri Anda agar keluarga pasien yang membutuhkan golongan darah Anda dapat menghubungi Anda melalui WhatsApp.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('donors.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
                        <x-icon name="plus" class="h-4 w-4" />
                        Daftar Sekarang
                    </a>
                </div>
            @endif
        </section>

        <!-- Filter -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <x-icon name="filter" class="h-4 w-4" />
                </span>
                <h2 class="text-base font-bold text-slate-900">Cari Pendonor</h2>
            </div>

            <form method="GET" action="{{ route('donors.index') }}" class="mt-5">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <div class="lg:col-span-2">
                        <label for="q" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Cari Nama / Kota</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" placeholder="Contoh: Surabaya" class="{{ $inputBase }} pl-10">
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
                    <p class="text-xs text-slate-500">Pendonor berstatus "Bersedia Donor" ditampilkan lebih dahulu.</p>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        @if ($hasActiveFilters)
                            <a href="{{ route('donors.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                <x-icon name="refresh" class="h-4 w-4" />
                                Reset Filter
                            </a>
                        @endif
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                            <x-icon name="search" class="h-4 w-4" />
                            Cari Pendonor
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <!-- Hasil -->
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-slate-500">
                @if ($donors->total() > 0)
                    Menampilkan <span class="font-semibold text-slate-700">{{ $donors->firstItem() }}&ndash;{{ $donors->lastItem() }}</span>
                    dari <span class="font-semibold text-slate-700">{{ $donors->total() }}</span> pendonor
                @else
                    Tidak ada pendonor yang ditemukan
                @endif
            </p>
            <p class="inline-flex items-center gap-1.5 text-xs text-slate-500">
                <x-icon name="shield" class="h-4 w-4 text-emerald-600" />
                Kontak pendonor hanya terlihat oleh pengguna yang sudah login.
            </p>
        </div>

        @if ($donors->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                    <x-icon name="heart" class="h-7 w-7" />
                </div>
                <h2 class="mt-4 text-base font-bold text-slate-800">Belum ada pendonor yang sesuai</h2>
                <p class="mx-auto mt-1.5 max-w-md text-sm text-slate-500">
                    @if ($hasActiveFilters)
                        Coba ubah filter pencarian atau reset filter untuk melihat semua pendonor yang terdaftar.
                    @else
                        Jadilah pendonor pertama di DonorKita dan bantu keluarga pasien di sekitar Anda.
                    @endif
                </p>
                <div class="mt-5 flex flex-col justify-center gap-2 sm:flex-row">
                    @if ($hasActiveFilters)
                        <a href="{{ route('donors.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            <x-icon name="refresh" class="h-4 w-4" />
                            Reset Filter
                        </a>
                    @endif
                    @unless ($myDonor)
                        <a href="{{ route('donors.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                            <x-icon name="plus" class="h-4 w-4" />
                            Daftar Sebagai Pendonor
                        </a>
                    @endunless
                </div>
            </div>
        @else
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($donors as $donor)
                    @php
                        $isAvailable = $donor->availability === \App\Models\Donor::AVAILABILITY_AVAILABLE;
                        $canManageDonor = auth()->user()->isAdmin() || auth()->id() === $donor->user_id;
                    @endphp

                    <article class="flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-rose-200 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <x-blood-badge :type="$donor->blood_type" :rhesus="$donor->rhesus" />
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-slate-900">{{ $donor->user?->name ?? 'Pengguna' }}</p>
                                    <p class="mt-0.5 flex items-center gap-1 text-xs text-slate-500">
                                        <x-icon name="map-pin" class="h-3.5 w-3.5 shrink-0 text-slate-400" />
                                        <span class="truncate">{{ $donor->city }}</span>
                                    </p>
                                </div>
                            </div>
                            @if ($isAvailable)
                                <span class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    {{ $donor->availability_label }}
                                </span>
                            @else
                                <span class="inline-flex shrink-0 items-center gap-1.5 whitespace-nowrap rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600 ring-1 ring-inset ring-slate-500/20">
                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                    {{ $donor->availability_label }}
                                </span>
                            @endif
                        </div>

                        <dl class="mt-4 space-y-2.5 text-sm text-slate-600">
                            <div class="flex items-center gap-2">
                                <x-icon name="phone" class="h-4 w-4 shrink-0 text-slate-400" />
                                <dt class="sr-only">Nomor WhatsApp</dt>
                                <dd class="font-semibold text-slate-800">{{ $donor->contact_phone }}</dd>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-icon name="droplet" class="h-4 w-4 shrink-0 text-slate-400" />
                                <dt class="sr-only">Golongan darah</dt>
                                <dd>Golongan darah <span class="font-semibold text-slate-800">{{ $donor->blood_label }}</span></dd>
                            </div>
                        </dl>

                        <div class="mt-4 min-h-[3.25rem] rounded-xl bg-slate-50 p-3 text-xs leading-relaxed text-slate-500">
                            {{ $donor->notes ?: 'Pendonor tidak menambahkan catatan tambahan.' }}
                        </div>

                        <div class="mt-auto space-y-2 border-t border-slate-100 pt-4">
                            <a
                                href="{{ $donor->whatsapp_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-xs shadow-emerald-600/20 transition hover:bg-emerald-700"
                            >
                                <x-icon name="chat" class="h-4 w-4" />
                                Hubungi via WhatsApp
                            </a>

                            @if ($canManageDonor)
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('donors.edit', $donor) }}" class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" />
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('donors.destroy', $donor) }}" data-confirm="Yakin ingin menghapus profil pendonor {{ $donor->user?->name ?? 'ini' }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                            <x-icon name="trash" class="h-3.5 w-3.5" />
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($donors->hasPages())
                <div class="pt-2">
                    {{ $donors->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
