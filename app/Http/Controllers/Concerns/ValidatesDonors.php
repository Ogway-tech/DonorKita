<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

trait ValidatesDonors
{
    /**
     * Validasi input profil pendonor.
     *
     * @return array<string, mixed>
     */
    protected function validateDonor(Request $request): array
    {
        if ($request->filled('contact_phone')) {
            $request->merge([
                'contact_phone' => preg_replace('/[\s\-().]+/', '', (string) $request->input('contact_phone')),
            ]);
        }

        return $request->validate([
            'blood_type' => ['required', 'string', Rule::in(Donor::BLOOD_TYPES)],
            'rhesus' => ['required', 'string', Rule::in(Donor::RHESUS_TYPES)],
            'contact_phone' => ['required', 'string', 'max:20', 'regex:/^(?:\+62|62|0)8[1-9][0-9]{6,11}$/'],
            'city' => ['required', 'string', 'max:255'],
            'availability' => ['required', 'string', Rule::in(Donor::AVAILABILITIES)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'max' => ':Attribute maksimal :max karakter.',
            'blood_type.in' => 'Golongan darah tidak valid.',
            'rhesus.in' => 'Rhesus tidak valid.',
            'availability.in' => 'Status ketersediaan tidak valid.',
            'contact_phone.regex' => 'Nomor WhatsApp harus berupa nomor seluler Indonesia yang valid (contoh: 081234567890).',
        ], [
            'blood_type' => 'golongan darah',
            'rhesus' => 'rhesus',
            'contact_phone' => 'nomor WhatsApp',
            'city' => 'kota',
            'availability' => 'status ketersediaan',
            'notes' => 'catatan',
        ]);
    }
}
