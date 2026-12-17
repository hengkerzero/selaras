<?php

namespace Tests\Feature;

use App\Enums\MutationStatus;
use App\Models\MutationLog;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PostLoginWelcomePageTest extends TestCase
{
    use RefreshDatabase;

    private function seedOffices(): array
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

        return [$sby, $slm, $yk];
    }

    private function createVehicle(User $owner, string $plate, int $seed): Vehicle
    {
        return Vehicle::create([
            'user_id' => $owner->id,
            'plate_number' => $plate,
            'vehicle_category' => 'roda_2_3',
            'brand_model' => 'Honda Vario 160',
            'manufacture_year' => 2023,
            'color' => 'Hitam',
            'chassis_no' => sprintf('MH1WLM%011d', $seed),
            'engine_no' => sprintf('ENGWLM%06d', $seed),
            'registered_owner_name' => $owner->name,
        ]);
    }

    public function test_guest_cannot_access_welcome_page_and_is_redirected_to_login(): void
    {
        $response = $this->get('/welcome');

        $response->assertRedirect(route('login'));
    }

    public function test_pemohon_login_redirects_to_welcome_and_renders_own_summary_without_n_plus_one(): void
    {
        [$sby, $slm, $yk] = $this->seedOffices();

        $pemohon = User::factory()->create([
            'role' => 'pemohon',
            'name' => 'Andi Pratama',
        ]);
        $otherPemohon = User::factory()->create([
            'role' => 'pemohon',
            'name' => 'Citra Dewi',
        ]);

        $v1 = $this->createVehicle($pemohon, 'L 1234 AA', 1);
        $v2 = $this->createVehicle($pemohon, 'L 2345 BB', 2);
        $vOther = $this->createVehicle($otherPemohon, 'AB 9999 XX', 3);

        $m1 = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00201',
            'user_id' => $pemohon->id,
            'vehicle_id' => $v1->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::REVISION_NEEDED->value,
            'pnbp_total' => 535000,
            'sla_deadline' => null,
        ]);

        MutationRequest::create([
            'tracking_code' => 'MUT-2026-00202',
            'user_id' => $pemohon->id,
            'vehicle_id' => $v2->id,
            'mutation_type' => 'balik_nama',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::COMPLETED->value,
            'pnbp_total' => 760000,
            'sla_deadline' => null,
        ]);

        $mOther = MutationRequest::create([
            'tracking_code' => 'MUT-2026-99901',
            'user_id' => $otherPemohon->id,
            'vehicle_id' => $vOther->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 535000,
            'sla_deadline' => now()->addHours(12),
        ]);

        MutationLog::create([
            'mutation_request_id' => $m1->id,
            'actor_id' => $pemohon->id,
            'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
            'status_to' => MutationStatus::REVISION_NEEDED->value,
            'title' => 'Berkas Perlu Perbaikan',
            'description' => 'Mohon unggah ulang foto BPKB halaman identitas.',
            'is_sla_overdue' => false,
            'created_at' => now()->subMinutes(10),
        ]);

        MutationLog::create([
            'mutation_request_id' => $mOther->id,
            'actor_id' => $otherPemohon->id,
            'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
            'status_to' => MutationStatus::PENDING_DOC_CHECK->value,
            'title' => 'Log Rahasia Pengguna Lain',
            'description' => 'Tidak boleh terlihat oleh Andi.',
            'is_sla_overdue' => false,
            'created_at' => now()->subMinutes(5),
        ]);

        $loginResponse = $this->post('/login', [
            'email' => $pemohon->email,
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('welcome', absolute: false));

        DB::flushQueryLog();
        DB::enableQueryLog();

        $welcomeResponse = $this->get(route('welcome'));
        $queryCount = count(DB::getQueryLog());

        DB::disableQueryLog();

        $welcomeResponse->assertOk();
        $welcomeResponse->assertSee('Selamat datang kembali, Andi Pratama');
        $welcomeResponse->assertSee('Portal Pemohon Layanan');
        $welcomeResponse->assertSee('Buka Pengajuan Saya');
        $welcomeResponse->assertSee('Ajukan Mutasi Baru');
        $welcomeResponse->assertSee('Beranda');
        $welcomeResponse->assertSee(route('pemohon.dashboard'));
        $welcomeResponse->assertSee(route('pemohon.mutations.create'));
        $welcomeResponse->assertSee('MUT-2026-00201');
        $welcomeResponse->assertSee('Pengajuan Mutasi Terbaru');
        $welcomeResponse->assertSee('Berkas Perlu Perbaikan');
        $welcomeResponse->assertSee('Kesiapan Berkas');
        $welcomeResponse->assertSee('Rp535.000');
        $welcomeResponse->assertSee('Rp925.000');
        $welcomeResponse->assertSee('id="welcome_tracking_code"', false);
        $welcomeResponse->assertSee('memerlukan tindakan Anda');
        $welcomeResponse->assertDontSee('MUT-2026-99901');
        $welcomeResponse->assertDontSee('Log Rahasia Pengguna Lain');
        $this->assertLessThanOrEqual(8, $queryCount);
    }

    public function test_petugas_login_redirects_to_welcome_with_office_scoped_queues_and_no_n_plus_one(): void
    {
        [$sby, $slm, $yk] = $this->seedOffices();

        $pemohon = User::factory()->create(['role' => 'pemohon', 'name' => 'Budi Santoso']);
        $petugasSby = User::factory()->create([
            'role' => 'petugas_samsat',
            'name' => 'Petugas Surabaya',
            'samsat_office_id' => $sby->id,
        ]);

        $vInScope = $this->createVehicle($pemohon, 'L 5555 DD', 10);
        $vOutScope = $this->createVehicle($pemohon, 'AB 6666 EE', 11);

        $mInScope = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00301',
            'user_id' => $pemohon->id,
            'vehicle_id' => $vInScope->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $sby->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $yk->id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 535000,
            'sla_deadline' => now()->subHours(2),
        ]);

        $mOutScope = MutationRequest::create([
            'tracking_code' => 'MUT-2026-00302',
            'user_id' => $pemohon->id,
            'vehicle_id' => $vOutScope->id,
            'mutation_type' => 'pindah_domisili',
            'origin_office_id' => $yk->id,
            'helper_office_id' => $slm->id,
            'dest_office_id' => $slm->id,
            'status' => MutationStatus::PENDING_DOC_CHECK->value,
            'pnbp_total' => 535000,
            'sla_deadline' => now()->addHours(10),
        ]);

        MutationLog::create([
            'mutation_request_id' => $mInScope->id,
            'actor_id' => $petugasSby->id,
            'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
            'status_to' => MutationStatus::PENDING_DOC_CHECK->value,
            'title' => 'Antrean Masuk Surabaya',
            'description' => 'Menunggu pemeriksaan petugas SBY-01.',
            'is_sla_overdue' => true,
            'created_at' => now()->subMinutes(15),
        ]);

        MutationLog::create([
            'mutation_request_id' => $mOutScope->id,
            'actor_id' => $pemohon->id,
            'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
            'status_to' => MutationStatus::PENDING_DOC_CHECK->value,
            'title' => 'Antrean Kantor Luar Scope',
            'description' => 'Bukan kewenangan Surabaya Selatan.',
            'is_sla_overdue' => false,
            'created_at' => now()->subMinutes(3),
        ]);

        $loginResponse = $this->post('/login', [
            'email' => $petugasSby->email,
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('welcome', absolute: false));

        DB::flushQueryLog();
        DB::enableQueryLog();

        $welcomeResponse = $this->get(route('welcome'));
        $queryCount = count(DB::getQueryLog());

        DB::disableQueryLog();

        $welcomeResponse->assertOk();
        $welcomeResponse->assertSee('Selamat datang kembali, Petugas Surabaya');
        $welcomeResponse->assertSee('Portal Petugas Samsat');
        $welcomeResponse->assertSee('[SBY-01] Samsat Surabaya Selatan');
        $welcomeResponse->assertSee('Buka Antrean Kerja');
        $welcomeResponse->assertSee('Log Ketepatan Waktu');
        $welcomeResponse->assertSee(route('petugas.dashboard'));
        $welcomeResponse->assertSee(route('petugas.sla-log'));
        $welcomeResponse->assertSee('MUT-2026-00301');
        $welcomeResponse->assertSee('Daftar Antrean Prioritas');
        $welcomeResponse->assertSee('Standar Batas Waktu Layanan Kantor');
        $welcomeResponse->assertSee('24 Jam');
        $welcomeResponse->assertSee('12 Jam');
        $welcomeResponse->assertSee('Antrean Masuk Surabaya');
        $welcomeResponse->assertSee('melewati batas waktu');
        $welcomeResponse->assertDontSee('id="welcome_tracking_code"', false);
        $welcomeResponse->assertDontSee('MUT-2026-00302');
        $welcomeResponse->assertDontSee('Antrean Kantor Luar Scope');
        $this->assertLessThanOrEqual(8, $queryCount);
    }

    public function test_welcome_page_meets_anti_slop_and_accessibility_invariants_for_all_roles(): void
    {
        [$sby] = $this->seedOffices();

        $pemohon = User::factory()->create(['role' => 'pemohon']);
        $petugas = User::factory()->create([
            'role' => 'petugas_samsat',
            'samsat_office_id' => $sby->id,
        ]);

        $forbiddenTokens = [
            'bg-gradient-',
            'backdrop-blur',
            'indigo-',
            'purple-',
            'violet-',
            'text-slate-400',
            'window.alert(',
            'window.confirm(',
        ];

        foreach ([$pemohon, $petugas] as $user) {
            $response = $this->actingAs($user)->get(route('welcome'));
            $response->assertOk();

            $html = $response->getContent();
            $this->assertIsString($html);
            $this->assertStringContainsString('id="main-content"', $html);
            $this->assertStringContainsString('<header', $html);
            $this->assertStringContainsString('<nav', $html);
            $this->assertStringContainsString('<footer', $html);
            $this->assertStringContainsString('mascot-welcome.webp', $html);
            $this->assertStringContainsString('mascot-welcome.png', $html);

            foreach ($forbiddenTokens as $token) {
                $this->assertStringNotContainsString($token, $html);
            }
        }
    }

    public function test_new_pemohon_without_mutations_sees_onboarding_guide_readiness_and_quick_tracking(): void
    {
        $pemohon = User::factory()->create([
            'role' => 'pemohon',
            'name' => 'Pemohon Baru',
        ]);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $response = $this->actingAs($pemohon)->get(route('welcome'));
        $queryCount = count(DB::getQueryLog());

        DB::disableQueryLog();

        $response->assertOk();
        $response->assertSee('Panduan 4 Tahap Mutasi Tanpa Pulang Kampung');
        $response->assertSee('Ajukan &amp; Unggah Berkas', false);
        $response->assertSee('Kesiapan Berkas &amp; Tarif PNBP', false);
        $response->assertSee('Rp535.000');
        $response->assertSee('Rp925.000');
        $response->assertSee('id="welcome_tracking_code"', false);
        $this->assertLessThanOrEqual(8, $queryCount);
    }
}
