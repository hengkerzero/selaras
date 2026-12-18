# SELARAS — Layanan Mutasi Kendaraan Antar-Samsat

**SELARAS** adalah layanan digital untuk mengurus **mutasi kendaraan bermotor antar-Samsat** tanpa harus pulang ke daerah asal hanya untuk mencabut berkas fisik atau bolak-balik mengurus surat pengantar.

Dikembangkan untuk **Techcomfest 2027** (Sub-Tema 1: Layanan Publik & Tata Kelola Cerdas).

---

## Masalah & Solusi Utama

Mengurus mutasi kendaraan lintas daerah secara manual sering mewajibkan pemilik datang ke Samsat asal untuk mencabut berkas, membawa berkas fisik ke Samsat tujuan, menunggu kabar tanpa kejelasan, dan berisiko menemui biaya yang tidak transparan.

SELARAS menyederhanakan proses tersebut lewat empat langkah utama:

1. **Daftar Mutasi Tanpa Pulang Daerah Asal** — Pemohon mengunggah foto atau pindaian KTP, STNK, BPKB, dan kuitansi jual beli secara daring untuk diperiksa oleh Samsat asal.
2. **Cek Fisik di Samsat Terdekat** — Pemeriksaan nomor rangka dan nomor mesin dapat dilakukan di Samsat bantuan terdekat dari lokasi pemohon saat ini.
3. **Surat Jalan & Surat Fiskal Digital dengan QR** — Surat Jalan Sementara (berlaku 30 hari) dan surat fiskal diterbitkan langsung dalam bentuk PDF disertai kode QR untuk mengecek keaslian surat secara terbuka.
4. **Rincian Biaya Resmi yang Jelas** — Biaya dipisahkan sejak awal antara Samsat asal dan tujuan (Bea Balik Nama kendaraan bekas **Rp0**):
   - **Sepeda Motor (Roda 2 / 3):** Total **Rp535.000** (`Rp150.000` Samsat asal + `Rp385.000` Samsat tujuan).
   - **Mobil (Roda 4 atau lebih):** Total **Rp925.000** (`Rp250.000` Samsat asal + `Rp675.000` Samsat tujuan).

---

## Panduan Cepat Uji Coba Juri

Penguji dapat mencoba seluruh alur aplikasi tanpa mendaftar akun baru:

- **Panduan Demo (`/demo`):** Urutan uji coba 6 langkah lintas 3 kantor Samsat (`Surabaya Selatan` → `Sleman` → `Yogyakarta`) beserta tombol salin data contoh.
- **Cek Keaslian Surat (`/verifikasi/MUT-2026-00119`):** Halaman terbuka tanpa masuk akun untuk memastikan keaslian dokumen (nomor identitas pemilik disamarkan demi privasi).
- **Masuk 1 Klik (`/login`):** Tersedia 4 tombol akun demo siap pakai untuk mencoba setiap peran.

### Akun Uji Coba (*Demo Credentials*)

Semua akun di bawah ini memakai kata sandi **`password`**:

| Peran | Email | Kata Sandi | Kantor / Nama | Tugas dalam Uji Coba |
| :--- | :--- | :--- | :--- | :--- |
| Pemohon | `pemohon@demo.id` | `password` | Budi Santoso | Ajukan mutasi, perbaiki berkas, unduh surat PDF, unggah bukti bayar |
| Petugas Asal | `petugas.surabaya@demo.id` | `password` | Samsat Surabaya Selatan | Periksa berkas awal & terbitkan surat fiskal asal |
| Petugas Bantuan | `petugas.sleman@demo.id` | `password` | Samsat Sleman | Catat hasil cek fisik kendaraan & unggah bukti gesek |
| Petugas Tujuan | `petugas.jogja@demo.id` | `password` | Samsat Kota Yogyakarta | Terbitkan kode bayar, konfirmasi pembayaran, tetapkan pelat baru |

> **Data Contoh Siap Salin (`MUT-2026-00142` — Alur Surabaya Selatan → Sleman → Yogyakarta):**
> - **Nomor Rangka:** `MH1JFZ110PK000142`
> - **Nomor Mesin:** `JFZ1E1000142`
> - **Contoh Pelat Baru:** `AB 4521 XY`
> - **Jadwal Ambil Pelat & STNK:** `Senin-Jumat, 08.00-14.00 WIB di Loket Mutasi Samsat Kota Yogyakarta`

---

## Teknologi yang Digunakan (*Tech Stack*)

| Bagian | Teknologi |
| :--- | :--- |
| Sistem & Server | PHP 8.3+, Laravel 13, Laravel Breeze |
| Tampilan Web | Blade, Tailwind CSS, Alpine.js, Vite |
| Basis Data | MySQL (utama) & SQLite (pengujian) |
| Pembuat PDF & QR | Laravel DomPDF & Simple QR Code |
| Pengujian Otomatis | PHPUnit & GitHub Actions |

Panduan pemasangan di komputer lokal tersedia di [`START_HERE.md`](START_HERE.md), dan rincian teknis sistem tersedia di [`docs/engineering/ARCHITECTURE.md`](docs/engineering/ARCHITECTURE.md).
