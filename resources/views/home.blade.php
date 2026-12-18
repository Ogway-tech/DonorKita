@extends('layouts.app')

@section('title', 'DonorKita — Temukan Pendonor, Selamatkan Nyawa')

@section('content')
    <!-- Hero -->
    <section class="relative overflow-hidden bg-slate-900">
        <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-red-600/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-rose-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute left-1/2 top-1/2 h-64 w-64 -translate-x-1/2 -translate-y-1/2 rounded-full bg-red-500/10 blur-2xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 pb-28 pt-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:pb-32 lg:pt-24">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-red-400/30 bg-red-500/10 px-3.5 py-1.5 text-xs font-semibold text-red-200">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-red-400"></span>
                    Platform Komunitas Peduli Darah
                </span>

                <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Temukan Pendonor,<br>
                    <span class="text-red-400">Selamatkan Nyawa.</span>
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                    DonorKita menghubungkan keluarga pasien yang membutuhkan darah dengan pendonor di sekitar mereka.
                    Buat permintaan, temukan golongan darah yang cocok, dan hubungi pendonor dengan aman &mdash; dalam satu tempat.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:bg-red-500">
                            Buka Dashboard
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('blood-requests.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                            <x-icon name="search" class="h-4 w-4" />
                            Lihat Permintaan Darah
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-600/30 transition hover:bg-red-500">
                            Daftar Sekarang
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                            <x-icon name="login" class="h-4 w-4" />
                            Masuk ke DonorKita
                        </a>
                    @endauth
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs font-medium text-slate-400">
                    <span class="inline-flex items-center gap-1.5"><x-icon name="check" class="h-4 w-4 text-red-400" /> Gratis digunakan</span>
                    <span class="inline-flex items-center gap-1.5"><x-icon name="check" class="h-4 w-4 text-red-400" /> Kontak pengguna terlindungi</span>
                    <span class="inline-flex items-center gap-1.5"><x-icon name="check" class="h-4 w-4 text-red-400" /> Informasi langsung dari database</span>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -inset-4 rounded-[2rem] bg-red-500/10 blur-2xl"></div>
                <div class="relative rounded-3xl border border-white/10 bg-white/95 p-6 shadow-2xl shadow-black/30 sm:p-7">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-600 text-white">
                                <x-icon name="droplet" class="h-5 w-5" />
                            </span>
                            <div>
                                <p class="text-sm font-bold text-slate-900">Permintaan Darah</p>
                                <p class="text-xs text-slate-500">Ringkasan aktivitas DonorKita</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Langsung
                        </span>
                    </div>

                    <div class="mt-6 grid grid-cols-4 gap-2.5">
                        @foreach (['A', 'B', 'AB', 'O'] as $type)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 py-4 text-center">
                                <p class="text-xl font-extrabold tracking-tight text-red-600">{{ $type }}</p>
                                <p class="mt-0.5 text-[11px] font-semibold text-slate-500">Gol. Darah</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 space-y-3">
                        <div class="flex items-center justify-between rounded-2xl border border-red-100 bg-red-50/60 px-4 py-3">
                            <div class="flex items-center gap-3">
                                <x-icon name="clock" class="h-5 w-5 text-red-600" />
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">Permintaan Aktif</p>
                                    <p class="text-xs text-slate-500">Masih membutuhkan pendonor</p>
                                </div>
                            </div>
                            <span class="text-xl font-extrabold text-red-700">{{ $stats['active_requests'] }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-emerald-100 bg-emerald-50/60 px-4 py-3">
                            <div class="flex items-center gap-3">
                                <x-icon name="check-circle" class="h-5 w-5 text-emerald-600" />
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">Permintaan Terpenuhi</p>
                                    <p class="text-xs text-slate-500">Sudah mendapatkan donor</p>
                                </div>
                            </div>
                            <span class="text-xl font-extrabold text-emerald-700">{{ $stats['fulfilled_requests'] }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <div class="flex items-center gap-3">
                                <x-icon name="heart" class="h-5 w-5 text-red-600" />
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">Pendonor Siap</p>
                                    <p class="text-xs text-slate-500">Bersedia mendonor darah</p>
                                </div>
                            </div>
                            <span class="text-xl font-extrabold text-slate-800">{{ $stats['available_donors'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Publik -->
    <section class="relative z-10 mx-auto -mt-14 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                        <x-icon name="droplet" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-red-50 px-2.5 py-1 text-[11px] font-semibold text-red-700">Aktif</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['active_requests'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Permintaan darah aktif</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <x-icon name="check-circle" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Terpenuhi</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['fulfilled_requests'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Permintaan terpenuhi</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                        <x-icon name="heart" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-700">Pendonor</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($stats['available_donors'], 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Pendonor bersedia</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                        <x-icon name="clock" class="h-5 w-5" />
                    </span>
                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">Mendesak</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($urgentCount, 0, ',', '.') }}</p>
                <p class="mt-1 text-sm font-medium text-slate-500">Permintaan mendesak aktif</p>
            </div>
        </div>
    </section>

    <!-- Permintaan Terbaru -->
    <section id="permintaan-terbaru" class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-600">Butuh Bantuan Segera</p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Permintaan Darah Terbaru</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-500 sm:text-base">
                        Ringkasan permintaan aktif yang sedang membutuhkan pendonor. Data kontak hanya dapat dilihat setelah Anda masuk.
                    </p>
                </div>
                @auth
                    <a href="{{ route('blood-requests.index') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                        Lihat Semua Permintaan
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                        Masuk untuk Melihat Detail
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                @endauth
            </div>

            @if ($recentRequests->isEmpty())
                <div class="mt-8 rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-red-600 shadow-sm">
                        <x-icon name="inbox" class="h-7 w-7" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-slate-800">Belum ada permintaan aktif</h3>
                    <p class="mt-1 text-sm text-slate-500">Jadilah yang pertama membuat permintaan atau mendaftar sebagai pendonor.</p>
                </div>
            @else
                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($recentRequests as $bloodRequest)
                        <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-red-200 hover:shadow-md">
                            <div class="flex items-start justify-between gap-3">
                                <x-blood-badge :type="$bloodRequest->blood_type" :rhesus="$bloodRequest->rhesus" />
                                <x-request-status :bloodRequest="$bloodRequest" />
                            </div>

                            <h3 class="mt-4 flex items-start gap-2 text-sm font-bold leading-snug text-slate-900">
                                <x-icon name="building" class="mt-0.5 h-4 w-4 shrink-0 text-red-500" />
                                <span>{{ $bloodRequest->hospital_name }}</span>
                            </h3>

                            <dl class="mt-4 space-y-2 text-sm text-slate-600">
                                <div class="flex items-center gap-2">
                                    <x-icon name="droplet" class="h-4 w-4 shrink-0 text-slate-400" />
                                    <dt class="sr-only">Kebutuhan</dt>
                                    <dd>Membutuhkan <span class="font-semibold text-slate-800">{{ $bloodRequest->bags_needed }} kantong</span></dd>
                                </div>
                                <div class="flex items-start gap-2">
                                    <x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                                    <dt class="sr-only">Batas waktu</dt>
                                    <dd>Sebelum <span class="font-semibold text-slate-800">{{ $bloodRequest->deadlineLabel() }}</span></dd>
                                </div>
                            </dl>

                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                <x-urgency-badge :urgency="$bloodRequest->urgency" />
                                <a href="{{ route('blood-requests.show', $bloodRequest) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-red-600 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700">
                                    Detail
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Cara Kerja -->
    <section id="cara-kerja" class="bg-slate-50 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-red-600">Cara Kerja</p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Tiga Langkah Sederhana untuk Menolong</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-500 sm:text-base">
                    DonorKita dibuat agar proses pencarian donor darah menjadi cepat, aman, dan mudah dipahami siapa saja.
                </p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3">
                <div class="relative rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="absolute right-5 top-5 text-4xl font-extrabold text-slate-100">01</span>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                        <x-icon name="clipboard" class="h-6 w-6" />
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">Buat Permintaan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Daftar akun lalu isi data pasien, rumah sakit, golongan darah, jumlah kantong, dan batas waktu yang dibutuhkan.
                    </p>
                </div>

                <div class="relative rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="absolute right-5 top-5 text-4xl font-extrabold text-slate-100">02</span>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                        <x-icon name="search" class="h-6 w-6" />
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">Temukan Pendonor</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Cari permintaan berdasarkan rumah sakit, golongan darah, rhesus, urgensi, atau lihat daftar pendonor yang bersedia.
                    </p>
                </div>

                <div class="relative rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <span class="absolute right-5 top-5 text-4xl font-extrabold text-slate-100">03</span>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 text-red-600">
                        <x-icon name="heart" class="h-6 w-6" />
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900">Selamatkan Nyawa</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">
                        Hubungi kontak pemohon melalui tombol WhatsApp yang sudah terisi pesan otomatis, lalu koordinasikan donor Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-red-600 via-red-600 to-rose-700 px-6 py-12 text-center shadow-xl shadow-red-600/20 sm:px-12 sm:py-16">
                <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-16 h-64 w-64 rounded-full bg-white/10 blur-2xl"></div>

                <div class="relative mx-auto max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3.5 py-1.5 text-xs font-semibold text-white">
                        <x-icon name="sparkles" class="h-4 w-4" />
                        Satu Kantong Darah, Satu Nyawa Terselamatkan
                    </span>
                    <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Siap menjadi pahlawan untuk sesama?</h2>
                    <p class="mt-4 text-sm leading-relaxed text-red-100 sm:text-base">
                        Bergabung dengan komunitas DonorKita sekarang. Buat permintaan darah untuk keluarga Anda atau daftarkan diri sebagai pendonor yang siap membantu.
                    </p>
                    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('blood-requests.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-red-700 shadow-lg transition hover:bg-red-50">
                                <x-icon name="plus" class="h-4 w-4" />
                                Tambah Permintaan
                            </a>
                            <a href="{{ route('donors.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/40 bg-white/10 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/20">
                                <x-icon name="heart" class="h-4 w-4" />
                                Lihat Pendonor
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-red-700 shadow-lg transition hover:bg-red-50">
                                Daftar Gratis Sekarang
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/40 bg-white/10 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/20">
                                Sudah Punya Akun? Masuk
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
