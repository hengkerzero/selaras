# Panduan Demo Web, Storyboard Video & Checklist Rulebook — SELARAS (Techcomfest 2027)

Dokumen ini menjadi panduan eksekusi resmi untuk mendemonstrasikan **SELARAS (Sentral Layanan Registrasi & Mutasi Antar Samsat)** baik pada **Video Demo Babak Penyisihan** maupun **Uji Langsung Dewan Juri** sesuai ketentuan **`General Rulebook Techcomfest 2027.pdf`** dan **`Rulebook WEB APP Techcomfest 2027.pdf`**.

---

## 1. Checklist Kelengkapan Pengumpulan Babak Penyisihan

Sesuai Bab **G.7** dan **I.2** *Rulebook WEB APP Techcomfest 2027*, seluruh berkas berikut wajib dikumpulkan melalui website Techcomfest (`https://techcomfest.ukmpcc.org`) paling lambat **18 Desember 2026 pukul 23.59 WIB**:

- [ ] **Tautan Video Demo Aplikasi (Google Drive)**
  - Format disarankan: MP4 `1920x1080` (Full HD), 30fps, audio narasi jernih tanpa *noise*.
  - Pastikan izin berbagi tautan Google Drive disetel ke **Siapa saja yang memiliki tautan (*Viewer*)** agar panitia dan juri dapat memutar langsung tanpa meminta akses.
- [ ] **Tautan Web Aplikasi yang Sudah Di-Hosting & Publik**
  - Pastikan `.env` server demo mengaktifkan `APP_DEMO_MODE=true` dan `APP_DEBUG=false`.
  - Pastikan `php artisan selaras:reset-demo` dijalankan sebelum periode penjurian dimulai agar 6 kantor Samsat, 4 akun demo (`pemohon`, `surabaya`, `sleman`, `jogja`), dan 5 kasus uji tersedia bersih.
  - Verifikasi rute publik utama berfungsi lancar tanpa error `500`: `/`, `/demo`, `/login`, `/verifikasi/MUT-2026-00119`.
- [ ] **Tautan Repository GitHub**
  - Pastikan repository publik/dapat diakses juri berisi kode sumber monorepo lengkap beserta riwayat commit dan dokumentasi.
- [ ] **Kepatuhan Ketentuan Hasil Karya & Penggunaan AI (Bab G)**
  - Aplikasi dibangun orisinal menggunakan **Laravel, Blade, Tailwind CSS, Alpine.js, MySQL**, bukan website builder/template instan.
  - Seluruh anggota tim memahami alur *state machine* `App\Enums\MutationStatus` + `App\Services\MutationWorkflowService`, *Office-Scoping Policy*, penyimpanan berkas privat (`storage/app/private/documents`), serta pembuatan PDF & QR SVG *on-the-fly* saat verifikasi juri.

### Jadwal Kunci Pasca-Pengumpulan
- **6 Januari 2027:** Pengumuman 10 Finalis (Instagram `@techcomfest`).
- **2–9 Januari 2027:** Konfirmasi Finalis ke narahubung Web Application (Abimanyu `+62 8564-2324-087`).
- **9–16 Januari 2027:** Registrasi Ulang Finalis; **20 Januari 2027:** Technical Meeting; **27 Januari 2027:** Final luring di Politeknik Negeri Semarang.

---

## 2. Pemetaan 4 Kriteria Penilaian Rulebook dalam Demo (Total 100%)

