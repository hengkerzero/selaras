<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationDocument;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class CompetitionReadinessPhase12Test extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_and_meta_tags_are_present_on_public_and_auth_pages(): void
    {
        $landing = $this->get('/');
        $landing->assertOk();
        $landing->assertHeader('X-Content-Type-Options', 'nosniff');
        $landing->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $landing->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $landing->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $landing->assertSee('<meta name="description"', false);
        $landing->assertSee('<meta property="og:title"', false);
        $landing->assertDontSee('Smart Governance &amp; Public Service • SDG 16', false);
        $landing->assertDontSee('SHA-256');
        $landing->assertSee('min-h-[calc(100svh-4.5rem)]', false);

        $login = $this->get('/login');
        $login->assertOk();
        $login->assertHeader('X-Content-Type-Options', 'nosniff');
        $login->assertSee('<meta name="description"', false);
        $login->assertSee('2026–2027 SELARAS');
    }

    public function test_trusted_https_proxy_headers_generate_https_urls(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'selaras.example.test',
            'X-Forwarded-Port' => '443',
        ])->get('/');

        $response->assertOk();
        $response->assertSee('https://selaras.example.test/images/logo-selaras.webp', false);
    }

    public function test_register_post_is_rate_limited_to_15_attempts_per_minute(): void
    {
        for ($i = 0; $i < 15; $i++) {
            $this->post('/register', [
                'name' => 'Pemohon Uji',
                'nik' => '123',
                'phone' => '08123',
                'email' => "uji{$i}@invalid",
                'password' => 'short',
                'password_confirmation' => 'short',
            ])->assertStatus(302);
        }

        $this->post('/register', [
            'name' => 'Pemohon Uji',
            'nik' => '123',
            'phone' => '08123',
            'email' => 'uji15@invalid',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertStatus(429);
    }

    public function test_branded_error_pages_render_without_anti_slop_violations(): void
    {
        foreach (['403', '404', '419', '500'] as $code) {
            $html = view("errors.{$code}")->render();
            $this->assertStringContainsString("Kode {$code}", $html);
            $this->assertStringContainsString('SELARAS', $html);

            foreach (['bg-gradient-', 'backdrop-blur', 'indigo-', 'purple-', 'violet-', 'text-slate-400', 'bg-black', 'window.alert(', 'window.confirm('] as $forbidden) {
                $this->assertStringNotContainsString($forbidden, $html);
            }
        }

        $notFound = $this->get('/rute-yang-tidak-tersedia-di-selaras');
        $notFound->assertNotFound();
        $notFound->assertSee('Halaman Tidak Ditemukan');
        $notFound->assertSee('Kode 404');
    }

    public function test_cross_office_403_renders_branded_authorization_error_page(): void
    {
        $mlg = SamsatOffice::create(['office_code' => 'MLG-01', 'name' => 'Samsat Malang Kota', 'province' => 'Jawa Timur', 'city' => 'Malang', 'address' => 'Jl. Supriadi']);
        $yk = SamsatOffice::create(['office_code' => 'YK-01', 'name' => 'Samsat Kota Yogyakarta', 'province' => 'DI Yogyakarta', 'city' => 'Yogyakarta', 'address' => 'Jl. Tentara Pelajar']);
        $sby = SamsatOffice::create(['office_code' => 'SBY-01', 'name' => 'Samsat Surabaya Selatan', 'province' => 'Jawa Timur', 'city' => 'Surabaya', 'address' => 'Jl. Ahmad Yani']);

        $pemohon = User::factory()->create(['role' => 'pemohon', 'nik' => '3578010101010002']);
        $outsiderOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);

        $vehicle = Vehicle::create([
            'user_id' => $pemohon->id,
            'plate_number' => 'N 1829 AB',
            'vehicle_category' => 'roda_4_plus',
            'brand_model' => 'Toyota Avanza',
            'manufacture_year' => 2022,
            'color' => 'Putih',
            'chassis_no' => 'MHKM5EA3JMK000999',
            'engine_no' => '1NRFE000999',
            'registered_owner_name' => $pemohon->name,
        ]);

        MutationRequest::create([
            'tracking_code' => 'MUT-2026-00999',
            'user_id' => $pemohon->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $mlg->id,
            'helper_office_id' => $yk->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 925000,
        ]);

        $response = $this->actingAs($outsiderOfficer)->get('/petugas/pengajuan/MUT-2026-00999');

        $response->assertForbidden();
        $response->assertSee('Akses Tidak Diizinkan');
        $response->assertSee('Kode 403');
    }

    public function test_landing_sample_cases_sync_with_seeded_database_and_mask_nik(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertSee('3578********0002');
        $response->assertDontSee('Dimas Pratama');
        $response->assertDontSee('3578010101010002');
    }

    public function test_reset_demo_command_respects_demo_mode_and_restores_modified_seeded_case(): void
    {
        config(['app.demo_mode' => false]);
        $this->assertSame(1, Artisan::call('selaras:reset-demo'));

        config(['app.demo_mode' => true]);
        $this->assertSame(0, Artisan::call('selaras:reset-demo'));

        $mutation = MutationRequest::query()->where('tracking_code', 'MUT-2026-00142')->firstOrFail();
        $mutation->update(['status' => MutationStatus::COMPLETED->value, 'fiscal_number' => 'FISK/TEST/RESET']);
        MutationDocument::create([
            'mutation_request_id' => $mutation->id,
            'doc_type' => 'cek_fisik',
            'file_path' => 'documents/MUT-2026-00142/cek_fisik.png',
            'status' => 'approved',
        ]);

        $this->assertSame(0, Artisan::call('selaras:reset-demo'));

        $mutation->refresh();
        $this->assertSame(MutationStatus::AWAITING_HELPER_CHECK->value, $mutation->status);
        $this->assertNull($mutation->fiscal_number);
        $this->assertDatabaseMissing('mutation_documents', [
            'mutation_request_id' => $mutation->id,
            'doc_type' => 'cek_fisik',
        ]);
    }
}
