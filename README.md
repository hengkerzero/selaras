# SELARAS — Sentral Layanan Registrasi & Mutasi Antar Samsat

**SELARAS** adalah platform layanan publik digital terpadu untuk pengurusan **mutasi kendaraan bermotor antar-Samsat** tanpa perlu kembali ke daerah asal hanya untuk mencabut berkas fisik atau mengurus surat pengantar berulang kali.

Dikembangkan untuk **Techcomfest 2027** (Sub-Tema 1: *Smart Governance & Public Service*, selaras dengan **SDG 16**: *Peace, Justice, and Strong Institutions*).

---

## Ringkasan Masalah & Nilai Solusi

Pengurusan mutasi kendaraan lintas provinsi atau kabupaten secara konvensional mengharuskan pemilik kendaraan datang langsung ke Samsat asal untuk mencabut berkas, kembali membawa berkas fisik ke Samsat tujuan, menghadapi ketidakjelasan posisi berkas, serta rentan pungutan liar akibat rincian biaya resmi yang tidak transparan.

SELARAS menyelesaikan empat hambatan utama tersebut dalam satu alur kerja digital terverifikasi:

1. **Pencabutan Berkas Tanpa Pulang Daerah Asal** — Pengajuan permohonan dan unggah KTP, STNK, BPKB, serta kuitansi jual beli dilakukan daring dengan pemeriksaan dokumen oleh petugas Samsat asal.
2. **Cek Fisik Bantuan di Samsat Terdekat** — Verifikasi nomor rangka dan nomor mesin dapat didelegasikan ke Samsat bantuan terdekat dari domisili pemohon, lalu diteruskan langsung antar-petugas.
3. **Dokumen Digital On-The-Fly Berbasis QR Code** — Surat Jalan Sementara (berlaku 30 hari) dan e-Fiskal diterbitkan langsung dari catatan pangkalan data beserta kode QR SVG untuk validasi keaslian publik di `/verifikasi/{tracking_code}`.
4. **Transparansi Tarif Resmi Berbasis Regulasi** — Rincian komponen biaya dipisahkan antara Samsat asal dan Samsat tujuan sesuai **PP No. 76/2020** (PNBP) dan **UU No. 1/2022 HKPD** (BBNKB II Rp0 untuk kendaraan bekas):
   - **Roda 2 / 3:** Total **Rp535.000** (`Rp150.000` Samsat asal + `Rp385.000` Samsat tujuan).
   - **Roda 4 atau lebih:** Total **Rp925.000** (`Rp250.000` Samsat asal + `Rp675.000` Samsat tujuan).

---

## Panduan Cepat Evaluasi Juri

Saat `APP_DEMO_MODE=true`, aplikasi menyediakan jalur evaluasi instan tanpa perlu registrasi manual:

- **Panduan Demo Interaktif (`/demo`):** *Walkthrough* terstruktur 6 tahap lintas 3 kantor Samsat (`SBY-01` → `SLM-01` → `YK-01`), tombol salin data uji, dan matriks bukti rubrik penilaian.
- **Verifikasi Publik QR (`/verifikasi/MUT-2026-00119`):** Halaman validasi dokumen publik tanpa login dengan penyamaran identitas pemilik.
- **Masuk Cepat (`/login`):** Tersedia 4 tombol *Quick Login Demo* untuk menguji seluruh peran dalam satu klik.

### Kredensial Demo & Akun Uji (*Demo Credentials*)

Saat `APP_DEMO_MODE=true`, seluruh 4 akun berikut tersedia melalui formulir masuk normal maupun tombol *Quick Login Demo* di **`/login`**.

| Peran | Email | Password | Nama / Kode Kantor | Kegunaan Uji |
| :--- | :--- | :--- | :--- | :--- |
| Pemohon | `pemohon@demo.id` | `password` | Budi Santoso (`NIK 3578010101010002`) | Pengajuan baru, perbaikan revisi, unduh PDF, unggah bukti bayar |
| Petugas Samsat Asal | `petugas.surabaya@demo.id` | `password` | Petugas Samsat Surabaya Selatan (`SBY-01`) | Pemeriksaan berkas awal & pengesahan cabut berkas/e-Fiskal asal |
| Petugas Samsat Bantuan | `petugas.sleman@demo.id` | `password` | Petugas Samsat Sleman (`SLM-01`) | Input hasil cek fisik bantuan rangka & mesin di domisili pemohon |
| Petugas Samsat Tujuan | `petugas.jogja@demo.id` | `password` | Petugas Samsat Kota Yogyakarta (`YK-01`) | Registrasi tujuan, penerbitan VA, verifikasi bayar, penetapan pelat baru |

> **Data Uji Siap Salin (`MUT-2026-00142` — Skenario Utama 3 Kantor `SBY-01` → `SLM-01` → `YK-01`):**
> - Nomor Rangka (`SLM-01`): `MH1JFZ110PK000142`
> - Nomor Mesin (`SLM-01`): `JFZ1E1000142`
> - Contoh Pelat Baru (`YK-01`): `AB 4521 XY`
> - Jadwal Pengambilan (`YK-01`): `Senin-Jumat, 08.00-14.00 WIB di Loket Mutasi Samsat Kota Yogyakarta`

---

## Tech Stack

| Lapisan | Teknologi |
| :--- | :--- |
| Backend & Auth | PHP `^8.3`, Laravel Framework `^13.17`, Laravel Breeze |
| Frontend & UI | Blade Components, Tailwind CSS, Alpine.js, Vite |
| Pangkalan Data | MySQL 8.x (produksi/lokal) & SQLite (pengujian otomatis) |
| Dokumen Digital | `barryvdh/laravel-dompdf` (`^3.1`), `simplesoftwareio/simple-qrcode` (`^4.2`) |
| Pengujian & CI | PHPUnit (`php artisan test`), GitHub Actions (`test-and-lint`) |

Panduan instalasi lokal & reset demo tersedia di [`START_HERE.md`](START_HERE.md), sedangkan detail arsitektur & keamanan sistem tersedia di [`docs/engineering/ARCHITECTURE.md`](docs/engineering/ARCHITECTURE.md).
