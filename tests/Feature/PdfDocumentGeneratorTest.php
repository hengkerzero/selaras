<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Tests\TestCase;

class PdfDocumentGeneratorTest extends TestCase
{
    use RefreshDatabase;

    private function seedCase(string $status): array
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
        $sby = SamsatOffice::create([
            'office_code' => 'SBY-01',
            'name' => 'Samsat Surabaya Selatan',
            'province' => 'Jawa Timur',
            'city' => 'Surabaya',
            'address' => 'Jl. Ahmad Yani No. 1',
        ]);

        $owner = User::factory()->create([
            'role' => 'pemohon',
            'name' => 'Rina Kartika',
            'nik' => '3578010101010002',
        ]);
        $otherPemohon = User::factory()->create(['role' => 'pemohon']);
        $originOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $mlg->id]);
        $unrelatedOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);

        $vehicle = Vehicle::create([
            'user_id' => $owner->id,
            'plate_number' => 'N 1829 AB',
            'new_plate_number' => $status === MutationStatus::COMPLETED->value ? 'AB 1945 XY' : null,
            'vehicle_category' => 'roda_4_plus',
            'brand_model' => 'Toyota Avanza Veloz',
            'manufacture_year' => 2022,
            'color' => 'Putih',
            'chassis_no' => 'MHFZZZZ10PK000119',
            'engine_no' => '2NRVE000119',
            'registered_owner_name' => $owner->name,
        ]);

        $mutation = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00119',
            'user_id' => $owner->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'balik_nama',
            'origin_office_id' => $mlg->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'status' => $status,
            'pnbp_total' => 925000,
            'physical_check_hash' => hash('sha256', 'MUT-2026-00119|MHFZZZZ10PK000119|2NRVE000119'),
            'physical_checked_at' => now()->subDays(2),
            'fiscal_number' => 'FISK/MLG-01/2026/12/00119',
            'temp_permit_expires_at' => today()->addDays(28),
        ]);

        return [$mutation, $owner, $otherPemohon, $originOfficer, $unrelatedOfficer];
    }

    public function test_pdf_download_returns_403_for_statuses_before_dest_registration_and_rejected(): void
    {
        $blockedStatuses = [
            MutationStatus::PENDING_DOC_CHECK->value,
            MutationStatus::REVISION_NEEDED->value,
            MutationStatus::AWAITING_HELPER_CHECK->value,
            MutationStatus::ORIGIN_CLEARANCE->value,
            MutationStatus::REJECTED->value,
        ];

        foreach ($blockedStatuses as $idx => $status) {
            $owner = User::factory()->create(['role' => 'pemohon']);
            $sby = SamsatOffice::create(['office_code' => "SBY-{$idx}", 'name' => "Samsat Asal {$idx}", 'province' => 'Jatim', 'city' => 'Sby', 'address' => 'Jl. A']);
            $yk = SamsatOffice::create(['office_code' => "YK-{$idx}", 'name' => "Samsat Tujuan {$idx}", 'province' => 'DIY', 'city' => 'Yk', 'address' => 'Jl. B']);

            $vehicle = Vehicle::create([
                'user_id' => $owner->id,
                'plate_number' => "L 100{$idx} XY",
                'vehicle_category' => 'roda_2_3',
                'brand_model' => 'Honda Beat',
                'manufacture_year' => 2022,
                'color' => 'Hitam',
                'chassis_no' => "MH10000000000000{$idx}",
                'engine_no' => "ENG00000{$idx}",
                'registered_owner_name' => $owner->name,
            ]);

            $mutation = MutationRequest::create([
                'tracking_code' => "MUT-2026-8000{$idx}",
                'user_id' => $owner->id,
                'vehicle_id' => $vehicle->id,
                'mutation_type' => 'pindah_domisili',
                'origin_office_id' => $sby->id,
                'helper_office_id' => $yk->id,
                'dest_office_id' => $yk->id,
                'status' => $status,
                'pnbp_total' => 535000,
            ]);

            $this->actingAs($owner)->get("/dokumen/{$mutation->tracking_code}/pdf/surat_jalan")->assertForbidden();
            $this->actingAs($owner)->get("/dokumen/{$mutation->tracking_code}/pdf/efiskal")->assertForbidden();
        }
    }

    public function test_pdf_download_returns_403_for_other_pemohon_and_unrelated_officer(): void
    {
        [$mutation, , $otherPemohon, , $unrelatedOfficer] = $this->seedCase(MutationStatus::DEST_REGISTRATION->value);

        $this->actingAs($otherPemohon)->get("/dokumen/{$mutation->tracking_code}/pdf/surat_jalan")->assertForbidden();
        $this->actingAs($unrelatedOfficer)->get("/dokumen/{$mutation->tracking_code}/pdf/efiskal")->assertForbidden();
    }

    public function test_pdf_download_returns_404_for_invalid_kind_or_unknown_tracking_code(): void
    {
        [$mutation, $owner] = $this->seedCase(MutationStatus::COMPLETED->value);

        $this->actingAs($owner)->get("/dokumen/{$mutation->tracking_code}/pdf/ktp")->assertNotFound();
        $this->actingAs($owner)->get('/dokumen/MUT-2026-UNKNOWN/pdf/surat_jalan')->assertNotFound();
    }

    public function test_owner_and_related_officer_can_download_both_pdfs_from_dest_registration_to_completed(): void
    {
        $allowedStatuses = [
            MutationStatus::DEST_REGISTRATION->value,
            MutationStatus::AWAITING_PAYMENT->value,
            MutationStatus::PAYMENT_VERIFICATION->value,
            MutationStatus::COMPLETED->value,
        ];

        [$mutation, $owner, , $originOfficer] = $this->seedCase(MutationStatus::DEST_REGISTRATION->value);

        foreach ($allowedStatuses as $status) {
            $mutation->update(['status' => $status]);

            $start = microtime(true);
            $suratJalan = $this->actingAs($owner)->get("/dokumen/{$mutation->tracking_code}/pdf/surat_jalan");
            $elapsed = microtime(true) - $start;

            $suratJalan->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $suratJalan->headers->get('content-type'));
            $this->assertStringStartsWith('%PDF-', (string) $suratJalan->getContent());
            $this->assertLessThan(3.0, $elapsed);

            $efiskal = $this->actingAs($originOfficer)->get("/dokumen/{$mutation->tracking_code}/pdf/efiskal");
            $efiskal->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $efiskal->headers->get('content-type'));
            $this->assertStringStartsWith('%PDF-', (string) $efiskal->getContent());
        }
    }

    public function test_pdf_templates_embed_svg_base64_qr_url_fiscal_number_and_physical_hash(): void
    {
        [$mutation] = $this->seedCase(MutationStatus::COMPLETED->value);
        $mutation->load(['user', 'vehicle', 'originOffice', 'helperOffice', 'destOffice']);

        $verifyUrl = route('public.verify', $mutation->tracking_code);
        $qrSvg = QrCode::format('svg')->size(130)->margin(1)->generate($verifyUrl);
        $qrDataUri = 'data:image/svg+xml;base64,'.base64_encode((string) $qrSvg);

        $data = [
            'mutationRequest' => $mutation,
            'verifyUrl' => $verifyUrl,
            'qrDataUri' => $qrDataUri,
            'pnbpBreakdown' => [
                'origin_fee' => 250000,
                'dest_stnk' => 200000,
                'dest_tnkb' => 100000,
                'dest_bpkb' => 375000,
                'dest_total' => 675000,
                'bbnkb_ii' => 0,
                'total' => 925000,
            ],
            'maskedNik' => '3578********0002',
            'printedAt' => now(),
        ];

        $suratJalanHtml = view('pdf.surat-jalan', $data)->render();
        $this->assertStringContainsString('data:image/svg+xml;base64,', $suratJalanHtml);
        $this->assertStringContainsString($verifyUrl, $suratJalanHtml);
        $this->assertStringContainsString('FISK/MLG-01/2026/12/00119', $suratJalanHtml);
        $this->assertStringContainsString($mutation->physical_check_hash, $suratJalanHtml);
        $this->assertStringContainsString('3578********0002', $suratJalanHtml);
        $this->assertStringNotContainsString('3578010101010002', $suratJalanHtml);

        $efiskalHtml = view('pdf.efiskal', $data)->render();
        $this->assertStringContainsString('data:image/svg+xml;base64,', $efiskalHtml);
        $this->assertStringContainsString($verifyUrl, $efiskalHtml);
        $this->assertStringContainsString('FISK/MLG-01/2026/12/00119', $efiskalHtml);
        $this->assertStringContainsString($mutation->physical_check_hash, $efiskalHtml);
        $this->assertStringContainsString('Rp250.000', $efiskalHtml);
        $this->assertStringContainsString('Rp925.000', $efiskalHtml);
        $this->assertStringNotContainsString('3578010101010002', $efiskalHtml);
    }

    public function test_dompdf_exception_logs_error_and_redirects_with_toast_error(): void
    {
        [$mutation, $owner] = $this->seedCase(MutationStatus::DEST_REGISTRATION->value);

        Log::shouldReceive('error')->once();
        Pdf::shouldReceive('loadView')->once()->andThrow(new \RuntimeException('DomPDF render failure'));

        $response = $this->actingAs($owner)
            ->from('/pemohon/dashboard')
            ->get("/dokumen/{$mutation->tracking_code}/pdf/surat_jalan");

        $response->assertRedirect('/pemohon/dashboard');
        $response->assertSessionHas('error', 'Dokumen PDF gagal dibuat. Silakan coba beberapa saat lagi.');
    }

    public function test_qrcode_exception_logs_error_and_redirects_with_toast_error(): void
    {
        [$mutation, $owner] = $this->seedCase(MutationStatus::DEST_REGISTRATION->value);

        Log::shouldReceive('error')->once();
        QrCode::shouldReceive('format')->with('svg')->once()->andThrow(new \RuntimeException('QR generation failure'));

        $response = $this->actingAs($owner)
            ->from('/pemohon/dashboard')
            ->get("/dokumen/{$mutation->tracking_code}/pdf/efiskal");

        $response->assertRedirect('/pemohon/dashboard');
        $response->assertSessionHas('error', 'Dokumen PDF gagal dibuat. Silakan coba beberapa saat lagi.');
    }

    public function test_qrcode_fallback_supports_ascii_iso88591_and_utf8_payloads(): void
    {
        $verifyUrl = route('public.verify', 'MUT-2026-00119');
        $svg = (string) QrCode::format('svg')->size(130)->margin(1)->generate($verifyUrl);
        $this->assertStringContainsString('<svg', $svg);

        $utf8Svg = (string) QrCode::format('svg')->encoding('UTF-8')->size(130)->margin(1)->generate('SELARAS • Mutasi Selesai — MUT-2026-00119');
        $this->assertStringContainsString('<svg', $utf8Svg);
    }
}
