<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class InitialSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_skip_gracefully_when_issue_1_tables_do_not_exist(): void
    {
        $this->assertFalse(Schema::hasTable('samsat_offices'));

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, DB::table('users')->count());
    }

    public function test_initial_seeders_insert_six_offices_and_four_demo_users_idempotently(): void
    {
        Schema::create('samsat_offices', function (Blueprint $table) {
            $table->id();
            $table->string('office_code', 20)->unique();
            $table->string('name', 120);
            $table->string('province', 80);
            $table->string('city', 80);
            $table->text('address');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 16)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('role', 30)->default('pemohon');
            $table->unsignedBigInteger('samsat_office_id')->nullable();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unique('nik');
        });

        try {
            // Jalankan 2 kali berturut-turut untuk memverifikasi idempoten tanpa error unique key
            $this->seed(DatabaseSeeder::class);
            $this->seed(DatabaseSeeder::class);

            $this->assertSame(6, DB::table('samsat_offices')->count());

            foreach (['SBY-01', 'MLG-01', 'KDR-01', 'SLM-01', 'YK-01', 'SMG-01'] as $code) {
                $this->assertTrue(
                    DB::table('samsat_offices')->where('office_code', $code)->exists(),
                    "Kantor Samsat {$code} seharusnya ada."
                );
            }

            $offices = DB::table('samsat_offices')->pluck('id', 'office_code');

            $this->assertSame(4, DB::table('users')->count());

            $pemohon = DB::table('users')->where('email', 'pemohon@demo.id')->first();
            $this->assertNotNull($pemohon);
            $this->assertSame('3578010101010002', $pemohon->nik);
            $this->assertSame('pemohon', $pemohon->role);
            $this->assertNull($pemohon->samsat_office_id);
            $this->assertTrue(Hash::check('password', $pemohon->password));

            $surabaya = DB::table('users')->where('email', 'petugas.surabaya@demo.id')->first();
            $this->assertNotNull($surabaya);
            $this->assertSame('petugas_samsat', $surabaya->role);
            $this->assertSame($offices['SBY-01'], $surabaya->samsat_office_id);

            $sleman = DB::table('users')->where('email', 'petugas.sleman@demo.id')->first();
            $this->assertNotNull($sleman);
            $this->assertSame('petugas_samsat', $sleman->role);
            $this->assertSame($offices['SLM-01'], $sleman->samsat_office_id);

            $jogja = DB::table('users')->where('email', 'petugas.jogja@demo.id')->first();
            $this->assertNotNull($jogja);
            $this->assertSame('petugas_samsat', $jogja->role);
            $this->assertSame($offices['YK-01'], $jogja->samsat_office_id);
        } finally {
            Schema::dropIfExists('samsat_offices');
        }
    }
}
