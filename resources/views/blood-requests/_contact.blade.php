@php
    $owner = $bloodRequest->user;
@endphp

<div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-xs sm:p-6">
    <div class="flex items-center gap-3">
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
            <x-icon name="chat" class="h-5 w-5" />
        </span>
        <div>
            <h2 class="text-base font-bold text-slate-900">Kontak Pemohon</h2>
            <p class="text-xs text-slate-500">Hanya terlihat oleh pengguna yang sudah login.</p>
        </div>
    </div>

    <dl class="mt-5 space-y-4 text-sm">
        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Kontak</dt>
            <dd class="mt-1 font-semibold text-slate-800">{{ $bloodRequest->contact_name }}</dd>
        </div>
        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nomor WhatsApp</dt>
            <dd class="mt-1 font-semibold text-slate-800">{{ $bloodRequest->contact_phone }}</dd>
        </div>
        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pemilik Permintaan</dt>
            <dd class="mt-1 font-semibold text-slate-800">{{ $owner?->name ?? '-' }}</dd>
        </div>
    </dl>

    <a
        href="{{ $bloodRequest->whatsapp_url }}"
        target="_blank"
        rel="noopener noreferrer"
        class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm shadow-emerald-600/25 transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:ring-offset-2"
    >
        <x-icon name="chat" class="h-4 w-4" />
        Hubungi via WhatsApp
    </a>
    <p class="mt-3 text-xs leading-relaxed text-slate-500">
        Tombol di atas membuka WhatsApp dengan pesan otomatis yang sudah terisi. Sampaikan informasi Anda dengan sopan dan pastikan kesediaan sebelum datang ke rumah sakit.
    </p>
</div>
