<?php

namespace App\Contracts;

use App\Models\MutationRequest;

interface PaymentGatewayInterface
{
    /**
     * @return array{origin_fee: int, dest_stnk: int, dest_tnkb: int, dest_bpkb: int, dest_total: int, bbnkb_ii: int, total: int}
     */
    public function calculatePnbp(string $vehicleCategory): array;

    public function createVirtualAccount(MutationRequest $request): string;
}
