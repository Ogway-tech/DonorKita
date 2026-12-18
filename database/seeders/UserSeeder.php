<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Membuat minimal 5 akun pengguna biasa dengan role default database "user".
     */
    public function run(): void
    {
        $names = [
            'Rina Wijaya',
            'Dimas Pratama',
            'Siti Nurhaliza',
            'Andi Setiawan',
            'Maya Lestari',
        ];

        foreach ($names as $index => $name) {
            $number = $index + 1;

            $user = User::query()->firstOrNew([
                'email' => "user{$number}@donorkita.test",
            ]);

            // Role sengaja tidak diisi: kolom role memiliki default "user" di database.
            $user->forceFill([
                'name' => $name,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]);

            $user->save();
        }
    }
}
