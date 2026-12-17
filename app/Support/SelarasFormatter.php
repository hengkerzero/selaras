<?php

namespace App\Support;

use BackedEnum;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class SelarasFormatter
{
    /**
     * Mask NIK or sensitive numeric identifier for public display (e.g., 3578********0002).
     */
    public static function maskNik(?string $nik): string
    {
        $trimmed = trim((string) $nik);
        if ($trimmed === '') {
            return '-';
        }

        $digits = preg_replace('/\D+/', '', $trimmed);
        $source = ($digits !== null && $digits !== '') ? $digits : $trimmed;
        $length = strlen($source);

        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        if ($length <= 8) {
            return substr($source, 0, 2).str_repeat('*', $length - 4).substr($source, -2);
        }

        return substr($source, 0, 4).str_repeat('*', $length - 8).substr($source, -4);
    }

    /**
     * Format an amount into Indonesian Rupiah without decimals.
     */
    public static function rupiah(int|float|string|null $amount, bool $withPrefix = true): string
    {
        $value = (int) round((float) ($amount ?? 0));
        $formatted = number_format(abs($value), 0, ',', '.');

        if (! $withPrefix) {
            return ($value < 0 ? '-' : '').$formatted;
        }

        return ($value < 0 ? '-Rp' : 'Rp').$formatted;
    }

    /**
     * Determine whether an SLA deadline has passed relative to the given timestamp.
     */
    public static function isSlaOverdue(CarbonInterface|string|null $deadline, ?CarbonInterface $now = null): bool
    {
        if ($deadline === null || $deadline === '') {
            return false;
        }

        $deadlineCarbon = $deadline instanceof CarbonInterface ? $deadline : Carbon::parse($deadline);
        $reference = $now ?? Carbon::now();

        return $reference->gt($deadlineCarbon);
    }

    /**
     * Format remaining or overdue SLA time in concise Indonesian text.
     */
    public static function slaRemaining(CarbonInterface|string|null $deadline, ?CarbonInterface $now = null): string
    {
        if ($deadline === null || $deadline === '') {
            return 'Batas Waktu Dijeda';
        }

        $deadlineCarbon = $deadline instanceof CarbonInterface ? $deadline : Carbon::parse($deadline);
        $reference = $now ?? Carbon::now();
        $overdue = $reference->gt($deadlineCarbon);

        $totalMinutes = (int) floor($reference->diffInSeconds($deadlineCarbon, true) / 60);

        if ($totalMinutes < 1) {
            return $overdue ? 'Terlambat < 1 menit' : 'Sisa < 1 menit';
        }

        $days = intdiv($totalMinutes, 1440);
        $hours = intdiv($totalMinutes % 1440, 60);
        $minutes = $totalMinutes % 60;

        $parts = [];
        if ($days > 0) {
            $parts[] = "{$days} hari";
        }
        if ($hours > 0) {
            $parts[] = "{$hours} jam";
        }
        if ($days === 0 && $minutes > 0) {
            $parts[] = "{$minutes} menit";
        }

        $duration = implode(' ', $parts);

        return $overdue ? "Terlambat {$duration}" : "Sisa {$duration}";
    }

    /**
     * Return visual tokens and UI metadata for all 9 SELARAS workflow statuses.
     *
     * @return array{key: string, label: string, badge_classes: string, dot_classes: string, sla_hint: string}
     */
    public static function statusConfig(string|BackedEnum $status): array
    {
        $key = $status instanceof BackedEnum ? (string) $status->value : $status;

        $configs = [
            'pending_doc_check' => [
                'key' => 'pending_doc_check',
                'label' => 'Menunggu Verifikasi Berkas',
                'badge_classes' => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                'dot_classes' => 'bg-[#1E3A5F]',
                'sla_hint' => 'Target verifikasi 24 jam',
            ],
            'revision_needed' => [
                'key' => 'revision_needed',
                'label' => 'Perlu Revisi Dokumen',
                'badge_classes' => 'bg-[#FAF4E6] text-[#92400E] border-[#E6D3A3]',
                'dot_classes' => 'bg-[#92400E]',
                'sla_hint' => 'Batas waktu dijeda menunggu revisi pemohon',
            ],
            'awaiting_helper_check' => [
                'key' => 'awaiting_helper_check',
                'label' => 'Menunggu Cek Fisik Bantuan',
                'badge_classes' => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                'dot_classes' => 'bg-[#1E3A5F]',
                'sla_hint' => 'Batas kedatangan cek fisik 7 hari (batas waktu petugas dijeda)',
            ],
            'origin_clearance' => [
                'key' => 'origin_clearance',
                'label' => 'Proses Cabut Berkas & e-Fiskal',
                'badge_classes' => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                'dot_classes' => 'bg-[#1E3A5F]',
                'sla_hint' => 'Target terbit e-Fiskal 24 jam',
            ],
            'dest_registration' => [
                'key' => 'dest_registration',
                'label' => 'Registrasi Samsat Tujuan',
                'badge_classes' => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                'dot_classes' => 'bg-[#1E3A5F]',
                'sla_hint' => 'Target penerbitan kode bayar VA 24 jam',
            ],
            'awaiting_payment' => [
                'key' => 'awaiting_payment',
                'label' => 'Menunggu Pembayaran PNBP',
                'badge_classes' => 'bg-[#FAF4E6] text-[#92400E] border-[#E6D3A3]',
                'dot_classes' => 'bg-[#92400E]',
                'sla_hint' => 'Batas waktu dijeda menunggu pembayaran PNBP',
            ],
            'payment_verification' => [
                'key' => 'payment_verification',
                'label' => 'Verifikasi Pembayaran',
                'badge_classes' => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                'dot_classes' => 'bg-[#1E3A5F]',
                'sla_hint' => 'Target verifikasi pembayaran 12 jam',
            ],
            'completed' => [
                'key' => 'completed',
                'label' => 'Mutasi Selesai',
                'badge_classes' => 'bg-[#ECF6F2] text-[#0F5132] border-[#B8DDD0]',
                'dot_classes' => 'bg-[#0F5132]',
                'sla_hint' => 'Proses mutasi selesai',
            ],
            'rejected' => [
                'key' => 'rejected',
                'label' => 'Pengajuan Ditolak',
                'badge_classes' => 'bg-[#FDF2F2] text-[#991B1B] border-[#F3C6C6]',
                'dot_classes' => 'bg-[#991B1B]',
                'sla_hint' => 'Pengajuan ditolak permanen',
            ],
        ];

        return $configs[$key] ?? [
            'key' => $key,
            'label' => 'Status Tidak Dikenal',
            'badge_classes' => 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
            'dot_classes' => 'bg-[#1E3A5F]',
            'sla_hint' => '',
        ];
    }
}
