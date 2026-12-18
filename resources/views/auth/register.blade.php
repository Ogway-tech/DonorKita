@extends('layouts.app')

@section('title', 'Daftar — DonorKita')

@php
    $inputBase = 'block w-full rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:outline-none focus:ring-2';
    $inputNormal = $inputBase.' border-slate-300 focus:border-red-500 focus:ring-red-500/20';
    $inputError = $inputBase.' border-red-400 focus:border-red-500 focus:ring-red-500/20';
@endphp

@section('content')
    <div class="mx-auto grid max-w-6xl items-stretch gap-8 px-4 py-10 sm:px-6 lg:grid-cols-2 lg:gap-12 lg:px-8 lg:py-16">
        <!-- Panel informasi -->
        <div class="relative hidden overflow-hidden rounded-3xl bg-slate-900 p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="pointer-events-none absolute -right-16 -top-16 h-72 w-72 rounded-full bg-red-600/40 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-20 -left-16 h-72 w-72 rounded-full bg-rose-500/25 blur-3xl"></div>

            <div class="relative">
                <span class="inline-flex items-center gap-2 rounded-full border border-red-400/30 bg-red-500/10 px-3.5 py-1.5 text-xs font-semibold text-red-200">
                    <x-icon name="heart" class="h-4 w-4" />
                    Bergabung untuk Kemanusiaan
                </span>
                <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight">Satu Kantong Darah,<br><span class="text-red-400">Satu Nyawa Terselamatkan.</span></h1>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-slate-300">
                    Buat akun gratis untuk membuat permintaan darah, mencari pendonor, dan menghubungi mereka yang membutuhkan bantuan Anda.
                </p>
            </div>

            <div class="relative mt-10 space-y-4">
                <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-500/20 text-red-300">
                        <x-icon name="clipboard" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-sm font-bold text-white">Buat permintaan darah</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">Lengkapi data pasien, rumah sakit, golongan darah, dan batas waktu yang dibutuhkan.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-500/20 text-red-300">
                        <x-icon name="heart" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-sm font-bold text-white">Daftar sebagai pendonor</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-400">Tunjukkan ketersediaan Anda dan biarkan keluarga pasien menghubungi Anda.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form registrasi -->
        <div class="flex items-center">
            <div class="w-full rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 lg:p-10">
                <div class="lg:hidden">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-600 text-white shadow-sm shadow-red-600/30">
                        <x-icon name="droplet" class="h-6 w-6" />
                    </span>
                </div>
                <h2 class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900 lg:mt-0">Daftar Akun DonorKita</h2>
                <p class="mt-2 text-sm text-slate-500">Isi data di bawah ini. Akun baru terdaftar sebagai pengguna biasa.</p>

                <form method="POST" action="{{ route('register.submit') }}" class="mt-7 space-y-5" novalidate>
                    @csrf

                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Lengkap <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="user" class="h-5 w-5" />
                            </span>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Contoh: Budi Santoso"
                                class="{{ $errors->has('name') ? $inputError.' pl-11' : $inputNormal.' pl-11' }}"
                            >
                        </div>
                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="mail" class="h-5 w-5" />
                            </span>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="nama@email.com"
                                class="{{ $errors->has('email') ? $inputError.' pl-11' : $inputNormal.' pl-11' }}"
                            >
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <x-icon name="lock" class="h-5 w-5" />
                                </span>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter"
                                    class="{{ $errors->has('password') ? $inputError.' pl-11' : $inputNormal.' pl-11' }}"
                                >
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Konfirmasi Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <x-icon name="lock" class="h-5 w-5" />
                                </span>
                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                    class="{{ $inputNormal.' pl-11' }}"
                                >
                            </div>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500">Password minimal 8 karakter dan harus sama dengan konfirmasi password.</p>

                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-red-600/25 transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:ring-offset-2">
                        <x-icon name="user" class="h-4 w-4" />
                        Daftar Sekarang
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-red-600 transition hover:text-red-700">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
@endsection
