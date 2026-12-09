<?php

namespace App\Contracts;

interface DukcapilServiceInterface
{
    /**
     * @return array{valid: bool, nik: string, message: string}
     */
    public function verifyNik(string $nik): array;
}
