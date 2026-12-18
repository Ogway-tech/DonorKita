@if (session('success'))
    <div role="status" data-flash class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-xs">
        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
        <p class="flex-1 font-medium">{{ session('success') }}</p>
        <button type="button" data-dismiss="flash" class="-mr-1 rounded-lg p-1 text-emerald-600 transition hover:bg-emerald-100" aria-label="Tutup notifikasi">
            <x-icon name="close" class="h-4 w-4" />
        </button>
    </div>
@endif

@if (session('error'))
    <div role="alert" data-flash class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-xs">
        <x-icon name="warning" class="mt-0.5 h-5 w-5 shrink-0 text-red-600" />
        <p class="flex-1 font-medium">{{ session('error') }}</p>
        <button type="button" data-dismiss="flash" class="-mr-1 rounded-lg p-1 text-red-600 transition hover:bg-red-100" aria-label="Tutup notifikasi">
            <x-icon name="close" class="h-4 w-4" />
        </button>
    </div>
@endif

@if (session('info') || session('warning'))
    <div role="status" data-flash class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 shadow-xs">
        <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" />
        <p class="flex-1 font-medium">{{ session('info') ?? session('warning') }}</p>
        <button type="button" data-dismiss="flash" class="-mr-1 rounded-lg p-1 text-amber-600 transition hover:bg-amber-100" aria-label="Tutup notifikasi">
            <x-icon name="close" class="h-4 w-4" />
        </button>
    </div>
@endif

@if ($errors->any())
    <div role="alert" data-flash class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-xs">
        <x-icon name="warning" class="mt-0.5 h-5 w-5 shrink-0 text-red-600" />
        <div class="flex-1">
            <p class="font-semibold">Terdapat kesalahan pada data yang Anda kirim:</p>
            <ul class="mt-1.5 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" data-dismiss="flash" class="-mr-1 rounded-lg p-1 text-red-600 transition hover:bg-red-100" aria-label="Tutup notifikasi">
            <x-icon name="close" class="h-4 w-4" />
        </button>
    </div>
@endif
