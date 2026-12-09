<?php

namespace Tests\Feature;

use App\Models\SamsatOffice;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InitialSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_initial_seeders_create_six_samsat_offices_and_four_demo_users(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(6, SamsatOffice::count());

        foreach (['SBY-01', 'MLG-01', 'KDR-01', 'SLM-01', 'YK-01', 'SMG-01'] as $code) {
            $this->assertTrue(
                SamsatOffice::where('office_code', $code)->exists(),
                "Kantor Samsat {$code} seharusnya tersedia."
            );
        }

        $this->assertSame(4, User::count());

        $pemohon = User::where('email', 'pemohon@demo.id')->first();
        $this->assertNotNull($pemohon);
        $this->assertSame('3578010101010002', $pemohon->nik);
        $this->assertSame('pemohon', $pemohon->role);
        $this->assertNull($pemohon->samsat_office_id);
        $this->assertNotNull($pemohon->email_verified_at);
        $this->assertTrue(Hash::check('password', $pemohon->password));

        $expectedOfficers = [
            'petugas.surabaya@demo.id' => 'SBY-01',
            'petugas.sleman@demo.id' => 'SLM-01',
            'petugas.jogja@demo.id' => 'YK-01',
        ];

        foreach ($expectedOfficers as $email => $expectedOfficeCode) {
            $officer = User::with('samsatOffice')->where('email', $email)->first();
            $this->assertNotNull($officer);
            $this->assertSame('petugas_samsat', $officer->role);
            $this->assertNotNull($officer->email_verified_at);
            $this->assertSame($expectedOfficeCode, $officer->samsatOffice?->office_code);
        }
    }

    public function test_running_seeders_multiple_times_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(6, SamsatOffice::count());
        $this->assertSame(4, User::count());
    }
}
