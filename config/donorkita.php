<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Administrator Awal (Seeder)
    |--------------------------------------------------------------------------
    |
    | Kredensial ini hanya dipakai oleh AdminSeeder untuk membuat satu akun
    | administrator default. Ubah nilainya sebelum menjalankan seeder di
    | lingkungan produksi. Jangan pernah mengisi role admin lewat form publik.
    |
    */

    'admin' => [
        'name' => env('DONORKITA_ADMIN_NAME', 'Administrator DonorKita'),
        'email' => env('DONORKITA_ADMIN_EMAIL', 'admin@donorkita.test'),
        'password' => env('DONORKITA_ADMIN_PASSWORD', 'Admin12345'),
    ],

];
