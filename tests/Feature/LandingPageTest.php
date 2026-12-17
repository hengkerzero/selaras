<?php

namespace Tests\Feature;

use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_branding_flow_tracking_calculator_and_disclaimer(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SELARAS — Sentral Layanan Registrasi & Mutasi Antar Samsat');
        $response->assertSee('tracking_code');
        $response->assertSee('Alur Mutasi 4 Langkah Tanpa Pulang Kampung');
        $response->assertSee('Roda 2 / Roda 3');
        $response->assertSee('Roda 4 atau Lebih');
        $response->assertSee('Mutasi Pindah Domisili');
        $response->assertSee('Mutasi + Balik Nama');
        $response->assertSee('Kuitansi Jual Beli Bermeterai');
        $response->assertSee('Rp150.000');
        $response->assertSee('Rp385.000');
        $response->assertSee('Rp535.000');
        $response->assertSee('Rp250.000');
        $response->assertSee('Rp675.000');
        $response->assertSee('Rp925.000');
        $response->assertSee('Rp0');
        $response->assertSee('PKB (Pajak Kendaraan Bermotor)');
        $response->assertSee('opsen PKB');
        $response->assertSee('SWDKLLJ');
    }

    public function test_landing_page_falls_back_gracefully_when_mutation_logs_table_is_absent(): void
    {
        Schema::dropIfExists('mutation_logs');
        $this->assertFalse(Schema::hasTable('mutation_logs'));

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Standar Tenggat');
        $response->assertSee('24 Jam');
        $response->assertSee('12 Jam');
    }

    public function test_landing_page_calculates_public_sla_compliance_when_mutation_logs_exist(): void
    {
        $origin = SamsatOffice::create([
            'office_code' => 'SBY-01',
            'name' => 'Samsat Surabaya Selatan',
            'province' => 'Jawa Timur',
            'city' => 'Surabaya',
            'address' => 'Jl. Ahmad Yani No. 1',
        ]);
        $dest = SamsatOffice::create([
            'office_code' => 'YK-01',
            'name' => 'Samsat Kota Yogyakarta',
            'province' => 'DI Yogyakarta',
            'city' => 'Yogyakarta',
            'address' => 'Jl. Tentara Pelajar No. 1',
        ]);
        $user = User::factory()->create();
        $vehicle = Vehicle::create([
            'user_id' => $user->id,
            'plate_number' => 'L 4521 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK123456',
            'engine_no' => 'JFZ1E1123456',
            'registered_owner_name' => $user->name,
        ]);
        $mutation = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00099',
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $origin->id,
            'helper_office_id' => $dest->id,
            'dest_office_id' => $dest->id,
            'status' => 'completed',
            'pnbp_total' => 535000,
        ]);

        DB::table('mutation_logs')->insert([
            ['mutation_request_id' => $mutation->id, 'status_from' => 'pending_doc_check', 'status_to' => 'awaiting_helper_check', 'title' => 'T1', 'description' => 'OK', 'is_sla_overdue' => false],
            ['mutation_request_id' => $mutation->id, 'status_from' => 'origin_clearance', 'status_to' => 'dest_registration', 'title' => 'T2', 'description' => 'OK', 'is_sla_overdue' => false],
            ['mutation_request_id' => $mutation->id, 'status_from' => 'dest_registration', 'status_to' => 'awaiting_payment', 'title' => 'T3', 'description' => 'OK', 'is_sla_overdue' => false],
            ['mutation_request_id' => $mutation->id, 'status_from' => 'payment_verification', 'status_to' => 'completed', 'title' => 'T4', 'description' => 'Late', 'is_sla_overdue' => true],
            // Tahap menunggu pemohon tidak dihitung sebagai SLA petugas
            ['mutation_request_id' => $mutation->id, 'status_from' => 'revision_needed', 'status_to' => 'pending_doc_check', 'title' => 'T5', 'description' => 'Skip', 'is_sla_overdue' => true],
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('75%');
        $response->assertSee('3/4 tahap selesai tepat waktu');
    }

    public function test_landing_page_renders_layered_wave_backgrounds_mascot_and_anti_slop_invariants(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('viewBox="0 0 1440 820"', false);
        $response->assertSee('viewBox="0 0 760 720"', false);
        $response->assertSee('viewBox="0 0 1440 860"', false);
        $response->assertSee('mascot-selaras.webp');
        $response->assertSee('Tanpa Pulang Kampung');
        $response->assertSee('Mutasi Mudah');
        $response->assertSee('Cukup 4 Langkah');
        $response->assertSee('logo-selaras.webp');

        $html = (string) $response->getContent();
        foreach (['bg-gradient-', 'backdrop-blur', 'indigo-', 'purple-', 'violet-', 'text-slate-400', 'bg-black', 'window.alert(', 'window.confirm('] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $html);
        }
    }
}
