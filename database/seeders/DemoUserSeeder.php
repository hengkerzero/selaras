<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * Seeder awal untuk 4 akun Quick Login Demo SELARAS (idempoten via Query Builder).
 */
class DemoUserSeeder extends Seeder
{
    /**
     * Mengisi tabel users dengan 1 akun pemohon & 3 akun petugas Samsat lintas kantor.
     */
    public function run(): void
    {
        // Guard aman: pastikan tabel & kolom tambahan dari Issue #1 sudah tersedia
        if (
            ! Schema::hasTable('users')
            || ! Schema::hasTable('samsat_offices')
            || ! Schema::hasColumns('users', ['nik', 'phone', 'role', 'samsat_office_id'])
        ) {
            $this->command?->warn('DemoUserSeeder dilewati: kolom SELARAS pada tabel users atau samsat_offices belum tersedia (menunggu Issue #1).');

            return;
        }

        // Ambil pemetaan office_code => id agar petugas terhubung ke kantor Samsat yang benar
        $offices = DB::table('samsat_offices')
            ->whereIn('office_code', ['SBY-01', 'SLM-01', 'YK-01'])
            ->pluck('id', 'office_code');

        $now = now();
        $demoPasswordHash = Hash::make('password');

        $demoUsers = [
            [
                'email' => 'pemohon@demo.id',
                'name' => 'Budi Santoso',
                'nik' => '3578010101010002',
                'phone' => '081234567890',
                'role' => 'pemohon',
                'samsat_office_id' => null,
            ],
            [
                'email' => 'petugas.surabaya@demo.id',
                'name' => 'Petugas Samsat Surabaya Selatan',
                'nik' => null,
                'phone' => '081331000001',
                'role' => 'petugas_samsat',
                'samsat_office_id' => $offices['SBY-01'] ?? null,
            ],
            [
                'email' => 'petugas.sleman@demo.id',
                'name' => 'Petugas Samsat Sleman',
                'nik' => null,
                'phone' => '081328000002',
                'role' => 'petugas_samsat',
                'samsat_office_id' => $offices['SLM-01'] ?? null,
            ],
            [
                'email' => 'petugas.jogja@demo.id',
                'name' => 'Petugas Samsat Kota Yogyakarta',
                'nik' => null,
                'phone' => '081328000003',
                'role' => 'petugas_samsat',
                'samsat_office_id' => $offices['YK-01'] ?? null,
            ],
        ];

        foreach ($demoUsers as $user) {
            $exists = DB::table('users')
                ->where('email', $user['email'])
                ->exists();

            $payload = [
                'name' => $user['name'],
                'nik' => $user['nik'],
                'phone' => $user['phone'],
                'role' => $user['role'],
                'samsat_office_id' => $user['samsat_office_id'],
                'password' => $demoPasswordHash,
                'email_verified_at' => $now,
                'updated_at' => $now,
            ];

            if (! $exists) {
                $payload['created_at'] = $now;
            }

            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                $payload
            );
        }
    }
}
