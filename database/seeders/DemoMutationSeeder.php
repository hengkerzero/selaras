<?php

namespace Database\Seeders;

use App\Enums\MutationStatus;
use App\Models\MutationDocument;
use App\Models\MutationLog;
use App\Models\MutationRequest;
use App\Models\SamsatOffice;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Seeder lengkap 5 kasus uji resmi SELARAS beserta riwayat log dan berkas privat dummy.
 */
class DemoMutationSeeder extends Seeder
{
    public function run(): void
    {
        $offices = SamsatOffice::query()->pluck('id', 'office_code');

        $pemohon = User::query()->where('email', 'pemohon@demo.id')->firstOrFail();
        $officerSby = User::query()->where('email', 'petugas.surabaya@demo.id')->firstOrFail();
        $officerSlm = User::query()->where('email', 'petugas.sleman@demo.id')->firstOrFail();
        $officerYk = User::query()->where('email', 'petugas.jogja@demo.id')->firstOrFail();

        $cases = [
            [
                'vehicle' => [
                    'plate_number' => 'L 4521 XY',
                    'new_plate_number' => null,
                    'vehicle_category' => 'roda_2_3',
                    'brand_model' => 'Honda Vario 160 ABS',
                    'manufacture_year' => 2023,
                    'color' => 'Hitam Doff',
                    'chassis_no' => 'MH1JFZ110PK000142',
                    'engine_no' => 'JFZ1E1000142',
                    'registered_owner_name' => $pemohon->name,
                ],
                'mutation' => [
                    'tracking_code' => 'MUT-2026-00142',
                    'mutation_type' => 'pindah_domisili',
                    'origin_office_id' => $offices['SBY-01'],
                    'helper_office_id' => $offices['SLM-01'],
                    'dest_office_id' => $offices['YK-01'],
                    'status' => MutationStatus::AWAITING_HELPER_CHECK->value,
                    'pnbp_total' => 535000,
                    'virtual_account_no' => null,
                    'physical_check_hash' => null,
                    'physical_checked_at' => null,
                    'fiscal_number' => null,
                    'temp_permit_expires_at' => null,
                    'pickup_schedule' => null,
                    'sla_deadline' => null,
                    'rejection_reason' => null,
                ],
                'documents' => [
                    ['doc_type' => 'ktp', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'stnk', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'bpkb', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                ],
                'logs' => [
                    [
                        'actor_id' => $pemohon->id,
                        'status_from' => null,
                        'status_to' => MutationStatus::PENDING_DOC_CHECK->value,
                        'title' => 'Pengajuan Mutasi Diterima',
                        'description' => 'Permohonan mutasi pindah domisili diajukan secara daring oleh pemohon.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(2)->subHours(3),
                    ],
                    [
                        'actor_id' => $officerSby->id,
                        'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
                        'status_to' => MutationStatus::AWAITING_HELPER_CHECK->value,
                        'title' => 'Berkas Awal Disetujui',
                        'description' => 'Seluruh berkas awal disetujui Samsat Surabaya Selatan. Menunggu kedatangan pemohon cek fisik di Samsat Sleman.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(1)->subHours(20),
                    ],
                ],
            ],
            [
                'vehicle' => [
                    'plate_number' => 'AG 3102 KB',
                    'new_plate_number' => null,
                    'vehicle_category' => 'roda_2_3',
                    'brand_model' => 'Honda Beat Street',
                    'manufacture_year' => 2021,
                    'color' => 'Perak Metalik',
                    'chassis_no' => 'MH1JFZ110MK000138',
                    'engine_no' => 'JFZ1E1000138',
                    'registered_owner_name' => $pemohon->name,
                ],
                'mutation' => [
                    'tracking_code' => 'MUT-2026-00138',
                    'mutation_type' => 'pindah_domisili',
                    'origin_office_id' => $offices['KDR-01'],
                    'helper_office_id' => $offices['SLM-01'],
                    'dest_office_id' => $offices['YK-01'],
                    'status' => MutationStatus::REVISION_NEEDED->value,
                    'pnbp_total' => 535000,
                    'virtual_account_no' => null,
                    'physical_check_hash' => null,
                    'physical_checked_at' => null,
                    'fiscal_number' => null,
                    'temp_permit_expires_at' => null,
                    'pickup_schedule' => null,
                    'sla_deadline' => null,
                    'rejection_reason' => null,
                ],
                'documents' => [
                    ['doc_type' => 'ktp', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'stnk', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'bpkb', 'ext' => 'png', 'status' => 'rejected', 'verified_by' => $officerSby->id, 'review_notes' => 'Foto BPKB buram'],
                ],
                'logs' => [
                    [
                        'actor_id' => $pemohon->id,
                        'status_from' => null,
                        'status_to' => MutationStatus::PENDING_DOC_CHECK->value,
                        'title' => 'Pengajuan Mutasi Diterima',
                        'description' => 'Permohonan mutasi pindah domisili diajukan secara daring oleh pemohon.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(2),
                    ],
                    [
                        'actor_id' => $officerSby->id,
                        'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
                        'status_to' => MutationStatus::REVISION_NEEDED->value,
                        'title' => 'Revisi Dokumen Diperlukan',
                        'description' => 'Berkas KTP & STNK disetujui, namun BPKB ditolak (Foto BPKB buram). Menunggu unggah ulang pemohon.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(1)->subHours(18),
                    ],
                ],
            ],
            [
                'vehicle' => [
                    'plate_number' => 'N 1829 AB',
                    'new_plate_number' => 'AB 1945 XY',
                    'vehicle_category' => 'roda_4_plus',
                    'brand_model' => 'Toyota Avanza Veloz 1.5 Q',
                    'manufacture_year' => 2022,
                    'color' => 'Putih Mutiara',
                    'chassis_no' => 'MHFZZZZ10PK000119',
                    'engine_no' => '2NRVE000119',
                    'registered_owner_name' => $pemohon->name,
                ],
                'mutation' => [
                    'tracking_code' => 'MUT-2026-00119',
                    'mutation_type' => 'balik_nama',
                    'origin_office_id' => $offices['MLG-01'],
                    'helper_office_id' => $offices['YK-01'],
                    'dest_office_id' => $offices['YK-01'],
                    'status' => MutationStatus::COMPLETED->value,
                    'pnbp_total' => 925000,
                    'virtual_account_no' => '8810 2026 00119',
                    'physical_check_hash' => hash('sha256', 'MUT-2026-00119|MHFZZZZ10PK000119|2NRVE000119'),
                    'physical_checked_at' => now()->subDays(4),
                    'fiscal_number' => 'FISK/MLG-01/2026/12/00119',
                    'temp_permit_expires_at' => today()->addDays(26),
                    'pickup_schedule' => 'Senin–Jumat, 08.00–14.00 WIB di Loket Mutasi Samsat Kota Yogyakarta',
                    'sla_deadline' => null,
                    'rejection_reason' => null,
                ],
                'documents' => [
                    ['doc_type' => 'ktp', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'stnk', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'bpkb', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'kuitansi', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'cek_fisik', 'ext' => 'png', 'status' => 'approved', 'verified_by' => $officerYk->id, 'review_notes' => null],
                    ['doc_type' => 'bukti_bayar', 'ext' => 'png', 'status' => 'approved', 'verified_by' => $officerYk->id, 'review_notes' => null],
                ],
                'logs' => [
                    [
                        'actor_id' => $pemohon->id,
                        'status_from' => null,
                        'status_to' => MutationStatus::PENDING_DOC_CHECK->value,
                        'title' => 'Pengajuan Mutasi Diterima',
                        'description' => 'Permohonan mutasi + balik nama diajukan oleh pemohon.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(6),
                    ],
                    [
                        'actor_id' => $officerSby->id,
                        'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
                        'status_to' => MutationStatus::AWAITING_HELPER_CHECK->value,
                        'title' => 'Berkas Awal Disetujui',
                        'description' => 'Berkas persyaratan lengkap dan terverifikasi Samsat Malang Kota.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(5),
                    ],
                    [
                        'actor_id' => $officerYk->id,
                        'status_from' => MutationStatus::AWAITING_HELPER_CHECK->value,
                        'status_to' => MutationStatus::ORIGIN_CLEARANCE->value,
                        'title' => 'Cek Fisik Bantuan Terverifikasi',
                        'description' => 'Nomor rangka & mesin cocok 100% di Samsat Kota Yogyakarta.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(4),
                    ],
                    [
                        'actor_id' => $officerSby->id,
                        'status_from' => MutationStatus::ORIGIN_CLEARANCE->value,
                        'status_to' => MutationStatus::DEST_REGISTRATION->value,
                        'title' => 'e-Fiskal & Surat Jalan Diterbitkan',
                        'description' => 'Nomor e-Fiskal FISK/MLG-01/2026/12/00119 dan Surat Jalan Sementara diterbitkan.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(3),
                    ],
                    [
                        'actor_id' => $officerYk->id,
                        'status_from' => MutationStatus::DEST_REGISTRATION->value,
                        'status_to' => MutationStatus::AWAITING_PAYMENT->value,
                        'title' => 'Virtual Account Single-Billing Diterbitkan',
                        'description' => 'Tagihan PNBP Single-Billing Rp925.000 diterbitkan dengan nomor VA 8810 2026 00119.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(2),
                    ],
                    [
                        'actor_id' => $pemohon->id,
                        'status_from' => MutationStatus::AWAITING_PAYMENT->value,
                        'status_to' => MutationStatus::PAYMENT_VERIFICATION->value,
                        'title' => 'Bukti Pembayaran PNBP Diunggah',
                        'description' => 'Pemohon mengunggah bukti pembayaran Single-Billing VA.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDay()->subHours(6),
                    ],
                    [
                        'actor_id' => $officerYk->id,
                        'status_from' => MutationStatus::PAYMENT_VERIFICATION->value,
                        'status_to' => MutationStatus::COMPLETED->value,
                        'title' => 'Mutasi Selesai & Pelat Baru Diterbitkan',
                        'description' => 'Pelat nomor baru AB 1945 XY ditetapkan. Dokumen siap diambil dengan menyerahkan STNK/BPKB/TNKB fisik lama.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDay(),
                    ],
                ],
            ],
            [
                'vehicle' => [
                    'plate_number' => 'L 6093 WQ',
                    'new_plate_number' => null,
                    'vehicle_category' => 'roda_2_3',
                    'brand_model' => 'Yamaha NMAX 155 Connected',
                    'manufacture_year' => 2023,
                    'color' => 'Biru Matte',
                    'chassis_no' => 'MH3SG5610PK000145',
                    'engine_no' => 'G3E4E000145',
                    'registered_owner_name' => $pemohon->name,
                ],
                'mutation' => [
                    'tracking_code' => 'MUT-2026-00145',
                    'mutation_type' => 'pindah_domisili',
                    'origin_office_id' => $offices['SBY-01'],
                    'helper_office_id' => $offices['SLM-01'],
                    'dest_office_id' => $offices['YK-01'],
                    'status' => MutationStatus::PENDING_DOC_CHECK->value,
                    'pnbp_total' => 535000,
                    'virtual_account_no' => null,
                    'physical_check_hash' => null,
                    'physical_checked_at' => null,
                    'fiscal_number' => null,
                    'temp_permit_expires_at' => null,
                    'pickup_schedule' => null,
                    'sla_deadline' => now()->subHours(4),
                    'rejection_reason' => null,
                ],
                'documents' => [
                    ['doc_type' => 'ktp', 'ext' => 'pdf', 'status' => 'pending', 'verified_by' => null, 'review_notes' => null],
                    ['doc_type' => 'stnk', 'ext' => 'pdf', 'status' => 'pending', 'verified_by' => null, 'review_notes' => null],
                    ['doc_type' => 'bpkb', 'ext' => 'pdf', 'status' => 'pending', 'verified_by' => null, 'review_notes' => null],
                ],
                'logs' => [
                    [
                        'actor_id' => $pemohon->id,
                        'status_from' => null,
                        'status_to' => MutationStatus::PENDING_DOC_CHECK->value,
                        'title' => 'Pengajuan Mutasi Diterima',
                        'description' => 'Permohonan mutasi masuk antrean Samsat Surabaya Selatan (melewati SLA verifikasi awal 24 jam).',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subHours(28),
                    ],
                ],
            ],
            [
                'vehicle' => [
                    'plate_number' => 'L 2910 RT',
                    'new_plate_number' => null,
                    'vehicle_category' => 'roda_2_3',
                    'brand_model' => 'Honda PCX 160 CBS',
                    'manufacture_year' => 2022,
                    'color' => 'Merah Marun',
                    'chassis_no' => 'MH1KF7110NK000130',
                    'engine_no' => 'KF71E000130',
                    'registered_owner_name' => $pemohon->name,
                ],
                'mutation' => [
                    'tracking_code' => 'MUT-2026-00130',
                    'mutation_type' => 'pindah_domisili',
                    'origin_office_id' => $offices['SBY-01'],
                    'helper_office_id' => $offices['YK-01'],
                    'dest_office_id' => $offices['YK-01'],
                    'status' => MutationStatus::PAYMENT_VERIFICATION->value,
                    'pnbp_total' => 535000,
                    'virtual_account_no' => '8810 2026 00130',
                    'physical_check_hash' => hash('sha256', 'MUT-2026-00130|MH1KF7110NK000130|KF71E000130'),
                    'physical_checked_at' => now()->subDays(2),
                    'fiscal_number' => 'FISK/SBY-01/2026/12/00130',
                    'temp_permit_expires_at' => today()->addDays(28),
                    'pickup_schedule' => null,
                    'sla_deadline' => now()->addHours(10),
                    'rejection_reason' => null,
                ],
                'documents' => [
                    ['doc_type' => 'ktp', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'stnk', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'bpkb', 'ext' => 'pdf', 'status' => 'approved', 'verified_by' => $officerSby->id, 'review_notes' => null],
                    ['doc_type' => 'cek_fisik', 'ext' => 'png', 'status' => 'approved', 'verified_by' => $officerYk->id, 'review_notes' => null],
                    ['doc_type' => 'bukti_bayar', 'ext' => 'png', 'status' => 'pending', 'verified_by' => null, 'review_notes' => null],
                ],
                'logs' => [
                    [
                        'actor_id' => $pemohon->id,
                        'status_from' => null,
                        'status_to' => MutationStatus::PENDING_DOC_CHECK->value,
                        'title' => 'Pengajuan Mutasi Diterima',
                        'description' => 'Permohonan mutasi pindah domisili diajukan oleh pemohon.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(4),
                    ],
                    [
                        'actor_id' => $officerSby->id,
                        'status_from' => MutationStatus::PENDING_DOC_CHECK->value,
                        'status_to' => MutationStatus::AWAITING_HELPER_CHECK->value,
                        'title' => 'Berkas Awal Disetujui',
                        'description' => 'Seluruh berkas awal disetujui Samsat Surabaya Selatan.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(3),
                    ],
                    [
                        'actor_id' => $officerYk->id,
                        'status_from' => MutationStatus::AWAITING_HELPER_CHECK->value,
                        'status_to' => MutationStatus::ORIGIN_CLEARANCE->value,
                        'title' => 'Cek Fisik Bantuan Terverifikasi',
                        'description' => 'Cek fisik selesai di Samsat Kota Yogyakarta.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDays(2),
                    ],
                    [
                        'actor_id' => $officerSby->id,
                        'status_from' => MutationStatus::ORIGIN_CLEARANCE->value,
                        'status_to' => MutationStatus::DEST_REGISTRATION->value,
                        'title' => 'e-Fiskal & Surat Jalan Diterbitkan',
                        'description' => 'Nomor e-Fiskal FISK/SBY-01/2026/12/00130 diterbitkan oleh Samsat Surabaya Selatan.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subDay()->subHours(10),
                    ],
                    [
                        'actor_id' => $officerYk->id,
                        'status_from' => MutationStatus::DEST_REGISTRATION->value,
                        'status_to' => MutationStatus::AWAITING_PAYMENT->value,
                        'title' => 'Virtual Account Single-Billing Diterbitkan',
                        'description' => 'Tagihan PNBP Single-Billing Rp535.000 dengan VA 8810 2026 00130 diterbitkan.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subHours(14),
                    ],
                    [
                        'actor_id' => $pemohon->id,
                        'status_from' => MutationStatus::AWAITING_PAYMENT->value,
                        'status_to' => MutationStatus::PAYMENT_VERIFICATION->value,
                        'title' => 'Bukti Pembayaran PNBP Diunggah',
                        'description' => 'Pemohon telah mengunggah bukti transfer VA. Menunggu verifikasi Samsat Kota Yogyakarta.',
                        'is_sla_overdue' => false,
                        'created_at' => now()->subHours(2),
                    ],
                ],
            ],
        ];

        foreach ($cases as $case) {
            $vehicle = Vehicle::updateOrCreate(
                ['chassis_no' => $case['vehicle']['chassis_no']],
                array_merge($case['vehicle'], ['user_id' => $pemohon->id])
            );

            $trackingCode = $case['mutation']['tracking_code'];

            $mutation = MutationRequest::updateOrCreate(
                ['tracking_code' => $trackingCode],
                array_merge($case['mutation'], [
                    'user_id' => $pemohon->id,
                    'vehicle_id' => $vehicle->id,
                ])
            );

            $seededDocTypes = [];

            foreach ($case['documents'] as $docSpec) {
                $seededDocTypes[] = $docSpec['doc_type'];
                $path = "documents/seed/{$trackingCode}/{$docSpec['doc_type']}.{$docSpec['ext']}";
                $binary = $docSpec['ext'] === 'png'
                    ? $this->buildDummyPng("{$trackingCode} - ".strtoupper($docSpec['doc_type']))
                    : $this->buildDummyPdf("Dokumen Dummy SELARAS - {$trackingCode}", strtoupper($docSpec['doc_type']));

                Storage::disk('local')->put($path, $binary);

                MutationDocument::updateOrCreate(
                    [
                        'mutation_request_id' => $mutation->id,
                        'doc_type' => $docSpec['doc_type'],
                    ],
                    [
                        'file_path' => $path,
                        'status' => $docSpec['status'],
                        'verified_by' => $docSpec['verified_by'],
                        'review_notes' => $docSpec['review_notes'],
                    ]
                );
            }

            // Hapus dokumen tambahan (mis. cek_fisik/bukti_bayar) yang terunggah setelah seed agar reset idempoten penuh
            MutationDocument::query()
                ->where('mutation_request_id', $mutation->id)
                ->whereNotIn('doc_type', $seededDocTypes)
                ->delete();

            MutationLog::query()->where('mutation_request_id', $mutation->id)->delete();

            foreach ($case['logs'] as $logSpec) {
                MutationLog::create(array_merge($logSpec, [
                    'mutation_request_id' => $mutation->id,
                ]));
            }
        }
    }

    private function buildDummyPdf(string $title, string $subtitle): string
    {
        $safeText = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], "{$title} ({$subtitle})");
        $stream = "BT\n/F1 12 Tf\n50 760 Td\n({$safeText}) Tj\nET";
        $len = strlen($stream);

        $objects = [
            "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
            "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
            "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n",
            "4 0 obj\n<< /Length {$len} >>\nstream\n{$stream}\nendstream\nendobj\n",
            "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj;
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }

    private function buildDummyPng(string $label): string
    {
        if (function_exists('imagecreatetruecolor') && function_exists('imagepng')) {
            $image = imagecreatetruecolor(640, 360);
            $bg = imagecolorallocate($image, 241, 245, 249);
            $navy = imagecolorallocate($image, 15, 39, 68);
            $border = imagecolorallocate($image, 148, 163, 184);

            imagefill($image, 0, 0, $bg);
            imagerectangle($image, 12, 12, 627, 347, $border);
            imagefilledrectangle($image, 12, 12, 627, 68, $navy);
            imagestring($image, 5, 28, 32, 'SELARAS DUMMY PRIVATE DOCUMENT', $bg);
            imagestring($image, 4, 28, 120, $label, $navy);
            imagestring($image, 3, 28, 160, 'Tersimpan di private storage untuk simulasi demo.', $navy);

            ob_start();
            imagepng($image);
            $binary = (string) ob_get_clean();
            imagedestroy($image);

            if ($binary !== '') {
                return $binary;
            }
        }

        return (string) base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );
    }
}
