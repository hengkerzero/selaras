# Product Requirements Document (PRD): SELARAS
**Sentral Layanan Registrasi & Mutasi Antar Samsat**

| Atribut Dokumen | Keterangan |
| :--- | :--- |
| **Versi Dokumen** | 2.1 (Revisi Arsitektur & Alur — Siap Eksekusi Coding Agent) |
| **Tanggal Penyusunan** | 8 Desember 2026 |
| **Target Rilis MVP** | 18 Desember 2026 pukul 23.59 WIB (Durasi 10 Hari) |
| **Ajang & Tema** | Web Application Competition Techcomfest 2027 — *Smart Governance & Public Service* (SDG 16) |
| **Tech Stack Utama** | Laravel 11/12, Blade, Tailwind CSS, Alpine.js, MySQL, `laravel/breeze`, `barryvdh/laravel-dompdf`, `simplesoftwareio/simple-qrcode` |

---

## Klarifikasi Krusial & Asumsi Dasar (Baseline MVP)

Sebelum implementasi dimulai, berikut **5 asumsi terukur** sebagai standar eksekusi MVP:

1. **Pembatalan Mandiri:** Fitur pembatalan mandiri oleh pemohon ditunda (*Won't-have* di MVP) untuk menjaga stabilitas 9 status *state machine*. Pengajuan yang tidak memenuhi syarat ditutup melalui status `rejected` oleh petugas berwenang.
2. **Notifikasi Eksternal:** Tidak menggunakan SMTP/WhatsApp Gateway produksi untuk menghindari kendala limit *free tier* dan konfigurasi *hosting*. Pemberitahuan dilakukan melalui *in-app status badge*, blok aksi kontekstual di *dashboard*, dan *timeline* `mutation_logs`.
3. **Pengajuan Ganda:** Sistem wajib memblokir pembuatan pengajuan baru apabila `plate_number` atau `chassis_no` masih tercatat pada `mutation_requests` dengan status aktif (selain `completed` dan `rejected`).
4. **Nomor Pelat Baru:** Nomor pelat baru diinput manual oleh Petugas Samsat Tujuan pada tahap finalisasi dengan validasi format standar TNKB (`^[A-Z]{1,2}\s[0-9]{1,4}\s[A-Z]{1,3}$`).
5. **Render PDF:** PDF (e-Fiskal & Surat Jalan Sementara) dirender *on-the-fly* menggunakan `barryvdh/laravel-dompdf` dari atribut permanen (*immutable*) di database (`fiscal_number`, `physical_check_hash`, `temp_permit_expires_at`) untuk menghemat penyimpanan server dan menjaga konsistensi data.

---

## 1. Ringkasan Eksekutif & Latar Belakang

### 1.1 Tujuan Utama
**SELARAS (Sentral Layanan Registrasi & Mutasi Antar Samsat)** adalah aplikasi web pelayanan publik yang mendigitalisasi alur mutasi kendaraan bermotor lintas provinsi dari tahap pengajuan awal hingga penerbitan jadwal pengambilan STNK, BPKB, dan TNKB (pelat nomor) baru. Produk ini menghilangkan keharusan pemilik kendaraan kembali ke provinsi asal untuk cek fisik dan cabut berkas, menyederhanakan pembayaran melalui **Single-Billing PNBP Terpusat**, serta menghadirkan transparansi biaya resmi dan akuntabilitas waktu layanan petugas (*Service Level Agreement* / SLA).

### 1.2 Konteks Masalah
Pemilik kendaraan perantau—seperti mahasiswa atau pekerja asal Jawa Timur yang berdomisili di DI Yogyakarta—menghadapi hambatan struktural saat harus menyesuaikan registrasi kendaraan dengan KTP domisili baru:
* **Beban Mobilitas & Biaya:** Prosedur konvensional mewajibkan fisik kendaraan dibawa kembali ke Samsat daerah asal untuk cek fisik dan cabut berkas.
* **Minimnya Transparansi & Risiko Pungli:** Pemohon kesulitan mengetahui estimasi biaya resmi di awal dan melacak posisi berkasnya, sehingga mendorong ketergantungan pada calo.
* **Inefisiensi Revisi Berkas:** Kesalahan pada satu berkas (misalnya foto BPKB buram) sering memaksa pemohon mengulang proses dari awal.

### 1.3 Fokus MVP
Pengembangan difokuskan secara disiplin pada **10 halaman web inti, 2 jenis dokumen PDF ber-QR Code, 6 tabel database, 2 peran terautentikasi (`pemohon` & `petugas_samsat` berbasis kantor) + akses publik tanpa login** dengan simulasi internal yang utuh.

---

## 2. Target Pengguna & User Stories

### 2.1 Profil Persona & Model Peran
1. **Pemohon (`role: pemohon`):** Pemilik kendaraan berpelat luar provinsi yang mengajukan mutasi pindah domisili atau mutasi sekaligus balik nama (*mobile-first*).
2. **Petugas Samsat (`role: petugas_samsat`):** Pegawai kantor Samsat yang terikat pada satu `samsat_office_id`. Sesuai realita kelembagaan, setiap kantor Samsat dapat menjalankan 3 fungsi secara bersamaan berdasarkan posisi berkas:
   * **Fungsi Mutasi Keluar (Asal):** Memproses pengajuan dengan `origin_office_id == user.samsat_office_id`.
   * **Fungsi Cek Fisik Bantuan:** Memproses pengajuan dengan `helper_office_id == user.samsat_office_id`.
   * **Fungsi Mutasi Masuk (Tujuan):** Memproses pengajuan dengan `dest_office_id == user.samsat_office_id`.
3. **Pengguna Publik (Tanpa Login):** Petugas lapangan (Polantas) atau masyarakat umum yang memindai QR Code pada Surat Jalan Sementara / e-Fiskal untuk memverifikasi keabsahan proses mutasi.

### 2.2 Daftar User Stories

| ID | Peran | User Story |
| :--- | :--- | :--- |
| **US-01** | Pengguna Publik | Sebagai pengguna publik, saya ingin menghitung estimasi biaya resmi PNBP berdasarkan jenis kendaraan di halaman depan, sehingga saya mengetahui rincian biaya legal sebelum mengajukan mutasi. |
| **US-02** | Pengguna Publik | Sebagai petugas lapangan (Polantas), saya ingin memindai QR Code atau memasukkan kode *tracking* tanpa login, sehingga saya dapat memverifikasi keabsahan Surat Jalan Sementara dan e-Fiskal secara cepat di jalan. |
| **US-03** | Penguji / Juri | Sebagai penguji sistem, saya ingin masuk ke akun Pemohon dan 3 akun Petugas Samsat berbeda kantor melalui tombol *Quick Login Demo*, sehingga saya dapat menguji seluruh alur lintas instansi tanpa mengetik kredensial manual. |
| **US-04** | Pemohon | Sebagai pemohon, saya ingin mendaftar akun menggunakan NIK 16 digit dan mengajukan mutasi pindah domisili atau balik nama secara daring, sehingga saya tidak perlu mengantre fisik sejak tahap awal. |
| **US-05** | Pemohon | Sebagai pemohon, saya ingin memilih Samsat terdekat di kota domisili saat ini (termasuk Samsat yang sama dengan Samsat Tujuan) sebagai Samsat Bantuan, sehingga saya tidak perlu membawa kendaraan pulang ke provinsi asal. |
| **US-06** | Pemohon | Sebagai pemohon, saya ingin mengunggah ulang hanya satu dokumen yang ditolak petugas sementara dokumen yang sah tetap terkunci, sehingga saya tidak perlu mengulang pengajuan dari awal. |
| **US-07** | Pemohon | Sebagai pemohon, saya ingin memantau progres berkas layaknya resi pengiriman lengkap dengan sisa waktu SLA petugas, sehingga saya tahu posisi berkas dan estimasi penyelesaiannya. |
| **US-08** | Pemohon | Sebagai pemohon, saya ingin mengunduh Surat Jalan Sementara Digital (berlaku 30 hari) dan e-Fiskal ber-QR Code dalam format PDF, sehingga saya tetap legal berkendara selama proses mutasi berlangsung. |
| **US-09** | Pemohon | Sebagai pemohon, saya ingin membayar seluruh PNBP cukup 1 kali melalui Virtual Account Single-Billing dan mengunggah bukti bayar, sehingga proses pencetakan STNK dan pelat baru segera diproses. |
| **US-10** | Petugas Samsat (Tab Cek Fisik Bantuan) | Sebagai petugas Samsat, saya ingin melihat antrean kendaraan yang dijadwalkan cek fisik di kantor saya, menginput hasil pembacaan nomor rangka/mesin, dan mengunggah foto gesek fisik, sehingga hasil verifikasi terenkripsi terkirim otomatis ke Samsat Asal. |
| **US-11** | Petugas Samsat (Tab Mutasi Keluar) | Sebagai petugas Samsat Asal, saya ingin memeriksa tiap berkas unggahan secara terpisah (setujui atau tolak dengan catatan spesifik), sehingga pemohon langsung tahu bagian mana yang harus diperbaiki. |
| **US-12** | Petugas Samsat (Tab Mutasi Keluar) | Sebagai petugas Samsat Asal, saya ingin memvalidasi hasil Cek Fisik Bantuan ber-hash `SHA-256` dan menerbitkan e-Fiskal digital, sehingga pencabutan berkas selesai tanpa interaksi fisik pemohon. |
| **US-13** | Petugas Samsat (Tab Mutasi Masuk) | Sebagai petugas Samsat Tujuan, saya ingin menerima transfer berkas digital dari Samsat Asal dan menerbitkan nomor Virtual Account Single-Billing PNBP (lengkap dengan rincian alokasi kas Asal & Tujuan), sehingga pemohon dapat melunasi biaya resmi dalam satu transaksi. |
| **US-14** | Petugas Samsat (Tab Mutasi Masuk) | Sebagai petugas Samsat Tujuan, saya ingin memverifikasi bukti bayar PNBP, menginput nomor pelat baru, dan menetapkan jadwal pengambilan dokumen baru beserta syarat penyerahan STNK, BPKB, dan TNKB fisik lama. |
| **US-15** | Petugas Samsat | Sebagai petugas Samsat, saya ingin melihat indikator peringatan apabila antrean melewati batas SLA serta mengakses log kinerja SLA kantor, sehingga pelayanan tetap akuntabel dan tepat waktu. |

---

## 3. Functional Requirements (Spesifikasi Fitur)

Prioritas menggunakan metode **MoSCoW**: **M** (*Must-have*), **S** (*Should-have*), **C** (*Could-have*), **W** (*Won't-have* di MVP).

### Modul 1: Autentikasi, RBAC Berbasis Kantor & Mode Demo Juri (`FR-01`)

| Kode | Spesifikasi Fitur | Prioritas |
| :--- | :--- | :---: |
| **FR-01.1** | Registrasi khusus peran `pemohon` (Nama lengkap, NIK 16 digit unik, No. HP, Email unik, Password minimal 8 karakter) menggunakan `laravel/breeze`. | **M** |
| **FR-01.2** | Login standar berbasis `email` dan `password` dengan pengalihan ke halaman selamat datang terpadu (`/welcome`), yang menampilkan ringkasan serta CTA langsung ke portal peran (`pemohon` -> `/pemohon/dashboard`; `petugas_samsat` -> `/petugas/dashboard`) sesuai ADR-007. | **M** |
| **FR-01.3** | Middleware RBAC + *Office Scoping* memastikan `petugas_samsat` hanya dapat melihat dan mengeksekusi aksi pada pengajuan di mana `samsat_office_id` miliknya cocok dengan tahap aktif (`origin_office_id` pada tahap asal, `helper_office_id` pada tahap cek fisik, `dest_office_id` pada tahap tujuan). | **M** |
| **FR-01.4** | Dashboard `/petugas/dashboard` menyediakan **3 Tab Antrean Dinamis**: (1) *Mutasi Keluar*, (2) *Cek Fisik Bantuan*, dan (3) *Mutasi Masuk*, lengkap dengan lencana jumlah antrean aktif di tiap tab. | **M** |
| **FR-01.5** | Panel **Quick Login Demo (1-Klik)** pada halaman `/login` berisi 4 tombol masuk otomatis untuk akun *seeder*: *Pemohon*, *Petugas Samsat Surabaya Selatan*, *Petugas Samsat Sleman*, dan *Petugas Samsat Kota Yogyakarta*. | **S** |

**Acceptance Criteria (`FR-01`):**
* **Given** pengguna belum login dan membuka `/login`, **When** pengguna mengklik tombol demo "Petugas Samsat Sleman", **Then** sesi autentikasi aktif sebagai `petugas.sleman@demo.id` (`role: petugas_samsat`, `samsat_office_id` Samsat Sleman), diarahkan ke `/welcome` dengan ringkasan kantor Samsat Sleman dan tombol menuju `/petugas/dashboard`.
* **Given** pengguna login sebagai Petugas Samsat Surabaya Selatan, **When** pengguna mencoba mengakses URL `/petugas/pengajuan/{code}` milik koridor Malang -> Jogja (yang tidak melibatkan Surabaya Selatan di `origin`, `helper`, maupun `dest`), **Then** sistem menolak akses dengan HTTP status `403 Forbidden`.

---

### Modul 2: Landing Page & Kalkulator Transparansi PNBP (`FR-02`)

| Kode | Spesifikasi Fitur | Prioritas |
| :--- | :--- | :---: |
| **FR-02.1** | *Landing page* (`/`) menampilkan alur 4 langkah mutasi, kolom pencarian cepat kode *tracking*, dan ringkasan statistik kepatuhan SLA publik. | **M** |
| **FR-02.2** | Kalkulator PNBP interaktif (Alpine.js tanpa *reload*) menghitung biaya tetap resmi sesuai **PP No. 76 Tahun 2020** dan pembebasan BBNKB II sesuai **UU No. 1 Tahun 2022 (UU HKPD)**, serta menampilkan rincian alokasi *Single-Billing* (Kas Samsat Asal vs Kas Samsat Tujuan). | **M** |
| **FR-02.3** | Penafian transparan (*disclaimer*) mengenai biaya variabel di luar PNBP tetap (PKB/opsen PKB daerah tujuan, SWDKLLJ, dan denda tunggakan). | **M** |

**Tabel Acuan Tarif Wajib (Kalkulator & Backend):**

| Komponen Biaya | Alokasi Kas | Roda 2 / Roda 3 (`roda_2_3`) | Roda 4+ (`roda_4_plus`) |
| :--- | :--- | ---: | ---: |
| Penerbitan Surat Mutasi Keluar | Samsat Asal | Rp150.000 | Rp250.000 |
| Penerbitan STNK Baru | Samsat Tujuan | Rp100.000 | Rp200.000 |
| Penerbitan TNKB (Pelat Nomor / Pasang) | Samsat Tujuan | Rp60.000 | Rp100.000 |
| Penerbitan BPKB Baru / Ganti Kepemilikan | Samsat Tujuan | Rp225.000 | Rp375.000 |
| BBNKB Kendaraan Bekas (Penyerahan II — UU HKPD) | Daerah Tujuan | Rp0 | Rp0 |
| **Total PNBP Tetap — Single-Billing (`pnbp_total`)** | **Terpadu** | **Rp535.000** | **Rp925.000** |

**Acceptance Criteria (`FR-02`):**
* **Given** pengunjung membuka `/`, **When** pengunjung memilih kategori "Roda 4 atau Lebih" dan jenis "Mutasi + Balik Nama", **Then** kalkulator memperbarui rincian secara *real-time* dalam < 100 ms dengan total `Rp925.000` (Alokasi Asal Rp250.000 + Alokasi Tujuan Rp675.000), menampilkan BBNKB II `Rp0`, dan memunculkan info syarat tambahan "Kuitansi Jual Beli Bermeterai".

---

### Modul 3: Pengajuan Mutasi & Private Storage (`FR-03`)

| Kode | Spesifikasi Fitur | Prioritas |
| :--- | :--- | :---: |
| **FR-03.1** | Formulir *multi-step* (3 langkah) pada `/pemohon/pengajuan/baru`: (1) Jenis layanan (`pindah_domisili` / `balik_nama`) & data kendaraan, (2) Pemilihan Samsat Asal, Samsat Bantuan, Samsat Tujuan + estimasi PNBP, (3) Unggah dokumen wajib. | **M** |
| **FR-03.2** | Validasi rute Samsat: `origin_office_id` wajib berbeda dengan `dest_office_id`. Pemilihan `helper_office_id` **diperbolehkan sama** dengan `dest_office_id` (misal: pindah ke Sleman dan cek fisik langsung di Samsat Sleman). | **M** |
| **FR-03.3** | Validasi dokumen wajib: `ktp`, `stnk`, `bpkb` untuk semua jenis mutasi; ditambah `kuitansi` apabila `mutation_type = balik_nama`. Format hanya `jpg, jpeg, png, pdf` dengan ukuran maksimal <= 2 MB per berkas. | **M** |
| **FR-03.4** | Penyimpanan berkas wajib masuk ke *private disk* (`storage/app/private/documents`) dan disajikan hanya melalui *authorized controller route* `/dokumen/{id}/lihat`. | **M** |
| **FR-03.5** | Pembuatan kode *tracking* unik otomatis berformat `MUT-YYYY-XXXXX`, penetapan status awal `pending_doc_check`, `sla_deadline = now() + 24 jam`, serta pencatatan baris pertama `mutation_logs`. | **M** |

**Acceptance Criteria (`FR-03`):**
* **Given** pemohon mengisi formulir pengajuan baru dengan `origin_office_id` sama dengan `dest_office_id`, **When** pemohon menekan tombol Kirim, **Then** sistem menggagalkan penyimpanan dan menampilkan pesan validasi *"Samsat Asal dan Samsat Tujuan harus berbeda"*.
* **Given** pemohon memilih `origin = Surabaya Selatan`, `helper = Sleman`, dan `dest = Sleman`, **When** seluruh data dan dokumen valid, **Then** pengajuan tetap diterima dan disimpan tanpa error validasi.

---

### Modul 4: Pemeriksaan Berkas Awal & Revisi Dokumen Parsial (`FR-04`)

| Kode | Spesifikasi Fitur | Prioritas |
| :--- | :--- | :---: |
| **FR-04.1** | Petugas Samsat Asal (Tab *Mutasi Keluar*) melihat antrean `pending_doc_check` kantornya dan melakukan penilaian per dokumen (`approved` atau `rejected` dengan `review_notes` wajib jika ditolak). | **M** |
| **FR-04.2** | Jika minimal 1 dokumen berstatus `rejected`, status berpindah ke `revision_needed` dan `sla_deadline` dijeda (`null`). Jika seluruh dokumen `approved`, status berpindah ke `awaiting_helper_check` dengan `sla_deadline = null` (SLA petugas dijeda karena menunggu kedatangan fisik pemohon) dan UI menampilkan informasi *"Batas Kedatangan Cek Fisik Pemohon: 7 hari sejak persetujuan berkas"*. | **M** |
| **FR-04.3** | Pada status `revision_needed`, portal pemohon mengunci dokumen yang `approved` (lencana hijau) dan hanya membuka form unggah ulang bagi dokumen berstatus `rejected`. Setelah semua dokumen ditolak diunggah ulang, status otomatis kembali ke `pending_doc_check` dengan `sla_deadline` baru (+24 jam). | **M** |

**Acceptance Criteria (`FR-04`):**
* **Given** pengajuan berstatus `pending_doc_check` memiliki 3 dokumen (`ktp`, `stnk`, `bpkb`), **When** Petugas Samsat Asal menyetujui `ktp` & `stnk` lalu menolak `bpkb` dengan catatan *"Foto BPKB buram"*, **Then** status menjadi `revision_needed`, `ktp` & `stnk` terkunci `approved`, dan hanya `bpkb` yang menampilkan tombol "Unggah Ulang" pada portal pemohon.
* **Given** seluruh dokumen disetujui, **When** status berpindah ke `awaiting_helper_check`, **Then** `sla_deadline` bernilai `null` sehingga Petugas Samsat Bantuan tidak dikenai penalti `SLA Overdue` selama pemohon belum membawa kendaraan ke kantor.

---

### Modul 5: Cek Fisik Bantuan Digital & Hash Integritas (`FR-05`)

| Kode | Spesifikasi Fitur | Prioritas |
| :--- | :--- | :---: |
| **FR-05.1** | Pengajuan berstatus `awaiting_helper_check` tampil pada Tab *Cek Fisik Bantuan* milik `petugas_samsat` yang `samsat_office_id`-nya cocok dengan `helper_office_id`. | **M** |
| **FR-05.2** | Petugas Samsat Bantuan menginput ulang Nomor Rangka dan Nomor Mesin hasil pembacaan lapangan serta mengunggah foto bukti gesek fisik (`doc_type = cek_fisik`). | **M** |
| **FR-05.3** | Sistem membandingkan input lapangan secara *case-insensitive* dan tanpa spasi terhadap `vehicles.chassis_no` dan `vehicles.engine_no`. Jika cocok 100%, sistem menghasilkan `physical_check_hash = hash('sha256', tracking_code . '|' . chassis_no . '|' . engine_no . '|' . timestamp)`, memindahkan status ke `origin_clearance`, dan mengaktifkan kembali `sla_deadline = now() + 24 jam` untuk Samsat Asal. | **M** |
| **FR-05.4** | Jika nomor rangka/mesin tidak cocok, sistem menampilkan peringatan ketidakcocokan dan menyediakan tombol aksi tolak permanen (`rejected`) dengan alasan wajib (`rejection_reason`). | **M** |

**Acceptance Criteria (`FR-05`):**
* **Given** Petugas Samsat Bantuan membuka pengajuan `awaiting_helper_check`, **When** petugas menginput Nomor Rangka dan Nomor Mesin yang identik dengan data BPKB serta mengunggah foto gesek valid, **Then** sistem menyimpan `physical_check_hash` sepanjang 64 karakter heksadesimal, mengubah status menjadi `origin_clearance`, dan pengajuan langsung muncul di Tab *Mutasi Keluar* milik Samsat Asal.

---

### Modul 6: Cabut Berkas (e-Fiskal), Surat Jalan Sementara & Single-Billing (`FR-06`)

| Kode | Spesifikasi Fitur | Prioritas |
| :--- | :--- | :---: |
| **FR-06.1** | Pada status `origin_clearance`, Petugas Samsat Asal (Tab *Mutasi Keluar*) memverifikasi `physical_check_hash` serta foto gesek fisik, lalu mengesahkan cabut berkas. Sistem menerbitkan `fiscal_number` (format: `FISK/{OFFICE_CODE}/YYYY/MM/XXXXX`), menetapkan `temp_permit_expires_at = today() + 30 hari`, dan mengubah status menjadi `dest_registration` (`sla_deadline = now() + 24 jam`). | **M** |
| **FR-06.2** | Generator PDF + QR Code (`barryvdh/laravel-dompdf` & `simplesoftwareio/simple-qrcode`) menghasilkan **Surat Jalan Sementara Digital** dan **e-Fiskal Digital** yang dapat diunduh mulai status `dest_registration` hingga `completed`. QR Code mengarah ke URL `/verifikasi/{tracking_code}`. | **M** |
| **FR-06.3** | Pada status `dest_registration`, Petugas Samsat Tujuan (Tab *Mutasi Masuk*) memverifikasi berkas masuk digital dan menerbitkan kode **Virtual Account Single-Billing PNBP** (`virtual_account_no`, format: `8810 YYYY XXXXX`) beserta rincian pembagian alokasi kas Samsat Asal dan Samsat Tujuan, lalu memindahkan status ke `awaiting_payment` (`sla_deadline = null`). | **M** |

**Acceptance Criteria (`FR-06`):**
* **Given** pengajuan berstatus `origin_clearance`, **When** Petugas Samsat Asal mengklik "Sahkan Cabut Berkas & Terbitkan e-Fiskal", **Then** `fiscal_number` dan `temp_permit_expires_at` (+30 hari) terisi di database, status menjadi `dest_registration`, dan pemohon langsung dapat mengunduh PDF Surat Jalan Sementara serta e-Fiskal lengkap dengan QR Code aktif.

---

### Modul 7: Pembayaran VA, Finalisasi, Penyerahan Dokumen Lama & Verifikasi Publik (`FR-07`)

| Kode | Spesifikasi Fitur | Prioritas |
| :--- | :--- | :---: |
| **FR-07.1** | Pada status `awaiting_payment`, pemohon melihat nomor VA Single-Billing, rincian alokasi PNBP Asal + Tujuan, dan total `pnbp_total`, lalu mengunggah bukti bayar simulasi (`doc_type = bukti_bayar`), yang mengubah status menjadi `payment_verification` (`sla_deadline = now() + 12 jam`). | **M** |
| **FR-07.2** | Pada status `payment_verification`, Petugas Samsat Tujuan (Tab *Mutasi Masuk*) memvalidasi bukti bayar, mengisi `vehicles.new_plate_number` dan `pickup_schedule`, lalu menyelesaikan mutasi (`completed`). Halaman detail `completed` dan jadwal pengambilan wajib menampilkan instruksi tegas: **"Wajib membawa & menyerahkan STNK, BPKB, dan TNKB (pelat nomor) fisik lama untuk penarikan/pemusnahan saat mengambil dokumen baru di Samsat Tujuan."** | **M** |
| **FR-07.3** | Pemantauan SLA: jika `sla_deadline != null` dan `now() > sla_deadline` saat status berada di antrean petugas (`pending_doc_check`, `origin_clearance`, `dest_registration`, `payment_verification`), UI menampilkan lencana merah `SLA Overdue` dan mencatat `is_sla_overdue = true` pada `mutation_logs` saat petugas akhirnya memproses berkas tersebut. | **M** |
| **FR-07.4** | Halaman Log Transparansi & Kinerja SLA (`/petugas/sla-log`) menampilkan persentase kepatuhan *On-Time* vs *Overdue* untuk kantor petugas terkait. | **S** |
| **FR-07.5** | Halaman Verifikasi Publik (`/verifikasi/{tracking_code}`) dapat diakses tanpa login, menampilkan status terkini, keabsahan Surat Jalan & e-Fiskal, `physical_check_hash`, rute Samsat, serta *timeline* progres, dengan menyamarkan NIK (`3578********0002`) dan menyembunyikan seluruh tautan berkas privat. | **M** |
| **FR-07.6** | Fitur filter & pencarian cepat berdasarkan kode *tracking*, nomor polisi, atau nama pemohon pada `/petugas/dashboard`. | **S** |
| **FR-07.7** | Tombol ekspor laporan rekap SLA bulanan ke format CSV/Excel bagi petugas. | **C** |
| **FR-07.8** | Integrasi pembayaran *real-time* Virtual Account perbankan & penarikan data NJKB/PKB otomatis. | **W** |

**Acceptance Criteria (`FR-07`):**
* **Given** pengguna publik membuka `/verifikasi/MUT-2026-00119` tanpa login, **When** halaman selesai dimuat, **Then** halaman menampilkan status `Mutasi Selesai`, nomor e-Fiskal, `physical_check_hash`, NIK tersamar (`3578********0002`), dan tidak ada satu pun URL gambar KTP/STNK/BPKB dalam respons HTML.
* **Given** sebuah pengajuan di antrean `pending_doc_check` memiliki `sla_deadline` 2 jam yang lalu, **When** Petugas Samsat Asal membuka `/petugas/dashboard` dan memprosesnya, **Then** antrean tampil dengan penanda merah `SLA Overdue` dan baris log hasil pemrosesan tersimpan dengan `is_sla_overdue = true`.

---

## 4. User Flow & Edge Cases

### 4.1 Happy Path (Alur Utama End-to-End)

1. **Pra-Pengajuan (Publik):** Pemohon membuka `/`, mencoba Kalkulator PNBP untuk motor (`Rp535.000` dengan rincian alokasi Asal Rp150.000 & Tujuan Rp385.000), lalu mendaftar di `/register` atau login di `/login`.
2. **Pengajuan (Pemohon -> `pending_doc_check`):** Pemohon mengisi data motor pelat `L 4521 XY`, memilih Asal: Samsat Surabaya Selatan, Bantuan: Samsat Sleman, Tujuan: Samsat Kota Yogyakarta, dan mengunggah KTP, STNK, BPKB. Sistem membuat kode `MUT-2026-00142` (SLA petugas 24 jam).
3. **Verifikasi Berkas Awal (Petugas Samsat Surabaya Selatan — Tab Mutasi Keluar -> `awaiting_helper_check`):** Petugas memeriksa dokumen di *private viewer* dan menyetujui seluruh berkas. Status berpindah ke `awaiting_helper_check` (`sla_deadline = null`, menunggu pemohon datang cek fisik).
4. **Cek Fisik Bantuan (Petugas Samsat Sleman — Tab Cek Fisik Bantuan -> `origin_clearance`):** Pemohon membawa motor ke Samsat Sleman. Petugas menginput nomor rangka & mesin serta mengunggah foto gesek fisik. Sistem memverifikasi kecocokan 100%, menghasilkan `SHA-256`, dan meneruskan ke Samsat Asal (SLA petugas 24 jam).
5. **Cabut Berkas & e-Fiskal (Petugas Samsat Surabaya Selatan — Tab Mutasi Keluar -> `dest_registration`):** Petugas mengesahkan cabut berkas. Sistem menerbitkan `fiscal_number`, masa berlaku Surat Jalan 30 hari, PDF + QR Code, dan meneruskan berkas digital ke Samsat Kota Yogyakarta (SLA petugas 24 jam).
6. **Penerimaan & Tagihan Single-Billing VA (Petugas Samsat Kota Yogyakarta — Tab Mutasi Masuk -> `awaiting_payment`):** Petugas memverifikasi berkas masuk dan menerbitkan nomor VA `8810 2026 00142` sebesar `Rp535.000`.
7. **Simulasi Pembayaran (Pemohon -> `payment_verification`):** Pemohon menyalin nomor VA, melakukan simulasi pembayaran tunggal, dan mengunggah struk bayar (SLA petugas 12 jam).
8. **Finalisasi & Instruksi Penukaran Fisik (Petugas Samsat Kota Yogyakarta — Tab Mutasi Masuk -> `completed`):** Petugas memvalidasi bukti bayar, menginput pelat baru `AB 4821 XY` dan jadwal pengambilan fisik. Pemohon menerima tiket jadwal pengambilan lengkap dengan syarat wajib menyerahkan STNK, BPKB, dan TNKB fisik lama.
9. **Verifikasi Lapangan (Publik):** Petugas Polantas memindai QR Code pada Surat Jalan Sementara / e-Fiskal dan langsung melihat status sah di `/verifikasi/MUT-2026-00142`.

### 4.2 Matriks Edge Cases & Error States

| Skenario Kegagalan / Edge Case | Kondisi Pemicu | Respons Sistem & Fallback yang Diharapkan |
| :--- | :--- | :--- |
| **Input Berkas Tidak Valid** | Pemohon mengunggah file `.exe`, `.zip`, atau file berukuran > 2 MB. | Validasi sisi klien (Alpine.js) & server (Laravel FormRequest) menolak berkas, mempertahankan isian teks form sebelumnya (`old()`), dan menampilkan pesan spesifik per kolom file. |
| **Duplikasi Pengajuan Aktif** | Nomor polisi atau nomor rangka sudah ada pada pengajuan berstatus selain `completed` / `rejected`. | Server mengembalikan error validasi: *"Kendaraan ini masih memiliki proses mutasi aktif dengan kode {tracking_code}"* disertai tautan ke detail pengajuan terkait. |
| **Koneksi Terputus / Timeout Upload** | Jaringan pengguna putus saat mengirim form unggah berkas. | Transaksi database dibungkus `DB::transaction()`; tidak ada *orphan record* yang tersimpan. File yang terlanjur terunggah dihapus jika transaksi DB gagal, dan pengguna melihat banner error untuk mencoba kirim ulang. |
| **Ketidakcocokan Cek Fisik** | Nomor rangka/mesin yang diinput petugas Samsat Bantuan tidak sama dengan data BPKB. | Sistem memblokir tombol "Validasi & Kirim ke Asal", menampilkan peringatan visual merah, dan hanya mengizinkan koreksi ketik atau tombol "Tolak Permanen (`rejected`)" dengan alasan wajib. |
| **Race Condition / Aksi Ganda Petugas** | Dua petugas di kantor yang sama membuka berkas yang sama dan menekan tombol aksi bersamaan. | Controller memeriksa prasyarat status terkini menggunakan *database transaction* (`lockForUpdate()`). Permintaan kedua ditolak aman dengan *toast* informasi *"Berkas ini baru saja diproses oleh petugas lain"*. |
| **Percobaan Akses Tidak Sah (IDOR)** | Pemohon A menebak URL milik Pemohon B; atau Petugas kantor X mencoba mengeksekusi aksi tahap milik kantor Y. | Laravel Policy memeriksa kepemilikan / kecocokan `samsat_office_id` pada tahap aktif dan mengembalikan `403 Forbidden` tanpa membocorkan eksistensi data. |
| **Kode Tracking Tidak Ditemukan** | Pengguna publik memasukkan kode salah/typo pada `/verifikasi/{code}`. | Menampilkan halaman *Not Found State* yang ramah beserta form pencarian ulang dan contoh format kode (`MUT-2026-XXXXX`). |
| **Kegagalan Render PDF / QR** | Memori PHP habis atau ekstensi gambar kurang saat generate PDF DomPDF. | Gunakan QR Code berbasis SVG (`QrCode::format('svg')` yang di-embed sebagai *base64 data URI* agar tidak bergantung pada `imagick`). Jika terjadi *exception*, catat di `storage/logs/laravel.log` dan tampilkan pesan *fallback*. |
| **Empty States (Data Kosong)** | Pemohon baru belum memiliki pengajuan, atau salah satu tab antrean kantor Samsat sedang 0 berkas. | Tampilkan ilustrasi ikon bersih, penjelasan informatif, dan tombol CTA kontekstual. |

---

## 5. Non-Functional Requirements (NFR)

### 5.1 Performa
* **Halaman Verifikasi Publik (`/verifikasi/{code}`):** Waktu muat penuh (*LCP*) < 2 detik pada koneksi 4G standar.
* **Halaman Dashboard & Antrean:** Waktu respons server (*TTFB*) < 500 ms; seluruh query Eloquent wajib menggunakan *eager loading* (`with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])`) untuk mencegah *N+1 query*.
* **Generasi Dokumen PDF:** Waktu render e-Fiskal & Surat Jalan Sementara < 3 detik per permintaan.

### 5.2 Keamanan Data
* **Isolasi Berkas Privat:** Seluruh dokumen sensitif disimpan di `storage/app/private/documents` (di luar direktori `public/`) dan disajikan via `response()->file()` setelah verifikasi Laravel Policy.
* **Validasi MIME Nyata:** Aturan `mimes:jpg,jpeg,png,pdf|max:2048` berbasis pemeriksaan konten file.
* **Perlindungan Aplikasi Web:** Proteksi CSRF aktif, *escaping* otomatis Blade `{{ }}` untuk XSS, *prepared statements* Eloquent untuk SQL Injection, dan *hashing* kata sandi Bcrypt/Argon2.
* **Rate Limiting:** Endpoint publik `/verifikasi/{code}` dan `/login` dibatasi maksimal 30 permintaan per menit per IP (`throttle:30,1`).
* **Masking Data Publik:** NIK disamarkan menjadi 4 digit awal dan 4 digit akhir (`3578********0002`); nomor telepon dan alamat tidak pernah terekspos ke publik.

### 5.3 Skalabilitas & Maintainability
* Transisi status dikelola terpusat melalui PHP Backed Enum (`App\Enums\MutationStatus`) dan Service Class (`MutationWorkflowService`).
* Seluruh kolom pencarian kunci (`tracking_code`, `status`, `origin_office_id`, `helper_office_id`, `dest_office_id`, `plate_number`) wajib diberi indeks database.
* Arsitektur menggunakan pola *Interface/Adapter* untuk validasi data kendaraan dan pembayaran agar mudah disambungkan ke API nyata Korlantas/ERI, Dukcapil, dan perbankan pasca-MVP.

### 5.4 Aksesibilitas & UI/UX
* Kontras warna teks memenuhi standar **WCAG 2.1 Level AA** (rasio minimal 4.5:1).
* Seluruh elemen input memiliki `<label>` eksplisit, fokus keyboard terlihat jelas (`focus:ring-2`), dan umpan balik aksi memakai komponen *toast notification* (tanpa `alert()` bawaan browser).
* Responsif penuh mulai lebar layar `360px` (*mobile-friendly*) hingga `1440px+` (*desktop-optimized*).

---

## 6. Metrik Keberhasilan & Tracking Analytics

### 6.1 Target KPI Utama
* **Stabilitas Alur (*End-to-End Completion*):** 100% skenario lintas pemohon dan 3 kantor Samsat berjalan sukses tanpa galat HTTP `500`.
* **Efisiensi Mobilitas:** 0 perjalanan pulang ke provinsi asal yang dibutuhkan pemohon untuk cek fisik dan cabut berkas.
* **Kepatuhan SLA Petugas:** >= 90% transisi tahap petugas diselesaikan sebelum `sla_deadline`.
* **Kecepatan Verifikasi Publik:** < 2 detik dari akses URL QR Code hingga status keabsahan tampil.
* **Transparansi Biaya:** 100% pemohon melihat rincian PNBP resmi dan alokasi Single-Billing sebelum mengirim pengajuan.

### 6.2 Rencana Event Tracking Analytics
Seluruh *business event* dicatat terstruktur pada tabel `mutation_logs` dan *application audit log*:

| Nama Event | Pemicu (*Trigger*) | Properti Kunci (*Payload*) | Tujuan Pengukuran |
| :--- | :--- | :--- | :--- |
| `pnbp_calculator_used` | Pengguna mengubah kategori kendaraan / jenis mutasi di kalkulator `/` | `vehicle_category`, `mutation_type`, `estimated_total` | Mengukur keterlibatan pra-pengajuan & transparansi biaya. |
| `mutation_submitted` | Pemohon berhasil mengirim pengajuan baru | `tracking_code`, `origin_id`, `helper_id`, `dest_id`, `mutation_type`, `pnbp_total` | Mengukur volume permintaan & koridor provinsi terpadat. |
| `partial_revision_requested` | Petugas Samsat Asal menolak >= 1 dokumen | `tracking_code`, `rejected_doc_types[]`, `office_id` | Mengidentifikasi jenis dokumen yang paling sering bermasalah. |
| `partial_revision_resolved` | Pemohon mengunggah ulang dokumen yang ditolak | `tracking_code`, `hours_to_resolve` | Mengukur efektivitas fitur revisi parsial. |
| `physical_check_verified` | Petugas Samsat Bantuan mengirim hasil cek fisik | `tracking_code`, `helper_office_id`, `match_result` | Mengukur tingkat adopsi Cek Fisik Bantuan. |
| `efiskal_issued` | Petugas Samsat Asal menerbitkan e-Fiskal | `tracking_code`, `fiscal_number`, `origin_office_id`, `is_sla_overdue` | Mengukur kecepatan proses cabut berkas digital & kepatuhan SLA. |
| `document_pdf_downloaded` | Pemohon/petugas mengunduh PDF Surat Jalan atau e-Fiskal | `tracking_code`, `doc_kind` (`surat_jalan` / `efiskal`), `actor_role` | Mengukur pemanfaatan dokumen digital. |
| `public_qr_verified` | Pengguna publik mengakses `/verifikasi/{code}` | `tracking_code`, `status_at_check`, `response_time_ms` | Mengukur reliabilitas & kecepatan verifikasi lapangan. |
| `mutation_completed` | Petugas Samsat Tujuan menerbitkan pelat baru & jadwal ambil | `tracking_code`, `total_lead_time_hours`, `overdue_steps_count` | Mengukur total waktu penyelesaian *end-to-end*. |

---

## 7. Out of Scope & Open Questions

### 7.1 Out of Scope (Ditunda Pasca-MVP)
* **Integrasi Produksi Instansi Pemerintah:** Koneksi API langsung ke server Dukcapil (verifikasi e-KTP), ERI Korlantas Polri (cek status blokir ETLE/ranmor), dan Bapenda Provinsi.
* **Payment Gateway Perbankan Nyata:** Pembuatan Virtual Account *real-time* (Snap BI / Bank Daerah) dan *webhook* pelunasan otomatis.
* **Kalkulasi Pajak Daerah Variabel:** Perhitungan otomatis PKB, pajak progresif, opsen PKB berdasarkan tabel NJKB tahunan per provinsi, serta denda keterlambatan.
* **Layanan Samsat Non-Mutasi:** Pengesahan STNK tahunan, penerbitan STNK/BPKB hilang, blokir jual kendaraan, dan layanan SIM.
* **Notifikasi Eksternal & Aplikasi Native:** Pengiriman pesan WhatsApp/SMS/Email otomatis serta aplikasi Android/iOS *native*.
* **Pembatalan Mandiri oleh Pemohon:** Alur *cancel* dan pengembalian berkas apabila pemohon batal pindah domisili.

### 7.2 Open Questions untuk Stakeholder (Tahap Pilot / Pasca-Kompetisi)
1. **Regulasi Hukum Dokumen Elektronik:** Apakah format tanda tangan elektronik pada e-Fiskal dan Surat Jalan Sementara wajib terintegrasi dengan sertifikat BSrE (Balai Sertifikasi Elektronik) BSSN sebelum uji coba publik?
2. **Standarisasi SLA Antar-Provinsi:** Apakah target SLA standar (24 jam berkas, 24 jam e-Fiskal, 24 jam registrasi tujuan, 12 jam verifikasi bayar) perlu dibedakan berdasarkan hari kerja/libur nasional atau volume kendaraan masing-masing provinsi?
3. **Skema Rekonsiliasi Single-Billing PNBP:** Bagaimana mekanisme *settlement* harian antara rekening penampungan PNBP terpusat dengan kas Polda/Samsat Asal dan Samsat Tujuan pada implementasi produksi?
4. **Kebijakan Retensi Data Pribadi:** Berapa lama foto KTP, STNK, BPKB, dan kuitansi di *private storage* harus diarsipkan sebelum dihapus otomatis (*auto-purge*) sesuai Undang-Undang Perlindungan Data Pribadi (UU PDP)?

---

## 8. High-Level Data Model & Kebutuhan Integrasi API

### 8.1 High-Level Data Model (6 Entitas Inti)

**Relasi Antar-Entitas:**
* `samsat_offices` 1 : N `users` (khusus `role = petugas_samsat`)
* `users` 1 : N `vehicles`
* `users` 1 : N `mutation_requests`
* `vehicles` 1 : N `mutation_requests`
* `samsat_offices` 1 : N `mutation_requests` (melalui 3 *foreign key*: `origin_office_id`, `helper_office_id`, `dest_office_id`)
* `mutation_requests` 1 : N `mutation_documents` (`ON DELETE CASCADE`)
* `mutation_requests` 1 : N `mutation_logs` (`ON DELETE CASCADE`)

**Skema Tabel & Atribut Kunci:**

| Entitas (Tabel) | Atribut Kunci & Tipe Data | Constraint & Indeks |
| :--- | :--- | :--- |
| **`samsat_offices`** | `id` (PK), `office_code` (VARCHAR 20), `name` (VARCHAR 120), `province` (VARCHAR 80), `city` (VARCHAR 80), `address` (TEXT), `timestamps` | `UNIQUE(office_code)` |
| **`users`** | `id` (PK), `name` (VARCHAR 120), `nik` (CHAR 16, nullable), `email` (VARCHAR 120), `phone` (VARCHAR 20, nullable), `password` (VARCHAR 255), `role` (ENUM: `pemohon`, `petugas_samsat`), `samsat_office_id` (FK nullable), `timestamps` | `UNIQUE(email)`, `UNIQUE(nik)`, `INDEX(role, samsat_office_id)` |
| **`vehicles`** | `id` (PK), `user_id` (FK), `plate_number` (VARCHAR 15), `new_plate_number` (VARCHAR 15, nullable), `vehicle_category` (ENUM: `roda_2_3`, `roda_4_plus`), `brand_model` (VARCHAR 120), `manufacture_year` (YEAR), `color` (VARCHAR 50), `chassis_no` (VARCHAR 50), `engine_no` (VARCHAR 50), `registered_owner_name` (VARCHAR 120), `timestamps` | `INDEX(plate_number)`, `INDEX(chassis_no)` |
| **`mutation_requests`** | `id` (PK), `tracking_code` (VARCHAR 30), `user_id` (FK), `vehicle_id` (FK), `mutation_type` (ENUM: `pindah_domisili`, `balik_nama`), `origin_office_id` (FK), `helper_office_id` (FK), `dest_office_id` (FK), `status` (VARCHAR 35), `pnbp_total` (UNSIGNED INT), `virtual_account_no` (VARCHAR 30, nullable), `physical_check_hash` (CHAR 64, nullable), `physical_checked_at` (TIMESTAMP, nullable), `fiscal_number` (VARCHAR 60, nullable), `temp_permit_expires_at` (DATE, nullable), `pickup_schedule` (VARCHAR 180, nullable), `sla_deadline` (TIMESTAMP, nullable), `rejection_reason` (TEXT, nullable), `timestamps` | `UNIQUE(tracking_code)`, `UNIQUE(fiscal_number)`, `INDEX(status)`, `INDEX(origin_office_id, status)`, `INDEX(helper_office_id, status)`, `INDEX(dest_office_id, status)` |
| **`mutation_documents`** | `id` (PK), `mutation_request_id` (FK), `doc_type` (ENUM: `ktp`, `stnk`, `bpkb`, `kuitansi`, `cek_fisik`, `bukti_bayar`), `file_path` (VARCHAR 255), `status` (ENUM: `pending`, `approved`, `rejected`), `verified_by` (FK -> `users.id`, nullable), `review_notes` (TEXT, nullable), `timestamps` | `INDEX(mutation_request_id, doc_type)` |
| **`mutation_logs`** | `id` (PK), `mutation_request_id` (FK), `actor_id` (FK -> `users.id`, nullable), `status_from` (VARCHAR 35, nullable), `status_to` (VARCHAR 35), `title` (VARCHAR 150), `description` (TEXT), `is_sla_overdue` (BOOLEAN default `false`), `created_at` (TIMESTAMP) | `INDEX(mutation_request_id, created_at)` |

### 8.2 Spesifikasi Endpoint Internal (Laravel Web/JSON Routes)

| Metode | Endpoint | Auth / Policy Scope | Payload Utama | Respons & Penanganan Error |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/verifikasi/{tracking_code}` | Publik (`throttle:30,1`) | Path param `tracking_code` | `200 OK` (View status & data tersamar); `404` ramah jika kode tidak ada; `429` jika melebihi batas *rate limit*. |
| `POST` | `/demo-login/{accountKey}` | Publik (`throttle:30,1`) | Path param `accountKey` (`pemohon`, `surabaya`, `sleman`, `jogja`) | `302 Redirect` ke portal terkait (aktif bila `APP_DEMO_MODE=true`). |
| `POST` | `/pemohon/pengajuan` | `pemohon` | Data kendaraan, 3 ID Samsat, `mutation_type`, multipart file (`ktp`, `stnk`, `bpkb`, opsional `kuitansi`) | `302 Redirect` ke detail pengajuan; `422` bila validasi gagal/duplikasi kendaraan aktif. |
| `POST` | `/pemohon/pengajuan/{code}/revisi/{docId}` | `pemohon` (pemilik) | Multipart `file` pengganti | `302 Redirect` + status kembali ke `pending_doc_check`; `403` jika bukan pemilik; `409` jika dokumen sudah `approved`. |
| `POST` | `/pemohon/pengajuan/{code}/bayar` | `pemohon` (pemilik) | Multipart `bukti_bayar` | `302 Redirect` -> `payment_verification`; `409` jika status bukan `awaiting_payment`. |
| `GET` | `/dokumen/{docId}/lihat` | Pemilik / `petugas_samsat` (kantor terkait) | Path param `docId` | Stream file biner dari *private storage*; `403` jika tidak berhak; `404` jika file fisik hilang. |
| `GET` | `/dokumen/{code}/pdf/{kind}` | Pemilik / `petugas_samsat` (kantor terkait) | `kind`: `surat_jalan` atau `efiskal` | `application/pdf` (*on-the-fly* DomPDF + QR SVG); `403` jika tahap belum menerbitkan dokumen. |
| `POST` | `/petugas/pengajuan/{code}/review-berkas` | `petugas_samsat` (`origin_office_id` match) | Array `decisions[doc_id]`, `notes[doc_id]` | `302 Redirect` -> `awaiting_helper_check` atau `revision_needed`; `422` bila menolak tanpa catatan. |
| `POST` | `/petugas/pengajuan/{code}/cek-fisik` | `petugas_samsat` (`helper_office_id` match) | `chassis_no`, `engine_no`, multipart `foto_gesek` | `302 Redirect` -> `origin_clearance` (+ `SHA-256`); `422` bila nomor rangka/mesin tidak cocok. |
| `POST` | `/petugas/pengajuan/{code}/terbitkan-efiskal` | `petugas_samsat` (`origin_office_id` match) | Konfirmasi pengesahan | `302 Redirect` -> `dest_registration` (+ `fiscal_number` & `temp_permit_expires_at`). |
| `POST` | `/petugas/pengajuan/{code}/terbitkan-va` | `petugas_samsat` (`dest_office_id` match) | Konfirmasi penerimaan berkas | `302 Redirect` -> `awaiting_payment` (+ `virtual_account_no`). |
| `POST` | `/petugas/pengajuan/{code}/selesaikan` | `petugas_samsat` (`dest_office_id` match) | `new_plate_number`, `pickup_schedule` | `302 Redirect` -> `completed`; `422` bila format pelat baru tidak valid. |
| `POST` | `/petugas/pengajuan/{code}/tolak` | `petugas_samsat` (kantor tahap aktif match) | `rejection_reason` (wajib) | `302 Redirect` -> `rejected`. |

### 8.3 Rancangan Adapter Integrasi Eksternal (Simulasi di MVP, Siap Produksi Pasca-MVP)

| Integrasi Target | Implementasi MVP (Simulasi) | Kontrak Target Produksi & Penanganan Error |
| :--- | :--- | :--- |
| **Verifikasi NIK (`DukcapilServiceInterface`)** | Validasi format 16 digit + *database seeder*. | `POST /v1/nik/verify` (Timeout 5 detik, *retry* 2x *exponential backoff*, *fallback* verifikasi manual jika API *down* `503`). |
| **Cek Status Kendaraan (`EriPolriServiceInterface`)** | Cek duplikasi lokal & kecocokan nomor rangka/mesin di tabel `vehicles`. | `GET /v1/vehicles/{plate_number}` untuk cek status blokir ETLE/ranmor (Cache Redis 5 menit, *rate limit* 60 req/menit). |
| **Tagihan VA (`PaymentGatewayInterface`)** | Generator kode VA lokal `8810 YYYY XXXXX` + alokasi *Single-Billing* + unggah bukti manual. | `POST /v1/va/create` + `POST /webhooks/payment` terverifikasi *HMAC signature* untuk perubahan status otomatis tanpa unggah struk. |

---

## 9. Skenario Data Seeder & Kriteria Siap Demo (QA Checklist)

Perintah `php artisan migrate:fresh --seed` wajib langsung menghasilkan:
* **6 Kantor Samsat:** Samsat Surabaya Selatan (`SBY-01`), Samsat Malang Kota (`MLG-01`), Samsat Kediri Kota (`KDR-01`), Samsat Sleman (`SLM-01`), Samsat Kota Yogyakarta (`YK-01`), dan Samsat Semarang I (`SMG-01`).
* **4 Akun Demo (Quick Login):**
  1. `pemohon@demo.id` (`role: pemohon`, `samsat_office_id: null`)
  2. `petugas.surabaya@demo.id` (`role: petugas_samsat`, `samsat_office_id: SBY-01`)
  3. `petugas.sleman@demo.id` (`role: petugas_samsat`, `samsat_office_id: SLM-01`)
  4. `petugas.jogja@demo.id` (`role: petugas_samsat`, `samsat_office_id: YK-01`)
* **5 Kasus Pengajuan Uji:**
  1. `MUT-2026-00142` (`awaiting_helper_check`, `sla_deadline: null`) — Motor `L 4521 XY` (Asal: `SBY-01`, Bantuan: `SLM-01`, Tujuan: `YK-01`) untuk demo alur *end-to-end* di video.
  2. `MUT-2026-00138` (`revision_needed`) — Motor `AG 3102 KB` (Asal: `KDR-01`, Bantuan: `SLM-01`, Tujuan: `YK-01`) untuk demo revisi parsial 1 berkas BPKB.
  3. `MUT-2026-00119` (`completed`) — Mobil `N 1829 AB` -> `AB 1945 XY` (Asal: `MLG-01`, Bantuan: `YK-01`, Tujuan: `YK-01`) untuk demo cetak PDF Surat Jalan, e-Fiskal, instruksi penukaran dokumen fisik lama, dan verifikasi QR publik.
  4. `MUT-2026-00145` (`pending_doc_check` + `SLA Overdue`) — Motor `L 6093 WQ` (Asal: `SBY-01`, Bantuan: `SLM-01`, Tujuan: `YK-01`) untuk demo peringatan SLA melewati batas di Samsat Surabaya Selatan.
  5. `MUT-2026-00130` (`payment_verification`) — Motor `L 2910 RT` (Asal: `SBY-01`, Bantuan: `YK-01`, Tujuan: `YK-01`) untuk demo verifikasi pembayaran Single-Billing VA & penerbitan pelat baru di Samsat Kota Yogyakarta.