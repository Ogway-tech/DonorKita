@php
    $isExpired = $bloodRequest->effective_status === 'expired';
@endphp

<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-6">
    <h2 class="text-base font-bold text-slate-900">Detail Permintaan</h2>

    <dl class="mt-5 grid gap-x-6 gap-y-5 sm:grid-cols-2">
        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Pasien</dt>
            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $bloodRequest->patient_name }}</dd>
        </div>

        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Golongan Darah</dt>
            <dd class="mt-1 flex items-center gap-2 text-sm font-semibold text-slate-800">
                <x-blood-badge :type="$bloodRequest->blood_type" :rhesus="$bloodRequest->rhesus" size="sm" />
                <span>{{ $bloodRequest->blood_type }}{{ $bloodRequest->rhesus }}</span>
            </dd>
        </div>

        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Jumlah Kantong</dt>
            <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $bloodRequest->bags_needed }} kantong darah</dd>
        </div>

        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tingkat Urgensi</dt>
            <dd class="mt-1">
                <x-urgency-badge :urgency="$bloodRequest->urgency" />
            </dd>
        </div>

        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rumah Sakit</dt>
            <dd class="mt-1 flex items-start gap-2 text-sm font-semibold text-slate-800">
                <x-icon name="building" class="mt-0.5 h-4 w-4 shrink-0 text-red-500" />
                <span>{{ $bloodRequest->hospital_name }}</span>
            </dd>
        </div>

        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Alamat Rumah Sakit</dt>
            <dd class="mt-1 flex items-start gap-2 text-sm font-semibold text-slate-800">
                <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                <span>{{ $bloodRequest->hospital_address ?: 'Alamat belum dicantumkan' }}</span>
            </dd>
        </div>

        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Batas Waktu</dt>
            <dd class="mt-1 flex items-start gap-2 text-sm font-semibold {{ $isExpired ? 'text-red-600' : 'text-slate-800' }}">
                <x-icon name="calendar" class="mt-0.5 h-4 w-4 shrink-0 {{ $isExpired ? 'text-red-500' : 'text-slate-400' }}" />
                <span>
                    {{ $bloodRequest->deadlineLabel() }}
                    @if ($isExpired)
                        <span class="mt-1 block text-xs font-medium text-red-600">Sudah melewati batas waktu</span>
                    @endif
                </span>
            </dd>
        </div>

        <div>
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Permintaan</dt>
            <dd class="mt-1">
                <x-request-status :bloodRequest="$bloodRequest" />
            </dd>
        </div>

        <div class="sm:col-span-2">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Catatan</dt>
            <dd class="mt-1 whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm leading-relaxed text-slate-700">{{ $bloodRequest->notes ?: 'Tidak ada catatan tambahan.' }}</dd>
        </div>

        <div class="sm:col-span-2">
            <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Informasi</dt>
            <dd class="mt-1 text-xs leading-relaxed text-slate-500">
                Dibuat pada {{ $bloodRequest->created_at?->format('d/m/Y H:i') }} WIB &middot; Terakhir diperbarui {{ $bloodRequest->updated_at?->format('d/m/Y H:i') }} WIB.
                @if ($isExpired)
                    Permintaan ini masih berstatus Dibutuhkan tetapi batas waktunya sudah lewat, sehingga tidak dihitung sebagai permintaan aktif. Data tetap tersimpan sebagai riwayat.
                @endif
            </dd>
        </div>
    </dl>
</div>