| Kriteria (Bobot) | Indikator Penilaian Rulebook | Bukti Wajib yang Ditampilkan Saat Demo |
| :--- | :--- | :--- |
| **1. Kesesuaian Tema & Solusi (25%)** | Relevansi dengan Sub-Tema 1 (*Smart Governance & Public Service*, SDG 16) dan kejelasan masalah yang diselesaikan. | Tunjukkan masalah mutasi antar-provinsi yang mewajibkan cek fisik/cabut berkas pulang kampung, lalu demonstrasikan solusi **Cek Fisik Bantuan 3 Samsat** dan **Kalkulator PNBP PP No. 76/2020 + BBNKB II Rp0 (UU HKPD)** di `/`. |
| **2. Fungsionalitas & Kinerja Web (30%)** | Akses hosting lancar, fitur utama bebas error fatal, kecepatan pemuatan, kemudahan navigasi. | Demonstrasikan alur penuh **MUT-2026-00142** lintas `SLM-01` → `SBY-01` → `YK-01` → `Pemohon` → `YK-01`, revisi parsial **MUT-2026-00138**, unduh **PDF Surat Jalan & e-Fiskal QR SVG**, pengaman `403` lintas kantor, serta `/petugas/sla-log` + **Ekspor CSV**. |
| **3. Desain UI/UX & Estetika Visual (25%)** | Konsistensi tata letak, skema warna, tipografi, dan *Best Visual Aesthetics*. | Sorot konsistensi palet 60-30-10 (`#F7F9FB`, `#FFFFFF`, `#142B4F`, `#0F766E`), tipografi `Inter` + `font-mono` pada kode mutasi/pelat/VA, lencana status semantik teredam, serta *toast notification* tanpa `alert()`/`confirm()`. |
| **4. Kelengkapan & Kualitas Demo Video (20%)** | Penjelasan alur kerja aplikasi jelas, runtut, informatif, dan konsep produk mudah dipahami. | Ikuti storyboard 7 adegan (~4 menit 30 detik) di bawah ini dengan pembuka masalah → solusi → alur E2E nyata → fitur keamanan/SLA → penutup dampak. |

---

## 3. Persiapan Pra-Rekam Video Demo

Sebelum mulai merekam layar (*screen recording*):

1. Pastikan database berada pada kondisi bersih bawaan seeder:
   ```bash
   php artisan selaras:reset-demo
   ```
2. Gunakan resolusi layar `1920x1080` dengan tingkat zoom browser `110%` agar kode lacak (`MUT-2026-00142`), nomor VA, dan status badge terbaca tajam di video.
3. Siapkan 2 berkas gambar/PDF contoh kecil (< 500 KB) untuk diunggah saat demo cek fisik (`foto_gesek`) dan unggah bukti pembayaran VA (`bukti_bayar`) pada `MUT-2026-00142`.
4. Buka tab awal ke **`/`** dan buka **`/demo`** di tab kedua sebagai panel kontrol cepat untuk berpindah peran 1-klik.

---

## 4. Storyboard & Naskah Video Demo (~4 Menit 40 Detik)

### Adegan 1 (00:00 – 00:35) — Hook Masalah & Konsep Solusi (Sub-Tema *Smart Governance*)
- **Tampilan Layar:** Hero Landing Page `/` SELARAS dan diagram 4 langkah mutasi tanpa pulang kampung.
- **Aksi Layar:** Gulir perlahan dari Hero Section ke Section *Layanan Inti* dan *Alur 4 Langkah*.
- **Narasi Voiceover:**
  > "Memutasikan kendaraan antar-provinsi selama ini memaksa warga membawa kendaraan dan berkas pulang ke Samsat daerah asal—menghabiskan waktu, biaya perjalanan, dan rawan percaloan. Untuk menjawab Sub-Tema *Smart Governance & Public Service*, kami membangun **SELARAS: Sentral Layanan Registrasi & Mutasi Antar Samsat**, platform digital terpadu yang memungkinkan mutasi kendaraan lintas provinsi selesai tanpa pulang kampung dengan alur terpantau, tarif transparan, dan batas waktu layanan terukur."

### Adegan 2 (00:35 – 01:15) — Transparansi PNBP PP No. 76/2020 & UU HKPD
- **Tampilan Layar:** Section `#transparansi-pnbp` di `/`.
- **Aksi Layar:** Ubah pilihan kategori kendaraan antara **Roda 2 / Roda 3 (`Rp535.000`)** dan **Roda 4 atau Lebih (`Rp925.000`)**, tunjukkan rincian alokasi Samsat Asal vs Tujuan serta tarif **BBNKB II Rp0**, lalu tunjukkan **Statistik Kepatuhan SLA Publik**.
- **Narasi Voiceover:**
  > "Di halaman utama, masyarakat dapat menghitung rincian biaya resmi PNBP secara instan di bawah 100 milidetik sesuai Peraturan Pemerintah Nomor 76 Tahun 2020—yakni Rp535.000 untuk roda dua dan Rp925.000 untuk roda empat—lengkap dengan informasi pembebasan BBNKB II sesuai UU HKPD serta ringkasan ketepatan waktu petugas secara terbuka."

