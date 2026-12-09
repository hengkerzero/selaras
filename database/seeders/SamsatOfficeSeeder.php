<?php

namespace Database\Seeders;

use App\Models\SamsatOffice;
use Illuminate\Database\Seeder;

/**
 * Seeder awal untuk 6 kantor Samsat wajib SELARAS (idempoten via Eloquent updateOrCreate).
 */
class SamsatOfficeSeeder extends Seeder
{
    /**
     * Mengisi tabel samsat_offices dengan 6 kantor referensi demo & pengujian.
     */
    public function run(): void
    {
        $offices = [
            [
                'office_code' => 'SBY-01',
                'name' => 'Samsat Surabaya Selatan',
                'province' => 'Jawa Timur',
                'city' => 'Surabaya',
                'address' => 'Jl. Ahmad Yani No. 238, Gayungan, Surabaya',
            ],
            [
                'office_code' => 'MLG-01',
                'name' => 'Samsat Malang Kota',
                'province' => 'Jawa Timur',
                'city' => 'Malang',
                'address' => 'Jl. S. Supriadi No. 80, Sukun, Malang',
            ],
            [
                'office_code' => 'KDR-01',
                'name' => 'Samsat Kediri Kota',
                'province' => 'Jawa Timur',
                'city' => 'Kediri',
                'address' => 'Jl. Supersemar No. 85, Ngronggo, Kediri',
            ],
            [
                'office_code' => 'SLM-01',
                'name' => 'Samsat Sleman',
                'province' => 'DI Yogyakarta',
                'city' => 'Sleman',
                'address' => 'Jl. Magelang KM 12,5, Tridadi, Sleman',
            ],
            [
                'office_code' => 'YK-01',
                'name' => 'Samsat Kota Yogyakarta',
                'province' => 'DI Yogyakarta',
                'city' => 'Yogyakarta',
                'address' => 'Jl. Tentara Pelajar No. 13, Bumijo, Yogyakarta',
            ],
            [
                'office_code' => 'SMG-01',
                'name' => 'Samsat Semarang I',
                'province' => 'Jawa Tengah',
                'city' => 'Semarang',
                'address' => 'Jl. Brigjen Sudiarto No. 5, Pedurungan, Semarang',
            ],
        ];

        // Gunakan updateOrCreate agar seeder aman dijalankan berulang kali (idempoten)
        foreach ($offices as $office) {
            SamsatOffice::updateOrCreate(
                ['office_code' => $office['office_code']],
                [
                    'name' => $office['name'],
                    'province' => $office['province'],
                    'city' => $office['city'],
                    'address' => $office['address'],
                ]
            );
        }
    }
}
