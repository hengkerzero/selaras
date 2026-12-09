<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationDocument;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MutationSubmissionAndPrivateDocumentTest extends TestCase
{
    use RefreshDatabase;

    private function seedOfficesAndUsers(): array
    {
        $sby = SamsatOffice::create(['office_code' => 'SBY-01', 'name' => 'Samsat Surabaya', 'province' => 'Jatim', 'city' => 'Surabaya', 'address' => 'Jl. A']);
        $yk = SamsatOffice::create(['office_code' => 'YK-01', 'name' => 'Samsat Jogja', 'province' => 'DIY', 'city' => 'Jogja', 'address' => 'Jl. B']);
        $pemohon = User::factory()->create(['role' => 'pemohon']);
        $otherPemohon = User::factory()->create(['role' => 'pemohon']);

        return [$sby, $yk, $pemohon, $otherPemohon];
    }

    public function test_pemohon_can_submit_mutation_with_helper_equal_to_dest_and_view_private_document(): void
    {
        Storage::fake('local');
        [$sby, $yk, $pemohon, $otherPemohon] = $this->seedOfficesAndUsers();

        $response = $this->actingAs($pemohon)->post('/pemohon/pengajuan', [
            'mutation_type' => 'pindah_domisili',
            'plate_number' => 'L 4521 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK123456',
            'engine_no' => 'JFZ1E1123456',
            'registered_owner_name' => $pemohon->name,
            'origin_office_id' => $sby->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'stnk' => UploadedFile::fake()->create('stnk.pdf', 100, 'application/pdf'),
            'bpkb' => UploadedFile::fake()->create('bpkb.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('pemohon.dashboard'));
        $mutation = MutationRequest::query()->firstOrFail();
        $this->assertSame(MutationStatus::PENDING_DOC_CHECK->value, $mutation->status);
        $this->assertSame(535000, $mutation->pnbp_total);

        $doc = MutationDocument::query()->firstOrFail();
        $this->actingAs($pemohon)->get("/dokumen/{$doc->id}/lihat")->assertOk();
        $this->actingAs($otherPemohon)->get("/dokumen/{$doc->id}/lihat")->assertForbidden();
    }

    public function test_submission_blocks_same_origin_dest_and_active_duplicate_plate(): void
    {
        Storage::fake('local');
        [$sby, $yk, $pemohon] = $this->seedOfficesAndUsers();

        $this->actingAs($pemohon)->post('/pemohon/pengajuan', [
            'mutation_type' => 'pindah_domisili',
            'plate_number' => 'L 4521 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK123456',
            'engine_no' => 'JFZ1E1123456',
            'registered_owner_name' => $pemohon->name,
            'origin_office_id' => $sby->id,
            'helper_office_id' => $sby->id,
            'dest_office_id' => $sby->id,
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'stnk' => UploadedFile::fake()->create('stnk.pdf', 100, 'application/pdf'),
            'bpkb' => UploadedFile::fake()->create('bpkb.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('dest_office_id');

        $this->actingAs($pemohon)->post('/pemohon/pengajuan', [
            'mutation_type' => 'pindah_domisili',
            'plate_number' => 'L 4521 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK123456',
            'engine_no' => 'JFZ1E1123456',
            'registered_owner_name' => $pemohon->name,
            'origin_office_id' => $sby->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'stnk' => UploadedFile::fake()->create('stnk.pdf', 100, 'application/pdf'),
            'bpkb' => UploadedFile::fake()->create('bpkb.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('pemohon.dashboard'));

        $this->actingAs($pemohon)->post('/pemohon/pengajuan', [
            'mutation_type' => 'pindah_domisili',
            'plate_number' => 'L 4521 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK123456',
            'engine_no' => 'JFZ1E1123456',
            'registered_owner_name' => $pemohon->name,
            'origin_office_id' => $sby->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'stnk' => UploadedFile::fake()->create('stnk.pdf', 100, 'application/pdf'),
            'bpkb' => UploadedFile::fake()->create('bpkb.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('plate_number');
    }
}
