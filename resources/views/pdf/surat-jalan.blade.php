@php
    $vehicle = $mutationRequest->vehicle;
    $hashFull = $mutationRequest->physical_check_hash ?: '-';
    $hashShort = $hashFull !== '-' ? substr($hashFull, 0, 16) . '...' : '-';
    $expiresFormatted = $mutationRequest->temp_permit_expires_at
        ? $mutationRequest->temp_permit_expires_at->format('d M Y')
        : '-';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Jalan Sementara — {{ $mutationRequest->tracking_code }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10.5px;
            line-height: 1.45;
            color: #0f172a;
            margin: 0;
            padding: 0;
        }
        .header-box {
            border-bottom: 3px solid #0F2744;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .brand-title {
            font-size: 15px;
            font-weight: bold;
            color: #0F2744;
            margin: 0 0 2px 0;
            letter-spacing: 0.4px;
        }
        .brand-sub {
            font-size: 9.5px;
            color: #475569;
            margin: 0;
        }
        .doc-banner {
            background-color: #0F2744;
            color: #ffffff;
            padding: 8px 12px;
            margin-bottom: 14px;
        }
        .doc-banner-title {
            font-size: 13px;
            font-weight: bold;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .doc-banner-sub {
            font-size: 9px;
            color: #e2e8f0;
            margin: 2px 0 0 0;
        }
        .section-title {
            font-size: 10.5px;
            font-weight: bold;
            text-transform: uppercase;
            color: #0F2744;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 4px;
            margin: 14px 0 8px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        .meta-label {
            width: 32%;
            background-color: #f8fafc;
            font-weight: bold;
            color: #334155;
        }
        .mono {
            font-family: "DejaVu Sans Mono", monospace;
        }
        .route-table th,
        .route-table td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            text-align: left;
            vertical-align: top;
        }
        .route-table th {
            background-color: #f1f5f9;
            font-size: 9.5px;
            text-transform: uppercase;
            color: #334155;
        }
        .notice-box {
            border: 1px solid #1d4ed8;
            background-color: #eff6ff;
            padding: 9px 11px;
            margin-top: 14px;
            font-size: 9.5px;
            color: #1e3a8a;
        }
        .verify-table {
            margin-top: 14px;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
        }
        .verify-table td {
            padding: 10px;
            vertical-align: middle;
        }
        .qr-cell {
            width: 138px;
            text-align: center;
            border-right: 1px solid #cbd5e1;
            background-color: #ffffff;
        }
        .stamp-box {
            display: inline-block;
            border: 1.5px solid #047857;
            color: #047857;
            padding: 3px 8px;
            font-size: 9px;
            font-weight: bold;
            margin-top: 6px;
        }
        .footer {
            margin-top: 14px;
            border-top: 1px solid #cbd5e1;
            padding-top: 6px;
            font-size: 8.5px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header-box">
        <p class="brand-title">SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat</p>
        <p class="brand-sub">Dokumen Operasional Resmi Berbasis Sistem Mutasi Kendaraan Bermotor Lintas Daerah</p>
    </div>

    <div class="doc-banner">
        <p class="doc-banner-title">SURAT JALAN SEMENTARA DIGITAL</p>
        <p class="doc-banner-sub">Izin Operasional Sementara Selama Proses Registrasi &amp; Penerbitan STNK/TNKB Baru (Berlaku 30 Hari)</p>
    </div>

    <table class="meta-table">
        <tr>
            <td class="meta-label">Kode Tracking Mutasi</td>
            <td class="mono"><strong>{{ $mutationRequest->tracking_code }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">Nomor e-Fiskal Rujukan</td>
            <td class="mono">{{ $mutationRequest->fiscal_number ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Masa Berlaku Hingga</td>
            <td><strong>{{ $expiresFormatted }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">Waktu Cetak Dokumen</td>
            <td>{{ $printedAt->format('d M Y H:i') }} WIB</td>
        </tr>
    </table>

    <p class="section-title">Identitas Kendaraan &amp; Pemohon</p>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nomor Polisi Asal</td>
            <td class="mono"><strong>{{ $vehicle->plate_number }}</strong></td>
        </tr>
        @if ($vehicle->new_plate_number)
            <tr>
                <td class="meta-label">Pelat Nomor Baru</td>
                <td class="mono"><strong>{{ $vehicle->new_plate_number }}</strong></td>
            </tr>
        @endif
        <tr>
            <td class="meta-label">Merek / Tipe / Tahun</td>
            <td>{{ $vehicle->brand_model }} ({{ $vehicle->manufacture_year }}) — Warna {{ $vehicle->color }}</td>
        </tr>
        <tr>
            <td class="meta-label">Nomor Rangka (VIN)</td>
            <td class="mono">{{ $vehicle->chassis_no }}</td>
        </tr>
        <tr>
            <td class="meta-label">Nomor Mesin</td>
            <td class="mono">{{ $vehicle->engine_no }}</td>
        </tr>
        <tr>
            <td class="meta-label">Nama Pemilik / Pemohon</td>
            <td>{{ $vehicle->registered_owner_name }} ({{ $mutationRequest->user->name }})</td>
        </tr>
        <tr>
            <td class="meta-label">NIK Pemohon (Tersamar)</td>
            <td class="mono">{{ $maskedNik }}</td>
        </tr>
    </table>

    <p class="section-title">Rute Mutasi Antar Kantor Samsat</p>
    <table class="route-table">
        <thead>
            <tr>
                <th>Samsat Asal</th>
                <th>Samsat Bantuan (Cek Fisik)</th>
                <th>Samsat Tujuan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <strong>[{{ $mutationRequest->originOffice->office_code }}] {{ $mutationRequest->originOffice->name }}</strong><br>
                    {{ $mutationRequest->originOffice->city }}, {{ $mutationRequest->originOffice->province }}
                </td>
                <td>
                    <strong>[{{ $mutationRequest->helperOffice->office_code }}] {{ $mutationRequest->helperOffice->name }}</strong><br>
                    {{ $mutationRequest->helperOffice->city }}, {{ $mutationRequest->helperOffice->province }}
                </td>
                <td>
                    <strong>[{{ $mutationRequest->destOffice->office_code }}] {{ $mutationRequest->destOffice->name }}</strong><br>
                    {{ $mutationRequest->destOffice->city }}, {{ $mutationRequest->destOffice->province }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="notice-box">
        <strong>Ketentuan Berlaku:</strong> Surat Jalan Sementara Digital ini sah digunakan sebagai bukti kendaraan sedang dalam proses mutasi resmi lintas Samsat hingga tanggal <strong>{{ $expiresFormatted }}</strong>. Petugas lapangan dapat memindai QR Code di bawah untuk verifikasi status secara langsung.
    </div>

    <table class="verify-table">
        <tr>
            <td class="qr-cell">
                <img src="{{ $qrDataUri }}" alt="QR Verifikasi SELARAS" width="120" height="120">
            </td>
            <td>
                <p style="margin: 0 0 4px 0; font-weight: bold; color: #0F2744;">Verifikasi Keabsahan QR Code</p>
                <p style="margin: 0 0 4px 0; font-size: 9px;">Tautan Verifikasi Publik: <span class="mono">{{ $verifyUrl }}</span></p>
                <p style="margin: 0 0 4px 0; font-size: 9px;">No. e-Fiskal: <span class="mono">{{ $mutationRequest->fiscal_number ?? '-' }}</span></p>
                <p style="margin: 0 0 4px 0; font-size: 8.5px;">Potongan Hash Cek Fisik: <span class="mono">{{ $hashShort }}</span></p>
                <p style="margin: 0; font-size: 7.5px; color: #475569; word-break: break-all;">SHA-256: <span class="mono">{{ $hashFull }}</span></p>
                <span class="stamp-box">TERVERIFIKASI DIGITAL SELARAS</span>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini diterbitkan secara elektronik oleh sistem SELARAS dan dapat diverifikasi melalui {{ $verifyUrl }}
    </div>
</body>
</html>
