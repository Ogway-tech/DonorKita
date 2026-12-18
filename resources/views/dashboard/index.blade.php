@extends('layouts.app')

@section('title', 'Dashboard — DonorKita')

@section('content')
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        <!-- Salam & aksi -->
        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/10">
                        <x-icon name="sparkles" class="h-3.5 w-3.5" />
                        Dashboard Pengguna
                    </span>
                    @if (auth()->user()->isAdmin())
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">
                            <x-icon name="shield" class="h-3.5 w-3.5" />
                            Administrator
                        </span>
                    @endif
                </div>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Halo, {{ auth()->user()->name }}!</h1>
                <p class="mt-1.5 text-sm text-slate-500">Berikut ringkasan permintaan darah dan aktivitas Anda di DonorKita.</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('blood-requests.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Permintaan
                </a>
                <a href="{{ route('blood-requests.my') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-xs transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                    <x-icon name="clipboard" class="h-4 w-4" />
                    Permintaan Saya
                </a>
            </div>
        </div>

        <!-- Statistik -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <x-icon name="droplet" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-700">Aktif</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['active_requests'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Permintaan aktif (semua pengguna)</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <x-icon name="check-circle" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Terpenuhi</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['fulfilled_requests'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Permintaan terpenuhi (semua pengguna)</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                        <x-icon name="clipboard" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-sky-50 px-2.5 py-1 text-[11px] font-semibold text-sky-700">{{ $stats['my_active_requests'] }} aktif</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['my_requests'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Permintaan milik saya</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <x-icon name="clock" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">Segera</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['urgent_requests'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Permintaan mendesak aktif</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <!-- Permintaan mendesak -->
                <section class="rounded-2xl border border-slate-200 bg-white shadow-xs">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600">
                                <x-icon name="warning" class="h-5 w-5" />
                            </span>
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Permintaan Mendesak</h2>
                                <p class="text-xs text-slate-500">Membutuhkan perhatian segera</p>
                            </div>
                        </div>
                        <a href="{{ route('blood-requests.index', ['status' => 'needed', 'urgency' => 'urgent']) }}" class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-red-600 transition hover:text-red-700">
                            Lihat semua
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>

                    @if ($urgentRequests->isEmpty())
                        <div class="px-6 py-10 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                                <x-icon name="check-circle" class="h-6 w-6" />
                            </div>
                            <p class="mt-3 text-sm font-semibold text-slate-700">Tidak ada permintaan mendesak saat ini</p>
                            <p class="mt-1 text-xs text-slate-500">Semua permintaan mendesak sudah tertangani atau belum ada yang masuk.</p>
                        </div>
                    @else
                        <ul class="divide-y divide-slate-100">
                            @foreach ($urgentRequests as $urgentRequest)
                                <li>
                                    <a href="{{ route('blood-requests.show', $urgentRequest) }}" class="flex flex-col gap-3 px-5 py-4 transition hover:bg-slate-50 sm:flex-row sm:items-center sm:px-6">
                                        <div class="flex min-w-0 flex-1 items-center gap-3">
                                            <x-blood-badge :type="$urgentRequest->blood_type" :rhesus="$urgentRequest->rhesus" size="sm" />
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-bold text-slate-900">{{ $urgentRequest->patient_name }}</p>
                                                <p class="mt-0.5 flex items-center gap-1.5 truncate text-xs text-slate-500">
                                                    <x-icon name="building" class="h-3.5 w-3.5 shrink-0" />
                                                    <span class="truncate">{{ $urgentRequest->hospital_name }}</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between gap-3 pl-14 sm:justify-end sm:pl-0">
                                            <div class="text-left sm:text-right">
                                                <p class="text-xs font-semibold text-slate-700">{{ $urgentRequest->bags_needed }} kantong</p>
                                                <p class="mt-0.5 text-[11px] text-slate-500">{{ $urgentRequest->deadlineLabel() }}</p>
                                            </div>
                                            <x-urgency-badge :urgency="$urgentRequest->urgency" />
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <!-- Permintaan terbaru -->
                <section>
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Permintaan Terbaru</h2>
                            <p class="text-sm text-slate-500">Permintaan aktif yang baru dibuat pengguna lain.</p>
                        </div>
                        <a href="{{ route('blood-requests.index') }}" class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-red-600 transition hover:text-red-700">
                            Lihat semua
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>

                    @if ($latestRequests->isEmpty())
                        <div class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                                <x-icon name="inbox" class="h-6 w-6" />
                            </div>
                            <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada permintaan aktif</p>
                            <p class="mt-1 text-xs text-slate-500">Mulai dengan membuat permintaan darah pertama Anda.</p>
                        </div>
                    @else
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            @foreach ($latestRequests as $bloodRequest)
                                @include('partials.request-card', ['bloodRequest' => $bloodRequest])
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <!-- Kolom kanan -->
            <div class="space-y-6">
                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-base font-bold text-slate-900">Aktivitas Saya</h2>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ $stats['my_requests'] }} total</span>
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2.5">
                        <div class="rounded-xl bg-sky-50 p-3 text-center">
                            <p class="text-xl font-extrabold text-sky-700">{{ $stats['my_active_requests'] }}</p>
                            <p class="mt-0.5 text-[11px] font-semibold text-sky-700/80">Aktif</p>
                        </div>
                        <div class="rounded-xl bg-emerald-50 p-3 text-center">
                            <p class="text-xl font-extrabold text-emerald-700">{{ $stats['my_fulfilled_requests'] }}</p>
                            <p class="mt-0.5 text-[11px] font-semibold text-emerald-700/80">Terpenuhi</p>
                        </div>
                        <div class="rounded-xl bg-slate-100 p-3 text-center">
                            <p class="text-xl font-extrabold text-slate-700">{{ $stats['my_expired_requests'] }}</p>
                            <p class="mt-0.5 text-[11px] font-semibold text-slate-500">Kedaluwarsa</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Permintaan Terbaru Saya</h3>

                        @if ($myRecentRequests->isEmpty())
                            <div class="mt-3 rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-6 text-center">
                                <p class="text-sm font-medium text-slate-600">Anda belum pernah membuat permintaan darah.</p>
                                <a href="{{ route('blood-requests.create') }}" class="mt-3 inline-flex items-center gap-1.5 rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">
                                    <x-icon name="plus" class="h-3.5 w-3.5" />
                                    Buat Permintaan
                                </a>
                            </div>
                        @else
                            <ul class="mt-3 divide-y divide-slate-100">
                                @foreach ($myRecentRequests as $myRequest)
                                    <li class="flex items-center gap-3 py-3">
                                        <x-blood-badge :type="$myRequest->blood_type" :rhesus="$myRequest->rhesus" size="sm" />
                                        <div class="min-w-0 flex-1">
                                            <a href="{{ route('blood-requests.show', $myRequest) }}" class="block truncate text-sm font-semibold text-slate-800 hover:text-red-600">{{ $myRequest->patient_name }}</a>
                                            <p class="truncate text-xs text-slate-500">{{ $myRequest->hospital_name }}</p>
                                        </div>
                                        <x-request-status :bloodRequest="$myRequest" />
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <a href="{{ route('blood-requests.my') }}" class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                        Kelola Permintaan Saya
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </section>

                <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
                    <h2 class="text-base font-bold text-slate-900">Menu Cepat</h2>
                    <div class="mt-4 space-y-2.5">
                        <a href="{{ route('blood-requests.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-3 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600"><x-icon name="search" class="h-4 w-4" /></span>
                            Cari Permintaan Darah
                        </a>
                        <a href="{{ route('donors.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-3 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600"><x-icon name="heart" class="h-4 w-4" /></span>
                            Daftar Pendonor
                        </a>
                        <a href="{{ route('donors.index') }}#profil-pendonor-saya" class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-3 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-600"><x-icon name="user" class="h-4 w-4" /></span>
                            Profil Pendonor Saya
                        </a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-xl bg-slate-900 px-3.5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-white"><x-icon name="shield" class="h-4 w-4" /></span>
                                Buka Panel Admin
                            </a>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
