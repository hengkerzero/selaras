<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationDocument;
use App\Models\MutationLog;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PemohonMutationDetailAndRevisionUiTest extends TestCase
{
    use RefreshDatabase;

    private function seedCase(string $status = MutationStatus::PENDING_DOC_CHECK->value, array $overrides = []): array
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

        $owner = User::factory()->create(['role' => 'pemohon', 'name' => 'Andi Pratama']);
        $otherPemohon = User::factory()->create(['role' => 'pemohon', 'name' => 'Budi Santoso']);
        $petugas = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id, 'name' => 'Petugas SBY']);

        $vehicle = Vehicle::create([
            'user_id' => $owner->id,
            'plate_number' => 'AG 3102 KB',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Beat',
            'manufacture_year' => 2020,
            'color' => 'Merah',
            'chassis_no' => 'MH1JFZ110PK000138',
            'engine_no' => 'JFZ1E000138',
            'registered_owner_name' => $owner->name,
        ]);

        $mutation = MutationRequest::create(array_merge([
            'tracking_code' => 'MUT-2026-00138',
            'user_id' => $owner->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'status' => $status,
            'pnbp_total' => 535000,
            'sla_deadline' => now()->addHours(20),
        ], $overrides));

        $ktp = MutationDocument::create([
            'mutation_request_id' => $mutation->id,
            'doc_type' => 'ktp',
            'file_path' => 'documents/MUT-2026-00138/ktp.pdf',
            'status' => 'approved',
            'verified_by' => $petugas->id,
        ]);
        $stnk = MutationDocument::create([
            'mutation_request_id' => $mutation->id,
            'doc_type' => 'stnk',
            'file_path' => 'documents/MUT-2026-00138/stnk.pdf',
            'status' => 'approved',
            'verified_by' => $petugas->id,
        ]);
        $bpkb = MutationDocument::create([
            'mutation_request_id' => $mutation->id,
            'doc_type' => 'bpkb',
            'file_path' => 'documents/MUT-2026-00138/bpkb.pdf',
            'status' => 'rejected',
            'verified_by' => $petugas->id,
            'review_notes' => 'Foto BPKB buram',
        ]);

        MutationLog::create([
            'mutation_request_id' => $mutation->id,
            'actor_id' => $owner->id,
            'status_from' => null,
            'status_to' => MutationStatus::PENDING_DOC_CHECK->value,
            'title' => 'Pengajuan Mutasi Diterima',
            'description' => 'Permohonan mutasi dikirim oleh pemohon.',
            'is_sla_overdue' => false,
            'created_at' => now()->subHours(2),
        ]);

        return [$mutation, $owner, $otherPemohon, $petugas, $ktp, $stnk, $bpkb];
    }

    public function test_owner_can_view_detail_page_with_route_timeline_and_document_preview_links(): void
    {
        [$mutation, $owner, , , $ktp, $stnk, $bpkb] = $this->seedCase();

        $response = $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}");

        $response->assertOk();
        $response->assertSee('MUT-2026-00138');
        $response->assertSee('Samsat Surabaya Selatan');
        $response->assertSee('Samsat Sleman');
        $response->assertSee('Samsat Kota Yogyakarta');
        $response->assertSee('AG 3102 KB');
        $response->assertSee('Pengajuan Mutasi Diterima');
        $response->assertSee("/dokumen/{$ktp->id}/lihat");
        $response->assertSee("/dokumen/{$stnk->id}/lihat");
        $response->assertSee("/dokumen/{$bpkb->id}/lihat");
    }

    public function test_other_pemohon_and_petugas_cannot_access_pemohon_detail_page(): void
    {
        [$mutation, , $otherPemohon, $petugas] = $this->seedCase();

        $this->actingAs($otherPemohon)
            ->get("/pemohon/pengajuan/{$mutation->tracking_code}")
            ->assertForbidden();

        $this->actingAs($petugas)
            ->get("/pemohon/pengajuan/{$mutation->tracking_code}")
            ->assertForbidden();
    }

    public function test_revision_needed_shows_partial_upload_form_only_for_rejected_doc_and_locks_approved_docs(): void
    {
        Storage::fake('local');
        [$mutation, $owner, , , $ktp, $stnk, $bpkb] = $this->seedCase(MutationStatus::REVISION_NEEDED->value, [
            'sla_deadline' => null,
        ]);

        $response = $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}");

        $response->assertOk();
        $response->assertSee('Disetujui &amp; Terkunci', false);
        $response->assertSee('Foto BPKB buram');
        $response->assertSee("/pemohon/pengajuan/{$mutation->tracking_code}/revisi/{$bpkb->id}");
        $response->assertDontSee("/revisi/{$ktp->id}");
        $response->assertDontSee("/revisi/{$stnk->id}");

        $submit = $this->actingAs($owner)
            ->from("/pemohon/pengajuan/{$mutation->tracking_code}")
            ->followingRedirects()
            ->post("/pemohon/pengajuan/{$mutation->tracking_code}/revisi/{$bpkb->id}", [
                'file' => UploadedFile::fake()->create('bpkb-jelas.pdf', 120, 'application/pdf'),
            ]);

        $submit->assertOk();
        $mutation->refresh();
        $this->assertSame(MutationStatus::PENDING_DOC_CHECK->value, $mutation->status);
    }

    public function test_awaiting_helper_check_displays_seven_day_arrival_notice(): void
    {
        [$mutation, $owner] = $this->seedCase(MutationStatus::AWAITING_HELPER_CHECK->value, [
            'sla_deadline' => null,
        ]);

        $response = $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}");

        $response->assertOk();
        $response->assertSee('Batas Kedatangan Cek Fisik Pemohon: 7 hari sejak persetujuan berkas');
        $response->assertSee('Samsat Sleman');
    }

    public function test_rejected_status_and_overdue_sla_render_appropriately(): void
    {
        [$rejectedMutation, $owner] = $this->seedCase(MutationStatus::REJECTED->value, [
            'sla_deadline' => null,
            'rejection_reason' => 'Nomor rangka terindikasi manipulasi fisik.',
        ]);

        $rejectedResponse = $this->actingAs($owner)->get("/pemohon/pengajuan/{$rejectedMutation->tracking_code}");
        $rejectedResponse->assertOk();
        $rejectedResponse->assertSee('Pengajuan Ditolak Permanen');
        $rejectedResponse->assertSee('Nomor rangka terindikasi manipulasi fisik.');

        $overdueVehicle = Vehicle::create([
            'user_id' => $owner->id,
            'plate_number' => 'L 6093 WQ',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Yamaha Mio',
            'manufacture_year' => 2021,
            'color' => 'Biru',
            'chassis_no' => 'MH3SE8810MK000145',
            'engine_no' => 'E3R2E000145',
            'registered_owner_name' => $owner->name,
        ]);

        $overdueMutation = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00145',
            'user_id' => $owner->id,
            'vehicle_id' => $overdueVehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $rejectedMutation->origin_office_id,
            'helper_office_id' => $rejectedMutation->helper_office_id,
            'dest_office_id' => $rejectedMutation->dest_office_id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 535000,
            'sla_deadline' => now()->subHours(4),
        ]);

        $overdueResponse = $this->actingAs($owner)->get("/pemohon/pengajuan/{$overdueMutation->tracking_code}");
        $overdueResponse->assertOk();
        $overdueResponse->assertSee('Melewati Batas Waktu');
        $overdueResponse->assertSee('Batas Waktu Layanan Terlewati');
    }

    public function test_detail_page_uses_eager_loading_without_n_plus_one(): void
    {
        [$mutation, $owner] = $this->seedCase();

        DB::flushQueryLog();
        DB::enableQueryLog();
        $response = $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}");
        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        $response->assertOk();
        $this->assertLessThanOrEqual(12, $queryCount);
    }
}
