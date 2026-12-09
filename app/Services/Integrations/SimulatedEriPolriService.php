<?php

namespace App\Services\Integrations;

use App\Contracts\EriPolriServiceInterface;
use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\Vehicle;

class SimulatedEriPolriService implements EriPolriServiceInterface
{
    public function checkActiveDuplicate(string $plateNumber, string $chassisNo): ?MutationRequest
    {
        $normalizedPlate = strtoupper(trim($plateNumber));
        $normalizedChassis = strtoupper(preg_replace('/\s+/', '', $chassisNo) ?? '');

        return MutationRequest::query()
            ->whereNotIn('status', [
                MutationStatus::COMPLETED->value,
                MutationStatus::REJECTED->value,
            ])
            ->whereHas('vehicle', function ($query) use ($normalizedPlate, $normalizedChassis): void {
                $query->whereRaw('UPPER(plate_number) = ?', [$normalizedPlate])
                    ->orWhereRaw("UPPER(REPLACE(chassis_no, ' ', '')) = ?", [$normalizedChassis]);
            })
            ->first();
    }

    public function verifyPhysicalNumbers(Vehicle $vehicle, string $chassisNo, string $engineNo): bool
    {
        $normalize = static fn (string $value): string => strtoupper(preg_replace('/\s+/', '', $value) ?? '');

        return $normalize($vehicle->chassis_no) === $normalize($chassisNo)
            && $normalize($vehicle->engine_no) === $normalize($engineNo);
    }
}
