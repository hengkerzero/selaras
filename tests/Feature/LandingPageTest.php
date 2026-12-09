<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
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
        $this->assertFalse(Schema::hasTable('mutation_logs'));

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Standar SLA');
        $response->assertSee('24 Jam');
        $response->assertSee('12 Jam');
    }

    public function test_landing_page_calculates_public_sla_compliance_when_mutation_logs_exist(): void
    {
        Schema::create('mutation_logs', function (Blueprint $table) {
            $table->id();
            $table->string('status_from');
            $table->string('status_to');
            $table->boolean('is_sla_overdue')->default(false);
        });

        try {
            DB::table('mutation_logs')->insert([
                ['status_from' => 'pending_doc_check', 'status_to' => 'awaiting_helper_check', 'is_sla_overdue' => false],
                ['status_from' => 'origin_clearance', 'status_to' => 'dest_registration', 'is_sla_overdue' => false],
                ['status_from' => 'dest_registration', 'status_to' => 'awaiting_payment', 'is_sla_overdue' => false],
                ['status_from' => 'payment_verification', 'status_to' => 'completed', 'is_sla_overdue' => true],
                // Tahap menunggu pemohon tidak dihitung sebagai SLA petugas
                ['status_from' => 'revision_needed', 'status_to' => 'pending_doc_check', 'is_sla_overdue' => true],
            ]);

            $response = $this->get('/');

            $response->assertOk();
            $response->assertSee('75%');
            $response->assertSee('3/4 tahap selesai tepat waktu');
        } finally {
            Schema::dropIfExists('mutation_logs');
        }
    }
}
