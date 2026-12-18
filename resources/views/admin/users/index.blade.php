@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@php
    $hasSearch = filled($search ?? null);
    $inputBase = 'block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20';
@endphp

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Kelola Pengguna</h2>
                <p class="mt-1 text-sm text-slate-500">Lihat seluruh akun terdaftar, peran, jumlah permintaan, dan kelola akun pengguna biasa.</p>
            </div>
            <a href="{{ route('admin.blood-requests.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-xs transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                <x-icon name="clipboard" class="h-4 w-4" />
                Kelola Permintaan
            </a>
        </div>

        <!-- Statistik pengguna -->
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                        <x-icon name="users" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Semua akun</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['total_users'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Total pengguna terdaftar</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-900 text-white">
                        <x-icon name="shield" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-slate-900 px-2.5 py-1 text-[11px] font-semibold text-white">Administrator</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['admins'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Akun admin</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <x-icon name="droplet" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-700">Pengguna</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['regular_users'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Akun pengguna biasa</p>
            </div>
        </div>

        <!-- Pencarian -->
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="q" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-500">Cari Pengguna</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input id="q" name="q" type="text" value="{{ $search ?? '' }}" placeholder="Cari nama atau alamat email..." class="{{ $inputBase }} pl-10">
                    </div>
                </div>
                <div class="flex gap-2">
                    @if ($hasSearch)
                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            <x-icon name="refresh" class="h-4 w-4" />
                            Reset
                        </a>
                    @endif
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                        <x-icon name="search" class="h-4 w-4" />
                        Cari
                    </button>
                </div>
            </form>
        </section>

        <!-- Daftar pengguna -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h3 class="text-base font-bold text-slate-900">Daftar Pengguna</h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    @if ($users->total() > 0)
                        Menampilkan {{ $users->firstItem() }}&ndash;{{ $users->lastItem() }} dari {{ $users->total() }} pengguna
                    @else
                        Tidak ada pengguna yang cocok dengan pencarian
                    @endif
                </p>
            </div>

            @if ($users->isEmpty())
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
                        <x-icon name="users" class="h-7 w-7" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-800">Pengguna tidak ditemukan</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        @if ($hasSearch)
                            Tidak ada pengguna dengan nama atau email yang mengandung &ldquo;{{ $search }}&rdquo;.
                        @else
                            Belum ada pengguna yang terdaftar di DonorKita.
                        @endif
                    </p>
                    @if ($hasSearch)
                        <a href="{{ route('admin.users.index') }}" class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            <x-icon name="refresh" class="h-4 w-4" />
                            Tampilkan Semua Pengguna
                        </a>
                    @endif
                </div>
            @else
                <!-- Tabel desktop -->
                <div class="hidden overflow-x-auto lg:block">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 sm:px-6">Pengguna</th>
                                <th scope="col" class="px-4 py-3">Peran</th>
                                <th scope="col" class="px-4 py-3">Pendonor</th>
                                <th scope="col" class="px-4 py-3">Permintaan</th>
                                <th scope="col" class="px-4 py-3">Bergabung</th>
                                <th scope="col" class="px-5 py-3 text-right sm:px-6">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($users as $user)
                                @php
                                    $isSelf = $user->id === auth()->id();
                                    $canDelete = ! $user->isAdmin() && ! $isSelf;
                                @endphp
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-4 sm:px-6">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $user->isAdmin() ? 'bg-slate-900' : 'bg-red-600' }} text-sm font-bold text-white">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-slate-900">
                                                    {{ $user->name }}
                                                    @if ($isSelf)
                                                        <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-500">Anda</span>
                                                    @endif
                                                </p>
                                                <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        @if ($user->isAdmin())
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-2.5 py-1 text-[11px] font-semibold text-white">
                                                <x-icon name="shield" class="h-3.5 w-3.5" />
                                                Administrator
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Pengguna</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4">
                                        @if ($user->donor)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700">
                                                <x-icon name="heart" class="h-3.5 w-3.5" />
                                                {{ $user->donor->blood_label }} &middot; {{ $user->donor->availability_label }}
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">Belum terdaftar</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-slate-700">
                                        <span class="font-semibold">{{ $user->blood_requests_count }}</span>
                                        <span class="text-xs text-slate-500">permintaan</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-500">
                                        {{ $user->created_at?->format('d/m/Y H:i') ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 text-right sm:px-6">
                                        @if ($canDelete)
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline-block" data-confirm="Yakin ingin menghapus akun {{ $user->name }} ({{ $user->email }})? Seluruh permintaan darah dan profil pendonor milik akun ini juga akan dihapus.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                                    Hapus
                                                </button>
                                            </form>
                                        @elseif ($isSelf)
                                            <span class="text-xs text-slate-400">Akun Anda</span>
                                        @else
                                            <span class="text-xs text-slate-400">Dilindungi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Kartu mobile/tablet -->
                <div class="divide-y divide-slate-100 lg:hidden">
                    @foreach ($users as $user)
                        @php
                            $isSelf = $user->id === auth()->id();
                            $canDelete = ! $user->isAdmin() && ! $isSelf;
                        @endphp
                        <article class="p-5 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ $user->isAdmin() ? 'bg-slate-900' : 'bg-red-600' }} text-sm font-bold text-white">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-900">{{ $user->name }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                                @if ($user->isAdmin())
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-slate-900 px-2.5 py-1 text-[11px] font-semibold text-white">
                                        <x-icon name="shield" class="h-3.5 w-3.5" />
                                        Admin
                                    </span>
                                @else
                                    <span class="inline-flex shrink-0 items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">Pengguna</span>
                                @endif
                            </div>

                            <dl class="mt-4 grid grid-cols-2 gap-x-4 gap-y-3 text-xs">
                                <div>
                                    <dt class="font-bold uppercase tracking-wider text-slate-400">Permintaan</dt>
                                    <dd class="mt-1 font-medium text-slate-700">{{ $user->blood_requests_count }} permintaan darah</dd>
                                </div>
                                <div>
                                    <dt class="font-bold uppercase tracking-wider text-slate-400">Bergabung</dt>
                                    <dd class="mt-1 font-medium text-slate-700">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</dd>
                                </div>
                                <div class="col-span-2">
                                    <dt class="font-bold uppercase tracking-wider text-slate-400">Profil Pendonor</dt>
                                    <dd class="mt-1 font-medium text-slate-700">
                                        @if ($user->donor)
                                            {{ $user->donor->blood_label }} &middot; {{ $user->donor->availability_label }}
                                        @else
                                            Belum terdaftar sebagai pendonor
                                        @endif
                                    </dd>
                                </div>
                            </dl>

                            @if ($canDelete)
                                <div class="mt-4 border-t border-slate-100 pt-4">
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Yakin ingin menghapus akun {{ $user->name }} ({{ $user->email }})? Seluruh permintaan darah dan profil pendonor milik akun ini juga akan dihapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-red-200 bg-red-50 px-3 py-2.5 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                            <x-icon name="trash" class="h-4 w-4" />
                                            Hapus Akun
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif

            @if ($users->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $users->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
