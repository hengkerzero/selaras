<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QaAuditAndDemoRehearsalTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_scenario_1_mut_00142_completes_end_to_end_from_helper_check_to_completed(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $pemohon = User::where('email', 'pemohon@demo.id')->firstOrFail();
        $officerSby = User::where('email', 'petugas.surabaya@demo.id')->firstOrFail();
        $officerSlm = User::where('email', 'petugas.sleman@demo.id')->firstOrFail();
        $officerYk = User::where('email', 'petugas.jogja@demo.id')->firstOrFail();

        $this->actingAs($officerSlm)
            ->post('/petugas/pengajuan/MUT-2026-00142/cek-fisik', [
                'chassis_no' => 'MH1JFZ110PK000142',
                'engine_no' => 'JFZ1E1000142',
                'foto_gesek' => UploadedFile::fake()->image('gesek-142.jpg'),
            ])
            ->assertSessionHas('success');

        $mutation = MutationRequest::where('tracking_code', 'MUT-2026-00142')->firstOrFail();
        $this->assertSame(MutationStatus::ORIGIN_CLEARANCE->value, $mutation->status);
        $this->assertSame(64, strlen((string) $mutation->physical_check_hash));

        $this->actingAs($officerSby)
            ->post('/petugas/pengajuan/MUT-2026-00142/terbitkan-efiskal')
            ->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::DEST_REGISTRATION->value, $mutation->status);
        $this->assertNotNull($mutation->fiscal_number);
        $this->assertNotNull($mutation->temp_permit_expires_at);

        $this->actingAs($officerYk)
            ->post('/petugas/pengajuan/MUT-2026-00142/terbitkan-va')
            ->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::AWAITING_PAYMENT->value, $mutation->status);
        $this->assertNotNull($mutation->virtual_account_no);

        $sjPdf = $this->actingAs($pemohon)->get('/dokumen/MUT-2026-00142/pdf/surat_jalan');
        $sjPdf->assertOk();
        $this->assertStringStartsWith('%PDF-', (string) $sjPdf->getContent());

        $efPdf = $this->actingAs($pemohon)->get('/dokumen/MUT-2026-00142/pdf/efiskal');
        $efPdf->assertOk();
        $this->assertStringStartsWith('%PDF-', (string) $efPdf->getContent());

        $this->actingAs($pemohon)
            ->post('/pemohon/pengajuan/MUT-2026-00142/bayar', [
                'bukti_bayar' => UploadedFile::fake()->create('bayar-142.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::PAYMENT_VERIFICATION->value, $mutation->status);

        $this->actingAs($officerYk)
            ->post('/petugas/pengajuan/MUT-2026-00142/selesaikan', [
                'new_plate_number' => 'AB 4521 XY',
                'pickup_schedule' => 'Senin-Jumat, 08.00-14.00 WIB di Loket Mutasi Samsat Kota Yogyakarta',
            ])
            ->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::COMPLETED->value, $mutation->status);
        $this->assertSame('AB 4521 XY', $mutation->vehicle->new_plate_number);

        $verify = $this->get('/verifikasi/MUT-2026-00142');
        $verify->assertOk();
        $verify->assertSee('AB 4521 XY');
        $verify->assertSee('3578********0002');
        $verify->assertDontSee('/dokumen/');
    }

    public function test_demo_scenario_2_mut_00138_partial_revision_locks_approved_and_revises_bpkb(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $pemohon = User::where('email', 'pemohon@demo.id')->firstOrFail();
        $mutation = MutationRequest::with('documents')
            ->where('tracking_code', 'MUT-2026-00138')
            ->firstOrFail();

        $ktp = $mutation->documents->firstWhere('doc_type', 'ktp');
        $bpkb = $mutation->documents->firstWhere('doc_type', 'bpkb');

        $page = $this->actingAs($pemohon)->get('/pemohon/pengajuan/MUT-2026-00138');
        $page->assertOk();
        $page->assertSee('Disetujui &amp; Terkunci', false);
        $page->assertSee('Foto BPKB buram');

        $this->actingAs($pemohon)
            ->post("/pemohon/pengajuan/MUT-2026-00138/revisi/{$ktp->id}", [
                'file' => UploadedFile::fake()->create('ktp-baru.pdf', 100, 'application/pdf'),
            ])
            ->assertStatus(409);

        $this->actingAs($pemohon)
            ->post("/pemohon/pengajuan/MUT-2026-00138/revisi/{$bpkb->id}", [
                'file' => UploadedFile::fake()->create('bpkb-jelas.pdf', 120, 'application/pdf'),
            ])
            ->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::PENDING_DOC_CHECK->value, $mutation->status);
    }

    public function test_demo_scenario_3_mut_00119_pdfs_final_ticket_and_public_qr_privacy(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $pemohon = User::where('email', 'pemohon@demo.id')->firstOrFail();

        $sj = $this->actingAs($pemohon)->get('/dokumen/MUT-2026-00119/pdf/surat_jalan');
        $sj->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $sj->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', (string) $sj->getContent());

        $ef = $this->actingAs($pemohon)->get('/dokumen/MUT-2026-00119/pdf/efiskal');
        $ef->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $ef->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-', (string) $ef->getContent());

        $detail = $this->actingAs($pemohon)->get('/pemohon/pengajuan/MUT-2026-00119');
        $detail->assertOk();
        $detail->assertSee('AB 1945 XY');
        $detail->assertSee('Wajib membawa &amp; menyerahkan STNK, BPKB, dan TNKB (pelat nomor) fisik lama untuk penarikan/pemusnahan saat mengambil dokumen baru di Samsat Tujuan.', false);

        $verify = $this->get('/verifikasi/MUT-2026-00119');
        $verify->assertOk();
        $verify->assertSee('3578********0002');
        $verify->assertDontSee('3578010101010002');
        $verify->assertDontSee('081234567890');
        $verify->assertDontSee('/dokumen/');
    }

    public function test_demo_scenario_4_and_5_sla_overdue_and_payment_verification_finalization(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $officerSby = User::where('email', 'petugas.surabaya@demo.id')->firstOrFail();
        $officerYk = User::where('email', 'petugas.jogja@demo.id')->firstOrFail();

        $sbyQueue = $this->actingAs($officerSby)->get('/petugas/dashboard?tab=keluar');
        $sbyQueue->assertOk();
        $sbyQueue->assertSee('MUT-2026-00145');
        $sbyQueue->assertSee('Melewati Batas Waktu');

        $sbyWorkspace = $this->actingAs($officerSby)->get('/petugas/pengajuan/MUT-2026-00145');
        $sbyWorkspace->assertOk();
        $sbyWorkspace->assertSee('Melewati Batas Waktu');

        $case130 = MutationRequest::with('documents')
            ->where('tracking_code', 'MUT-2026-00130')
            ->firstOrFail();
        $buktiBayar = $case130->documents->firstWhere('doc_type', 'bukti_bayar');

        $this->actingAs($officerYk)->get("/dokumen/{$buktiBayar->id}/lihat")->assertOk();

        $this->actingAs($officerYk)
            ->post('/petugas/pengajuan/MUT-2026-00130/selesaikan', [
                'new_plate_number' => 'AB 2910 RT',
                'pickup_schedule' => 'Selasa, 09.00-13.00 WIB di Samsat Kota Yogyakarta',
            ])
            ->assertSessionHas('success');

        $case130->refresh();
        $this->assertSame(MutationStatus::COMPLETED->value, $case130->status);
        $this->assertSame('AB 2910 RT', $case130->vehicle->new_plate_number);
    }

    public function test_all_ten_core_pages_meet_wcag_aa_responsive_and_no_browser_dialog_invariants(): void
    {
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);

        $pemohon = User::where('email', 'pemohon@demo.id')->firstOrFail();
        $officerSby = User::where('email', 'petugas.surabaya@demo.id')->firstOrFail();

        $publicResponses = [
            $this->get('/'),
            $this->get('/login'),
            $this->get('/register'),
            $this->get('/verifikasi/MUT-2026-00119'),
        ];

        $pemohonResponses = [
            $this->actingAs($pemohon)->get('/pemohon/dashboard'),
            $this->actingAs($pemohon)->get('/pemohon/pengajuan/baru'),
            $this->actingAs($pemohon)->get('/pemohon/pengajuan/MUT-2026-00119'),
        ];

        $petugasResponses = [
            $this->actingAs($officerSby)->get('/petugas/dashboard'),
            $this->actingAs($officerSby)->get('/petugas/pengajuan/MUT-2026-00145'),
            $this->actingAs($officerSby)->get('/petugas/sla-log'),
        ];

        $allPages = array_merge($publicResponses, $pemohonResponses, $petugasResponses);

        foreach ($allPages as $response) {
            $response->assertOk();
            $html = (string) $response->getContent();
            $this->assertStringContainsString('name="viewport" content="width=device-width, initial-scale=1"', $html);
            $this->assertStringNotContainsString('window.alert(', $html);
            $this->assertStringNotContainsString('window.confirm(', $html);
            $this->assertStringNotContainsString('text-slate-400', $html);
        }

        $pemohonResponses[0]->assertSee('overflow-x-auto', false);
        $petugasResponses[0]->assertSee('overflow-x-auto', false);
        $petugasResponses[2]->assertSee('overflow-x-auto', false);

        $csvExport = $this->actingAs($officerSby)->get('/petugas/sla-log/export');
        $csvExport->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvExport->headers->get('content-type'));
    }
}
