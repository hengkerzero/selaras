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

### 5 Kasus Uji Ter-seed

| Kode Lacak | Pelat Nomor | Status Awal | Alur Kantor | Fokus Pengujian |
| :--- | :--- | :--- | :--- | :--- |
| `MUT-2026-00142` | `L 4521 XY` | `awaiting_helper_check` | `SBY-01` → `SLM-01` → `YK-01` | Demo utama cek fisik bantuan (`SLM-01`) hingga selesai |
| `MUT-2026-00138` | `AG 3102 KB` | `revision_needed` | `KDR-01` → `SLM-01` → `YK-01` | Alur penolakan parsial dokumen BPKB & unggah ulang oleh pemohon |
| `MUT-2026-00119` | `N 1829 AB` → `AB 1945 XY` | `completed` | `MLG-01` → `YK-01` → `YK-01` | Kasus selesai penuh (`FISK/MLG-01/2026/12/00119`), siap uji PDF & QR |
| `MUT-2026-00145` | `L 6093 WQ` | `pending_doc_check` | `SBY-01` → `SLM-01` → `YK-01` | Kasus antrean petugas asal melewati batas waktu pelayanan |
| `MUT-2026-00130` | `L 2910 RT` | `payment_verification` | `SBY-01` → `YK-01` → `YK-01` | Verifikasi pembayaran Virtual Account `8810 2026 00130` oleh `YK-01` |

Untuk mengembalikan data demo ke kondisi bersih sebelum penilaian atau rekaman ulang:

```bash
php artisan selaras:reset-demo
```

---

## Arsitektur Teknis & Akuntabilitas Keamanan

Seluruh alur layanan dibangun untuk menjaga integritas transaksi, privasi warga, dan kesiapan produksi:

- **Single Source State Machine (`App\Enums\MutationStatus` & `App\Services\MutationWorkflowService`):** Seluruh 9 status (`pending_doc_check`, `revision_needed`, `awaiting_helper_check`, `origin_clearance`, `dest_registration`, `awaiting_payment`, `payment_verification`, `completed`, `rejected`) dikelola terpusat sehingga perpindahan status tidak sah ditolak secara konsisten.
- **Transaksi Atomik & Anti-*Race Condition*:** Setiap transisi status dan unggah dokumen dibungkus `DB::transaction()` disertai `lockForUpdate()` pada baris `mutation_requests`, serta menghapus berkas yatim jika transaksi pangkalan data gagal.
- **Pembatasan Wewenang Lintas Kantor (`App\Policies\MutationRequestPolicy`):** Petugas Samsat hanya berwenang membuka atau memproses permohonan yang sesuai dengan kantor aktif pada tahap berjalan (`origin_office_id`, `helper_office_id`, atau `dest_office_id`); pelanggaran ditolak dengan HTTP `403 Forbidden`.
- **Isolasi Berkas Privat:** Seluruh dokumen (`ktp`, `stnk`, `bpkb`, `kuitansi`, `cek_fisik`, `bukti_bayar`, maks. 2 MB format JPG/PNG/PDF) disimpan di `storage/app/private/documents` di luar direktori publik dan hanya dilayani melalui rute terotorisasi `/dokumen/{docId}/lihat`.
- **Privasi Verifikasi Publik:** Rute `/verifikasi/{tracking_code}` menyamarkan NIK pemilik (contoh `3578********0002`), menyembunyikan nomor telepon serta alamat, dan tidak pernah mengekspos tautan berkas privat.
- **PDF On-The-Fly & QR SVG:** Surat Jalan Sementara dan e-Fiskal di-render langsung via `barryvdh/laravel-dompdf` dengan QR Code SVG (`simplesoftwareio/simple-qrcode`) tanpa memerlukan ekstensi `imagick`, termasuk *fallback* PHP murni (`bootstrap/polyfills/bacon_qrcode_iconv.php`) apabila ekstensi `iconv` tidak tersedia di lingkungan host.
- **Pengamanan Produksi:** Dilengkapi middleware `App\Http\Middleware\SecurityHeaders`, konfigurasi `$middleware->trustProxies(at: '*')` di `bootstrap/app.php`, pemaksaan skema HTTPS produksi di `AppServiceProvider`, serta pembatasan laju (*rate limiting*) pada pendaftaran dan login.

---

## Tumpukan Teknologi

| Lapisan | Teknologi |
| :--- | :--- |
| Backend & Auth | PHP `^8.3`, Laravel Framework `^13.17`, Laravel Breeze |
| Frontend & UI | Blade Components, Tailwind CSS, Alpine.js, Vite |
| Pangkalan Data | MySQL 8.x (produksi/lokal) & SQLite (pengujian otomatis) |
| Dokumen Digital | `barryvdh/laravel-dompdf` (`^3.1`), `simplesoftwareio/simple-qrcode` (`^4.2`) |
| Pengujian & CI | PHPUnit (`php artisan test`), GitHub Actions (`test-and-lint`) |

---

## Setup Lokal & Pengujian

```bash
composer install
npm ci && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan test
```

Panduan instalasi terperinci dan perintah verifikasi lanjutan tersedia pada [`START_HERE.md`](START_HERE.md), sedangkan panduan deployment untuk hosting/penilaian tersedia pada [`docs/competition/HOSTING_RUNBOOK.md`](docs/competition/HOSTING_RUNBOOK.md).

---

## Peta Dokumentasi

- [`START_HERE.md`](START_HERE.md) — Setup lokal, ekstensi PHP, akun uji, dan reset demo.
- [`PRODUCT.md`](PRODUCT.md) & [`docs/product/PRD.md`](docs/product/PRD.md) — Kebutuhan produk, alur pengguna, dan aturan tarif resmi.
- [`docs/engineering/ARCHITECTURE.md`](docs/engineering/ARCHITECTURE.md) — Skema pangkalan data, state machine, otorisasi, dan keamanan berkas.
- [`DESIGN.md`](DESIGN.md) & [`docs/ux/SCREEN_INVENTORY.md`](docs/ux/SCREEN_INVENTORY.md) — Sistem desain visual dan inventaris layar aplikasi.
- [`docs/governance/DECISIONS.md`](docs/governance/DECISIONS.md) — Catatan keputusan arsitektur dan regulasi.
- [`docs/competition/DEMO_VIDEO_GUIDE.md`](docs/competition/DEMO_VIDEO_GUIDE.md) — Naskah demo video (~4 menit 40 detik) dan checklist pengumpulan Techcomfest 2027.
- [`docs/competition/HOSTING_RUNBOOK.md`](docs/competition/HOSTING_RUNBOOK.md) — Checklist konfigurasi produksi, HTTPS, dan prapenilaian.

---

## Pernyataan Orisinalitas

**SELARAS** merupakan karya orisinal tim pengembang yang dirancang dan diimplementasikan khusus untuk kompetisi **Techcomfest 2027** Politeknik Negeri Semarang. Seluruh kode aplikasi, desain antarmuka, dan alur bisnis dibangun di atas kerangka kerja serta pustaka sumber terbuka berlisensi resmi sebagaimana tercantum dalam [`composer.json`](composer.json) dan [`package.json`](package.json).
