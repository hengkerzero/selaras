<?php

namespace App\Http\Controllers;

use App\Enums\MutationStatus;
use App\Models\MutationRequest;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/**
 * Menyajikan halaman tur demo interaktif khusus penjurian (GET /demo) ketika APP_DEMO_MODE aktif.
 */
class DemoGuideController extends Controller
{
    public function __invoke(): View
    {
        if (! config('app.demo_mode')) {
            abort(404);
        }

        $trackingCodes = [
            'MUT-2026-00142',
            'MUT-2026-00138',
            'MUT-2026-00119',
            'MUT-2026-00145',
            'MUT-2026-00130',
        ];

        $canQuery = Schema::hasTable('mutation_requests')
            && Schema::hasTable('vehicles')
            && Schema::hasTable('samsat_offices');

        $records = $canQuery
            ? MutationRequest::query()
                ->with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])
                ->whereIn('tracking_code', $trackingCodes)
                ->get()
                ->keyBy('tracking_code')
            : collect();

        /** @var MutationRequest|null $case142 */
        $case142 = $records->get('MUT-2026-00142');
        /** @var MutationRequest|null $case138 */
        $case138 = $records->get('MUT-2026-00138');
        /** @var MutationRequest|null $case119 */
        $case119 = $records->get('MUT-2026-00119');
        /** @var MutationRequest|null $case145 */
        $case145 = $records->get('MUT-2026-00145');
        /** @var MutationRequest|null $case130 */
        $case130 = $records->get('MUT-2026-00130');

        $status142 = $case142?->status;
        $status130 = $case130?->status;

        $e2eSteps = [
            [
                'step' => 1,
                'actor' => 'Publik & Calon Pemohon',
                'office' => 'Halaman Depan SELARAS',
                'title' => 'Simulasi Tarif PNBP & Cek Jalur 4 Langkah',
                'description' => 'Tinjau kejelasan kalkulator PNBP real-time (Roda 2 Rp535.000 / Roda 4+ Rp925.000, BBNKB II Rp0), statistik kepatuhan SLA publik, dan form verifikasi kode lacak.',
                'action_type' => 'link',
                'href' => route('landing').'#transparansi-pnbp',
                'button_label' => 'Buka Kalkulator PNBP',
                'copy_items' => [
                    ['label' => 'Kode Lacak E2E', 'value' => 'MUT-2026-00142'],
                ],
                'active_hint' => 'Langkah pembuka (0:35–1:15 di video demo)',
            ],
            [
                'step' => 2,
                'actor' => 'Petugas Samsat Sleman (SLM-01)',
                'office' => 'Samsat Bantuan (DIY)',
                'title' => 'Eksekusi Cek Fisik Bantuan tanpa Pulang Kampung',
                'description' => 'Buka kasus MUT-2026-00142 (Honda Vario L 4521 XY), masukkan nomor rangka dan mesin, lalu unggah foto bukti gesek untuk mengesahkan kode audit cek fisik.',
                'action_type' => 'demo_login',
                'account_key' => 'sleman',
                'next' => $status142 === MutationStatus::AWAITING_HELPER_CHECK->value
                    ? '/petugas/pengajuan/MUT-2026-00142'
                    : '/petugas/dashboard?tab=bantuan',
                'button_label' => 'Masuk Samsat Sleman',
                'copy_items' => [
                    ['label' => 'Nomor Rangka', 'value' => 'MH1JFZ110PK000142'],
                    ['label' => 'Nomor Mesin', 'value' => 'JFZ1E1000142'],
                ],
                'active_hint' => $status142 === MutationStatus::AWAITING_HELPER_CHECK->value
                    ? 'Kasus MUT-2026-00142 siap dieksekusi di tahap ini'
                    : 'Buka tab Cek Fisik Bantuan untuk melihat status terkini',
            ],
            [
                'step' => 3,
                'actor' => 'Petugas Samsat Surabaya Selatan (SBY-01)',
                'office' => 'Samsat Asal (Jatim)',
                'title' => 'Pengesahan Cabut Berkas & Penerbitan e-Fiskal',
                'description' => 'Setelah cek fisik Sleman terverifikasi, Samsat Surabaya Selatan mengesahkan cabut berkas, menerbitkan nomor e-Fiskal resmi, dan mengaktifkan Surat Jalan Sementara 30 hari.',
                'action_type' => 'demo_login',
                'account_key' => 'surabaya',
                'next' => $status142 === MutationStatus::ORIGIN_CLEARANCE->value
                    ? '/petugas/pengajuan/MUT-2026-00142'
                    : '/petugas/dashboard?tab=keluar',
                'button_label' => 'Masuk Samsat Surabaya',
                'copy_items' => [],
                'active_hint' => $status142 === MutationStatus::ORIGIN_CLEARANCE->value
                    ? 'Kasus MUT-2026-00142 siap terbit e-Fiskal di SBY-01'
                    : 'Tersedia setelah tahap Cek Fisik Sleman diselesaikan',
            ],
            [
                'step' => 4,
                'actor' => 'Petugas Samsat Kota Yogyakarta (YK-01)',
                'office' => 'Samsat Tujuan (DIY)',
                'title' => 'Penerbitan Virtual Account Single-Billing PNBP',
                'description' => 'Samsat Yogyakarta menerima berkas lintas provinsi dan menerbitkan 1 nomor Virtual Account terpadu (Rp535.000) dengan pembagian alokasi kas Asal dan Tujuan.',
                'action_type' => 'demo_login',
                'account_key' => 'jogja',
                'next' => $status142 === MutationStatus::DEST_REGISTRATION->value
                    ? '/petugas/pengajuan/MUT-2026-00142'
                    : '/petugas/dashboard?tab=masuk',
                'button_label' => 'Masuk Samsat Yogyakarta',
                'copy_items' => [],
                'active_hint' => $status142 === MutationStatus::DEST_REGISTRATION->value
                    ? 'Kasus MUT-2026-00142 siap diterbitkan nomor VA di YK-01'
                    : 'Tersedia setelah e-Fiskal Surabaya diterbitkan',
            ],
            [
                'step' => 5,
                'actor' => 'Pemohon Layanan',
                'office' => 'Portal Pemohon',
                'title' => 'Unduh PDF Surat Jalan & e-Fiskal + Unggah Bukti Bayar',
                'description' => 'Pemohon mengunduh Surat Jalan Sementara dan e-Fiskal PDF ber-QR SVG (dibuat on-the-fly), lalu mengunggah bukti transfer Virtual Account.',
                'action_type' => 'demo_login',
                'account_key' => 'pemohon',
                'next' => $case142 !== null ? '/pemohon/pengajuan/MUT-2026-00142' : '/pemohon/dashboard',
                'button_label' => 'Masuk sebagai Pemohon',
                'copy_items' => [],
                'active_hint' => 'Tombol unduh PDF aktif mulai tahap Registrasi Samsat Tujuan',
            ],
            [
                'step' => 6,
                'actor' => 'Samsat YK-01 & Verifikator Publik',
                'office' => 'Finalisasi & Verifikasi QR',
                'title' => 'Tetapkan Pelat Baru & Uji Verifikasi Publik Tanpa Login',
                'description' => 'Petugas Yogyakarta mengonfirmasi pembayaran serta menetapkan pelat baru, lalu buka tautan verifikasi publik QR untuk memastikan NIK tersamar (3578********0002) dan berkas privat terlindungi.',
                'action_type' => 'demo_login',
                'account_key' => 'jogja',
                'next' => $status142 === MutationStatus::PAYMENT_VERIFICATION->value
                    ? '/petugas/pengajuan/MUT-2026-00142'
                    : '/petugas/dashboard?tab=masuk',
                'button_label' => 'Finalisasi di Samsat YK-01',
                'secondary_href' => route('public.verify', $case142?->status === MutationStatus::COMPLETED->value ? 'MUT-2026-00142' : 'MUT-2026-00119'),
                'secondary_label' => 'Uji Halaman Verifikasi QR',
                'copy_items' => [
                    ['label' => 'Contoh Pelat Baru', 'value' => 'AB 4521 XY'],
                    ['label' => 'Jadwal Pengambilan', 'value' => 'Senin-Jumat, 08.00-14.00 WIB di Loket Mutasi Samsat Kota Yogyakarta'],
                ],
                'active_hint' => $status142 === MutationStatus::PAYMENT_VERIFICATION->value
                    ? 'Kasus MUT-2026-00142 siap difinalisasi menjadi Selesai'
                    : 'Juga tersedia contoh siap verifikasi QR pada kasus MUT-2026-00119',
            ],
        ];

        $otherCases = [
            [
                'code' => 'MUT-2026-00138',
                'record' => $case138,
                'focus' => 'Revisi Berkas Parsial (Anti-Upload Ulang)',
                'summary' => 'KTP & STNK sudah terkunci "Disetujui & Terkunci"; pemohon cukup mengunggah ulang 1 foto BPKB yang ditolak.',
                'account_key' => 'pemohon',
                'next' => $case138 !== null ? '/pemohon/pengajuan/MUT-2026-00138' : '/pemohon/dashboard',
                'button_label' => 'Buka Revisi di Portal Pemohon',
            ],
            [
                'code' => 'MUT-2026-00119',
                'record' => $case119,
                'focus' => 'Dokumen PDF QR, Syarat Fisik Lama & Privasi Publik',
                'summary' => 'Kasus Mobil Selesai (N 1829 AB -> AB 1945 XY). Menampilkan tiket ambil dengan syarat serah STNK/BPKB/TNKB fisik lama, unduh PDF, dan verifikasi QR publik.',
                'account_key' => 'pemohon',
                'next' => $case119 !== null ? '/pemohon/pengajuan/MUT-2026-00119' : '/pemohon/dashboard',
                'button_label' => 'Buka Tiket Selesai (Pemohon)',
                'public_verify_url' => route('public.verify', 'MUT-2026-00119'),
            ],
            [
                'code' => 'MUT-2026-00145',
                'record' => $case145,
                'focus' => 'Deteksi SLA Melewati Batas Waktu & Log Audit CSV',
                'summary' => 'Antrean Samsat Surabaya Selatan dengan penanda merah "Melewati Batas Waktu" otomatis serta riwayat audit kinerja pada Log Ketepatan Waktu.',
                'account_key' => 'surabaya',
                'next' => '/petugas/dashboard?tab=keluar',
                'button_label' => 'Lihat Antrean SLA Overdue',
                'alt_next' => '/petugas/sla-log',
                'alt_label' => 'Buka Log Kinerja & Ekspor CSV',
            ],
            [
                'code' => 'MUT-2026-00130',
                'record' => $case130,
                'focus' => 'Verifikasi Pembayaran VA & Penerbitan Pelat Baru',
                'summary' => 'Siap diuji langsung di Samsat Kota Yogyakarta tanpa melewati tahap awal: cek bukti transfer VA Rp535.000 lalu tetapkan pelat baru (contoh: AB 2910 RT).',
                'account_key' => 'jogja',
                'next' => $status130 === MutationStatus::PAYMENT_VERIFICATION->value
                    ? '/petugas/pengajuan/MUT-2026-00130'
                    : '/petugas/dashboard?tab=masuk',
                'button_label' => 'Verifikasi Bayar di Samsat YK-01',
                'copy_plate' => 'AB 2910 RT',
            ],
        ];

        $rulebookCriteria = [
            [
                'criterion' => 'Kesesuaian Tema & Solusi',
                'weight' => '25%',
                'evidence' => 'Sub-Tema 1 Smart Governance & Public Service: menyelesaikan mutasi lintas provinsi tanpa pulang kampung melalui koridor 3 kantor Samsat dan keterbukaan pembebasan BBNKB II (UU HKPD).',
            ],
            [
                'criterion' => 'Fungsionalitas & Kinerja Web',
                'weight' => '30%',
                'evidence' => 'Mesin status 9 tahap atomik dengan penguncian baris transaksi DB, pembatasan wewenang kantor HTTP 403, brankas berkas privat non-publik, PDF on-the-fly ber-QR SVG, dan audit SLA + CSV.',
            ],
            [
                'criterion' => 'Desain UI/UX & Estetika Visual',
                'weight' => '25%',
                'evidence' => 'Palet institusional 60-30-10 (#F7F9FB, #FFFFFF, #142B4F, #0F766E), kontras tinggi WCAG AA, lencana semantik teredam, responsif 360px–1440px+, tanpa alert/confirm bawaan browser.',
            ],
            [
                'criterion' => 'Kelengkapan & Kualitas Demo Video',
                'weight' => '20%',
                'evidence' => 'Didukung 4 akun demo 1-klik, halaman tur juri (/demo), 5 kasus seeder terukur, perintah reset idempoten (php artisan selaras:reset-demo), serta naskah storyboard video lomba.',
            ],
        ];

        return view('demo.guide', [
            'case142' => $case142,
            'e2eSteps' => $e2eSteps,
            'otherCases' => $otherCases,
            'rulebookCriteria' => $rulebookCriteria,
        ]);
    }
}
