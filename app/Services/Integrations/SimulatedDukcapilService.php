<?php

namespace App\Services\Integrations;

use App\Contracts\DukcapilServiceInterface;

class SimulatedDukcapilService implements DukcapilServiceInterface
{
    public function verifyNik(string $nik): array
    {
        $valid = preg_match('/^\d{16}$/', $nik) === 1;

        return [
            'valid' => $valid,
            'nik' => $nik,
            'message' => $valid ? 'NIK valid (simulasi Dukcapil).' : 'NIK harus terdiri dari 16 digit angka.',
        ];
    }
}
