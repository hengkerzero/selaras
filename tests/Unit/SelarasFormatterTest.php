<?php

namespace Tests\Unit;

use App\Support\SelarasFormatter;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class SelarasFormatterTest extends TestCase
{
    public function test_mask_nik_masks_middle_digits_and_handles_edge_cases(): void
    {
        $this->assertSame('3578********0002', SelarasFormatter::maskNik('3578010101010002'));
        $this->assertSame('3578********0002', SelarasFormatter::maskNik(' 3578-0101-0101-0002 '));
        $this->assertSame('12**56', SelarasFormatter::maskNik('123456'));
        $this->assertSame('****', SelarasFormatter::maskNik('1234'));
        $this->assertSame('-', SelarasFormatter::maskNik(null));
        $this->assertSame('-', SelarasFormatter::maskNik('   '));
    }

    public function test_rupiah_formats_indonesian_currency_without_decimals(): void
    {
        $this->assertSame('Rp0', SelarasFormatter::rupiah(0));
        $this->assertSame('Rp535.000', SelarasFormatter::rupiah(535000));
        $this->assertSame('Rp925.000', SelarasFormatter::rupiah(925000));
        $this->assertSame('535.000', SelarasFormatter::rupiah(535000, false));
        $this->assertSame('-Rp150.000', SelarasFormatter::rupiah(-150000));
    }

    public function test_sla_overdue_and_remaining_formatting(): void
    {
        $now = Carbon::create(2026, 12, 9, 12, 0, 0);

        $this->assertFalse(SelarasFormatter::isSlaOverdue(null, $now));
        $this->assertSame('Batas Waktu Dijeda', SelarasFormatter::slaRemaining(null, $now));

        $future = $now->copy()->addHours(23)->addMinutes(45);
        $this->assertFalse(SelarasFormatter::isSlaOverdue($future, $now));
        $this->assertSame('Sisa 23 jam 45 menit', SelarasFormatter::slaRemaining($future, $now));

        $past = $now->copy()->subHours(2)->subMinutes(15);
        $this->assertTrue(SelarasFormatter::isSlaOverdue($past, $now));
        $this->assertSame('Terlambat 2 jam 15 menit', SelarasFormatter::slaRemaining($past, $now));

        $daysPast = $now->copy()->subDays(1)->subHours(3);
        $this->assertSame('Terlambat 1 hari 3 jam', SelarasFormatter::slaRemaining($daysPast, $now));

        $secondsFuture = $now->copy()->addSeconds(30);
        $this->assertSame('Sisa < 1 menit', SelarasFormatter::slaRemaining($secondsFuture, $now));
    }

    public function test_status_config_returns_all_nine_design_md_statuses_and_fallback(): void
    {
        $expectedLabels = [
            'pending_doc_check' => 'Menunggu Verifikasi Berkas',
            'revision_needed' => 'Perlu Revisi Dokumen',
            'awaiting_helper_check' => 'Menunggu Cek Fisik Bantuan',
            'origin_clearance' => 'Proses Cabut Berkas & e-Fiskal',
            'dest_registration' => 'Registrasi Samsat Tujuan',
            'awaiting_payment' => 'Menunggu Pembayaran PNBP',
            'payment_verification' => 'Verifikasi Pembayaran',
            'completed' => 'Mutasi Selesai',
            'rejected' => 'Pengajuan Ditolak',
        ];

        foreach ($expectedLabels as $status => $expectedLabel) {
            $config = SelarasFormatter::statusConfig($status);
            $this->assertSame($status, $config['key']);
            $this->assertSame($expectedLabel, $config['label']);
            $this->assertNotEmpty($config['badge_classes']);
            $this->assertNotEmpty($config['dot_classes']);
        }

        $fallback = SelarasFormatter::statusConfig('unknown_status');
        $this->assertSame('Status Tidak Dikenal', $fallback['label']);
    }
}
