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

class PhysicalCheckAndRejectTest extends TestCase
{
    use RefreshDatabase;

    private function seedCase(MutationStatus $status = MutationStatus::AWAITING_HELPER_CHECK): array
    {
        $sby = SamsatOffice::create(['office_code' => 'SBY-01', 'name' => 'Samsat Surabaya Selatan', 'province' => 'Jawa Timur', 'city' => 'Surabaya', 'address' => 'Jl. Ahmad Yani']);
        $slm = SamsatOffice::create(['office_code' => 'SLM-01', 'name' => 'Samsat Sleman', 'province' => 'DI Yogyakarta', 'city' => 'Sleman', 'address' => 'Jl. Magelang']);
        $yk = SamsatOffice::create(['office_code' => 'YK-01', 'name' => 'Samsat Kota Yogyakarta', 'province' => 'DI Yogyakarta', 'city' => 'Yogyakarta', 'address' => 'Jl. Tentara Pelajar']);

        $pemohon = User::factory()->create(['role' => 'pemohon']);
        $originOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);
        $helperOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $slm->id]);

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
            'status' => $status->value,
            'pnbp_total' => 535000,
        ]);

        return [$mutation, $originOfficer, $helperOfficer];
    }

    public function test_helper_officer_can_submit_matching_physical_check_case_insensitively(): void
    {
        Storage::fake('local');
        [$mutation, , $helperOfficer] = $this->seedCase();

        $response = $this->actingAs($helperOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/cek-fisik", [
            'chassis_no' => 'mh1j fz110pk 123456',
            'engine_no' => 'jfz1e 1123456',
            'foto_gesek' => UploadedFile::fake()->create('gesek.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHas('success');
        $mutation->refresh();

        $this->assertSame(MutationStatus::ORIGIN_CLEARANCE->value, $mutation->status);
        $this->assertSame(64, strlen((string) $mutation->physical_check_hash));
        $this->assertNotNull($mutation->physical_checked_at);
        $this->assertNotNull($mutation->sla_deadline);
        $this->assertDatabaseHas('mutation_documents', [
            'mutation_request_id' => $mutation->id,
            'doc_type' => 'cek_fisik',
            'status' => 'approved',
        ]);
    }

    public function test_physical_check_mismatch_returns_validation_error_and_stores_no_file(): void
    {
        Storage::fake('local');
        [$mutation, , $helperOfficer] = $this->seedCase();

        $response = $this->actingAs($helperOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/cek-fisik", [
            'chassis_no' => 'WRONGCHASSIS123',
            'engine_no' => 'JFZ1E1123456',
            'foto_gesek' => UploadedFile::fake()->create('gesek.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors('chassis_no');
        $this->assertSame(MutationStatus::AWAITING_HELPER_CHECK->value, $mutation->fresh()->status);
        $this->assertEmpty(Storage::disk('local')->allFiles());
    }

    public function test_non_helper_officer_gets_403_and_active_officer_can_reject_permanently(): void
    {
        [$mutation, $originOfficer, $helperOfficer] = $this->seedCase();

        $this->actingAs($originOfficer)
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/cek-fisik", [
                'chassis_no' => 'MH1JFZ110PK123456',
                'engine_no' => 'JFZ1E1123456',
                'foto_gesek' => UploadedFile::fake()->create('gesek.pdf', 100, 'application/pdf'),
            ])
            ->assertForbidden();

        $this->actingAs($helperOfficer)
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/tolak", [
                'rejection_reason' => 'Nomor rangka terindikasi ketokan tidak resmi.',
            ])
            ->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::REJECTED->value, $mutation->status);
        $this->assertNull($mutation->sla_deadline);
    }
}
