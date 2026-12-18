# START_HERE.md — Panduan Setup Lokal & Verifikasi Demo SELARAS

## 1. Prasyarat Lingkungan
- PHP >= 8.3 (ekstensi `pdo_mysql`, `mbstring`, `xml`, `dom`, `fileinfo`, `gd`, dan `iconv` disarankan aktif; `imagick` **tidak** diperlukan).
- Composer 2.x, Node.js >= 20 & NPM, serta MySQL 8.x (atau SQLite untuk pengujian cepat).

## 2. Instalasi Cepat
```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
```

Pastikan konfigurasi berikut aktif di `.env`:
```env
APP_NAME="SELARAS"
DB_CONNECTION=mysql
DB_DATABASE=selaras
APP_DEMO_MODE=true
```

Jalankan migrasi bersih, *seeder* demo, dan *build* aset:
```bash
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

## 3. Daftar Akun Quick Login Demo (`/login`)
Saat `APP_DEMO_MODE=true`, 4 akun berikut tersedia via tombol 1-klik di halaman `/login`:

| Kunci Demo (`accountKey`) | Email | Peran | Kantor Samsat |
| :--- | :--- | :--- | :--- |
| `pemohon` | `pemohon@demo.id` | `pemohon` | — |
| `surabaya` | `petugas.surabaya@demo.id` | `petugas_samsat` | Samsat Surabaya Selatan (`SBY-01`) |
| `sleman` | `petugas.sleman@demo.id` | `petugas_samsat` | Samsat Sleman (`SLM-01`) |
| `jogja` | `petugas.jogja@demo.id` | `petugas_samsat` | Samsat Kota Yogyakarta (`YK-01`) |

## 4. 5 Kasus Uji Bawaan Seeder
`php artisan migrate:fresh --seed` wajib menghasilkan 6 kantor Samsat (`SBY-01`, `MLG-01`, `KDR-01`, `SLM-01`, `YK-01`, `SMG-01`) dan 5 kasus berikut:

1. **`MUT-2026-00142`** (`awaiting_helper_check`, `sla_deadline: null`) — Motor `L 4521 XY` (`SBY-01` -> `SLM-01` -> `YK-01`) untuk demo *end-to-end* cek fisik hingga selesai.
2. **`MUT-2026-00138`** (`revision_needed`) — Motor `AG 3102 KB` (`KDR-01` -> `SLM-01` -> `YK-01`) untuk demo revisi parsial 1 berkas BPKB.
3. **`MUT-2026-00119`** (`completed`) — Mobil `N 1829 AB` -> `AB 1945 XY` (`MLG-01` -> `YK-01` -> `YK-01`) untuk demo cetak PDF Surat Jalan/e-Fiskal, syarat serah dokumen fisik lama, dan verifikasi QR publik.
4. **`MUT-2026-00145`** (`pending_doc_check` + `SLA Overdue`) — Motor `L 6093 WQ` (`SBY-01` -> `SLM-01` -> `YK-01`) untuk demo indikator penalti SLA di Surabaya Selatan.
5. **`MUT-2026-00130`** (`payment_verification`) — Motor `L 2910 RT` (`SBY-01` -> `YK-01` -> `YK-01`) untuk demo verifikasi pembayaran Single-Billing VA & input pelat baru di Kota Yogyakarta.

## 5. Panduan Demo Juri, Reset Data, & Deployment
- Saat `APP_DEMO_MODE=true`, akses rute **`/demo`** untuk menjalankan *walkthrough* interaktif 6 tahap lintas 3 kantor Samsat beserta tombol salin data uji.
- Jalankan `php artisan selaras:reset-demo` untuk memulihkan ulang data pengguna dan 5 kasus uji ter-seed sebelum sesi demo atau penilaian.
- Naskah, *storyboard* video demo (~4 menit 40 detik), serta checklist pengumpulan Techcomfest 2027 tersedia pada [`docs/competition/DEMO_VIDEO_GUIDE.md`](docs/competition/DEMO_VIDEO_GUIDE.md).
- Panduan *deployment* hosting dan daftar periksa prapenilaian tersedia pada [`docs/competition/HOSTING_RUNBOOK.md`](docs/competition/HOSTING_RUNBOOK.md).