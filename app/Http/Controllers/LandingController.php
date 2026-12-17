<?php

namespace App\Http\Controllers;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Support\SelarasFormatter;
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
            'sampleCases' => $this->buildSampleCases(),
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

    /**
     * Menyusun 5 kasus sampel verifikasi publik yang tersinkron dengan DB seeder bila tersedia.
     *
     * @return array<int, array{
     *     code: string,
     *     ownerAlias: string,
     *     plate: string,
     *     corridorTitle: string,
     *     routeSummary: string,
     *     shortStatus: string,
     *     statusLabel: string,
     *     badgeClass: string,
     *     maskedNik: string,
     *     fiscalNumber: string|null,
     *     tempPermitExpiry: string|null,
     *     quote: string
     * }>
     */
    protected function buildSampleCases(): array
    {
        $defaults = [
            'MUT-2026-00142' => [
                'code' => 'MUT-2026-00142',
                'ownerAlias' => 'Budi Santoso',
                'plate' => 'L 4521 XY',
                'corridorTitle' => 'Surabaya → Sleman → Yogyakarta',
                'routeSummary' => 'Samsat Surabaya Selatan → Samsat Sleman → Samsat Kota Yogyakarta',
                'shortStatus' => 'Cek Fisik',
                'statusLabel' => 'Menunggu Cek Fisik Bantuan',
                'badgeClass' => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                'maskedNik' => '3578********0002',
                'fiscalNumber' => null,
                'tempPermitExpiry' => null,
                'quote' => '“Berkas disetujui Samsat Surabaya Selatan secara daring, tinggal cek fisik di Samsat Sleman.”',
            ],
            'MUT-2026-00119' => [
                'code' => 'MUT-2026-00119',
                'ownerAlias' => 'Budi Santoso',
                'plate' => 'N 1829 AB → AB 1945 XY',
                'corridorTitle' => 'Malang → Kota Yogyakarta',
                'routeSummary' => 'Samsat Malang Kota → Samsat Kota Yogyakarta → Samsat Kota Yogyakarta',
                'shortStatus' => 'Selesai',
                'statusLabel' => 'Mutasi Selesai',
                'badgeClass' => 'bg-[#ECF6F2] text-[#0F5132] border-[#B8DDD0]',
                'maskedNik' => '3578********0002',
                'fiscalNumber' => 'FISK/MLG-01/2026/12/00119',
                'tempPermitExpiry' => 'Aktif s.d. 30 Hari',
                'quote' => '“Cek fisik langsung di Yogyakarta, bayar PNBP Rp925.000 via VA, e-Fiskal langsung terbit.”',
            ],
            'MUT-2026-00138' => [
                'code' => 'MUT-2026-00138',
                'ownerAlias' => 'Budi Santoso',
                'plate' => 'AG 3102 KB',
                'corridorTitle' => 'Kediri → Sleman → Yogyakarta',
                'routeSummary' => 'Samsat Kediri Kota → Samsat Sleman → Samsat Kota Yogyakarta',
                'shortStatus' => 'Revisi 1 File',
                'statusLabel' => 'Perlu Revisi Dokumen',
                'badgeClass' => 'bg-[#FAF4E6] text-[#92400E] border-[#E6D3A3]',
                'maskedNik' => '3578********0002',
                'fiscalNumber' => null,
                'tempPermitExpiry' => null,
                'quote' => '“KTP & STNK sudah terkunci disetujui, cukup unggah ulang 1 foto BPKB saja.”',
            ],
            'MUT-2026-00130' => [
                'code' => 'MUT-2026-00130',
                'ownerAlias' => 'Budi Santoso',
                'plate' => 'L 2910 RT',
                'corridorTitle' => 'Surabaya → Kota Yogyakarta',
                'routeSummary' => 'Samsat Surabaya Selatan → Samsat Kota Yogyakarta → Samsat Kota Yogyakarta',
                'shortStatus' => 'Cek Bayar',
                'statusLabel' => 'Verifikasi Pembayaran',
                'badgeClass' => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                'maskedNik' => '3578********0002',
                'fiscalNumber' => 'FISK/SBY-01/2026/12/00130',
                'tempPermitExpiry' => 'Aktif s.d. 30 Hari',
                'quote' => '“Pembayaran Terpadu 1 kode VA Rp535.000 dengan alokasi kas Asal dan Tujuan yang jelas.”',
            ],
            'MUT-2026-00145' => [
                'code' => 'MUT-2026-00145',
                'ownerAlias' => 'Budi Santoso',
                'plate' => 'L 6093 WQ',
                'corridorTitle' => 'Surabaya → Sleman → Yogyakarta',
                'routeSummary' => 'Samsat Surabaya Selatan → Samsat Sleman → Samsat Kota Yogyakarta',
                'shortStatus' => 'Melewati Batas',
                'statusLabel' => 'Menunggu Verifikasi Berkas (Melewati Batas Waktu)',
                'badgeClass' => 'bg-[#FDF2F2] text-[#991B1B] border-[#F3C6C6]',
                'maskedNik' => '3578********0002',
                'fiscalNumber' => null,
                'tempPermitExpiry' => null,
                'quote' => '“Penanda Melewati Batas muncul otomatis ketika antrean melewati batas waktu 24 jam.”',
            ],
        ];

        $canQuery = Schema::hasTable('mutation_requests')
            && Schema::hasTable('vehicles')
            && Schema::hasTable('users')
            && Schema::hasTable('samsat_offices');

        if (! $canQuery) {
            return array_values($defaults);
        }

        $records = MutationRequest::query()
            ->with(['user', 'vehicle', 'originOffice', 'helperOffice', 'destOffice'])
            ->whereIn('tracking_code', array_keys($defaults))
            ->get()
            ->keyBy('tracking_code');

        if ($records->isEmpty()) {
            return array_values($defaults);
        }

        $cases = [];
        foreach ($defaults as $code => $fallback) {
            /** @var MutationRequest|null $record */
            $record = $records->get($code);
            if (! $record) {
                $cases[] = $fallback;

                continue;
            }

            $status = MutationStatus::tryFrom($record->status);
            $isOverdue = $record->sla_deadline !== null && $record->sla_deadline->isPast() && ($status?->isActive() ?? true);

            $plateText = $record->vehicle?->plate_number ?? $fallback['plate'];
            if ($record->vehicle?->new_plate_number) {
                $plateText .= ' → '.$record->vehicle->new_plate_number;
            }

            $originCity = $record->originOffice?->city;
            $helperCity = $record->helperOffice?->city;
            $destCity = $record->destOffice?->city;
            $corridorCities = array_values(array_unique(array_filter([$originCity, $helperCity, $destCity])));

            $shortStatus = $isOverdue
                ? 'Melewati Batas'
                : match ($status) {
                    MutationStatus::PENDING_DOC_CHECK => 'Cek Berkas',
                    MutationStatus::REVISION_NEEDED => 'Revisi Berkas',
                    MutationStatus::AWAITING_HELPER_CHECK => 'Cek Fisik',
                    MutationStatus::ORIGIN_CLEARANCE => 'e-Fiskal',
                    MutationStatus::DEST_REGISTRATION => 'Registrasi Tujuan',
                    MutationStatus::AWAITING_PAYMENT => 'Bayar VA',
                    MutationStatus::PAYMENT_VERIFICATION => 'Cek Bayar',
                    MutationStatus::COMPLETED => 'Selesai',
                    MutationStatus::REJECTED => 'Ditolak',
                    null => $fallback['shortStatus'],
                };

            $badgeClass = $isOverdue
                ? 'bg-[#FDF2F2] text-[#991B1B] border-[#F3C6C6]'
                : match ($status) {
                    MutationStatus::COMPLETED => 'bg-[#ECF6F2] text-[#0F5132] border-[#B8DDD0]',
                    MutationStatus::REVISION_NEEDED, MutationStatus::AWAITING_PAYMENT => 'bg-[#FAF4E6] text-[#92400E] border-[#E6D3A3]',
                    MutationStatus::REJECTED => 'bg-[#FDF2F2] text-[#991B1B] border-[#F3C6C6]',
                    default => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                };

            $statusLabel = ($status?->label() ?? $fallback['statusLabel']).($isOverdue ? ' (Melewati Batas Waktu)' : '');

            $cases[] = [
                'code' => $record->tracking_code,
                'ownerAlias' => $record->user?->name ?? $fallback['ownerAlias'],
                'plate' => $plateText,
                'corridorTitle' => $corridorCities !== [] ? implode(' → ', $corridorCities) : $fallback['corridorTitle'],
                'routeSummary' => ($record->originOffice && $record->helperOffice && $record->destOffice)
                    ? "{$record->originOffice->name} → {$record->helperOffice->name} → {$record->destOffice->name}"
                    : $fallback['routeSummary'],
                'shortStatus' => $shortStatus,
                'statusLabel' => $statusLabel,
                'badgeClass' => $badgeClass,
                'maskedNik' => $record->user?->nik
                    ? SelarasFormatter::maskNik($record->user->nik)
                    : $fallback['maskedNik'],
                'fiscalNumber' => $record->fiscal_number,
                'tempPermitExpiry' => $record->temp_permit_expires_at
                    ? 's.d. '.$record->temp_permit_expires_at->format('d M Y')
                    : null,
                'quote' => $fallback['quote'],
            ];
        }

        return $cases;
    }
}
