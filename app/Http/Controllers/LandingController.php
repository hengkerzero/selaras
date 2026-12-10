<?php

namespace App\Http\Controllers;

use App\Models\SamsatOffice;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/**
 * Mengelola halaman publik utama (/) SELARAS beserta ringkasan SLA dan acuan tarif PNBP.
 */
class LandingController extends Controller
{
    /**
     * Menampilkan landing page publik beserta statistik SLA dan data kalkulator PNBP.
     */
    public function index(): View
    {
        $offices = Schema::hasTable('samsat_offices')
            ? SamsatOffice::query()
                ->orderBy('office_code')
                ->get(['id', 'office_code', 'name', 'province', 'city'])
            : new Collection;

        return view('landing', [
            'slaStats' => $this->buildSlaStats(),
            'pnbpTariffs' => $this->pnbpTariffs(),
            'offices' => $offices,
            'demoMode' => (bool) config('app.demo_mode'),
        ]);
    }

    /**
     * Menghitung ringkasan kepatuhan SLA publik secara aman (fallback jika tabel belum dimigrasi).
     *
     * @return array{
     *     has_live_data: bool,
     *     compliance_rate: float|null,
     *     total_evaluated: int,
     *     on_time_count: int,
     *     completed_mutations: int,
     *     connected_offices: int,
     *     target_sla_verifikasi: string,
     *     target_sla_bayar: string
     * }
     */
    protected function buildSlaStats(): array
    {
        $stats = [
            'has_live_data' => false,
            'compliance_rate' => null,
            'total_evaluated' => 0,
            'on_time_count' => 0,
            'completed_mutations' => 0,
            'connected_offices' => 6,
            'target_sla_verifikasi' => '24 Jam',
            'target_sla_bayar' => '12 Jam',
        ];

        // Tahap antrean petugas yang diaudit batas waktu SLA-nya (ARCHITECTURE.md)
        $auditedStages = [
            'pending_doc_check',
            'origin_clearance',
            'dest_registration',
            'payment_verification',
        ];

        if (Schema::hasTable('mutation_logs')) {
            $totalEvaluated = DB::table('mutation_logs')
                ->whereIn('status_from', $auditedStages)
                ->count();

            if ($totalEvaluated > 0) {
                $onTimeCount = DB::table('mutation_logs')
                    ->whereIn('status_from', $auditedStages)
                    ->where('is_sla_overdue', false)
                    ->count();

                $stats['has_live_data'] = true;
                $stats['total_evaluated'] = $totalEvaluated;
                $stats['on_time_count'] = $onTimeCount;
                $stats['compliance_rate'] = round(($onTimeCount / $totalEvaluated) * 100, 1);
            }
        }

        if (Schema::hasTable('mutation_requests')) {
            $stats['completed_mutations'] = DB::table('mutation_requests')
                ->where('status', 'completed')
                ->count();
        }

        if (Schema::hasTable('samsat_offices')) {
            $officeCount = DB::table('samsat_offices')->count();
            if ($officeCount > 0) {
                $stats['connected_offices'] = $officeCount;
            }
        }

        return $stats;
    }

    /**
     * Daftar tarif baku PNBP resmi sesuai PP No. 76/2020 dan pembebasan BBNKB II (UU HKPD).
     *
     * @return array<string, array{
     *     label: string,
     *     asal: int,
     *     stnk: int,
     *     tnkb: int,
     *     bpkb: int,
     *     tujuan: int,
     *     bbnkb_ii: int,
     *     total: int
     * }>
     */
    protected function pnbpTariffs(): array
    {
        return [
            'roda_2_3' => [
                'label' => 'Roda 2 / Roda 3',
                'asal' => 150000,
                'stnk' => 100000,
                'tnkb' => 60000,
                'bpkb' => 225000,
                'tujuan' => 385000,
                'bbnkb_ii' => 0,
                'total' => 535000,
            ],
            'roda_4_plus' => [
                'label' => 'Roda 4 atau Lebih',
                'asal' => 250000,
                'stnk' => 200000,
                'tnkb' => 100000,
                'bpkb' => 375000,
                'tujuan' => 675000,
                'bbnkb_ii' => 0,
                'total' => 925000,
            ],
        ];
    }
}
