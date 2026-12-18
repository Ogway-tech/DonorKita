@php
    $editing = $isEdit ?? false;
    $model = $bloodRequest ?? null;

    $inputBase = 'block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:outline-none focus:ring-2';
    $inputNormal = $inputBase.' border-slate-300 focus:border-red-500 focus:ring-red-500/20';
    $inputError = $inputBase.' border-red-400 focus:border-red-500 focus:ring-red-500/20';
    $selectNormal = $inputNormal.' pr-9';
    $selectError = $inputError.' pr-9';
@endphp

<form method="POST" action="{{ $action }}" class="space-y-8" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <!-- Data Pasien -->
    <section>
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600">
                <x-icon name="user" class="h-5 w-5" />
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Data Pasien</h2>
                <p class="text-xs text-slate-500">Informasi pasien yang membutuhkan darah.</p>
            </div>
        </div>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="patient_name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Pasien <span class="text-red-500">*</span></label>
                <input
                    id="patient_name"
                    name="patient_name"
                    type="text"
                    value="{{ old('patient_name', $model->patient_name ?? '') }}"
                    required
                    maxlength="255"
                    placeholder="Contoh: Budi Santoso"
                    class="{{ $errors->has('patient_name') ? $inputError : $inputNormal }}"
                >
                @error('patient_name')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="blood_type" class="mb-1.5 block text-sm font-semibold text-slate-700">Golongan Darah <span class="text-red-500">*</span></label>
                <select id="blood_type" name="blood_type" required class="{{ $errors->has('blood_type') ? $selectError : $selectNormal }}">
                    <option value="" disabled @selected(old('blood_type', $model->blood_type ?? '') === '')>Pilih golongan darah</option>
                    @foreach (\App\Models\BloodRequest::BLOOD_TYPES as $type)
                        <option value="{{ $type }}" @selected(old('blood_type', $model->blood_type ?? '') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
                @error('blood_type')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="rhesus" class="mb-1.5 block text-sm font-semibold text-slate-700">Rhesus <span class="text-red-500">*</span></label>
                <select id="rhesus" name="rhesus" required class="{{ $errors->has('rhesus') ? $selectError : $selectNormal }}">
                    <option value="" disabled @selected(old('rhesus', $model->rhesus ?? '') === '')>Pilih rhesus</option>
                    @foreach (\App\Models\BloodRequest::RHESUS_TYPES as $rhesus)
                        <option value="{{ $rhesus }}" @selected(old('rhesus', $model->rhesus ?? '') === $rhesus)>{{ $rhesus }} ({{ $rhesus === '+' ? 'Positif' : 'Negatif' }})</option>
                    @endforeach
                </select>
                @error('rhesus')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="bags_needed" class="mb-1.5 block text-sm font-semibold text-slate-700">Jumlah Kantong Dibutuhkan <span class="text-red-500">*</span></label>
                <input
                    id="bags_needed"
                    name="bags_needed"
                    type="number"
                    min="1"
                    max="100"
                    step="1"
                    value="{{ old('bags_needed', $model->bags_needed ?? 1) }}"
                    required
                    class="{{ $errors->has('bags_needed') ? $inputError : $inputNormal }}"
                >
                @error('bags_needed')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-xs text-slate-500">Minimal 1 kantong, maksimal 100 kantong.</p>
            </div>
        </div>
    </section>

    <!-- Lokasi & Waktu -->
    <section>
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600">
                <x-icon name="building" class="h-5 w-5" />
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Lokasi &amp; Waktu</h2>
                <p class="text-xs text-slate-500">Tempat dan batas waktu kebutuhan darah.</p>
            </div>
        </div>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="hospital_name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Rumah Sakit <span class="text-red-500">*</span></label>
                <input
                    id="hospital_name"
                    name="hospital_name"
                    type="text"
                    value="{{ old('hospital_name', $model->hospital_name ?? '') }}"
                    required
                    maxlength="255"
                    placeholder="Contoh: RSUD Dr. Soetomo"
                    class="{{ $errors->has('hospital_name') ? $inputError : $inputNormal }}"
                >
                @error('hospital_name')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="hospital_address" class="mb-1.5 block text-sm font-semibold text-slate-700">Alamat Rumah Sakit</label>
                <input
                    id="hospital_address"
                    name="hospital_address"
                    type="text"
                    value="{{ old('hospital_address', $model->hospital_address ?? '') }}"
                    maxlength="500"
                    placeholder="Contoh: Jl. Mayjen Prof. Dr. Moestopo No. 6-8, Surabaya"
                    class="{{ $errors->has('hospital_address') ? $inputError : $inputNormal }}"
                >
                @error('hospital_address')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deadline" class="mb-1.5 block text-sm font-semibold text-slate-700">Batas Waktu <span class="text-red-500">*</span></label>
                <input
                    id="deadline"
                    name="deadline"
                    type="datetime-local"
                    value="{{ old('deadline', $model && $model->deadline ? $model->deadline->format('Y-m-d\TH:i') : '') }}"
                    required
                    class="{{ $errors->has('deadline') ? $inputError : $inputNormal }}"
                >
                @error('deadline')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-xs text-slate-500">Saat membuat permintaan baru, batas waktu harus setelah waktu sekarang.</p>
            </div>

            <div>
                <label for="urgency" class="mb-1.5 block text-sm font-semibold text-slate-700">Tingkat Urgensi <span class="text-red-500">*</span></label>
                <select id="urgency" name="urgency" required class="{{ $errors->has('urgency') ? $selectError : $selectNormal }}">
                    <option value="{{ \App\Models\BloodRequest::URGENCY_NORMAL }}" @selected(old('urgency', $model->urgency ?? \App\Models\BloodRequest::URGENCY_NORMAL) === \App\Models\BloodRequest::URGENCY_NORMAL)>Normal — masih ada waktu</option>
                    <option value="{{ \App\Models\BloodRequest::URGENCY_URGENT }}" @selected(old('urgency', $model->urgency ?? '') === \App\Models\BloodRequest::URGENCY_URGENT)>Mendesak — butuh segera</option>
                </select>
                @error('urgency')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <!-- Kontak Pemohon -->
    <section>
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <x-icon name="chat" class="h-5 w-5" />
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Kontak Pemohon</h2>
                <p class="text-xs text-slate-500">Kontak ini hanya ditampilkan kepada pengguna yang sudah login.</p>
            </div>
        </div>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="contact_name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Kontak <span class="text-red-500">*</span></label>
                <input
                    id="contact_name"
                    name="contact_name"
                    type="text"
                    value="{{ old('contact_name', $model->contact_name ?? '') }}"
                    required
                    maxlength="255"
                    placeholder="Nama keluarga / penanggung jawab pasien"
                    class="{{ $errors->has('contact_name') ? $inputError : $inputNormal }}"
                >
                @error('contact_name')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="contact_phone" class="mb-1.5 block text-sm font-semibold text-slate-700">Nomor WhatsApp <span class="text-red-500">*</span></label>
                <input
                    id="contact_phone"
                    name="contact_phone"
                    type="tel"
                    inputmode="tel"
                    value="{{ old('contact_phone', $model->contact_phone ?? '') }}"
                    required
                    maxlength="20"
                    placeholder="Contoh: 081234567890"
                    class="{{ $errors->has('contact_phone') ? $inputError : $inputNormal }}"
                >
                @error('contact_phone')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-xs text-slate-500">Gunakan nomor seluler Indonesia aktif, misalnya 081234567890 atau +6281234567890.</p>
            </div>

            <div class="sm:col-span-2">
                <label for="notes" class="mb-1.5 block text-sm font-semibold text-slate-700">Catatan Tambahan</label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="4"
                    maxlength="2000"
                    placeholder="Informasi tambahan seperti ruang rawat, jadwal operasi, atau kondisi pasien (opsional)."
                    class="{{ $errors->has('notes') ? $inputError : $inputNormal }}"
                >{{ old('notes', $model->notes ?? '') }}</textarea>
                @error('notes')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    @if ($editing)
        <!-- Status -->
        <section>
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <x-icon name="refresh" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Status Permintaan</h2>
                    <p class="text-xs text-slate-500">Tandai terpenuhi bila donor sudah ditemukan.</p>
                </div>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="status" class="mb-1.5 block text-sm font-semibold text-slate-700">Status <span class="text-red-500">*</span></label>
                    <select id="status" name="status" required class="{{ $errors->has('status') ? $selectError : $selectNormal }}">
                        <option value="{{ \App\Models\BloodRequest::STATUS_NEEDED }}" @selected(old('status', $model->status ?? \App\Models\BloodRequest::STATUS_NEEDED) === \App\Models\BloodRequest::STATUS_NEEDED)>Dibutuhkan</option>
                        <option value="{{ \App\Models\BloodRequest::STATUS_FULFILLED }}" @selected(old('status', $model->status ?? '') === \App\Models\BloodRequest::STATUS_FULFILLED)>Terpenuhi</option>
                    </select>
                    @error('status')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-start gap-2.5 rounded-xl bg-slate-50 p-3.5 text-xs leading-relaxed text-slate-500 sm:mt-7">
                    <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                    <p>Status <span class="font-semibold text-slate-700">Kedaluwarsa</span> dihitung otomatis bila status masih &ldquo;Dibutuhkan&rdquo; dan batas waktu sudah lewat. Data tidak dihapus dan tetap tersimpan sebagai riwayat.</p>
                </div>
            </div>
        </section>
    @endif

    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
        <a href="{{ $cancelUrl }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-6 py-3 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
            <x-icon name="check" class="h-4 w-4" />
            {{ $submitLabel ?? 'Simpan Permintaan' }}
        </button>
    </div>
</form>
