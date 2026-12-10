<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationDocument;
use App\Models\MutationLog;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoMutationSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_exact_five_demo_cases_matching_start_here_spec(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(6, SamsatOffice::count());
        $this->assertSame(4, User::count());
        $this->assertSame(5, Vehicle::count());
        $this->assertSame(5, MutationRequest::count());

        $case142 = MutationRequest::with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])
            ->where('tracking_code', 'MUT-2026-00142')
            ->firstOrFail();
        $this->assertSame(MutationStatus::AWAITING_HELPER_CHECK->value, $case142->status);
        $this->assertNull($case142->sla_deadline);
        $this->assertSame('L 4521 XY', $case142->vehicle->plate_number);
        $this->assertSame('SBY-01', $case142->originOffice->office_code);
        $this->assertSame('SLM-01', $case142->helperOffice->office_code);
        $this->assertSame('YK-01', $case142->destOffice->office_code);

        $case138 = MutationRequest::with(['vehicle', 'originOffice', 'helperOffice', 'destOffice', 'documents'])
            ->where('tracking_code', 'MUT-2026-00138')
            ->firstOrFail();
        $this->assertSame(MutationStatus::REVISION_NEEDED->value, $case138->status);
        $this->assertSame('AG 3102 KB', $case138->vehicle->plate_number);
        $this->assertSame('KDR-01', $case138->originOffice->office_code);
        $bpkbDoc = $case138->documents->firstWhere('doc_type', 'bpkb');
        $this->assertNotNull($bpkbDoc);
        $this->assertSame('rejected', $bpkbDoc->status);
        $this->assertSame('Foto BPKB buram', $bpkbDoc->review_notes);

        $case119 = MutationRequest::with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])
            ->where('tracking_code', 'MUT-2026-00119')
            ->firstOrFail();
        $this->assertSame(MutationStatus::COMPLETED->value, $case119->status);
        $this->assertSame('N 1829 AB', $case119->vehicle->plate_number);
        $this->assertSame('AB 1945 XY', $case119->vehicle->new_plate_number);
        $this->assertSame('MLG-01', $case119->originOffice->office_code);
        $this->assertSame('YK-01', $case119->helperOffice->office_code);
        $this->assertSame('YK-01', $case119->destOffice->office_code);
        $this->assertNotNull($case119->physical_check_hash);
        $this->assertNotNull($case119->fiscal_number);
        $this->assertNotNull($case119->temp_permit_expires_at);
        $this->assertNotNull($case119->virtual_account_no);
        $this->assertNotNull($case119->pickup_schedule);

        $case145 = MutationRequest::with('vehicle')
            ->where('tracking_code', 'MUT-2026-00145')
            ->firstOrFail();
        $this->assertSame(MutationStatus::PENDING_DOC_CHECK->value, $case145->status);
        $this->assertSame('L 6093 WQ', $case145->vehicle->plate_number);
        $this->assertNotNull($case145->sla_deadline);
        $this->assertTrue($case145->sla_deadline->isPast());

        $case130 = MutationRequest::with(['vehicle', 'documents'])
            ->where('tracking_code', 'MUT-2026-00130')
            ->firstOrFail();
        $this->assertSame(MutationStatus::PAYMENT_VERIFICATION->value, $case130->status);
        $this->assertSame('L 2910 RT', $case130->vehicle->plate_number);
        $this->assertNotNull($case130->documents->firstWhere('doc_type', 'bukti_bayar'));
    }

    public function test_all_seeded_private_documents_exist_on_local_disk_and_stream_via_private_viewer_without_404(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $pemohon = User::where('email', 'pemohon@demo.id')->firstOrFail();
        $documents = MutationDocument::all();

        $this->assertGreaterThanOrEqual(20, $documents->count());

        foreach ($documents as $doc) {
            $this->assertTrue(
                Storage::disk('local')->exists($doc->file_path),
                "File dummy {$doc->file_path} tidak ditemukan di local disk."
            );
            $this->assertGreaterThan(0, Storage::disk('local')->size($doc->file_path));

            $response = $this->actingAs($pemohon)->get("/dokumen/{$doc->id}/lihat");
            $response->assertOk();
        }
    }

    public function test_demo_mutation_seeder_is_idempotent_across_repeated_runs(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $docCount = MutationDocument::count();
        $logCount = MutationLog::count();

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(6, SamsatOffice::count());
        $this->assertSame(4, User::count());
        $this->assertSame(5, Vehicle::count());
        $this->assertSame(5, MutationRequest::count());
        $this->assertSame($docCount, MutationDocument::count());
        $this->assertSame($logCount, MutationLog::count());
    }

    public function test_seeded_cases_render_cleanly_on_pemohon_petugas_pdf_and_public_verify_routes(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $pemohon = User::where('email', 'pemohon@demo.id')->firstOrFail();
        $officerSby = User::where('email', 'petugas.surabaya@demo.id')->firstOrFail();
        $officerSlm = User::where('email', 'petugas.sleman@demo.id')->firstOrFail();
        $officerYk = User::where('email', 'petugas.jogja@demo.id')->firstOrFail();

        $this->actingAs($pemohon)->get('/pemohon/dashboard')->assertOk();
        $this->actingAs($pemohon)->get('/pemohon/pengajuan/MUT-2026-00138')->assertOk();
        $this->actingAs($pemohon)->get('/pemohon/pengajuan/MUT-2026-00119')->assertOk();
        $this->actingAs($pemohon)->get('/dokumen/MUT-2026-00119/pdf/surat_jalan')->assertOk();
        $this->actingAs($pemohon)->get('/dokumen/MUT-2026-00119/pdf/efiskal')->assertOk();
        $this->get('/verifikasi/MUT-2026-00119')->assertOk();

        $this->actingAs($officerSby)->get('/petugas/dashboard')->assertOk();
        $this->actingAs($officerSlm)->get('/petugas/dashboard?tab=bantuan')->assertOk();
        $this->actingAs($officerYk)->get('/petugas/dashboard?tab=masuk')->assertOk();
        $this->actingAs($officerSlm)->get('/petugas/pengajuan/MUT-2026-00142')->assertOk();
        $this->actingAs($officerSby)->get('/petugas/pengajuan/MUT-2026-00145')->assertOk();
        $this->actingAs($officerYk)->get('/petugas/pengajuan/MUT-2026-00130')->assertOk();
    }
}
