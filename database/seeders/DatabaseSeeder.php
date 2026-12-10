<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Orkestrator seeder utama aplikasi SELARAS.
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Menjalankan seeder master data kantor Samsat dan akun demo secara berurutan.
     */
    public function run(): void
    {
        // Urutan wajib: SamsatOfficeSeeder harus jalan lebih dulu sebelum DemoUserSeeder
        $this->call([
            SamsatOfficeSeeder::class,
            DemoUserSeeder::class,
            DemoMutationSeeder::class,
        ]);
    }
}
