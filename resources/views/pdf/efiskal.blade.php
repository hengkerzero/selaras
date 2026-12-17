@php
    use App\Support\SelarasFormatter;

    $vehicle = $mutationRequest->vehicle;
    $typeLabel = $mutationRequest->mutation_type === 'balik_nama' ? 'Mutasi + Balik Nama' : 'Mutasi Pindah Domisili';
    $hashFull = $mutationRequest->physical_check_hash ?: '-';
    $hashShort = $hashFull !== '-' ? substr($hashFull, 0, 16) . '...' : '-';
    $checkedAtFormatted = $mutationRequest->physical_checked_at
        ? $mutationRequest->physical_checked_at->format('d M Y H:i') . ' WIB'
        : '-';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>e-Fiskal Digital — {{ $mutationRequest->tracking_code }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10.5px;
            line-height: 1.42;
            color: #334155;
            margin: 0;
            padding: 0;
        }
        .header-box {
            border-bottom: 3px solid #142B4F;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .brand-title {
            font-size: 15px;
            font-weight: bold;
            color: #142B4F;
            margin: 0 0 2px 0;
            letter-spacing: 0.4px;
        }
        .brand-sub {
            font-size: 9.5px;
            color: #475569;
            margin: 0;
        }
        .doc-banner {
            background-color: #142B4F;
            border-bottom: 3px solid #0F766E;
            color: #ffffff;
            padding: 8px 12px;
            margin-bottom: 12px;
        }
        .doc-banner-title {
            font-size: 12.5px;
            font-weight: bold;
            margin: 0;
            letter-spacing: 0.4px;
        }
        .doc-banner-sub {
            font-size: 9px;
            color: #E2E8F0;
            margin: 2px 0 0 0;
        }
        .section-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #142B4F;
            border-bottom: 1px solid #E2E8F0;
            padding-bottom: 3px;
            margin: 12px 0 6px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table td,
        .pnbp-table th,
        .pnbp-table td {
            padding: 5px 8px;
            border: 1px solid #E2E8F0;
            vertical-align: top;
        }
        .meta-label {
            width: 34%;
            background-color: #F7F9FB;
            font-weight: bold;
            color: #142B4F;
        }
        .pnbp-table th {
            background-color: #F7F9FB;
            font-size: 9.5px;
            text-align: left;
            color: #142B4F;
        }
        .text-right {
            text-align: right;
        }
        .total-row td {
            background-color: #F7F9FB;
            font-weight: bold;
            color: #142B4F;
        }
        .mono {
            font-family: "DejaVu Sans Mono", monospace;
        }
        .disclaimer {
            margin-top: 8px;
            border: 1px solid #E6D3A3;
            border-left: 4px solid #92400E;
            background-color: #FAF4E6;
            padding: 7px 9px;
            font-size: 8.5px;
            color: #142B4F;
        }
        .verify-table {
            margin-top: 12px;
            border: 1px solid #E2E8F0;
            background-color: #F7F9FB;
        }
        .verify-table td {
            padding: 9px 10px;
            vertical-align: middle;
        }
        .qr-cell {
            width: 136px;
            text-align: center;
            border-right: 1px solid #E2E8F0;
            background-color: #ffffff;
        }
        .stamp-box {
            display: inline-block;
            border: 1.5px solid #0F766E;
            background-color: #ECF6F2;
            color: #0F766E;
            padding: 3px 8px;
            font-size: 9px;
            font-weight: bold;
            margin-top: 5px;
        }
        .footer {
            margin-top: 12px;
            border-top: 1px solid #E2E8F0;
            padding-top: 6px;
            font-size: 8.5px;
            color: #475569;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header-box">
        <p class="brand-title">SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat</p>
        <p class="brand-sub">Pengesahan Cabut Berkas Elektronis &amp; Keterangan Fiskal Antar Daerah</p>
    </div>

    <div class="doc-banner">
        <p class="doc-banner-title">SURAT KETERANGAN FISKAL ANTAR DAERAH DIGITAL (e-FISKAL)</p>
        <p class="doc-banner-sub">Diterbitkan Oleh Samsat Asal Berdasarkan Verifikasi Berkas &amp; Cek Fisik Bantuan</p>
    </div>

    <table class="meta-table">
        <tr>
            <td class="meta-label">Nomor e-Fiskal Resmi</td>
            <td class="mono"><strong>{{ $mutationRequest->fiscal_number ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="meta-label">Kode Lacak Mutasi</td>
            <td class="mono">{{ $mutationRequest->tracking_code }} ({{ $typeLabel }})</td>
        </tr>
        <tr>
            <td class="meta-label">Waktu Verifikasi Cek Fisik</td>
            <td>{{ $checkedAtFormatted }}</td>
        </tr>
        <tr>
            <td class="meta-label">Waktu Cetak e-Fiskal</td>
            <td>{{ $printedAt->format('d M Y H:i') }} WIB</td>
        </tr>
    </table>

    <p class="section-title">Identitas Kendaraan &amp; Rute Samsat</p>
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nomor Polisi / Merek</td>
            <td><span class="mono"><strong>{{ $vehicle->plate_number }}</strong></span> — {{ $vehicle->brand_model }} ({{ $vehicle->manufacture_year }}, {{ $vehicle->color }})</td>
        </tr>
        <tr>
            <td class="meta-label">No. Rangka / No. Mesin</td>
            <td class="mono">{{ $vehicle->chassis_no }} / {{ $vehicle->engine_no }}</td>
        </tr>
        <tr>
            <td class="meta-label">Pemilik / NIK (Tersamar)</td>
            <td>{{ $vehicle->registered_owner_name }} — <span class="mono">{{ $maskedNik }}</span></td>
        </tr>
        <tr>
            <td class="meta-label">Samsat Asal (Penerbit Fiskal)</td>
            <td>[{{ $mutationRequest->originOffice->office_code }}] {{ $mutationRequest->originOffice->name }} ({{ $mutationRequest->originOffice->province }})</td>
        </tr>
        <tr>
            <td class="meta-label">Samsat Bantuan (Cek Fisik)</td>
            <td>[{{ $mutationRequest->helperOffice->office_code }}] {{ $mutationRequest->helperOffice->name }} ({{ $mutationRequest->helperOffice->province }})</td>
        </tr>
        <tr>
            <td class="meta-label">Samsat Tujuan (Penerima)</td>
            <td>[{{ $mutationRequest->destOffice->office_code }}] {{ $mutationRequest->destOffice->name }} ({{ $mutationRequest->destOffice->province }})</td>
        </tr>
    </table>

    <p class="section-title">Rincian Alokasi PNBP Terpadu (PP 76/2020 &amp; UU HKPD)</p>
    <table class="pnbp-table">
        <thead>
            <tr>
                <th>Komponen Penerimaan</th>
                <th>Alokasi Kas</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Surat Keterangan Mutasi Keluar</td>
                <td>Kas Samsat Asal ({{ $mutationRequest->originOffice->office_code }})</td>
                <td class="text-right">{{ SelarasFormatter::rupiah($pnbpBreakdown['origin_fee']) }}</td>
            </tr>
            <tr>
                <td>Penerbitan STNK Baru</td>
                <td>Kas Samsat Tujuan ({{ $mutationRequest->destOffice->office_code }})</td>
                <td class="text-right">{{ SelarasFormatter::rupiah($pnbpBreakdown['dest_stnk']) }}</td>
            </tr>
            <tr>
                <td>Penerbitan TNKB (Pelat Nomor Baru)</td>
                <td>Kas Samsat Tujuan ({{ $mutationRequest->destOffice->office_code }})</td>
                <td class="text-right">{{ SelarasFormatter::rupiah($pnbpBreakdown['dest_tnkb']) }}</td>
            </tr>
            <tr>
                <td>Penerbitan BPKB Baru / Ganti Kepemilikan</td>
                <td>Kas Samsat Tujuan ({{ $mutationRequest->destOffice->office_code }})</td>
                <td class="text-right">{{ SelarasFormatter::rupiah($pnbpBreakdown['dest_bpkb']) }}</td>
            </tr>
            <tr>
                <td>BBNKB II / Bea Balik Nama (Kendaraan Bekas)</td>
                <td>Dibebaskan (UU No. 1 Tahun 2022 / UU HKPD)</td>
                <td class="text-right">{{ SelarasFormatter::rupiah($pnbpBreakdown['bbnkb_ii']) }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="2">Total PNBP Tetap Terpadu (Asal + Tujuan)</td>
                <td class="text-right">{{ SelarasFormatter::rupiah($mutationRequest->pnbp_total) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="disclaimer">
        <strong>Catatan:</strong> Rincian di atas mencakup PNBP (Penerimaan Negara Bukan Pajak) tetap registrasi kendaraan. Biaya variabel daerah (PKB/Pajak Kendaraan Bermotor, opsen PKB daerah tujuan, SWDKLLJ/Jasa Raharja, dan denda bila ada) ditetapkan terpisah oleh Bapenda/Samsat Tujuan.
    </div>

    <table class="verify-table">
        <tr>
            <td class="qr-cell">
                <img src="{{ $qrDataUri }}" alt="QR Verifikasi e-Fiskal SELARAS" width="120" height="120">
            </td>
            <td>
                <p style="margin: 0 0 4px 0; font-weight: bold; color: #142B4F;">Stempel Digital &amp; Integritas Cek Fisik</p>
                <p style="margin: 0 0 4px 0; font-size: 9px;">Tautan Verifikasi Publik: <span class="mono">{{ $verifyUrl }}</span></p>
                <p style="margin: 0 0 4px 0; font-size: 9px;">Nomor e-Fiskal: <span class="mono">{{ $mutationRequest->fiscal_number ?? '-' }}</span></p>
                <p style="margin: 0 0 4px 0; font-size: 8.5px;">Ringkasan Kode Integritas: <span class="mono">{{ $hashShort }}</span></p>
                <p style="margin: 0; font-size: 7.5px; color: #475569; word-break: break-all;">Kode Verifikasi Penuh: <span class="mono">{{ $hashFull }}</span></p>
                <span class="stamp-box">SAH • e-FISKAL DIGITAL SELARAS</span>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen e-Fiskal ini sah secara elektronik dan terhubung langsung ke {{ $verifyUrl }}
    </div>
</body>
</html>
