<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_guide_returns_404_when_demo_mode_is_disabled(): void
    {
        config(['app.demo_mode' => false]);

        $this->get('/demo')->assertNotFound();
    }

    public function test_demo_guide_renders_e2e_walkthrough_and_rulebook_matrix_without_seeding(): void
    {
        config(['app.demo_mode' => true]);

        $response = $this->get('/demo');

        $response->assertOk();
        $response->assertSee('Tur Demo End-to-End Lintas 3 Kantor Samsat');
        $response->assertSee('Kembali ke Beranda');

        foreach (['MUT-2026-00142', 'MUT-2026-00138', 'MUT-2026-00119', 'MUT-2026-00145', 'MUT-2026-00130'] as $code) {
            $response->assertSee($code);
        }

        $response->assertSee('MH1JFZ110PK000142');
        $response->assertSee('JFZ1E1000142');
        $response->assertSee('AB 4521 XY');
        $response->assertSee('25%');
        $response->assertSee('30%');
        $response->assertSee('20%');
        $response->assertSee('/demo-login/sleman');
        $response->assertSee('/demo-login/surabaya');
        $response->assertSee('/demo-login/jogja');
        $response->assertSee('/demo-login/pemohon');

        foreach (['bg-gradient-', 'backdrop-blur', 'indigo-', 'purple-', 'violet-', 'text-slate-400', 'bg-black', 'window.alert(', 'window.confirm('] as $forbidden) {
            $response->assertDontSee($forbidden);
        }
    }

    public function test_demo_guide_displays_live_seeded_statuses_and_contextual_next_links(): void
    {
        $this->seed(DatabaseSeeder::class);
        config(['app.demo_mode' => true]);

        $response = $this->get('/demo');

        $response->assertOk();
        $response->assertSee('Menunggu Cek Fisik Bantuan');
        $response->assertSee('value="/petugas/pengajuan/MUT-2026-00142"', false);
        $response->assertSee('value="/petugas/pengajuan/MUT-2026-00130"', false);
        $response->assertSee('value="/pemohon/pengajuan/MUT-2026-00138"', false);
    }

    public function test_demo_login_supports_safe_internal_next_target_and_blocks_unsafe_redirects(): void
    {
        $this->seed(DatabaseSeeder::class);
        config(['app.demo_mode' => true]);

        $slemanResponse = $this->post('/demo-login/sleman', [
            'next' => '/petugas/pengajuan/MUT-2026-00142',
        ]);
        $slemanResponse->assertRedirect('/petugas/pengajuan/MUT-2026-00142');
        $this->assertAuthenticatedAs(User::where('email', 'petugas.sleman@demo.id')->firstOrFail());
        $this->get('/petugas/pengajuan/MUT-2026-00142')->assertOk();

        $surabayaQueryResponse = $this->post('/demo-login/surabaya', [
            'next' => '/petugas/dashboard?tab=keluar',
        ]);
        $surabayaQueryResponse->assertRedirect('/petugas/dashboard?tab=keluar');

        $pemohonNextResponse = $this->post('/demo-login/pemohon', [
            'next' => '/pemohon/pengajuan/MUT-2026-00138',
        ]);
        $pemohonNextResponse->assertRedirect('/pemohon/pengajuan/MUT-2026-00138');
        $this->get('/pemohon/pengajuan/MUT-2026-00138')->assertOk();

        $unsafeExternal = $this->post('/demo-login/pemohon', [
            'next' => 'https://evil.example/phishing',
        ]);
        $unsafeExternal->assertRedirect(route('welcome', absolute: false));

        $unsafeProtocolRelative = $this->post('/demo-login/pemohon', [
            'next' => '//evil.example/phishing',
        ]);
        $unsafeProtocolRelative->assertRedirect(route('welcome', absolute: false));

        $crossRoleTarget = $this->post('/demo-login/pemohon', [
            'next' => '/petugas/dashboard',
        ]);
        $crossRoleTarget->assertRedirect(route('welcome', absolute: false));
    }

    public function test_landing_and_login_expose_demo_guide_link_only_when_demo_mode_is_enabled(): void
    {
        config(['app.demo_mode' => true]);
        $this->get('/')->assertOk()->assertSee('Tur Demo End-to-End');
        $this->get('/login')->assertOk()->assertSee('Lihat Panduan Walkthrough Juri');

        config(['app.demo_mode' => false]);
        $this->get('/')->assertOk()->assertDontSee('Tur Demo End-to-End');
        $this->get('/login')->assertOk()->assertDontSee('Lihat Panduan Walkthrough Juri');
    }
}
