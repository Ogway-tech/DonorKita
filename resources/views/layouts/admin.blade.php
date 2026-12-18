<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — DonorKita Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <div id="admin-overlay" class="fixed inset-0 z-30 hidden bg-slate-900/60 backdrop-blur-sm lg:hidden" data-admin-close></div>

        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-slate-900 text-slate-300 transition-transform duration-200 ease-out lg:translate-x-0">
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-600 text-white shadow-sm shadow-red-600/40">
                        <x-icon name="droplet" class="h-5 w-5" />
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="text-base font-extrabold tracking-tight text-white">Donor<span class="text-red-400">Kita</span></span>
                        <span class="mt-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Admin Panel</span>
                    </span>
                </a>
                <button type="button" class="rounded-lg p-1.5 text-slate-400 transition hover:bg-white/10 hover:text-white lg:hidden" data-admin-toggle aria-label="Tutup menu admin">
                    <x-icon name="close" class="h-5 w-5" />
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi admin">
                <p class="px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}" @class([
                    'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                    'bg-red-600 text-white shadow-sm shadow-red-600/30' => request()->routeIs('admin.dashboard'),
                    'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.dashboard'),
                ])>
                    <x-icon name="home" class="h-5 w-5" />
                    Dashboard
                </a>

                <a href="{{ route('admin.blood-requests.index') }}" @class([
                    'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                    'bg-red-600 text-white shadow-sm shadow-red-600/30' => request()->routeIs('admin.blood-requests.*'),
                    'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.blood-requests.*'),
                ])>
                    <x-icon name="clipboard" class="h-5 w-5" />
                    Permintaan Darah
                </a>

                <a href="{{ route('admin.users.index') }}" @class([
                    'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                    'bg-red-600 text-white shadow-sm shadow-red-600/30' => request()->routeIs('admin.users.*'),
                    'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.users.*'),
                ])>
                    <x-icon name="users" class="h-5 w-5" />
                    Pengguna
                </a>

                <a href="{{ route('admin.donors.index') }}" @class([
                    'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                    'bg-red-600 text-white shadow-sm shadow-red-600/30' => request()->routeIs('admin.donors.*'),
                    'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.donors.*'),
                ])>
                    <x-icon name="heart" class="h-5 w-5" />
                    Pendonor
                </a>
            </nav>

            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-red-600 text-sm font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-slate-400">Administrator</p>
                    </div>
                </div>
                <div class="mt-3 space-y-2">
                    <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 rounded-xl border border-white/10 px-3 py-2 text-xs font-semibold text-slate-300 transition hover:bg-white/5 hover:text-white">
                        <x-icon name="arrow-right" class="h-4 w-4" />
                        Lihat Situs Publik
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-white/10 px-3 py-2 text-xs font-semibold text-white transition hover:bg-red-600">
                            <x-icon name="logout" class="h-4 w-4" />
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex min-h-screen w-full flex-col lg:pl-64">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" class="rounded-lg p-2 text-slate-600 transition hover:bg-slate-100 lg:hidden" data-admin-toggle aria-label="Buka menu admin">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-red-600">Panel Admin</p>
                        <h1 class="truncate text-base font-bold text-slate-900 sm:text-lg">@yield('title', 'Dashboard')</h1>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="hidden rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 sm:inline-flex">Lihat Situs</a>
                    <span class="hidden items-center gap-2 rounded-full bg-slate-100 py-1.5 pl-1.5 pr-3.5 text-sm font-semibold text-slate-700 md:inline-flex">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        {{ auth()->user()->name }}
                    </span>
                </div>
            </header>

            @if (session('success') || session('error') || session('info') || session('warning') || $errors->any())
                <div class="px-4 pt-5 sm:px-6 lg:px-8">
                    @include('partials.flash')
                </div>
            @endif

            <main id="konten" class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 px-4 py-4 text-center text-xs text-slate-500 sm:px-6 lg:px-8">
                DonorKita Admin Panel &copy; {{ date('Y') }} &middot; Temukan Pendonor, Selamatkan Nyawa.
            </footer>
        </div>
    </div>
</body>
</html>
