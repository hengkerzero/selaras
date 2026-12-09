<?php

namespace App\Enums;

enum MutationStatus: string
{
    case PENDING_DOC_CHECK = 'pending_doc_check';
    case REVISION_NEEDED = 'revision_needed';
    case AWAITING_HELPER_CHECK = 'awaiting_helper_check';
    case ORIGIN_CLEARANCE = 'origin_clearance';
    case DEST_REGISTRATION = 'dest_registration';
    case AWAITING_PAYMENT = 'awaiting_payment';
    case PAYMENT_VERIFICATION = 'payment_verification';
    case COMPLETED = 'completed';
    case REJECTED = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::PENDING_DOC_CHECK => 'Menunggu Verifikasi Berkas',
            self::REVISION_NEEDED => 'Perlu Revisi Dokumen',
            self::AWAITING_HELPER_CHECK => 'Menunggu Cek Fisik Bantuan',
            self::ORIGIN_CLEARANCE => 'Proses Cabut Berkas & e-Fiskal',
            self::DEST_REGISTRATION => 'Registrasi Samsat Tujuan',
            self::AWAITING_PAYMENT => 'Menunggu Pembayaran PNBP',
            self::PAYMENT_VERIFICATION => 'Verifikasi Pembayaran',
            self::COMPLETED => 'Mutasi Selesai',
            self::REJECTED => 'Pengajuan Ditolak',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::PENDING_DOC_CHECK,
            self::ORIGIN_CLEARANCE,
            self::DEST_REGISTRATION,
            self::PAYMENT_VERIFICATION => 'bg-blue-50 text-blue-700 border-blue-200',
            self::AWAITING_HELPER_CHECK => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            self::REVISION_NEEDED,
            self::AWAITING_PAYMENT => 'bg-amber-50 text-amber-800 border-amber-200',
            self::COMPLETED => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::REJECTED => 'bg-red-50 text-red-700 border-red-200',
        };
    }

    /**
     * Kantor yang berwenang pada tahap aktif: origin, helper, dest, atau null (tahap pemohon/final).
     */
    public function activeOfficeRole(): ?string
    {
        return match ($this) {
            self::PENDING_DOC_CHECK, self::ORIGIN_CLEARANCE => 'origin',
            self::AWAITING_HELPER_CHECK => 'helper',
            self::DEST_REGISTRATION, self::PAYMENT_VERIFICATION => 'dest',
            self::REVISION_NEEDED, self::AWAITING_PAYMENT, self::COMPLETED, self::REJECTED => null,
        };
    }

    public function slaHours(): ?int
    {
        return match ($this) {
            self::PENDING_DOC_CHECK,
            self::ORIGIN_CLEARANCE,
            self::DEST_REGISTRATION => 24,
            self::PAYMENT_VERIFICATION => 12,
            self::REVISION_NEEDED,
            self::AWAITING_HELPER_CHECK,
            self::AWAITING_PAYMENT,
            self::COMPLETED,
            self::REJECTED => null,
        };
    }

    public function isActive(): bool
    {
        return ! in_array($this, [self::COMPLETED, self::REJECTED], true);
    }

    public function isFinal(): bool
    {
        return ! $this->isActive();
    }
}
