<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_pemohon_registration_requires_16_digit_nik_and_redirects_to_welcome_page(): void
    {
        $invalid = $this->post('/register', [
            'name' => 'Budi Santoso',
            'nik' => '12345',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $invalid->assertSessionHasErrors('nik');

        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'nik' => '3578010101010002',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('welcome', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'nik' => '3578010101010002',
            'role' => 'pemohon',
        ]);
    }

    public function test_role_middleware_blocks_cross_portal_access_with_403(): void
    {
        $pemohon = User::factory()->create(['role' => 'pemohon']);
        $petugas = User::factory()->create(['role' => 'petugas_samsat']);

        $this->actingAs($pemohon)->get('/petugas/dashboard')->assertForbidden();
        $this->actingAs($pemohon)->get('/pemohon/dashboard')->assertOk();

        $this->actingAs($petugas)->get('/pemohon/dashboard')->assertForbidden();
        $this->actingAs($petugas)->get('/petugas/dashboard')->assertOk();
    }

    public function test_demo_login_works_when_enabled_and_returns_404_when_disabled(): void
    {
        $sleman = SamsatOffice::create([
            'office_code' => 'SLM-01',
            'name' => 'Samsat Sleman',
            'province' => 'DI Yogyakarta',
            'city' => 'Sleman',
            'address' => 'Jl. Magelang KM 10',
        ]);

        $officer = User::factory()->create([
            'email' => 'petugas.sleman@demo.id',
            'role' => 'petugas_samsat',
            'samsat_office_id' => $sleman->id,
        ]);

        config(['app.demo_mode' => false]);
        $this->post('/demo-login/sleman')->assertNotFound();

        config(['app.demo_mode' => true]);
        $response = $this->post('/demo-login/sleman');
        $response->assertRedirect(route('welcome', absolute: false));
        $this->assertAuthenticatedAs($officer);
    }

    public function test_mutation_request_policy_enforces_office_scoping_and_ownership(): void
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
            'address' => 'Jl. S. Supriadi',
        ]);

        $owner = User::factory()->create(['role' => 'pemohon']);
        $otherPemohon = User::factory()->create(['role' => 'pemohon']);
        $originOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $sby->id]);
        $helperOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $slm->id]);
        $unrelatedOfficer = User::factory()->create(['role' => 'petugas_samsat', 'samsat_office_id' => $mlg->id]);

        $vehicle = Vehicle::create([
            'user_id' => $owner->id,
            'plate_number' => 'L 4521 XY',
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => 'MH1JFZ110PK123456',
            'engine_no' => 'JFZ1E1123456',
            'registered_owner_name' => $owner->name,
        ]);

        $mutation = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00142',
            'user_id' => $owner->id,
            'vehicle_id' => $vehicle->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 535000,
        ]);

        $this->assertTrue($owner->can('view', $mutation));
        $this->assertFalse($otherPemohon->can('view', $mutation));
        $this->assertFalse($unrelatedOfficer->can('view', $mutation));
        $this->assertTrue($originOfficer->can('reviewDocuments', $mutation));
        $this->assertFalse($helperOfficer->can('reviewDocuments', $mutation));
        $this->assertFalse($owner->can('downloadPdf', $mutation));
    }

    public function test_demo_login_and_standard_login_clear_stale_cross_role_intended_url(): void
    {
        $sleman = SamsatOffice::create([
            'office_code' => 'SLM-01',
            'name' => 'Samsat Sleman',
            'province' => 'DI Yogyakarta',
            'city' => 'Sleman',
            'address' => 'Jl. Magelang KM 10',
        ]);

        $officer = User::factory()->create([
            'email' => 'petugas.sleman@demo.id',
            'role' => 'petugas_samsat',
            'samsat_office_id' => $sleman->id,
        ]);

        config(['app.demo_mode' => true]);

        // Guest visits /pemohon/dashboard -> sets url.intended to /pemohon/dashboard
        $this->get('/pemohon/dashboard')->assertRedirect('/login');

        // Quick login as petugas must redirect to /welcome (not stale cross-role /pemohon/dashboard)
        $demoResponse = $this->post('/demo-login/sleman');
        $demoResponse->assertRedirect(route('welcome', absolute: false));
        $this->get('/welcome')->assertOk();
        $this->get('/petugas/dashboard')->assertOk();

        $this->post('/logout');

        // Guest visits /pemohon/dashboard again, then logs in via standard /login as petugas
        $this->get('/pemohon/dashboard')->assertRedirect('/login');
        $standardResponse = $this->post('/login', [
            'email' => 'petugas.sleman@demo.id',
            'password' => 'password',
        ]);
        $standardResponse->assertRedirect(route('welcome', absolute: false));
        $this->get('/welcome')->assertOk();
        $this->get('/petugas/dashboard')->assertOk();
    }
}