### Adegan 3 (01:15 – 01:55) — Efisiensi Warga: Revisi Berkas Parsial (`MUT-2026-00138`)
- **Tampilan Layar:** Klik **Tur Demo End-to-End** (`/demo`) → pilih kartu **`MUT-2026-00138`** (**Buka Revisi di Portal Pemohon**).
- **Aksi Layar:** Tunjukkan pada halaman detail `/pemohon/pengajuan/MUT-2026-00138` bahwa **KTP** dan **STNK** berstatus **`Disetujui & Terkunci`**, sedangkan hanya **BPKB** yang perlu diunggah ulang karena catatan petugas *"Foto BPKB buram"*.
- **Narasi Voiceover:**
  > "Dari sisi pengguna, SELARAS menjaga efisiensi lewat fitur Revisi Berkas Parsial. Pada kasus `MUT-2026-00138`, berkas KTP dan STNK yang sudah disetujui langsung terkunci aman di sistem, sehingga pemohon cukup mengunggah ulang satu file BPKB yang buram tanpa mengulang proses dari awal."

### Adegan 4 (01:55 – 02:55) — Alur End-to-End Lintas 3 Kantor Samsat (`MUT-2026-00142`)
- **Tampilan Layar:** Kembali ke tab `/demo`, ikuti Langkah 2, Langkah 3, dan Langkah 4 untuk **`MUT-2026-00142`** (`L 4521 XY`, koridor `Samsat Surabaya Selatan → Samsat Sleman → Samsat Kota Yogyakarta`).
- **Aksi Layar:**
  1. Klik **Masuk Samsat Sleman** (Langkah 2 `/demo`) → masukkan nomor rangka `MH1JFZ110PK000142`, nomor mesin `JFZ1E1000142`, unggah contoh foto gesek, dan sahkan Cek Fisik Bantuan.
  2. Kembali ke `/demo`, klik **Masuk Samsat Surabaya** (Langkah 3) → tekan tombol pengesahan **Cabut Berkas & Terbitkan e-Fiskal**.
  3. Kembali ke `/demo`, klik **Masuk Samsat Yogyakarta** (Langkah 4) → terbitkan **Virtual Account Single-Billing (`Rp535.000`)**.
- **Narasi Voiceover:**
  > "Sekarang kita uji alur *end-to-end* lintas tiga instansi Samsat untuk kasus `MUT-2026-00142`. Pertama, petugas Samsat Sleman selaku Samsat Bantuan melakukan cek fisik kendaraan, menghasilkan kode integritas permanen tanpa pemilik harus pulang ke Surabaya. Kedua, petugas Samsat Surabaya Selatan langsung mengesahkan cabut berkas dan menerbitkan nomor e-Fiskal serta Surat Jalan Sementara berdurasi 30 hari. Ketiga, Samsat Kota Yogyakarta menerbitkan satu nomor Virtual Account Single-Billing terpadu untuk porsi penerimaan daerah asal dan tujuan."

### Adegan 5 (02:55 – 03:45) — PDF On-the-Fly QR SVG, Pembayaran & Finalisasi Pelat Baru
- **Tampilan Layar:** `/demo` Langkah 5 (Pemohon) → Langkah 6 (Samsat Kota Yogyakarta).
- **Aksi Layar:**
  1. Klik **Masuk sebagai Pemohon** pada `/pemohon/pengajuan/MUT-2026-00142`.
  2. Unduh dan buka pratinjau **PDF Surat Jalan Sementara** & **PDF e-Fiskal** yang memiliki **QR Code SVG** dan nomor e-Fiskal.
  3. Unggah contoh bukti bayar Virtual Account.
  4. Klik **Finalisasi di Samsat YK-01** pada `/demo`, masukkan pelat baru `AB 4521 XY` dan jadwal pengambilan, lalu selesaikan mutasi.
  5. Tunjukkan secara singkat tiket selesai pada portal pemohon (atau kasus `MUT-2026-00119`) beserta **kotak peringatan wajib penyerahan STNK, BPKB, dan TNKB fisik lama**.
