<?php

namespace Database\Seeders;

use App\Models\SamsatOffice;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder awal untuk 4 akun Quick Login Demo SELARAS (idempoten via Eloquent updateOrCreate).
 */
class DemoUserSeeder extends Seeder
{
    /**
     * Mengisi tabel users dengan 1 akun pemohon & 3 akun petugas Samsat lintas kantor.
     */
    public function run(): void
    {
        // Ambil pemetaan office_code => id agar petugas terhubung ke kantor Samsat yang benar
        $offices = SamsatOffice::query()
            ->whereIn('office_code', ['SBY-01', 'SLM-01', 'YK-01'])
            ->pluck('id', 'office_code');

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

        foreach ($demoUsers as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'nik' => $account['nik'],
                    'phone' => $account['phone'],
                    'role' => $account['role'],
                    'samsat_office_id' => $account['samsat_office_id'],
                    'password' => $demoPasswordHash,
                ]
            );

            // Set email_verified_at via forceFill karena tidak masuk #[Fillable] pada model User
            if ($user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }
    }
}
