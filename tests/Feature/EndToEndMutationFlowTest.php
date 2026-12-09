<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndMutationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_end_to_end_flow_from_physical_check_to_completed_and_public_verification(): void
    {
        Storage::fake('local');

        $sby = SamsatOffice::create(['office_code' => 'SBY-01', 'name' => 'Samsat Surabaya Selatan', 'province' => 'Jawa Timur', 'city' => 'Surabaya', 'address' => 'Jl. Ahmad Yani']);
        $slm = SamsatOffice::create(['office_code' => 'SLM-01', 'name' => 'Samsat Sleman', 'province' => 'DI Yogyakarta', 'city' => 'Sleman', 'address' => 'Jl. Magelang']);
        $yk = SamsatOffice::create(['office_code' => 'YK-01', 'name' => 'Samsat Kota Yogyakarta', 'province' => 'DI Yogyakarta', 'city' => 'Yogyakarta', 'address' => 'Jl. Tentara Pelajar']);

        $pemohon = User::factory()->create(['nik' => '3578010101010002', 'role' => 'pemohon']);
        $originOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);
        $helperOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $slm->id]);
        $destOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $yk->id]);

        $vehicle = Vehicle::create([
            'user_id' => $pemohon->id,
            'plate_number' => 'L 4521 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK123456',
            'engine_no' => 'JFZ1E1123456',
            'registered_owner_name' => $pemohon->name,
        ]);

        $mutation = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00142',
            'user_id' => $pemohon->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::AWAITING_HELPER_CHECK->value,
            'pnbp_total' => 535000,
        ]);

        $this->actingAs($helperOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/cek-fisik", [
            'chassis_no' => 'MH1JFZ110PK123456',
            'engine_no' => 'JFZ1E1123456',
            'foto_gesek' => UploadedFile::fake()->create('gesek.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('success');

        $this->actingAs($originOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/terbitkan-efiskal")
            ->assertSessionHas('success');

        $this->actingAs($destOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/terbitkan-va")
            ->assertSessionHas('success');

        $this->actingAs($pemohon)->post("/pemohon/pengajuan/{$mutation->tracking_code}/bayar", [
            'bukti_bayar' => UploadedFile::fake()->create('struk.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('success');

        $this->actingAs($destOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/selesaikan", [
            'new_plate_number' => 'AB 4821 XY',
            'pickup_schedule' => 'Senin, 21 Des 2026 09:00 WIB',
        ])->assertSessionHas('success');

        $this->get("/verifikasi/{$mutation->tracking_code}")
            ->assertOk()
            ->assertSee('Mutasi Selesai')
            ->assertSee('AB 4821 XY')
            ->assertSee('3578********0002');
    }
}
