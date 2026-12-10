<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_renders_selaras_fields_with_explicit_labels(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertSee('Daftar Akun Pemohon SELARAS');
        $response->assertSee('<label for="name"', false);
        $response->assertSee('<label for="nik"', false);
        $response->assertSee('<label for="phone"', false);
        $response->assertSee('<label for="email"', false);
        $response->assertSee('<label for="password"', false);
        $response->assertSee('<label for="password_confirmation"', false);
        $response->assertSee('name="nik"', false);
        $response->assertSee('maxlength="16"', false);
        $response->assertSee('name="phone"', false);
    }

    public function test_login_page_hides_quick_login_demo_panel_when_demo_mode_is_false(): void
    {
        config(['app.demo_mode' => false]);

        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk ke Portal SELARAS');
        $response->assertSee('name="email"', false);
        $response->assertSee('name="password"', false);
        $response->assertDontSee('Quick Login Demo');
        $response->assertDontSee('/demo-login/sleman');
        $response->assertDontSee('petugas.sleman@demo.id');
    }

    public function test_login_page_renders_four_quick_login_demo_forms_when_demo_mode_is_true(): void
    {
        config(['app.demo_mode' => true]);

        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Quick Login Demo (1-Klik)');
        $response->assertSee('name="_token"', false);

        $response->assertSee('Pemohon Demo');
        $response->assertSee('pemohon@demo.id');
        $response->assertSee('/demo-login/pemohon');

        $response->assertSee('Petugas Samsat Surabaya Selatan');
        $response->assertSee('petugas.surabaya@demo.id');
        $response->assertSee('SBY-01');
        $response->assertSee('/demo-login/surabaya');

        $response->assertSee('Petugas Samsat Sleman');
        $response->assertSee('petugas.sleman@demo.id');
        $response->assertSee('SLM-01');
        $response->assertSee('/demo-login/sleman');

        $response->assertSee('Petugas Samsat Kota Yogyakarta');
        $response->assertSee('petugas.jogja@demo.id');
        $response->assertSee('YK-01');
        $response->assertSee('/demo-login/jogja');
    }

    public function test_login_page_renders_split_mascot_layout_and_anti_slop_invariants(): void
    {
        config(['app.demo_mode' => true]);

        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('mascot-login.webp');
        $response->assertSee('mascot-login.png');
        $response->assertSee('favicon.ico');
        $response->assertSee('Tampilkan kata sandi');
        $response->assertSee('id="main-content"', false);

        $html = (string) $response->getContent();
        foreach (['bg-gradient-', 'backdrop-blur', 'indigo-', 'purple-', 'violet-', 'text-slate-400', 'bg-black', 'window.alert(', 'window.confirm('] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $html);
        }
    }

    public function test_register_page_renders_split_mascot_layout_and_anti_slop_invariants(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertSee('mascot-register.webp');
        $response->assertSee('mascot-register.png');
        $response->assertSee('Registrasi Akun Pemohon');
        $response->assertSee('favicon.ico');
        $response->assertSee('Tampilkan kata sandi');
        $response->assertSee('Tampilkan konfirmasi kata sandi');
        $response->assertSee('id="main-content"', false);

        $html = (string) $response->getContent();
        foreach (['bg-gradient-', 'backdrop-blur', 'indigo-', 'purple-', 'violet-', 'text-slate-400', 'bg-black', 'window.alert(', 'window.confirm('] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $html);
        }
    }
}
