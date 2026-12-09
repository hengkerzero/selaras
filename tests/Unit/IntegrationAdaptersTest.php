<?php

namespace Tests\Unit;

use App\Contracts\DukcapilServiceInterface;
use App\Contracts\EriPolriServiceInterface;
use App\Contracts\PaymentGatewayInterface;
use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IntegrationAdaptersTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_gateway_calculates_pnbp_and_formats_va(): void
    {
        $gateway = app(PaymentGatewayInterface::class);

        $r2 = $gateway->calculatePnbp('roda_2_3');
        $this->assertSame(150000, $r2['origin_fee']);
        $this->assertSame(385000, $r2['dest_total']);
        $this->assertSame(535000, $r2['total']);

        $r4 = $gateway->calculatePnbp('roda_4_plus');
        $this->assertSame(250000, $r4['origin_fee']);
        $this->assertSame(675000, $r4['dest_total']);
        $this->assertSame(925000, $r4['total']);

        $request = new MutationRequest;
        $request->id = 42;
        $this->assertMatchesRegularExpression('/^8810 \d{4} 00042$/', $gateway->createVirtualAccount($request));
    }

    public function test_dukcapil_and_eri_polri_adapters(): void
    {
        $dukcapil = app(DukcapilServiceInterface::class);
        $this->assertTrue($dukcapil->verifyNik('3578010101010002')['valid']);
        $this->assertFalse($dukcapil->verifyNik('123')['valid']);

        $sby = SamsatOffice::create(['office_code' => 'SBY-01', 'name' => 'Samsat Surabaya', 'province' => 'Jatim', 'city' => 'Surabaya', 'address' => 'Jl. A']);
        $yk = SamsatOffice::create(['office_code' => 'YK-01', 'name' => 'Samsat Jogja', 'province' => 'DIY', 'city' => 'Jogja', 'address' => 'Jl. B']);
        $user = User::factory()->create();
        $vehicle = Vehicle::create([
            'user_id' => $user->id,
            'plate_number' => 'L 4521 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Vario',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK123456',
            'engine_no' => 'JFZ1E1123456',
            'registered_owner_name' => $user->name,
        ]);

        MutationRequest::create([
            'tracking_code' => 'MUT-2026-00142',
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 535000,
        ]);

        $eri = app(EriPolriServiceInterface::class);
        $this->assertNotNull($eri->checkActiveDuplicate('l 4521 xy', 'OTHER'));
        $this->assertTrue($eri->verifyPhysicalNumbers($vehicle, 'mh1j fz110pk123456', 'jfz1e 1123456'));
    }
}
