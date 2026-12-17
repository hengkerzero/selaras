<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationDocument;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function seedCompletedCase(): MutationRequest
    {
        $mlg = SamsatOffice::create(['office_code' => 'MLG-01', 'name' => 'Samsat Malang Kota', 'province' => 'Jawa Timur', 'city' => 'Malang', 'address' => 'Jl. S. Supriadi']);
        $yk = SamsatOffice::create(['office_code' => 'YK-01', 'name' => 'Samsat Kota Yogyakarta', 'province' => 'DI Yogyakarta', 'city' => 'Yogyakarta', 'address' => 'Jl. Tentara Pelajar']);

        $pemohon = User::factory()->create([
            'name' => 'Siti Aminah',
            'nik' => '3578010101010002',
            'phone' => '081299998888',
            'role' => 'pemohon',
        ]);

        $vehicle = Vehicle::create([
            'user_id' => $pemohon->id,
            'plate_number' => 'N 1829 AB',
            'new_plate_number' => 'AB 1945 XY',
            'vehicle_category' => 'roda_4_plus',
            'brand_model' => 'Toyota Avanza',
            'manufacture_year' => 2021,
            'color' => 'Putih',
            'chassis_no' => 'MHKM5EA3JMK123456',
            'engine_no' => '1NRFE123456',
            'registered_owner_name' => 'Siti Aminah',
        ]);

        $mutation = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00119',
            'user_id' => $pemohon->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $mlg->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::COMPLETED->value,
            'pnbp_total' => 925000,
            'physical_check_hash' => hash('sha256', 'verify-119'),
            'fiscal_number' => 'FISK/MLG-01/2026/12/00119',
            'temp_permit_expires_at' => today()->addDays(30),
        ]);

        MutationDocument::create([
            'mutation_request_id' => $mutation->id,
            'doc_type' => 'ktp',
            'file_path' => 'documents/MUT-2026-00119/ktp.pdf',
            'status' => 'approved',
        ]);

        return $mutation;
    }

    public function test_public_verification_masks_nik_and_hides_private_documents_and_phone(): void
    {
        $mutation = $this->seedCompletedCase();

        $response = $this->get("/verifikasi/{$mutation->tracking_code}");

        $response->assertOk();
        $response->assertSee('Kembali ke Beranda');
        $response->assertSee('href="'.route('landing').'"', false);
        $response->assertDontSee('Kalkulator PNBP');
        $response->assertDontSee('Verifikasi QR');
        $response->assertDontSee('href="'.route('register').'"', false);
        $response->assertSee('Verifikasi Keabsahan Mutasi Resmi');
        $response->assertDontSee('Tanpa Login');
        $response->assertSee('Mutasi Selesai');
        $response->assertSee('FISK/MLG-01/2026/12/00119');
        $response->assertSee('Cek Fisik Terverifikasi');
        $expectedShortCode = implode('-', str_split(strtoupper(substr((string) $mutation->physical_check_hash, 0, 16)), 4));
        $response->assertSee($expectedShortCode);
        $response->assertSee('Lihat kode audit penuh');
        $response->assertSee('3578********0002');
        $response->assertDontSee('3578010101010002');
        $response->assertDontSee('081299998888');
        $response->assertDontSee('/dokumen/');

        foreach (['bg-gradient-', 'backdrop-blur', 'indigo-', 'purple-', 'violet-', 'text-slate-400', 'bg-black'] as $forbiddenToken) {
            $response->assertDontSee($forbiddenToken);
        }
    }

    public function test_public_verification_uses_minimal_header_even_when_authenticated(): void
    {
        $mutation = $this->seedCompletedCase();

        $response = $this->actingAs($mutation->user)->get("/verifikasi/{$mutation->tracking_code}");

        $response->assertOk();
        $response->assertSee('Kembali ke Beranda');
        $response->assertSee('href="'.route('landing').'"', false);
        $response->assertDontSee('Dashboard Saya');
        $response->assertDontSee('Kalkulator PNBP');
        $response->assertDontSee('Verifikasi QR');
    }

    public function test_unknown_tracking_code_returns_friendly_404(): void
    {
        $response = $this->get('/verifikasi/MUT-9999-00000');

        $response->assertNotFound();
        $response->assertSee('Kembali ke Beranda');
        $response->assertDontSee('Kalkulator PNBP');
        $response->assertDontSee('Verifikasi QR');
        $response->assertSee('Kode Lacak Tidak Ditemukan');
        $response->assertSee('MUT-2026-XXXXX');
    }

    public function test_public_verification_is_rate_limited_to_30_per_minute(): void
    {
        $mutation = $this->seedCompletedCase();

        for ($i = 0; $i < 30; $i++) {
            $this->get("/verifikasi/{$mutation->tracking_code}")->assertOk();
        }

        $this->get("/verifikasi/{$mutation->tracking_code}")->assertStatus(429);
    }
}
