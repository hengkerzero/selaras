# SCREEN_INVENTORY.md — Peta 10 Halaman Inti & 2 Dokumen PDF SELARAS

> **Otoritas:** Tingkat 4 (`docs/ux/`). Setiap penambahan atau perubahan perilaku rute pada **SELARAS** wajib memperbarui dokumen ini.

## 1. Inventaris 10 Halaman Web Inti

| # | Rute | Nama Halaman | Aktor / Akses | Perilaku & Komponen Kunci |
| :---: | :--- | :--- | :--- | :--- |
| 1 | `GET /` | Landing Page & Kalkulator PNBP | Publik | Hero branding **SELARAS**, alur 4 langkah, form cek tracking cepat, ringkasan statistik SLA, kalkulator PNBP Alpine.js (<100 ms tanpa *reload*) + *disclaimer* pajak variabel. |
| 2 | `GET /login` | Masuk & Quick Login Demo | Publik (`throttle:30,1`) | Form login Breeze + panel 4 tombol demo 1-klik (aktif bila `APP_DEMO_MODE=true`). |
| 3 | `GET /register` | Registrasi Pemohon | Publik | Form daftar khusus `pemohon` (Nama, NIK 16 digit unik, No. HP, Email, Password >= 8 karakter). |
| 4 | `GET /verifikasi/{tracking_code}` | Verifikasi Publik QR Code | Publik (`throttle:30,1`) | Header minimal (logo SELARAS & tombol `Kembali ke Beranda`), status terkini, keabsahan Surat Jalan & e-Fiskal, `physical_check_hash` ringkas + audit penuh opsional, rute Samsat, *timeline*, NIK tersamar (`3578********0002`), halaman *Not Found State* ramah. |
| 4a | `GET /demo` | Panduan Tur Demo Juri End-to-End | Publik (hanya aktif saat `APP_DEMO_MODE=true`) | Walkthrough interaktif 6 tahap lintas 3 Samsat (`MUT-2026-00142`), 4 kasus pendukung, tombol salin data uji, login cepat 1-klik terarah, dan matriks penilaian Rulebook Techcomfest 2027. |
| 4b | `GET /welcome` | Halaman Selamat Datang Pasca-Login | `auth` (Semua Peran) | Sambutan personal dinamis sesuai peran (`pemohon` / `petugas_samsat`), ringkasan metrik/aksi mendesak, serta CTA cepat menuju portal terkait (`/pemohon/dashboard` atau `/petugas/dashboard`). |
| 5 | `GET /pemohon/dashboard` | Dashboard Pemohon | `pemohon` | Daftar pengajuan, *status badge*, indikator aksi mendesak, *empty state* + CTA ajukan mutasi. |
| 6 | `GET /pemohon/pengajuan/baru` | Formulir Mutasi Multi-Step | `pemohon` | 3 langkah: (1) Jenis layanan & data kendaraan, (2) Pilih Samsat Asal/Bantuan/Tujuan + estimasi PNBP, (3) Unggah dokumen (`ktp`, `stnk`, `bpkb`, + `kuitansi` jika `balik_nama`). |
| 7 | `GET /pemohon/pengajuan/{code}` | Detail & Progres Pengajuan | `pemohon` (pemilik) | *Timeline* resi + sisa SLA, blok revisi parsial (dokumen `approved` terkunci, `rejected` buka form unggah ulang), tombol unduh PDF (mulai `dest_registration`), panel VA Single-Billing & unggah bukti bayar, tiket jadwal ambil + syarat serah fisik lama. |
| 8 | `GET /petugas/dashboard` | Dashboard Antrean Petugas | `petugas_samsat` | 3 tab dinamis (*Mutasi Keluar*, *Cek Fisik Bantuan*, *Mutasi Masuk*) + *badge* jumlah aktif, pencarian/filter kode/nopol/nama, penanda merah `SLA Overdue`. |
| 9 | `GET /petugas/pengajuan/{code}` | Workspace Eksekusi Petugas | `petugas_samsat` (kantor tahap aktif) | Panel aksi kontekstual sesuai tahap: review per dokumen, input nomor rangka/mesin + foto gesek, sahkan e-Fiskal, terbitkan VA Single-Billing, finalisasi pelat baru + jadwal ambil, atau tolak permanen. |
| 10 | `GET /petugas/sla-log` (+ `GET /petugas/sla-log/export`) | Log Transparansi & Kinerja SLA | `petugas_samsat` | Metrik kepatuhan *On-Time* vs *Overdue* kantor petugas terkait, riwayat log audit transisi, serta tombol **Ekspor CSV**. |

## 2. Rute Dokumen Privat & Generator PDF On-The-Fly

| Rute | Tipe Output | Akses | Kondisi Tersedia |
| :--- | :--- | :--- | :--- |
| `GET /dokumen/{docId}/lihat` | Stream file gambar/PDF privat | Pemilik / `petugas_samsat` kantor terkait | Seluruh berkas tersimpan di `storage/app/private/documents`. |
| `GET /dokumen/{code}/pdf/surat_jalan` | PDF Surat Jalan Sementara (30 hari) + QR SVG | Pemilik / `petugas_samsat` kantor terkait | Status `dest_registration` hingga `completed` (`403` di tahap sebelumnya). |
| `GET /dokumen/{code}/pdf/efiskal` | PDF e-Fiskal Digital + QR SVG | Pemilik / `petugas_samsat` kantor terkait | Status `dest_registration` hingga `completed` (`403` di tahap sebelumnya). |

## 3. Aturan Copywriting, Error States, & Halaman Error Kustom
- Kesalahan unggah file mempertahankan seluruh isian form (`old()`) dan menampilkan pesan validasi spesifik per kolom berkas.
- Duplikasi `plate_number` atau `chassis_no` aktif menampilkan pesan: *"Kendaraan ini masih memiliki proses mutasi aktif dengan kode {tracking_code}"* beserta tautan ke detail pengajuan.
- Konflik aksi simultan antar-petugas menampilkan *toast*: *"Berkas ini baru saja diproses oleh petugas lain"*.
- Halaman error HTTP (`resources/views/errors/403.blade.php`, `404.blade.php`, `419.blade.php`, `500.blade.php`) merender tata letak beridentitas SELARAS tanpa ketergantungan kueri DB/sesi sehingga tetap aman saat gangguan server maupun uji otorisasi `403`.