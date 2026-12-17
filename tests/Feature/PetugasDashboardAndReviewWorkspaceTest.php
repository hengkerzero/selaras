<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationDocument;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PetugasDashboardAndReviewWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    private function seedOfficesAndOfficers(): array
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
        $mlg = SamsatOffice::create([
            'office_code' => 'MLG-01',
            'name' => 'Samsat Malang Kota',
            'province' => 'Jawa Timur',
            'city' => 'Malang',
            'address' => 'Jl. S. Supriadi No. 80',
        ]);

        $pemohon = User::factory()->create(['role' => 'pemohon', 'name' => 'Andi Pratama']);
        $sbyOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id, 'name' => 'Petugas SBY']);
        $mlgOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $mlg->id, 'name' => 'Petugas MLG']);

        return [$sby, $slm, $yk, $mlg, $pemohon, $sbyOfficer, $mlgOfficer];
    }

    private function createMutation(
        User $owner,
        string $code,
        string $plate,
        int $originId,
        int $helperId,
        int $destId,
        string $status,
        $slaDeadline = null,
    ): MutationRequest {
        $vehicle = Vehicle::create([
            'user_id' => $owner->id,
            'plate_number' => $plate,
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1'.str_pad(preg_replace('/\D+/', '', $code) ?? '00001', 14, '0', STR_PAD_LEFT),
            'engine_no' => 'ENG'.str_pad(preg_replace('/\D+/', '', $code) ?? '00001', 9, '0', STR_PAD_LEFT),
            'registered_owner_name' => $owner->name,
        ]);

        return MutationRequest::create([
            'tracking_code' => $code,
            'user_id' => $owner->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $originId,
            'helper_office_id' => $helperId,
            'dest_office_id' => $destId,
            'status' => $status,
            'pnbp_total' => 535000,
            'sla_deadline' => $slaDeadline,
        ]);
    }

    public function test_sby_officer_sees_origin_cases_in_keluar_tab_and_helper_cases_in_bantuan_tab_and_dest_cases_in_masuk_tab(): void
    {
        [$sby, $slm, $yk, $mlg, $pemohon, $sbyOfficer] = $this->seedOfficesAndOfficers();

        $this->createMutation($pemohon, 'MUT-2026-00101', 'L 1111 AA', $sby->id, $slm->id, $yk->id, MutationStatus::PENDING_DOC_CHECK->value, now()->addHours(12));
        $this->createMutation($pemohon, 'MUT-2026-00102', 'AG 2222 BB', $mlg->id, $sby->id, $yk->id, MutationStatus::AWAITING_HELPER_CHECK->value, null);
        $this->createMutation($pemohon, 'MUT-2026-00103', 'AB 3333 CC', $yk->id, $slm->id, $sby->id, MutationStatus::DEST_REGISTRATION->value, now()->addHours(18));
        $this->createMutation($pemohon, 'MUT-2026-00999', 'N 9999 ZZ', $mlg->id, $slm->id, $yk->id, MutationStatus::PENDING_DOC_CHECK->value, now()->addHours(10));

        $keluar = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=keluar');
        $keluar->assertOk();
        $keluar->assertSee('MUT-2026-00101');
        $keluar->assertDontSee('MUT-2026-00102');
        $keluar->assertDontSee('MUT-2026-00103');
        $keluar->assertDontSee('MUT-2026-00999');

        $bantuan = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=bantuan');
        $bantuan->assertOk();
        $bantuan->assertSee('MUT-2026-00102');
        $bantuan->assertDontSee('MUT-2026-00101');
        $bantuan->assertDontSee('MUT-2026-00103');

        $masuk = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=masuk');
        $masuk->assertOk();
        $masuk->assertSee('MUT-2026-00103');
        $masuk->assertDontSee('MUT-2026-00101');
        $masuk->assertDontSee('MUT-2026-00102');
    }

    public function test_overdue_sla_case_displays_sla_overdue_badge_and_empty_tab_shows_empty_state(): void
    {
        [$sby, $slm, $yk, , $pemohon, $sbyOfficer] = $this->seedOfficesAndOfficers();

        $this->createMutation($pemohon, 'MUT-2026-00145', 'L 6093 WQ', $sby->id, $slm->id, $yk->id, MutationStatus::PENDING_DOC_CHECK->value, now()->subHours(4));

        $keluar = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=keluar');
        $keluar->assertOk();
        $keluar->assertSee('MUT-2026-00145');
        $keluar->assertSee('Melewati Batas Waktu');

        $bantuan = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=bantuan');
        $bantuan->assertOk();
        $bantuan->assertSee('Tidak ada antrean Cek Fisik Bantuan');
    }

    public function test_petugas_dashboard_avoids_n_plus_one_queries(): void
    {
        [$sby, $slm, $yk, , $pemohon, $sbyOfficer] = $this->seedOfficesAndOfficers();

        foreach (range(1, 5) as $i) {
            $this->createMutation($pemohon, "MUT-2026-1000{$i}", "L 100{$i} AA", $sby->id, $slm->id, $yk->id, MutationStatus::PENDING_DOC_CHECK->value, now()->addHours(10));
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        $response = $this->actingAs($sbyOfficer)->get('/petugas/dashboard?tab=keluar');
        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        $response->assertOk();
        $this->assertLessThanOrEqual(8, $queryCount);
    }

    public function test_workspace_enforces_office_scoping_403_and_allows_related_office(): void
    {
        [$sby, $slm, $yk, , $pemohon, $sbyOfficer, $mlgOfficer] = $this->seedOfficesAndOfficers();

        $mutation = $this->createMutation($pemohon, 'MUT-2026-00142', 'L 4521 XY', $sby->id, $slm->id, $yk->id, MutationStatus::PENDING_DOC_CHECK->value, now()->addHours(24));

        $this->actingAs($pemohon)->get("/petugas/pengajuan/{$mutation->tracking_code}")->assertForbidden();
        $this->actingAs($mlgOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}")->assertForbidden();
        $this->actingAs($sbyOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}")->assertOk();
    }

    public function test_origin_officer_sees_review_form_and_permanent_reject_modal_and_can_submit_review(): void
    {
        [$sby, $slm, $yk, , $pemohon, $sbyOfficer] = $this->seedOfficesAndOfficers();

        $mutation = $this->createMutation($pemohon, 'MUT-2026-00138', 'AG 3102 KB', $sby->id, $slm->id, $yk->id, MutationStatus::PENDING_DOC_CHECK->value, now()->addHours(24));

        $ktp = MutationDocument::create(['mutation_request_id' => $mutation->id, 'doc_type' => 'ktp', 'file_path' => 'documents/MUT-2026-00138/ktp.pdf', 'status' => 'pending']);
        $bpkb = MutationDocument::create(['mutation_request_id' => $mutation->id, 'doc_type' => 'bpkb', 'file_path' => 'documents/MUT-2026-00138/bpkb.pdf', 'status' => 'pending']);

        $page = $this->actingAs($sbyOfficer)->get("/petugas/pengajuan/{$mutation->tracking_code}");
        $page->assertOk();
        $page->assertSee('Workspace Review Berkas Awal');
        $page->assertSee("decisions[{$ktp->id}]", false);
        $page->assertSee("decisions[{$bpkb->id}]", false);
        $page->assertSee("/petugas/pengajuan/{$mutation->tracking_code}/tolak");
        $page->assertDontSee('window.confirm');
        $page->assertDontSee('window.alert');

        $submit = $this->actingAs($sbyOfficer)
            ->from("/petugas/pengajuan/{$mutation->tracking_code}")
            ->followingRedirects()
            ->post("/petugas/pengajuan/{$mutation->tracking_code}/review-berkas", [
                'decisions' => [
                    $ktp->id => 'approved',
                    $bpkb->id => 'rejected',
                ],
                'notes' => [
                    $bpkb->id => 'Foto BPKB buram',
                ],
            ]);

        $submit->assertOk();
        $mutation->refresh();
        $this->assertSame(MutationStatus::REVISION_NEEDED->value, $mutation->status);
    }
}
