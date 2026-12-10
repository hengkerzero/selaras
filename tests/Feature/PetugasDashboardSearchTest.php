<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PetugasDashboardSearchTest extends TestCase
{
    use RefreshDatabase;

    private function seedQueues(): array
    {
        $sby = SamsatOffice::create([
            'office_code' => 'SBY-01',
            'name' => 'Samsat Surabaya Selatan',
            'province' => 'Jawa Timur',
            'city' => 'Surabaya',
            'address' => 'Jl. Ahmad Yani No. 1',
        ]);
        $slm = SamsatOffice::create([
            'office_code' => 'SLM-01',
            'name' => 'Samsat Sleman',
            'province' => 'DI Yogyakarta',
            'city' => 'Sleman',
            'address' => 'Jl. Magelang KM 10',
        ]);
        $yk = SamsatOffice::create([
            'office_code' => 'YK-01',
            'name' => 'Samsat Kota Yogyakarta',
            'province' => 'DI Yogyakarta',
            'city' => 'Yogyakarta',
            'address' => 'Jl. Tentara Pelajar No. 1',
        ]);
        $mlg = SamsatOffice::create([
            'office_code' => 'MLG-01',
            'name' => 'Samsat Malang Kota',
            'province' => 'Jawa Timur',
            'city' => 'Malang',
            'address' => 'Jl. S. Supriadi No. 80',
        ]);

        $andi = User::factory()->create(['role' => 'pemohon', 'name' => 'Andi Pratama']);
        $siti = User::factory()->create(['role' => 'pemohon', 'name' => 'Siti Rahayu']);
        $sbyOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);

        $addCase = function (User $owner, string $code, string $plate, ?string $newPlate, int $originId, int $helperId, int $destId, string $status): void {
            $vehicle = Vehicle::create([
                'user_id' => $owner->id,
                'plate_number' => $plate,
                'new_plate_number' => $newPlate,
                'vehicle_category' => 'roda_2_3',
                'brand_model' => 'Honda Vario',
                'manufacture_year' => 2023,
                'color' => 'Hitam',
                'chassis_no' => 'MH1'.str_pad(preg_replace('/\D+/', '', $code) ?? '00001', 14, '0', STR_PAD_LEFT),
                'engine_no' => 'ENG'.str_pad(preg_replace('/\D+/', '', $code) ?? '00001', 9, '0', STR_PAD_LEFT),
                'registered_owner_name' => $owner->name,
            ]);

            MutationRequest::create([
                'tracking_code' => $code,
                'user_id' => $owner->id,
                'vehicle_id' => $vehicle->id,
                'mutation_type' => 'pindah_domisili',
                'origin_office_id' => $originId,
                'helper_office_id' => $helperId,
                'dest_office_id' => $destId,
                'status' => $status,
                'pnbp_total' => 535000,
                'sla_deadline' => now()->addHours(12),
            ]);
        };

        $addCase($andi, 'MUT-2026-00145', 'L 6093 WQ', null, $sby->id, $slm->id, $yk->id, MutationStatus::PENDING_DOC_CHECK->value);
        $addCase($siti, 'MUT-2026-00146', 'L 7788 ZZ', null, $sby->id, $slm->id, $yk->id, MutationStatus::PENDING_DOC_CHECK->value);
        $addCase($siti, 'MUT-2026-00201', 'N 2222 BB', null, $mlg->id, $sby->id, $yk->id, MutationStatus::AWAITING_HELPER_CHECK->value);
        $addCase($andi, 'MUT-2026-00301', 'N 1829 AB', 'AB 1945 XY', $mlg->id, $yk->id, $sby->id, MutationStatus::PAYMENT_VERIFICATION->value);
        $addCase($andi, 'MUT-2026-00999', 'AG 9999 XX', null, $mlg->id, $slm->id, $yk->id, MutationStatus::PENDING_DOC_CHECK->value);

        return [$sbyOfficer];
    }

    public function test_search_filters_by_tracking_code_plate_new_plate_and_applicant_name_preserving_active_tab(): void
    {
        [$sbyOfficer] = $this->seedQueues();

        $byPlate = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=keluar&q=L+6093+WQ');
        $byPlate->assertOk();
        $byPlate->assertSee('MUT-2026-00145');
        $byPlate->assertDontSee('MUT-2026-00146');
        $byPlate->assertSee('name="tab" value="keluar"', false);

        $byCode = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=keluar&q=MUT-2026-00145');
        $byCode->assertOk();
        $byCode->assertSee('L 6093 WQ');
        $byCode->assertDontSee('L 7788 ZZ');

        $byNewPlate = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=masuk&q=AB+1945+XY');
        $byNewPlate->assertOk();
        $byNewPlate->assertSee('MUT-2026-00301');
        $byNewPlate->assertSee('name="tab" value="masuk"', false);

        $byApplicant = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=bantuan&q=Siti+Rahayu');
        $byApplicant->assertOk();
        $byApplicant->assertSee('MUT-2026-00201');
        $byApplicant->assertSee('name="tab" value="bantuan"', false);
    }

    public function test_search_respects_office_scoping_and_avoids_n_plus_one(): void
    {
        [$sbyOfficer] = $this->seedQueues();

        DB::flushQueryLog();
        DB::enableQueryLog();
        $response = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=keluar&q=MUT-2026-00999');
        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        $response->assertOk();
        $response->assertSee('Tidak ada hasil untuk: MUT-2026-00999');
        $this->assertLessThanOrEqual(8, $queryCount);
    }

    public function test_empty_search_result_displays_contextual_empty_state_with_reset_link(): void
    {
        [$sbyOfficer] = $this->seedQueues();

        $response = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=bantuan&q=TIDAK-ADA-999');

        $response->assertOk();
        $response->assertSee('Tidak ada hasil untuk: TIDAK-ADA-999');
        $response->assertSee('Reset Pencarian');
        $response->assertSee('Reset Filter');
        $response->assertSee(route('petugas.dashboard', ['tab' => 'bantuan']));
    }
}
