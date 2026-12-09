<?php

namespace App\Services\Integrations;

use App\Contracts\PaymentGatewayInterface;
use App\Models\MutationRequest;

class SimulatedPaymentGateway implements PaymentGatewayInterface
{
    public function calculatePnbp(string $vehicleCategory): array
    {
        if ($vehicleCategory === 'roda_4_plus') {
            return [
                'origin_fee' => 250000,
                'dest_stnk' => 200000,
                'dest_tnkb' => 100000,
                'dest_bpkb' => 375000,
                'dest_total' => 675000,
                'bbnkb_ii' => 0,
                'total' => 925000,
            ];
        }

        return [
            'origin_fee' => 150000,
            'dest_stnk' => 100000,
            'dest_tnkb' => 60000,
            'dest_bpkb' => 225000,
            'dest_total' => 385000,
            'bbnkb_ii' => 0,
            'total' => 535000,
        ];
    }

    public function createVirtualAccount(MutationRequest $request): string
    {
        return sprintf(
            '8810 %s %s',
            now()->format('Y'),
            str_pad((string) $request->id, 5, '0', STR_PAD_LEFT)
        );
    }
}
