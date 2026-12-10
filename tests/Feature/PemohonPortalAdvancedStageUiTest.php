<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PemohonPortalAdvancedStageUiTest extends TestCase
{
    use RefreshDatabase;

    private function seedCase(string $status, array $overrides = []): array
    {
        $mlg = SamsatOffice::create([
            'office_code' => 'MLG-01',
            'name' => 'Samsat Malang Kota',
            'province' => 'Jawa Timur',
            'city' => 'Malang',
            'address' => 'Jl. S. Supriadi No. 80',
        ]);
        $yk = SamsatOffice::create([
            'office_code' => 'YK-01',
            'name' => 'Samsat Kota Yogyakarta',
            'province' => 'DI Yogyakarta',
            'city' => 'Yogyakarta',
            'address' => 'Jl. Tentara Pelajar No. 1',
        ]);

        $owner = User::factory()->create(['role' => 'pemohon', 'name' => 'Rina Kartika']);

        $vehicle = Vehicle::create([
            'user_id' => $owner->id,
            'plate_number' => 'N 1829 AB',
            'new_plate_number' => $status === MutationStatus::COMPLETED->value ? 'AB 1945 XY' : null,
            'vehicle_category' => 'roda_4_plus',
            'brand_model' => 'Toyota Avanza',
            'manufacture_year' => 2022,
            'color' => 'Putih',
            'chassis_no' => 'MHFZZZZ10PK000119',
            'engine_no' => '2NRVE000119',
            'registered_owner_name' => $owner->name,
        ]);

        $mutation = MutationRequest::create(array_merge([
            'tracking_code' => 'MUT-2026-00119',
            'user_id' => $owner->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'balik_nama',
            'origin_office_id' => $mlg->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'status' => $status,
            'pnbp_total' => 925000,
            'physical_check_hash' => hash('sha256', 'demo-119'),
            'fiscal_number' => 'FISK/MLG-01/2026/12/00119',
            'temp_permit_expires_at' => today()->addDays(30),
        ], $overrides));

        return [$mutation, $owner];
    }

    public function test_pdf_download_buttons_hidden_before_dest_registration_and_visible_from_dest_registration_to_completed(): void
    {
        [$mutation, $owner] = $this->seedCase(MutationStatus::ORIGIN_CLEARANCE->value);

        $before = $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}");
        $before->assertOk();
        $before->assertDontSee("/dokumen/{$mutation->tracking_code}/pdf/surat_jalan");
        $before->assertDontSee("/dokumen/{$mutation->tracking_code}/pdf/efiskal");

        $allowedStatuses = [
            MutationStatus::DEST_REGISTRATION->value,
            MutationStatus::AWAITING_PAYMENT->value,
            MutationStatus::PAYMENT_VERIFICATION->value,
            MutationStatus::COMPLETED->value,
        ];

        foreach ($allowedStatuses as $status) {
            $mutation->update([
                'status' => $status,
                'virtual_account_no' => '8810 2026 00119',
            ]);

            $page = $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}");
            $page->assertOk();
            $page->assertSee("/dokumen/{$mutation->tracking_code}/pdf/surat_jalan");
            $page->assertSee("/dokumen/{$mutation->tracking_code}/pdf/efiskal");
            $page->assertSee('FISK/MLG-01/2026/12/00119');
            $page->assertSee($mutation->temp_permit_expires_at->format('d M Y'));
        }
    }

    public function test_awaiting_payment_displays_va_copy_pnbp_allocation_and_uploads_bukti_bayar(): void
    {
        Storage::fake('local');
        [$mutation, $owner] = $this->seedCase(MutationStatus::AWAITING_PAYMENT->value, [
            'virtual_account_no' => '8810 2026 00119',
        ]);

        $page = $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}");
        $page->assertOk();
        $page->assertSee('8810 2026 00119');
        $page->assertSee('Salin Nomor VA');
        $page->assertSee('Rp250.000');
        $page->assertSee('Rp925.000');
        $page->assertSee("/pemohon/pengajuan/{$mutation->tracking_code}/bayar");

        $submit = $this->actingAs($owner)
            ->from("/pemohon/pengajuan/{$mutation->tracking_code}")
            ->followingRedirects()
            ->post("/pemohon/pengajuan/{$mutation->tracking_code}/bayar", [
                'bukti_bayar' => UploadedFile::fake()->create('struk-va.pdf', 100, 'application/pdf'),
            ]);

        $submit->assertOk();
        $mutation->refresh();
        $this->assertSame(MutationStatus::PAYMENT_VERIFICATION->value, $mutation->status);
    }

    public function test_completed_status_renders_final_ticket_new_plate_pickup_schedule_and_mandatory_surrender_warning(): void
    {
        [$mutation, $owner] = $this->seedCase(MutationStatus::COMPLETED->value, [
            'virtual_account_no' => '8810 2026 00119',
            'pickup_schedule' => 'Senin-Jumat, 08.00-14.00 WIB di Loket Mutasi Samsat Tujuan',
        ]);

        $page = $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}");
        $page->assertOk();
        $page->assertSee('Tiket Final Pengambilan Dokumen');
        $page->assertSee('AB 1945 XY');
        $page->assertSee('Senin-Jumat, 08.00-14.00 WIB di Loket Mutasi Samsat Tujuan');
        $page->assertSee('Wajib membawa &amp; menyerahkan STNK, BPKB, dan TNKB (pelat nomor) fisik lama untuk penarikan/pemusnahan saat mengambil dokumen baru di Samsat Tujuan.', false);
    }

    public function test_no_browser_alert_or_confirm_exists_in_pemohon_advanced_panels(): void
    {
        [$mutation, $owner] = $this->seedCase(MutationStatus::DEST_REGISTRATION->value);
        $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}")
            ->assertDontSee('window.alert')
            ->assertDontSee('window.confirm');

        $mutation->update(['status' => MutationStatus::AWAITING_PAYMENT->value, 'virtual_account_no' => '8810 2026 00119']);
        $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}")
            ->assertDontSee('window.alert')
            ->assertDontSee('window.confirm');

        $mutation->update([
            'status' => MutationStatus::COMPLETED->value,
            'pickup_schedule' => 'Senin 09.00 WIB',
        ]);
        $mutation->vehicle->update(['new_plate_number' => 'AB 1945 XY']);
        $this->actingAs($owner)->get("/pemohon/pengajuan/{$mutation->tracking_code}")
            ->assertDontSee('window.alert')
            ->assertDontSee('window.confirm');
    }
}
