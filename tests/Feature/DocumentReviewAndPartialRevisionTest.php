<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationDocument;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentReviewAndPartialRevisionTest extends TestCase
{
    use RefreshDatabase;

    private function seedPendingCase(): array
    {
        $sby = SamsatOffice::create(['office_code' => 'SBY-01', 'name' => 'Samsat Surabaya', 'province' => 'Jatim', 'city' => 'Surabaya', 'address' => 'Jl. A']);
        $yk = SamsatOffice::create(['office_code' => 'YK-01', 'name' => 'Samsat Jogja', 'province' => 'DIY', 'city' => 'Jogja', 'address' => 'Jl. B']);

        $pemohon = User::factory()->create(['role' => 'pemohon']);
        $originOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);

        $vehicle = Vehicle::create([
            'user_id' => $pemohon->id,
            'plate_number' => 'AG 3102 KB',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Beat',
            'manufacture_year' => 2020,
            'color' => 'Merah',
            'chassis_no' => 'MH1JFZ110PK000138',
            'engine_no' => 'JFZ1E000138',
            'registered_owner_name' => $pemohon->name,
        ]);

        $mutation = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00138',
            'user_id' => $pemohon->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 535000,
            'sla_deadline' => now()->addHours(24),
        ]);

        $ktp = MutationDocument::create(['mutation_request_id' => $mutation->id, 'doc_type' => 'ktp', 'file_path' => 'documents/MUT-2026-00138/ktp.pdf', 'status' => 'pending']);
        $bpkb = MutationDocument::create(['mutation_request_id' => $mutation->id, 'doc_type' => 'bpkb', 'file_path' => 'documents/MUT-2026-00138/bpkb.pdf', 'status' => 'pending']);

        return [$mutation, $pemohon, $originOfficer, $ktp, $bpkb];
    }

    public function test_partial_rejection_requires_notes_locks_approved_docs_with_409_and_revises_rejected_doc(): void
    {
        Storage::fake('local');
        [$mutation, $pemohon, $originOfficer, $ktp, $bpkb] = $this->seedPendingCase();

        $this->actingAs($originOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/review-berkas", [
            'decisions' => [
                $ktp->id => 'approved',
                $bpkb->id => 'rejected',
            ],
            'notes' => [
                $bpkb->id => '',
            ],
        ])->assertSessionHasErrors("notes.{$bpkb->id}");

        $this->actingAs($originOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/review-berkas", [
            'decisions' => [
                $ktp->id => 'approved',
                $bpkb->id => 'rejected',
            ],
            'notes' => [
                $bpkb->id => 'Foto BPKB buram',
            ],
        ])->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::REVISION_NEEDED->value, $mutation->status);
        $this->assertNull($mutation->sla_deadline);

        $this->actingAs($pemohon)->post("/pemohon/pengajuan/{$mutation->tracking_code}/revisi/{$ktp->id}", [
            'file' => UploadedFile::fake()->create('ktp-new.pdf', 100, 'application/pdf'),
        ])->assertStatus(409);

        $this->actingAs($pemohon)->post("/pemohon/pengajuan/{$mutation->tracking_code}/revisi/{$bpkb->id}", [
            'file' => UploadedFile::fake()->create('bpkb-new.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('success');

        $mutation->refresh();
        $this->assertSame(MutationStatus::PENDING_DOC_CHECK->value, $mutation->status);
        $this->assertNotNull($mutation->sla_deadline);
    }

    public function test_review_documents_requires_all_pending_decisions_and_keeps_approved_docs_locked(): void
    {
        Storage::fake('local');
        [$mutation, $pemohon, $originOfficer, $ktp, $bpkb] = $this->seedPendingCase();

        // Partial submission omitting pending $bpkb must fail validation
        $this->actingAs($originOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/review-berkas", [
            'decisions' => [
                $ktp->id => 'approved',
            ],
        ])->assertSessionHasErrors('decisions');

        $mutation->refresh();
        $this->assertSame(MutationStatus::PENDING_DOC_CHECK->value, $mutation->status);

        // Approve KTP, reject BPKB
        $this->actingAs($originOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/review-berkas", [
            'decisions' => [
                $ktp->id => 'approved',
                $bpkb->id => 'rejected',
            ],
            'notes' => [
                $bpkb->id => 'Foto BPKB buram',
            ],
        ])->assertSessionHas('success');

        // Pemohon revises BPKB -> returns to pending_doc_check
        $this->actingAs($pemohon)->post("/pemohon/pengajuan/{$mutation->tracking_code}/revisi/{$bpkb->id}", [
            'file' => UploadedFile::fake()->create('bpkb-jelas.pdf', 100, 'application/pdf'),
        ])->assertSessionHas('success');

        // Officer page hides reject radio for locked KTP and still submits approved hidden decision
        $workspace = $this->actingAs($originOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}");
        $workspace->assertOk();
        $workspace->assertSee('Disetujui &amp; Terkunci', false);

        // Tampered request attempting to downgrade locked KTP to rejected must keep KTP approved
        $this->actingAs($originOfficer)->post("/petugas/pengajuan/{$mutation->tracking_code}/review-berkas", [
            'decisions' => [
                $ktp->id => 'rejected',
                $bpkb->id => 'approved',
            ],
            'notes' => [
                $ktp->id => 'Coba tolak ulang',
            ],
        ])->assertSessionHas('success');

        $ktp->refresh();
        $bpkb->refresh();
        $mutation->refresh();

        $this->assertSame('approved', $ktp->status);
        $this->assertSame('approved', $bpkb->status);
        $this->assertSame(MutationStatus::AWAITING_HELPER_CHECK->value, $mutation->status);
    }
}
