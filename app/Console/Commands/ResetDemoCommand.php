<?php

namespace App\Console\Commands;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Command;

/**
 * Mengembalikan data 6 kantor Samsat, 4 akun demo, dan 5 kasus uji bawaan secara idempoten.
 */
class ResetDemoCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'selaras:reset-demo {--force : Jalankan meskipun APP_DEMO_MODE bernilai false}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Me-reset 4 akun demo dan 5 kasus uji mutasi bawaan SELARAS untuk keperluan penjurian.';

    public function handle(): int
    {
        if (! config('app.demo_mode') && ! $this->option('force')) {
            $this->components->error('APP_DEMO_MODE tidak aktif. Gunakan --force apabila tetap ingin menjalankan reset demo.');

            return self::FAILURE;
        }

        $this->components->info('Menjalankan seeder demo SELARAS...');
        $this->call(DatabaseSeeder::class);
        $this->components->info('Data 6 kantor Samsat, 4 akun demo, dan 5 kasus uji berhasil dipulihkan.');

        return self::SUCCESS;
    }
}
