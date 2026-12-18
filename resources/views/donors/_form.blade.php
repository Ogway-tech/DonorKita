@php
    $editing = $isEdit ?? false;
    $model = $donor ?? null;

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

    <!-- Data Pendonor -->
    <section>
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                <x-icon name="heart" class="h-5 w-5" />
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Data Pendonor</h2>
                <p class="text-xs text-slate-500">Golongan darah dan ketersediaan Anda untuk mendonor.</p>
            </div>
        </div>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="blood_type" class="mb-1.5 block text-sm font-semibold text-slate-700">Golongan Darah <span class="text-red-500">*</span></label>
                <select id="blood_type" name="blood_type" required class="{{ $errors->has('blood_type') ? $selectError : $selectNormal }}">
                    <option value="" disabled @selected(old('blood_type', $model->blood_type ?? '') === '')>Pilih golongan darah</option>
                    @foreach (\App\Models\Donor::BLOOD_TYPES as $type)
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
                    @foreach (\App\Models\Donor::RHESUS_TYPES as $rhesus)
                        <option value="{{ $rhesus }}" @selected(old('rhesus', $model->rhesus ?? '') === $rhesus)>{{ $rhesus }} ({{ $rhesus === '+' ? 'Positif' : 'Negatif' }})</option>
                    @endforeach
                </select>
                @error('rhesus')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="availability" class="mb-1.5 block text-sm font-semibold text-slate-700">Status Ketersediaan <span class="text-red-500">*</span></label>
                <select id="availability" name="availability" required class="{{ $errors->has('availability') ? $selectError : $selectNormal }}">
                    <option value="{{ \App\Models\Donor::AVAILABILITY_AVAILABLE }}" @selected(old('availability', $model->availability ?? \App\Models\Donor::AVAILABILITY_AVAILABLE) === \App\Models\Donor::AVAILABILITY_AVAILABLE)>Bersedia Donor — siap dihubungi</option>
                    <option value="{{ \App\Models\Donor::AVAILABILITY_UNAVAILABLE }}" @selected(old('availability', $model->availability ?? '') === \App\Models\Donor::AVAILABILITY_UNAVAILABLE)>Tidak Bersedia — sedang tidak bisa</option>
                </select>
                @error('availability')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="city" class="mb-1.5 block text-sm font-semibold text-slate-700">Kota / Domisili <span class="text-red-500">*</span></label>
                <input
                    id="city"
                    name="city"
                    type="text"
                    value="{{ old('city', $model->city ?? '') }}"
                    required
                    maxlength="255"
                    placeholder="Contoh: Surabaya"
                    class="{{ $errors->has('city') ? $inputError : $inputNormal }}"
                >
                @error('city')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <!-- Kontak -->
    <section>
        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <x-icon name="chat" class="h-5 w-5" />
            </span>
            <div>
                <h2 class="text-base font-bold text-slate-900">Kontak &amp; Catatan</h2>
                <p class="text-xs text-slate-500">Kontak hanya dapat dilihat oleh pengguna yang sudah login.</p>
            </div>
        </div>

        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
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
                    placeholder="Informasi tambahan seperti jadwal ketersediaan, lokasi donor favorit, atau catatan lain (opsional)."
                    class="{{ $errors->has('notes') ? $inputError : $inputNormal }}"
                >{{ old('notes', $model->notes ?? '') }}</textarea>
                @error('notes')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
        <a href="{{ $cancelUrl }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            Batal
        </a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-6 py-3 text-sm font-bold text-white shadow-sm shadow-red-600/25 transition hover:bg-red-700">
            <x-icon name="check" class="h-4 w-4" />
            {{ $submitLabel ?? 'Simpan Profil Pendonor' }}
        </button>
    </div>
</form>
