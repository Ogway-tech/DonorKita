@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="space-y-6">
        <!-- Sambutan -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Halo, {{ auth()->user()->name }}!</h2>
                <p class="mt-1 text-sm text-slate-500">Pantau seluruh aktivitas permintaan darah, pengguna, dan pendonor DonorKita dari satu tempat.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.blood-requests.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Permintaan
                </a>
                <a href="{{ route('admin.blood-requests.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-xs transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                    <x-icon name="clipboard" class="h-4 w-4" />
                    Kelola Permintaan
                </a>
            </div>
        </div>

        <!-- Statistik utama -->
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                        <x-icon name="users" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Terdaftar</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['total_users'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Total pengguna</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <x-icon name="clipboard" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-700">Semua</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['total_requests'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Total permintaan darah</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                        <x-icon name="droplet" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-sky-50 px-2.5 py-1 text-[11px] font-semibold text-sky-700">{{ $stats['expired_requests'] }} kedaluwarsa</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['active_requests'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Permintaan aktif</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <x-icon name="check-circle" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Selesai</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['fulfilled_requests'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Permintaan terpenuhi</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                        <x-icon name="warning" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700">Prioritas</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['urgent_requests'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Permintaan mendesak aktif</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <x-icon name="heart" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">{{ $stats['available_donors'] }} bersedia</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['total_donors'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Total pendonor terdaftar</p>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <!-- Permintaan terbaru -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-xs xl:col-span-2">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Permintaan Darah Terbaru</h3>
                        <p class="text-xs text-slate-500">Lima permintaan yang paling baru dibuat.</p>
                    </div>
                    <a href="{{ route('admin.blood-requests.index') }}" class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-red-600 transition hover:text-red-700">
                        Lihat semua
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                @if ($latestRequests->isEmpty())
                    <div class="px-6 py-12 text-center text-sm text-slate-500">Belum ada permintaan darah yang tercatat.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                            <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th scope="col" class="px-5 py-3 sm:px-6">Pasien &amp; Pemilik</th>
                                    <th scope="col" class="px-4 py-3">Gol. Darah</th>
                                    <th scope="col" class="px-4 py-3">Rumah Sakit</th>
                                    <th scope="col" class="px-4 py-3">Status</th>
                                    <th scope="col" class="px-5 py-3 text-right sm:px-6">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($latestRequests as $bloodRequest)
                                    <tr class="transition hover:bg-slate-50/70">
                                        <td class="px-5 py-3.5 sm:px-6">
                                            <p class="font-semibold text-slate-900">{{ $bloodRequest->patient_name }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">{{ $bloodRequest->user?->name ?? '-' }}</p>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <x-blood-badge :type="$bloodRequest->blood_type" :rhesus="$bloodRequest->rhesus" size="sm" />
                                        </td>
                                        <td class="max-w-[12rem] px-4 py-3.5">
                                            <p class="truncate text-slate-700">{{ $bloodRequest->hospital_name }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">{{ $bloodRequest->bags_needed }} kantong</p>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <x-request-status :bloodRequest="$bloodRequest" />
                                        </td>
                                        <td class="px-5 py-3.5 text-right sm:px-6">
                                            <a href="{{ route('admin.blood-requests.show', $bloodRequest) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <!-- Permintaan mendesak -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <x-icon name="warning" class="h-5 w-5" />
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Mendesak Aktif</h3>
                        <p class="text-xs text-slate-500">Perlu penanganan segera.</p>
                    </div>
                </div>

                @if ($urgentRequests->isEmpty())
                    <div class="px-5 py-10 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <x-icon name="check-circle" class="h-6 w-6" />
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-700">Tidak ada permintaan mendesak aktif</p>
                        <p class="mt-1 text-xs text-slate-500">Semua permintaan mendesak sudah terpenuhi atau belum ada yang masuk.</p>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($urgentRequests as $urgentRequest)
                            <li>
                                <a href="{{ route('admin.blood-requests.show', $urgentRequest) }}" class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-red-50/50">
                                    <x-blood-badge :type="$urgentRequest->blood_type" :rhesus="$urgentRequest->rhesus" size="sm" />
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-slate-900">{{ $urgentRequest->patient_name }}</p>
                                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $urgentRequest->hospital_name }} &middot; {{ $urgentRequest->bags_needed }} kantong</p>
                                        <p class="mt-0.5 text-[11px] font-medium text-red-600">Sebelum {{ $urgentRequest->deadlineLabel() }}</p>
                                    </div>
                                    <x-icon name="arrow-right" class="h-4 w-4 shrink-0 text-slate-400" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>

        <div class="grid gap-6 xl:grid-cols-3">
            <!-- Pengguna terbaru -->
            <section class="rounded-2xl border border-slate-200 bg-white shadow-xs xl:col-span-2">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Pengguna Terbaru</h3>
                        <p class="text-xs text-slate-500">Lima akun yang paling baru bergabung.</p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="inline-flex shrink-0 items-center gap-1 text-sm font-semibold text-red-600 transition hover:text-red-700">
                        Kelola pengguna
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                @if ($latestUsers->isEmpty())
                    <div class="px-6 py-10 text-center text-sm text-slate-500">Belum ada pengguna terdaftar.</div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($latestUsers as $user)
                            <li class="flex flex-col gap-3 px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-600 text-sm font-bold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-900">{{ $user->name }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 flex-wrap items-center gap-2 pl-13 sm:pl-0">
                                    @if ($user->isAdmin())
                                        <span class="inline-flex items-center gap-1 rounded-full bg-slate-900 px-2.5 py-1 text-[11px] font-semibold text-white">
                                            <x-icon name="shield" class="h-3.5 w-3.5" />
                                            Admin
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Pengguna</span>
                                    @endif
                                    <span class="text-xs text-slate-500">{{ $user->blood_requests_count }} permintaan</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <!-- Menu cepat -->
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
                <h3 class="text-base font-bold text-slate-900">Akses Cepat</h3>
                <p class="mt-1 text-xs text-slate-500">Pintasan ke halaman pengelolaan utama.</p>
                <div class="mt-4 space-y-2.5">
                    <a href="{{ route('admin.blood-requests.index') }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                        <span class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600"><x-icon name="clipboard" class="h-4 w-4" /></span>
                            Kelola Permintaan Darah
                        </span>
                        <x-icon name="arrow-right" class="h-4 w-4 shrink-0" />
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                        <span class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-700"><x-icon name="users" class="h-4 w-4" /></span>
                            Kelola Pengguna
                        </span>
                        <x-icon name="arrow-right" class="h-4 w-4 shrink-0" />
                    </a>
                    <a href="{{ route('admin.donors.index') }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                        <span class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600"><x-icon name="heart" class="h-4 w-4" /></span>
                            Kelola Pendonor
                        </span>
                        <x-icon name="arrow-right" class="h-4 w-4 shrink-0" />
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                        <span class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"><x-icon name="home" class="h-4 w-4" /></span>
                            Lihat Halaman Publik
                        </span>
                        <x-icon name="arrow-right" class="h-4 w-4 shrink-0" />
                    </a>
                </div>
            </section>
        </div>
    </div>
@endsection
