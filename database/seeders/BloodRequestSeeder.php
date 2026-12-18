<?php

namespace Database\Seeders;

use App\Models\BloodRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class BloodRequestSeeder extends Seeder
{
    /**
     * Membuat 15 data permintaan darah dengan variasi golongan darah,
     * rhesus, urgensi, status, serta beberapa data kedaluwarsa.
     */
    public function run(): void
    {
        if (BloodRequest::query()->exists()) {
            return;
        }

        $users = User::query()
            ->where('role', User::ROLE_USER)
            ->orderBy('id')
            ->take(5)
            ->get();

        if ($users->isEmpty()) {
            $users = User::factory()->count(5)->create();
        }

        $hospitals = [
            ['name' => 'RSUD Dr. Soetomo', 'address' => 'Jl. Mayjen Prof. Dr. Moestopo No. 6-8, Surabaya'],
            ['name' => 'RSUP Dr. Cipto Mangunkusumo', 'address' => 'Jl. Diponegoro No. 71, Jakarta Pusat'],
            ['name' => 'RS Hasan Sadikin', 'address' => 'Jl. Pasteur No. 38, Bandung'],
            ['name' => 'RSUD Saiful Anwar', 'address' => 'Jl. Jaksa Agung Suprapto No. 2, Malang'],
            ['name' => 'RSUP Dr. Kariadi', 'address' => 'Jl. Dr. Sutomo No. 16, Semarang'],
        ];

        $bloodTypes = ['A', 'B', 'AB', 'O'];
        $rhesusTypes = ['+', '-'];
        $notesPool = [
            'Mohon segera menghubungi keluarga pasien bila bersedia donor.',
            'Pasien sedang menunggu tindakan operasi.',
            'Dibutuhkan segera untuk transfusi rutin.',
            'Keluarga pasien akan berterima kasih atas bantuan Anda.',
        ];

        for ($i = 0; $i < 15; $i++) {
            $isFulfilled = in_array($i, [0, 5, 10], true);
            $isExpired = in_array($i, [3, 11], true);
            $isUrgent = ! $isFulfilled && ! $isExpired && in_array($i, [1, 6, 9, 12], true);

            $createdAt = now()->subDays(15 - $i)->setTime(8 + ($i % 10), 0);

            if ($isFulfilled) {
                $deadline = now()->addDays(2 + ($i % 3))->setTime(14, 0);
            } elseif ($isExpired) {
                $deadline = now()->subDays(1 + ($i % 2))->setTime(12, 0);
            } elseif ($isUrgent) {
                $deadline = now()->addHours(12 + (($i % 4) * 6))->setTime(20, 0);
            } else {
                $deadline = now()->addDays(3 + ($i % 7))->setTime(17, 0);
            }

            $hospital = $hospitals[$i % count($hospitals)];
            $user = $users[$i % $users->count()];

            BloodRequest::factory()->create([
                'user_id' => $user->id,
                'patient_name' => fake()->name(),
                'blood_type' => $bloodTypes[$i % count($bloodTypes)],
                'rhesus' => $rhesusTypes[$i % count($rhesusTypes)],
                'bags_needed' => ($i % 4) + 1,
                'hospital_name' => $hospital['name'],
                'hospital_address' => $hospital['address'],
                'deadline' => $deadline,
                'urgency' => $isUrgent ? BloodRequest::URGENCY_URGENT : BloodRequest::URGENCY_NORMAL,
                'contact_name' => $user->name,
                'contact_phone' => '0812'.str_pad((string) (10000000 + $i), 8, '0', STR_PAD_LEFT),
                'notes' => $notesPool[$i % count($notesPool)],
                'status' => $isFulfilled ? BloodRequest::STATUS_FULFILLED : BloodRequest::STATUS_NEEDED,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }
    }
}
