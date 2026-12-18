<?php

namespace Database\Seeders;

use App\Models\Donor;
use App\Models\User;
use Illuminate\Database\Seeder;

class DonorSeeder extends Seeder
{
    /**
     * Membuat profil pendonor untuk sebagian akun pengguna (fitur data pendonor).
     */
    public function run(): void
    {
        $users = User::query()
            ->where('role', User::ROLE_USER)
            ->orderBy('id')
            ->take(4)
            ->get();

        $bloodTypes = ['O', 'A', 'B', 'AB'];
        $rhesusTypes = ['+', '-'];
        $cities = ['Surabaya', 'Bandung', 'Semarang', 'Yogyakarta'];

        foreach ($users as $index => $user) {
            $donor = Donor::query()->firstOrNew(['user_id' => $user->id]);

            // user_id adalah kunci relasi, diisi langsung di luar mass assignment.
            $donor->forceFill([
                'user_id' => $user->id,
                'blood_type' => $bloodTypes[$index % count($bloodTypes)],
                'rhesus' => $rhesusTypes[$index % count($rhesusTypes)],
                'contact_phone' => '0813'.str_pad((string) (20000000 + $index), 8, '0', STR_PAD_LEFT),
                'city' => $cities[$index % count($cities)],
                'availability' => $index === 3
                    ? Donor::AVAILABILITY_UNAVAILABLE
                    : Donor::AVAILABILITY_AVAILABLE,
                'notes' => $index === 3
                    ? 'Sedang dalam masa pemulihan, belum dapat mendonor.'
                    : 'Siap dihubungi jika dibutuhkan.',
            ]);

            $donor->save();
        }
    }
}
