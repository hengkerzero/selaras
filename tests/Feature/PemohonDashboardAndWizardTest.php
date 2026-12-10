<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PemohonDashboardAndWizardTest extends TestCase
{
    use RefreshDatabase;

    private function seedOfficesAndUsers(): array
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

        $pemohon = User::factory()->create(['role' => 'pemohon', 'name' => 'Andi Pratama']);
        $otherPemohon = User::factory()->create(['role' => 'pemohon', 'name' => 'Budi Santoso']);
        $petugas = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);

        return [$sby, $slm, $yk, $pemohon, $otherPemohon, $petugas];
    }

    public function test_new_pemohon_sees_empty_state_and_cta_on_dashboard(): void
    {
        [, , , $pemohon] = $this->seedOfficesAndUsers();

        $response = $this->actingAs($pemohon)->get('/pemohon/dashboard');

        $response->assertOk();
        $response->assertSee('Belum ada pengajuan mutasi');
        $response->assertSee('Ajukan Mutasi Baru');
        $response->assertSee(route('pemohon.mutations.create'));
    }

    public function test_pemohon_dashboard_shows_only_own_mutations_badges_urgent_indicators_and_avoids_n_plus_one(): void
    {
        [$sby, $slm, $yk, $pemohon, $otherPemohon] = $this->seedOfficesAndUsers();

        $statuses = [
            ['code' => 'MUT-2026-00101', 'plate' => 'L 1111 AA', 'status' => MutationStatus::REVISION_NEEDED->value, 'sla' => null],
            ['code' => 'MUT-2026-00102', 'plate' => 'L 2222 BB', 'status' => MutationStatus::AWAITING_PAYMENT->value, 'sla' => null],
            ['code' => 'MUT-2026-00103', 'plate' => 'L 3333 CC', 'status' => MutationStatus::PENDING_DOC_CHECK->value, 'sla' => now()->addHours(20)],
        ];

        foreach ($statuses as $index => $item) {
            $vehicle = Vehicle::create([
                'user_id' => $pemohon->id,
                'plate_number' => $item['plate'],
                'vehicle_category' => 'roda_2_3',
                'brand_model' => 'Honda Beat',
                'manufacture_year' => 2022,
                'color' => 'Merah',
                'chassis_no' => "MH1ABCD000000000{$index}",
                'engine_no' => "ENG00000{$index}",
                'registered_owner_name' => $pemohon->name,
            ]);

            MutationRequest::create([
                'tracking_code' => $item['code'],
                'user_id' => $pemohon->id,
                'vehicle_id' => $vehicle->id,
                'mutation_type' => 'pindah_domisili',
                'origin_office_id' => $sby->id,
                'helper_office_id' => $slm->id,
                'dest_office_id' => $yk->id,
                'status' => $item['status'],
                'pnbp_total' => 535000,
                'sla_deadline' => $item['sla'],
            ]);
        }

        $otherVehicle = Vehicle::create([
            'user_id' => $otherPemohon->id,
            'plate_number' => 'N 9999 ZZ',
            'vehicle_category' => 'roda_4_plus',
            'brand_model' => 'Toyota Avanza',
            'manufacture_year' => 2021,
            'color' => 'Putih',
            'chassis_no' => 'MHFZZZZ0000000999',
            'engine_no' => 'ENG999999',
            'registered_owner_name' => $otherPemohon->name,
        ]);

        MutationRequest::create([
            'tracking_code' => 'MUT-2026-99999',
            'user_id' => $otherPemohon->id,
            'vehicle_id' => $otherVehicle->id,
            'mutation_type' => 'balik_nama',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 925000,
            'sla_deadline' => now()->addHours(24),
        ]);

        DB::flushQueryLog();
        DB::enableQueryLog();
        $response = $this->actingAs($pemohon)->get('/pemohon/dashboard');
        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        $response->assertOk();
        $response->assertSee('MUT-2026-00101');
        $response->assertSee('MUT-2026-00102');
        $response->assertSee('MUT-2026-00103');
        $response->assertSee('Perlu Revisi Berkas');
        $response->assertSee('Perlu Pembayaran VA');
        $response->assertSee('Perlu Revisi Dokumen');
        $response->assertSee('Menunggu Pembayaran PNBP');
        $response->assertSee('Menunggu Verifikasi Berkas');
        $response->assertDontSee('MUT-2026-99999');
        $this->assertLessThanOrEqual(8, $queryCount);
    }

    public function test_create_wizard_renders_offices_pnbp_preview_and_blocks_petugas_with_403(): void
    {
        [, , , $pemohon, , $petugas] = $this->seedOfficesAndUsers();

        $this->actingAs($petugas)->get('/pemohon/pengajuan/baru')->assertForbidden();

        $response = $this->actingAs($pemohon)->get('/pemohon/pengajuan/baru');
        $response->assertOk();
        $response->assertSee('Samsat Surabaya Selatan');
        $response->assertSee('Samsat Sleman');
        $response->assertSee('Samsat Kota Yogyakarta');
        $response->assertSee('Rp535.000');
        $response->assertSee('Rp925.000');
        $response->assertSee('name="kuitansi"', false);
    }

    public function test_invalid_file_upload_returns_validation_error_preserving_old_inputs_and_per_field_error(): void
    {
        Storage::fake('local');
        [$sby, $slm, $yk, $pemohon] = $this->seedOfficesAndUsers();

        $response = $this->actingAs($pemohon)
            ->from('/pemohon/pengajuan/baru')
            ->followingRedirects()
            ->post('/pemohon/pengajuan', [
                'mutation_type' => 'pindah_domisili',
                'plate_number' => 'L 4521 XY',
                'vehicle_category' => 'roda_2_3',
                'brand_model' => 'Honda Vario 160',
                'manufacture_year' => 2023,
                'color' => 'Hitam',
                'chassis_no' => 'MH1JFZ110PK123456',
                'engine_no' => 'JFZ1E1123456',
                'registered_owner_name' => 'Andi Pratama',
                'origin_office_id' => $sby->id,
                'helper_office_id' => $slm->id,
                'dest_office_id' => $yk->id,
                'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
                'stnk' => UploadedFile::fake()->create('stnk.pdf', 100, 'application/pdf'),
                'bpkb' => UploadedFile::fake()->create('bpkb.txt', 10, 'text/plain'),
            ]);

        $response->assertOk();
        $response->assertSee('L 4521 XY');
        $response->assertSee('Honda Vario 160');
        $response->assertSee('MH1JFZ110PK123456');
        $response->assertSee('JFZ1E1123456');
        $response->assertSee('Andi Pratama');
        $response->assertSee('Mohon periksa kembali isian formulir Anda.');
        $response->assertSee('bpkb');
    }

    public function test_duplicate_active_submission_shows_active_tracking_code_and_link(): void
    {
        Storage::fake('local');
        [$sby, $slm, $yk, $pemohon] = $this->seedOfficesAndUsers();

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

        MutationRequest::create([
            'tracking_code' => 'MUT-2026-00142',
            'user_id' => $pemohon->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 535000,
            'sla_deadline' => now()->addHours(24),
        ]);

        $response = $this->actingAs($pemohon)
            ->from('/pemohon/pengajuan/baru')
            ->followingRedirects()
            ->post('/pemohon/pengajuan', [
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
                'helper_office_id' => $slm->id,
                'dest_office_id' => $yk->id,
                'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
                'stnk' => UploadedFile::fake()->create('stnk.pdf', 100, 'application/pdf'),
                'bpkb' => UploadedFile::fake()->create('bpkb.pdf', 100, 'application/pdf'),
            ]);

        $response->assertOk();
        $response->assertSee('Kendaraan ini masih memiliki proses mutasi aktif dengan kode MUT-2026-00142.');
        $response->assertSee('Lihat Pengajuan Aktif (MUT-2026-00142)');
        $response->assertSee('/MUT-2026-00142');
    }

    public function test_balik_nama_requires_kuitansi_upload_while_pindah_domisili_does_not(): void
    {
        Storage::fake('local');
        [$sby, $slm, $yk, $pemohon] = $this->seedOfficesAndUsers();

        $missingKuitansi = $this->actingAs($pemohon)->post('/pemohon/pengajuan', [
            'mutation_type' => 'balik_nama',
            'plate_number' => 'L 7777 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Yamaha NMAX',
            'manufacture_year' => 2023,
            'color' => 'Biru',
            'chassis_no' => 'MH3SG5610PK777777',
            'engine_no' => 'G3E4E777777',
            'registered_owner_name' => $pemohon->name,
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'stnk' => UploadedFile::fake()->create('stnk.pdf', 100, 'application/pdf'),
            'bpkb' => UploadedFile::fake()->create('bpkb.pdf', 100, 'application/pdf'),
        ]);

        $missingKuitansi->assertSessionHasErrors('kuitansi');

        $withKuitansi = $this->actingAs($pemohon)->post('/pemohon/pengajuan', [
            'mutation_type' => 'balik_nama',
            'plate_number' => 'L 7777 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Yamaha NMAX',
            'manufacture_year' => 2023,
            'color' => 'Biru',
            'chassis_no' => 'MH3SG5610PK777777',
            'engine_no' => 'G3E4E777777',
            'registered_owner_name' => $pemohon->name,
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'ktp' => UploadedFile::fake()->create('ktp.pdf', 100, 'application/pdf'),
            'stnk' => UploadedFile::fake()->create('stnk.pdf', 100, 'application/pdf'),
            'bpkb' => UploadedFile::fake()->create('bpkb.pdf', 100, 'application/pdf'),
            'kuitansi' => UploadedFile::fake()->create('kuitansi.pdf', 100, 'application/pdf'),
        ]);

        $withKuitansi->assertRedirect(route('pemohon.dashboard'));
        $this->assertDatabaseHas('mutation_documents', ['doc_type' => 'kuitansi']);
    }
}
