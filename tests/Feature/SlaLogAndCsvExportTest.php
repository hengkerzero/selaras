<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationLog;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlaLogAndCsvExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_officer_can_view_sla_log_and_export_csv_while_pemohon_gets_403(): void
    {
        $sby = SamsatOffice::create(['office_code' => 'SBY-01', 'name' => 'Samsat Surabaya Selatan', 'province' => 'Jawa Timur', 'city' => 'Surabaya', 'address' => 'Jl. Ahmad Yani']);
        $yk = SamsatOffice::create(['office_code' => 'YK-01', 'name' => 'Samsat Kota Yogyakarta', 'province' => 'DI Yogyakarta', 'city' => 'Yogyakarta', 'address' => 'Jl. Tentara Pelajar']);

        $pemohon = User::factory()->create(['role' => 'pemohon']);
        $officer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);

        $vehicle = Vehicle::create([
            'user_id' => $pemohon->id,
            'plate_number' => 'L 6093 WQ',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Yamaha NMAX',
            'manufacture_year' => 2022,
            'color' => 'Abu-abu',
            'chassis_no' => 'MH3SG5610NJ123456',
            'engine_no' => 'G3L8E123456',
            'registered_owner_name' => $pemohon->name,
        ]);

        $mutation = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00145',
            'user_id' => $pemohon->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 535000,
        ]);

        MutationLog::create([
            'mutation_request_id' => $mutation->id,
            'actor_id' => $officer->id,
            'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
            'status_to' => MutationStatus::AWAITING_HELPER_CHECK->value,
            'title' => 'Berkas Disetujui',
            'description' => 'Selesai tepat waktu',
            'is_sla_overdue' => false,
            'created_at' => now(),
        ]);

        $this->actingAs($pemohon)->get('/petugas/sla-log')->assertForbidden();
        $this->actingAs($pemohon)->get('/petugas/sla-log/export')->assertForbidden();

        $this->actingAs($officer)
            ->get('/petugas/sla-log')
            ->assertOk()
            ->assertSee('MUT-2026-00145')
            ->assertSee('100%');

        $csv = $this->actingAs($officer)->get('/petugas/sla-log/export');
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));
    }

    public function test_sla_compliance_rate_excludes_non_audited_pemohon_and_paused_stages(): void
    {
        $sby = SamsatOffice::create(['office_code' => 'SBY-01', 'name' => 'Samsat Surabaya Selatan', 'province' => 'Jawa Timur', 'city' => 'Surabaya', 'address' => 'Jl. Ahmad Yani']);
        $yk = SamsatOffice::create(['office_code' => 'YK-01', 'name' => 'Samsat Kota Yogyakarta', 'province' => 'DI Yogyakarta', 'city' => 'Yogyakarta', 'address' => 'Jl. Tentara Pelajar']);

        $pemohon = User::factory()->create(['role' => 'pemohon']);
        $officer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);

        $vehicle = Vehicle::create([
            'user_id' => $pemohon->id,
            'plate_number' => 'L 7777 AA',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK777777',
            'engine_no' => 'JFZ1E777777',
            'registered_owner_name' => $pemohon->name,
        ]);

        $mutation = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00777',
            'user_id' => $pemohon->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::DEST_REGISTRATION->value,
            'pnbp_total' => 535000,
        ]);

        // Non-audited initial submission (status_from = null)
        MutationLog::create([
            'mutation_request_id' => $mutation->id,
            'actor_id' => $pemohon->id,
            'status_from' => null,
            'status_to' => MutationStatus::PENDING_DOC_CHECK->value,
            'title' => 'Pengajuan Mutasi Dikirim',
            'description' => 'Log non-SLA pemohon',
            'is_sla_overdue' => false,
            'created_at' => now()->subHours(30),
        ]);

        // Audited overdue stage (pending_doc_check)
        MutationLog::create([
            'mutation_request_id' => $mutation->id,
            'actor_id' => $officer->id,
            'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
            'status_to' => MutationStatus::AWAITING_HELPER_CHECK->value,
            'title' => 'Berkas Disetujui Terlambat',
            'description' => 'Melewati 24 jam',
            'is_sla_overdue' => true,
            'created_at' => now()->subHours(2),
        ]);

        // Audited on-time stage (origin_clearance)
        MutationLog::create([
            'mutation_request_id' => $mutation->id,
            'actor_id' => $officer->id,
            'status_from' => MutationStatus::ORIGIN_CLEARANCE->value,
            'status_to' => MutationStatus::DEST_REGISTRATION->value,
            'title' => 'e-Fiskal Diterbitkan',
            'description' => 'Tepat waktu',
            'is_sla_overdue' => false,
            'created_at' => now(),
        ]);

        // Compliance rate must be 50% (1/2 audited stages), NOT 67% (2/3 total logs)
        $response = $this->actingAs($officer)->get('/petugas/sla-log');
        $response->assertOk();
        $response->assertSee('50%');
        $response->assertSee('Tanpa Tenggat');

        $csv = $this->actingAs($officer)->get('/petugas/sla-log/export');
        $csv->assertOk();
        $this->assertStringContainsString('Tanpa Tenggat', $csv->streamedContent());
    }
}
