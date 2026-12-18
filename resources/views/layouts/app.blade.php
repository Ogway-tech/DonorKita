<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DonorKita — Temukan Pendonor, Selamatkan Nyawa')</title>
    <meta name="description" content="@yield('meta_description', 'DonorKita menghubungkan keluarga pasien dengan pendonor darah di seluruh Indonesia. Temukan pendonor, selamatkan nyawa.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-800 antialiased">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-red-700 focus:shadow-lg">Lewati ke konten</a>

    @php
        $isDashboard = request()->routeIs('dashboard');
        $isRequests = request()->routeIs('blood-requests.index', 'blood-requests.create', 'blood-requests.show', 'blood-requests.edit');
        $isMyRequests = request()->routeIs('blood-requests.my');
        $isDonors = request()->routeIs('donors.*');
    @endphp

    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur">
        <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-600 text-white shadow-sm shadow-red-600/30">
                    <x-icon name="droplet" class="h-5 w-5" />
                </span>
                <span class="flex flex-col leading-none">
                    <span class="text-lg font-extrabold tracking-tight text-slate-900">Donor<span class="text-red-600">Kita</span></span>
                    <span class="mt-1 hidden text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400 sm:block">Peduli Darah</span>
                </span>
            </a>

            <div class="hidden items-center gap-1 lg:flex">
                <a href="{{ route('home') }}" @class([
                    'rounded-lg px-3 py-2 text-sm font-semibold transition',
                    'bg-red-50 text-red-700' => request()->routeIs('home'),
                    'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! request()->routeIs('home'),
                ])>Beranda</a>

                @auth
                    <a href="{{ route('dashboard') }}" @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-red-50 text-red-700' => $isDashboard,
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! $isDashboard,
                    ])>Dashboard</a>
                    <a href="{{ route('blood-requests.index') }}" @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-red-50 text-red-700' => $isRequests,
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! $isRequests,
                    ])>Permintaan Darah</a>
                    <a href="{{ route('blood-requests.my') }}" @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-red-50 text-red-700' => $isMyRequests,
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! $isMyRequests,
                    ])>Permintaan Saya</a>
                    <a href="{{ route('donors.index') }}" @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-red-50 text-red-700' => $isDonors,
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! $isDonors,
                    ])>Pendonor</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="ml-1 inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                            <x-icon name="shield" class="h-4 w-4" />
                            Panel Admin
                        </a>
                    @endif
                @else
                    <a href="{{ route('home') }}#cara-kerja" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Cara Kerja</a>
                    <a href="{{ route('home') }}#permintaan-terbaru" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Permintaan Terbaru</a>
                @endauth
            </div>

            <div class="hidden items-center gap-2.5 lg:flex">
                @auth
                    <div class="flex items-center gap-2 rounded-full bg-slate-100 py-1.5 pl-1.5 pr-3.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="max-w-[10rem] truncate text-sm font-semibold text-slate-700">{{ auth()->user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                            <x-icon name="logout" class="h-4 w-4" />
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-red-700">
                        <x-icon name="login" class="h-4 w-4" />
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
                        Daftar
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                @endauth
            </div>

            <button type="button" class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100 lg:hidden" data-nav-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi">
                <x-icon name="menu" class="h-6 w-6" />
            </button>
        </nav>

        <div id="mobile-menu" class="hidden border-t border-slate-200 bg-white lg:hidden">
            <div class="space-y-1 px-4 py-4 sm:px-6">
                <a href="{{ route('home') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Beranda</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Dashboard</a>
                    <a href="{{ route('blood-requests.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Permintaan Darah</a>
                    <a href="{{ route('blood-requests.my') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Permintaan Saya</a>
                    <a href="{{ route('donors.index') }}" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Pendonor</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 rounded-xl px-3 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50">
                            <x-icon name="shield" class="h-4 w-4" />
                            Panel Admin
                        </a>
                    @endif
                    <div class="mt-3 flex items-center gap-3 border-t border-slate-100 pt-4">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-red-600 text-sm font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100">Keluar</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('home') }}#cara-kerja" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cara Kerja</a>
                    <a href="{{ route('home') }}#permintaan-terbaru" class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Permintaan Terbaru</a>
                    <div class="mt-3 grid grid-cols-2 gap-2 border-t border-slate-100 pt-4">
                        <a href="{{ route('login') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Masuk</a>
                        <a href="{{ route('register') }}" class="rounded-xl bg-red-600 px-4 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-red-700">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    @if (session('success') || session('error') || session('info') || session('warning') || $errors->any())
        <div class="mx-auto w-full max-w-7xl px-4 pt-5 sm:px-6 lg:px-8">
            @include('partials.flash')
        </div>
    @endif

    <main id="konten" class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-auto bg-slate-900 text-slate-300">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-4 lg:px-8">
            <div class="lg:col-span-2">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-600 text-white">
                        <x-icon name="droplet" class="h-5 w-5" />
                    </span>
                    <span class="text-lg font-extrabold tracking-tight text-white">Donor<span class="text-red-400">Kita</span></span>
                </a>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-400">
                    DonorKita adalah platform komunitas yang menghubungkan keluarga pasien dengan pendonor darah. Satu kantong darah Anda bisa menyelamatkan nyawa.
                </p>
                <p class="mt-4 inline-flex items-start gap-2 rounded-xl bg-white/5 px-3.5 py-3 text-xs leading-relaxed text-slate-400">
                    <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-red-400" />
                    Informasi kontak hanya tersedia untuk pengguna yang sudah masuk. Selalu verifikasi kebutuhan darah melalui rumah sakit resmi.
                </p>
            </div>
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Navigasi</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="transition hover:text-white">Dashboard</a></li>
                        <li><a href="{{ route('blood-requests.index') }}" class="transition hover:text-white">Permintaan Darah</a></li>
                        <li><a href="{{ route('blood-requests.my') }}" class="transition hover:text-white">Permintaan Saya</a></li>
                        <li><a href="{{ route('donors.index') }}" class="transition hover:text-white">Pendonor</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="transition hover:text-white">Masuk</a></li>
                        <li><a href="{{ route('register') }}" class="transition hover:text-white">Daftar</a></li>
                    @endauth
                </ul>
            </div>
            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Misi Kami</h2>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-red-400" /> Mempercepat pencarian pendonor</li>
                    <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-red-400" /> Menjaga privasi kontak pengguna</li>
                    <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-red-400" /> Transparan dan mudah digunakan</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
                <p>&copy; {{ date('Y') }} DonorKita. Temukan Pendonor, Selamatkan Nyawa.</p>
                <p>Dibuat untuk tujuan kemanusiaan.</p>
            </div>
        </div>
    </footer>
</body>
</html>
