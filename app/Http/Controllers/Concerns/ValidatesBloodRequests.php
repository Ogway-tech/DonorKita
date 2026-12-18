<?php

namespace App\Http\Controllers\Concerns;

use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

trait ValidatesBloodRequests
{
    /**
     * Validasi input permintaan darah dan mengembalikan data yang tervalidasi saja.
     *
     * @return array<string, mixed>
     */
    protected function validateBloodRequest(Request $request, bool $isUpdate = false): array
    {
        if ($request->filled('contact_phone')) {
            $request->merge([
                'contact_phone' => preg_replace('/[\s\-().]+/', '', (string) $request->input('contact_phone')),
            ]);
        }

        $rules = [
            'patient_name' => ['required', 'string', 'max:255'],
            'blood_type' => ['required', 'string', Rule::in(BloodRequest::BLOOD_TYPES)],
            'rhesus' => ['required', 'string', Rule::in(BloodRequest::RHESUS_TYPES)],
            'bags_needed' => ['required', 'integer', 'min:1', 'max:100'],
            'hospital_name' => ['required', 'string', 'max:255'],
            'hospital_address' => ['nullable', 'string', 'max:500'],
            'deadline' => $isUpdate
                ? ['required', 'date']
                : ['required', 'date', 'after:now'],
            'urgency' => ['required', 'string', Rule::in(BloodRequest::URGENCIES)],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:20', 'regex:/^(?:\+62|62|0)8[1-9][0-9]{6,11}$/'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];

        if ($isUpdate) {
            $rules['status'] = ['required', 'string', Rule::in(BloodRequest::STATUSES)];
        }

        return $request->validate($rules, [
            'required' => ':Attribute wajib diisi.',
            'string' => ':Attribute harus berupa teks.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'date' => ':Attribute harus berupa tanggal dan waktu yang valid.',
            'max' => ':Attribute maksimal :max karakter.',
            'bags_needed.min' => 'Jumlah kantong darah minimal 1 kantong.',
            'bags_needed.max' => 'Jumlah kantong darah maksimal 100 kantong.',
            'deadline.after' => 'Batas waktu harus setelah waktu sekarang.',
            'contact_phone.regex' => 'Nomor WhatsApp harus berupa nomor seluler Indonesia yang valid (contoh: 081234567890).',
            'urgency.in' => 'Tingkat urgensi tidak valid.',
            'blood_type.in' => 'Golongan darah tidak valid.',
            'rhesus.in' => 'Rhesus tidak valid.',
            'status.in' => 'Status permintaan tidak valid.',
        ], [
            'patient_name' => 'nama pasien',
            'blood_type' => 'golongan darah',
            'rhesus' => 'rhesus',
            'bags_needed' => 'jumlah kantong',
            'hospital_name' => 'nama rumah sakit',
            'hospital_address' => 'alamat rumah sakit',
            'deadline' => 'batas waktu',
            'urgency' => 'tingkat urgensi',
            'contact_name' => 'nama kontak',
            'contact_phone' => 'nomor WhatsApp',
            'notes' => 'catatan',
            'status' => 'status permintaan',
        ]);
    }
}
