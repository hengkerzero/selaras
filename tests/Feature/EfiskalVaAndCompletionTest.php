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

class EfiskalVaAndCompletionTest extends TestCase
{
    use RefreshDatabase;

    private function seedCase(MutationStatus $status): array
    {
        $sby = SamsatOffice::create(['office_code' => 'SBY-01', 'name' => 'Samsat Surabaya Selatan', 'province' => 'Jawa Timur', 'city' => 'Surabaya', 'address' => 'Jl. Ahmad Yani']);
        $slm = SamsatOffice::create(['office_code' => 'SLM-01', 'name' => 'Samsat Sleman', 'province' => 'DI Yogyakarta', 'city' => 'Sleman', 'address' => 'Jl. Magelang']);
        $yk = SamsatOffice::create(['office_code' => 'YK-01', 'name' => 'Samsat Kota Yogyakarta', 'province' => 'DI Yogyakarta', 'city' => 'Yogyakarta', 'address' => 'Jl. Tentara Pelajar']);

        $pemohon = User::factory()->create(['role' => 'pemohon']);
        $originOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);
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
            'status' => $status->value,
            'pnbp_total' => 535000,
            'physical_check_hash' => hash('sha256', 'seed-hash'),
        ]);

        return [$mutation, $pemohon, $originOfficer, $destOfficer];
    }

    public function test_origin_and_dest_officers_and_pemohon_complete_clearance_va_payment_and_final_plate(): void
    {
        Storage::fake('local');
        [$mutation, $pemohon, $originOfficer, $destOfficer] = $this->seedCase(MutationStatus::ORIGIN_CLEARANCE);

        $this->actingAs($originOfficer)
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/terbitkan-efiskal")
            ->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::DEST_REGISTRATION->value, $mutation->status);
        $this->assertMatchesRegularExpression('/^FISK\/SBY-01\/\d{4}\/\d{2}\/\d{5}$/', (string) $mutation->fiscal_number);
        $this->assertNotNull($mutation->temp_permit_expires_at);

        $this->actingAs($destOfficer)
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/terbitkan-va")
            ->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::AWAITING_PAYMENT->value, $mutation->status);
        $this->assertMatchesRegularExpression('/^8810 \d{4} \d{5}$/', (string) $mutation->virtual_account_no);
        $this->assertNull($mutation->sla_deadline);

        $this->actingAs($pemohon)
            ->post("/pemohon/pengajuan/{$mutation->tracking_code}/bayar", [
                'bukti_bayar' => UploadedFile::fake()->create('struk.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::PAYMENT_VERIFICATION->value, $mutation->status);
        $this->assertNotNull($mutation->sla_deadline);

        $this->actingAs($destOfficer)
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/selesaikan", [
                'new_plate_number' => 'INVALID',
                'pickup_schedule' => 'Senin, 21 Des 2026 09:00 WIB',
            ])
            ->assertSessionHasErrors('new_plate_number');

        $this->actingAs($destOfficer)
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/selesaikan", [
                'new_plate_number' => 'AB 4821 XY',
                'pickup_schedule' => 'Senin, 21 Des 2026 09:00 WIB',
            ])
            ->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::COMPLETED->value, $mutation->status);
        $this->assertSame('AB 4821 XY', $mutation->vehicle->new_plate_number);
        $this->assertNull($mutation->sla_deadline);
    }

    public function test_payment_upload_returns_409_when_not_awaiting_payment(): void
    {
        Storage::fake('local');
        [$mutation, $pemohon] = $this->seedCase(MutationStatus::DEST_REGISTRATION);

        $this->actingAs($pemohon)
            ->post("/pemohon/pengajuan/{$mutation->tracking_code}/bayar", [
                'bukti_bayar' => UploadedFile::fake()->create('struk.pdf', 100, 'application/pdf'),
            ])
            ->assertStatus(409);
    }
}
