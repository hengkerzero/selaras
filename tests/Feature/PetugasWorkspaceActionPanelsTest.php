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

class PetugasWorkspaceActionPanelsTest extends TestCase
{
    use RefreshDatabase;

    private function seedCase(string $status, array $overrides = []): array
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
        $originOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id, 'name' => 'Petugas Asal']);
        $helperOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $slm->id, 'name' => 'Petugas Bantuan']);
        $destOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $yk->id, 'name' => 'Petugas Tujuan']);

        $vehicle = Vehicle::create([
            'user_id' => $pemohon->id,
            'plate_number' => 'L 4521 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK000142',
            'engine_no' => 'JFZ1E000142',
            'registered_owner_name' => $pemohon->name,
        ]);

        $mutation = MutationRequest::create(array_merge([
            'tracking_code' => 'MUT-2026-00142',
            'user_id' => $pemohon->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'status' => $status,
            'pnbp_total' => 535000,
        ], $overrides));

        return [$mutation, $originOfficer, $helperOfficer, $destOfficer];
    }

    public function test_helper_officer_sees_physical_check_panel_and_completes_check_to_origin_clearance(): void
    {
        Storage::fake('local');
        [$mutation, , $helperOfficer] = $this->seedCase(MutationStatus::AWAITING_HELPER_CHECK->value);

        $page = $this->actingAs($helperOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}");
        $page->assertOk();
        $page->assertSee('Panel Cek Fisik Bantuan');
        $page->assertSee("/petugas/pengajuan/{$mutation->tracking_code}/cek-fisik");
        $page->assertSee('name="foto_gesek"', false);

        $mismatch = $this->actingAs($helperOfficer)
            ->from("/petugas/pengajuan/{$mutation->tracking_code}")
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/cek-fisik", [
                'chassis_no' => 'SALAH123',
                'engine_no' => 'JFZ1E000142',
                'foto_gesek' => UploadedFile::fake()->image('gesek.jpg'),
            ]);
        $mismatch->assertSessionHasErrors('chassis_no');

        $submit = $this->actingAs($helperOfficer)
            ->from("/petugas/pengajuan/{$mutation->tracking_code}")
            ->followingRedirects()
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/cek-fisik", [
                'chassis_no' => 'MH1JFZ110PK000142',
                'engine_no' => 'JFZ1E000142',
                'foto_gesek' => UploadedFile::fake()->image('gesek.jpg'),
            ]);

        $submit->assertOk();
        $mutation->refresh();
        $this->assertSame(MutationStatus::ORIGIN_CLEARANCE->value, $mutation->status);
        $this->assertNotNull($mutation->physical_check_hash);
    }

    public function test_origin_officer_sees_origin_clearance_panel_with_hash_and_cek_fisik_link_and_issues_efiskal(): void
    {
        $hash = hash('sha256', 'MUT-2026-00142|MH1JFZ110PK000142|JFZ1E000142');
        [$mutation, $originOfficer] = $this->seedCase(MutationStatus::ORIGIN_CLEARANCE->value, [
            'physical_check_hash' => $hash,
            'physical_checked_at' => now(),
        ]);

        $cekFisik = MutationDocument::create([
            'mutation_request_id' => $mutation->id,
            'doc_type' => 'cek_fisik',
            'file_path' => 'documents/MUT-2026-00142/cek_fisik.jpg',
            'status' => 'approved',
        ]);

        $page = $this->actingAs($originOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}");
        $page->assertOk();
        $page->assertSee('Pengesahan Cabut Berkas &amp; Penerbitan e-Fiskal', false);
        $page->assertSee($hash);
        $page->assertSee("/dokumen/{$cekFisik->id}/lihat");
        $page->assertSee("/petugas/pengajuan/{$mutation->tracking_code}/terbitkan-efiskal");

        $submit = $this->actingAs($originOfficer)
            ->from("/petugas/pengajuan/{$mutation->tracking_code}")
            ->followingRedirects()
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/terbitkan-efiskal");

        $submit->assertOk();
        $mutation->refresh();
        $this->assertSame(MutationStatus::DEST_REGISTRATION->value, $mutation->status);
        $this->assertNotNull($mutation->fiscal_number);
    }

    public function test_dest_officer_sees_dest_registration_panel_with_pdf_links_and_pnbp_and_issues_va(): void
    {
        [$mutation, , , $destOfficer] = $this->seedCase(MutationStatus::DEST_REGISTRATION->value, [
            'physical_check_hash' => hash('sha256', 'demo'),
            'fiscal_number' => 'FISK/SBY-01/2026/12/00142',
            'temp_permit_expires_at' => today()->addDays(30),
        ]);

        $page = $this->actingAs($destOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}");
        $page->assertOk();
        $page->assertSee('Registrasi Samsat Tujuan &amp; Penerbitan VA Pembayaran Terpadu', false);
        $page->assertSee("/dokumen/{$mutation->tracking_code}/pdf/efiskal");
        $page->assertSee("/dokumen/{$mutation->tracking_code}/pdf/surat_jalan");
        $page->assertSee('Rp535.000');
        $page->assertSee("/petugas/pengajuan/{$mutation->tracking_code}/terbitkan-va");

        $submit = $this->actingAs($destOfficer)
            ->from("/petugas/pengajuan/{$mutation->tracking_code}")
            ->followingRedirects()
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/terbitkan-va");

        $submit->assertOk();
        $mutation->refresh();
        $this->assertSame(MutationStatus::AWAITING_PAYMENT->value, $mutation->status);
        $this->assertNotNull($mutation->virtual_account_no);
    }

    public function test_dest_officer_sees_payment_verification_panel_with_bukti_bayar_and_finalizes_new_plate(): void
    {
        [$mutation, , , $destOfficer] = $this->seedCase(MutationStatus::PAYMENT_VERIFICATION->value, [
            'tracking_code' => 'MUT-2026-00130',
            'physical_check_hash' => hash('sha256', 'demo-130'),
            'fiscal_number' => 'FISK/SBY-01/2026/12/00130',
            'temp_permit_expires_at' => today()->addDays(25),
            'virtual_account_no' => '8810 2026 00130',
        ]);

        $buktiBayar = MutationDocument::create([
            'mutation_request_id' => $mutation->id,
            'doc_type' => 'bukti_bayar',
            'file_path' => 'documents/MUT-2026-00130/bukti_bayar.pdf',
            'status' => 'pending',
        ]);

        $page = $this->actingAs($destOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}");
        $page->assertOk();
        $page->assertSee('Verifikasi Pembayaran &amp; Finalisasi Pelat Nomor Baru', false);
        $page->assertSee("/dokumen/{$buktiBayar->id}/lihat");
        $page->assertSee('AB 4821 XY');
        $page->assertSee("/petugas/pengajuan/{$mutation->tracking_code}/selesaikan");

        $invalidPlate = $this->actingAs($destOfficer)
            ->from("/petugas/pengajuan/{$mutation->tracking_code}")
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/selesaikan", [
                'new_plate_number' => 'INVALID',
                'pickup_schedule' => 'Senin 09.00 WIB',
            ]);
        $invalidPlate->assertSessionHasErrors('new_plate_number');

        $complete = $this->actingAs($destOfficer)
            ->from("/petugas/pengajuan/{$mutation->tracking_code}")
            ->followingRedirects()
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/selesaikan", [
                'new_plate_number' => 'AB 4821 XY',
                'pickup_schedule' => 'Senin-Jumat, 08.00-14.00 WIB di Loket Mutasi Samsat Tujuan',
            ]);

        $complete->assertOk();
        $mutation->refresh();
        $this->assertSame(MutationStatus::COMPLETED->value, $mutation->status);
        $this->assertSame('AB 4821 XY', $mutation->vehicle->new_plate_number);
    }

    public function test_no_browser_alert_or_confirm_used_in_workspace_panels(): void
    {
        [$mutation, $originOfficer, $helperOfficer, $destOfficer] = $this->seedCase(MutationStatus::AWAITING_HELPER_CHECK->value);
        $this->actingAs($helperOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}")
            ->assertDontSee('window.alert')
            ->assertDontSee('window.confirm');

        $mutation->update(['status' => MutationStatus::ORIGIN_CLEARANCE->value, 'physical_check_hash' => hash('sha256', 'x')]);
        $this->actingAs($originOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}")
            ->assertDontSee('window.alert')
            ->assertDontSee('window.confirm');

        $mutation->update(['status' => MutationStatus::DEST_REGISTRATION->value, 'fiscal_number' => 'FISK/1']);
        $this->actingAs($destOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}")
            ->assertDontSee('window.alert')
            ->assertDontSee('window.confirm');

        $mutation->update(['status' => MutationStatus::PAYMENT_VERIFICATION->value, 'virtual_account_no' => '8810 1']);
        $this->actingAs($destOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}")
            ->assertDontSee('window.alert')
            ->assertDontSee('window.confirm');
    }
}
