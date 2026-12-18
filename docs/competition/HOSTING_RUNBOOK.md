# HOSTING_RUNBOOK.md — Panduan Deployment & Prapenilaian SELARAS

Dokumen ini menjadi panduan teknis untuk men-*deploy* **SELARAS** ke server produksi atau lingkungan demo penilaian **Techcomfest 2027**, serta memverifikasi kesiapan sistem sebelum tautan aplikasi dan repositori dikirimkan ke juri.

> [!NOTE]
> Gunakan bersama [`docs/competition/DEMO_VIDEO_GUIDE.md`](DEMO_VIDEO_GUIDE.md) dan [`START_HERE.md`](../../START_HERE.md).

---

## 1. Prasyarat Server & Web Root

- **PHP:** `^8.3` dengan ekstensi `pdo_mysql`, `mbstring`, `xml`, `dom`, `fileinfo`, `gd`, dan `iconv` aktif.
  - Ekstensi `imagick` **tidak** diperlukan karena QR Code dirender dalam format SVG.
  - Apabila host tidak mengaktifkan `iconv`, SELARAS menyediakan *fallback* PHP murni pada `bootstrap/polyfills/bacon_qrcode_iconv.php`.
- **Pangkalan Data:** MySQL 8.x (atau MariaDB yang kompatibel).
- **Web Server (Nginx / Apache):** Arahkan *document root* ke direktori **`public/`**, bukan root repositori, agar `.env`, `storage/`, dan konfigurasi internal tidak dapat diakses melalui HTTP.
- **Node.js (>= 20) & Composer (2.x):** Dibutuhkan saat membangun paket rilis (`npm run build` dan `composer install`).

---

## 2. Konfigurasi Lingkungan Produksi & Evaluasi Juri

Salin `.env.example` menjadi `.env` di server, lalu sesuaikan variabel berikut:

```ini
APP_NAME="SELARAS"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://domain-demo-anda.tld

APP_DEMO_MODE=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=selaras
DB_USERNAME=user_db_selaras
DB_PASSWORD=kata_sandi_db_kuat

SESSION_DRIVER=database
```

Catatan penting konfigurasi:
- **HTTPS & Reverse Proxy:** `bootstrap/app.php` telah menyetel `$middleware->trustProxies(at: '*')` dan `AppServiceProvider` memaksa skema HTTPS ketika `APP_ENV=production` atau `APP_URL` berawalan `https://`. Pastikan `APP_URL` memakai `https://` agar tautan QR Code di PDF mengarah ke domain publik yang benar.
- **Mode Demo Penilaian (`APP_DEMO_MODE`):** Set `true` selama periode penilaian juri agar rute `/demo` dan tombol *Quick Login Demo* di `/login` aktif. Set `false` untuk penggunaan non-demo agar `/demo` mengembalikan `404`.
- **APP_KEY:** Hasilkan langsung di server menggunakan `php artisan key:generate --force`.

---

## 3. Langkah Build, Migrasi, & Optimasi Server

Jalankan urutan perintah berikut pada direktori root aplikasi di server:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
rm -f public/hot
php artisan key:generate --force
php artisan migrate --force --seed
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Pastikan juga:
1. Direktori `storage/` (khususnya `storage/app/private/documents`) dan `bootstrap/cache/` dapat ditulis oleh pengguna proses PHP-FPM / web server.
2. Tidak ada berkas `public/hot` tertinggal dari sesi pengembangan lokal agar browser memuat aset terkompilasi di `public/build/manifest.json`.
3. Untuk menyegarkan ulang 4 akun uji dan 5 kasus uji ter-seed sebelum juri mengakses aplikasi:

```bash
php artisan selaras:reset-demo --force
```

---

## 4. Uji Asap Pasca-Deploy (Production Smoke Test)

Lakukan pengecekan berikut di browser (mode Incognito) setelah deploy selesai:

- [ ] **Health Check:** `GET /up` mengembalikan HTTP `200`.
- [ ] **Landing Page & Aset:** `GET /` terbuka penuh lewat HTTPS tanpa *mixed content*, gambar maskot/logo termuat, dan tata letak responsif baik di desktop maupun ponsel.
- [ ] **Panduan Juri (`/demo`):** Tampil lengkap dengan tombol salin data uji dan matriks rubrik penilaian.
- [ ] **Verifikasi Publik (`/verifikasi/MUT-2026-00119`):** Dapat diakses tanpa login, menampilkan nomor polisi `N 1829 AB` → `AB 1945 XY`, serta menyamarkan NIK pemilik tanpa memunculkan nomor telepon, alamat, maupun tautan berkas privat.
- [ ] **Dokumen PDF & QR:** Login sebagai pemohon (`pemohon@demo.id`), buka detail kasus `MUT-2026-00119`, unduh Surat Jalan Sementara dan e-Fiskal; pastikan QR Code SVG muncul utuh di PDF dan mengarah ke `https://<domain>/verifikasi/MUT-2026-00119`.
- [ ] **Proteksi Lintas Kantor & Berkas Privat:** Pastikan petugas `petugas.sleman@demo.id` (`SLM-01`) tidak bisa memproses kasus milik kantor lain (mendapat halaman error `403` ramah pengguna, bukan stack trace), dan akses `/dokumen/{docId}/lihat` tanpa login diarahkan ke `/login`.
- [ ] **Header Keamanan:** Periksa respons header dari `App\Http\Middleware\SecurityHeaders` hadir tanpa memblokir aset lokal Vite.

---

## 5. Daftar Periksa Akhir Sebelum Submit Techcomfest 2027

1. **Visibilitas Repositori GitHub:** Pastikan repositori telah diubah menjadi **Public** apabila juri membutuhkan akses langsung ke kode sumber melalui tautan GitHub.
2. **Aksesibilitas Video & Berkas Pengumpulan:** Pastikan tautan Google Drive / YouTube untuk video demo (sesuai [`DEMO_VIDEO_GUIDE.md`](DEMO_VIDEO_GUIDE.md)) telah diuji di jendela Incognito dengan akses *"Anyone with the link can view"*.
3. **Kebersihan Data Demo:** Jalankan `php artisan selaras:reset-demo --force` setelah uji coba manual terakhir selesai agar status 5 kasus uji kembali konsisten (`MUT-2026-00142`, `MUT-2026-00138`, `MUT-2026-00119`, `MUT-2026-00145`, `MUT-2026-00130`).
