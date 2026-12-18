<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Membuat satu akun administrator melalui seeder.
     * Kredensial default untuk pengembangan dapat diatur lewat .env.
     */
    public function run(): void
    {
        $email = (string) config('donorkita.admin.email', 'admin@donorkita.test');
        $name = (string) config('donorkita.admin.name', 'Administrator DonorKita');
        $password = (string) config('donorkita.admin.password', 'Admin12345');

        $admin = User::query()->firstOrNew(['email' => $email]);

        // Role diisi langsung (bukan mass assignment) agar tidak dapat dipalsukan dari form publik.
        $admin->forceFill([
            'name' => $name,
            'email_verified_at' => now(),
            'password' => Hash::make($password),
            'role' => User::ROLE_ADMIN,
        ]);

        $admin->save();
    }
}
