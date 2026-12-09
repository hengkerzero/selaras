<?php

namespace App\Contracts;

use App\Models\MutationRequest;
use App\Models\Vehicle;

interface EriPolriServiceInterface
{
    public function checkActiveDuplicate(string $plateNumber, string $chassisNo): ?MutationRequest;

    public function verifyPhysicalNumbers(Vehicle $vehicle, string $chassisNo, string $engineNo): bool;
}