- **Narasi Voiceover:**
  > "Di sisi pemohon, dokumen resmi Surat Jalan Sementara 30 hari dan e-Fiskal ber-QR SVG dapat langsung diunduh, lalu pemohon mengunggah bukti pembayaran Virtual Account. Setelah diverifikasi oleh Samsat Kota Yogyakarta dan pelat baru `AB 4521 XY` ditetapkan, pemohon memperoleh jadwal pengambilan lengkap dengan instruksi wajib menyerahkan STNK, BPKB, dan pelat nomor fisik lama demi mencegah duplikasi surat kendaraan."

### Adegan 6 (03:45 – 04:25) — Keamanan Privasi Publik, Pengawasan SLA & Audit CSV
- **Tampilan Layar:** Halaman `/verifikasi/MUT-2026-00142` (atau `/verifikasi/MUT-2026-00119`), dilanjutkan `/petugas/dashboard?tab=keluar` & `/petugas/sla-log` sebagai Samsat Surabaya Selatan.
- **Aksi Layar:**
  1. Buka `/verifikasi/MUT-2026-00142`: sorot penyamaran NIK **`3578********0002`**, kode integritas cek fisik ringkas dengan opsi kode audit penuh, serta ketiadaan tautan dokumen pribadi (KTP/STNK/BPKB disimpan di brankas privat dan diblokir bagi pihak tak berwenang).
  2. Masuk sebagai Surabaya Selatan ke Antrean Keluar untuk menunjukkan penanda merah **`Melewati Batas Waktu`** pada **`MUT-2026-00145`**, lalu buka **Log Ketepatan Waktu (`/petugas/sla-log`)** dan klik **Ekspor CSV**.
- **Narasi Voiceover:**
  > "Ketika kode QR pada dokumen dipindai oleh petugas lapangan tanpa login, halaman verifikasi publik tetap menjaga privasi warga: NIK disamarkan menjadi `3578********0002` dan seluruh berkas pribadi disimpan terisolasi di penyimpanan privat dengan kontrol akses ketat berbasis kantor. Untuk akuntabilitas birokrasi, kasus yang melewati tenggat 24 jam seperti `MUT-2026-00145` otomatis ditandai merah dan tercatat pada Log Ketepatan Waktu yang dapat diekspor ke CSV."

### Adegan 7 (04:25 – 04:40) — Penutup
- **Tampilan Layar:** Kembali ke `/` atau `/demo` menampilkan keseluruhan ringkasan sistem.
- **Narasi Voiceover:**
  > "Dengan arsitektur state machine atomik, verifikasi publik ber-QR, dan transparansi biaya terpadu, SELARAS menghadirkan birokrasi mutasi kendaraan yang cepat, akuntabel, dan bebas pungli. Terima kasih, silakan uji langsung aplikasi kami melalui panel demo 1-klik yang tersedia."

---

## 5. Daftar Persiapan Presentasi Babak Final (Jika Lolos 10 Besar)

Menuju **27 Januari 2027 (Babak Final Luring di Politeknik Negeri Semarang)**, siapkan hal berikut untuk mengejar akumulasi nilai tertinggi serta nominasi *Best Presentation*, *Best Visual Aesthetics*, dan *Best Spirit*:
1. **Verifikasi Kode Sumber Langsung (Bab D & G.6):** Siap menjelaskan mekanisme penguncian baris atomik (`DB::transaction()` + `lockForUpdate()` di `MutationWorkflowService`), kebijakan antar-kantor `MutationRequestPolicy`, isolasi file di `storage/app/private/documents`, dan generator PDF DomPDF + SVG QR tanpa ketergantungan ekstensi berat.
2. **Eksekusi Live Demo 1-Menit Cadangan:** Jika internet panggung tersendat saat presentasi luring, jalankan server cadangan lokal menggunakan `php artisan selaras:reset-demo && php artisan serve` dan navigasikan langsung lewat halaman **`/demo`**.
