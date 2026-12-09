# PROJECT_PLAN.md — Rencana Eksekusi Proyek & Manajemen Issue SELARAS

> **Otoritas:** Pendamping Tingkat 6 ([`docs/implementation/`](WORKFLOW.md)). Tunduk pada [`PRODUCT.md`](../../PRODUCT.md), [`docs/product/PRD.md`](../product/PRD.md), [`DESIGN.md`](../../DESIGN.md), [`docs/ux/SCREEN_INVENTORY.md`](../ux/SCREEN_INVENTORY.md), [`docs/engineering/ARCHITECTURE.md`](../engineering/ARCHITECTURE.md), dan [`AGENTS.md`](../../AGENTS.md).
>
> **Repositori:** `https://github.com/hengkerzero/selaras` | **Target Rilis MVP:** 18 Desember 2026 pukul 23.59 WIB (10 Hari: 8–18 Desember 2026).

---

## 1. Executive Summary

**SELARAS (Sentral Layanan Registrasi & Mutasi Antar Samsat)** mendigitalisasi alur mutasi kendaraan bermotor lintas provinsi tanpa mengharuskan pemilik kendaraan kembali ke provinsi asal untuk cek fisik dan cabut berkas. Cakupan MVP terkunci pada **10 halaman web inti**, **2 dokumen PDF *on-the-fly* ber-QR Code SVG** (Surat Jalan Sementara 30 hari & e-Fiskal), **6 tabel database**, **9 status *Finite State Machine***, **2 peran terautentikasi** (`pemohon` & `petugas_samsat` berbasis `samsat_office_id` dengan 3 tab antrean), serta **verifikasi publik tanpa login** (`/verifikasi/{tracking_code}`).

### Ringkasan Kapasitas & Strategi Tim 2 Orang (10 Hari)

| Parameter | Nilai Perencanaan |
| :--- | :--- |
| **Anggota Tim** | **Member 1 (`dzakyard`)**: Backend Core, FSM, Policy, Private Storage, Security & Feature Test<br>**Member 2 (`hengkerzero`)**: Frontend Blade/Tailwind/Alpine, Kalkulator PNBP, Form Multi-Step, DomPDF/QR SVG, Seeder & QA UI |
| **Durasi Efektif** | 10 hari (8–18 Desember 2026), dibagi menjadi **4 Mini-Sprint** |
| **Asumsi Kapasitas** | **5 jam efektif/hari/orang** (baseline aman) hingga **6 jam/hari/orang** (puncak) = **100–120 jam gabungan** (termasuk *buffer* review PR, debugging, dan QA) |
| **Total Beban Backlog** | **27 Issue granular** (`#1`–`#27`): **101 jam** *Must-have* (`Critical`/`High`), **6 jam** *Should-have* (`Medium`), **2 jam** *Could-have/Stretch* (`Low`) = **109 jam total** (**61 Story Points**) |
| **Distribusi Beban** | `dzakyard`: **57 jam (33 SP, 52,3%)** \| `hengkerzero`: **52 jam (28 SP, 47,7%)** — tanpa *stretch* `ISS-27`: **55 jam vs 52 jam (51,4% vs 48,6%)** |

### Evaluasi Kejujuran Realisme Jadwal (*Technical Lead Assessment*)
Dengan kapasitas nyata 2 pengembang selama 10 hari (baseline bersih **100 jam**, maksimum **120 jam**), seluruh fitur **Must-have (`FR-01`–`FR-07` inti)** sebesar **101 jam** realistis diselesaikan **asalkan**:
1. Kedua anggota mulai bekerja **paralel sejak Hari ke-1** (kontrak skema/route dipisahkan sejak awal).
2. Tugas berat Sprint 3 (`Cek Fisik SHA-256`, `e-Fiskal + DomPDF QR SVG`, `VA + Finalisasi`) dipecah menjadi task 3–5 jam dan tidak tertunda hingga Hari ke-8.
3. **Cut-Line Tegas diberlakukan pada 17 Desember 2026 pukul 18.00 WIB:** apabila *buffer* terserap di Sprint 2–3, item *Could-have* (`ISS-27`: ekspor CSV SLA `FR-07.7`) **wajib dipangkas pertama**, disusul penyederhanaan/penundaan item *Should-have* (`ISS-23` filter dashboard `FR-07.6` dan `ISS-24` `/petugas/sla-log` `FR-07.4`) demi menjaga 100% stabilitas 5 skenario demo tanpa galat HTTP `500`.

---

## 2. Project Analysis

### 2.1 Kondisi Repositori Aktual (Hasil Inspeksi Langsung, Commit `6f907fa`)

Berdasarkan verifikasi aktual terhadap kode sumber di `selaras` (bukan asumsi dari `PRD.md`):

| Area | Kondisi Aktual Terverifikasi | Status Saat Ini |
| :--- | :--- | :--- |
| **Dokumentasi & Kontrak** | `README.md`, `AGENTS.md`, `PRODUCT.md`, `DESIGN.md`, `START_HERE.md`, `PRD.md`, `SCREEN_INVENTORY.md`, `ARCHITECTURE.md`, `WORKFLOW.md`, `DECISIONS.md` lengkap tersedia. | **Selesai** |
| **Framework & Dependensi (`composer.json`)** | Terpasang di `composer.json`/`composer.lock`: `php: ^8.3`, `laravel/framework: ^13.17`, `laravel/breeze: ^2.4`, `barryvdh/laravel-dompdf: ^3.1`, `simplesoftwareio/simple-qrcode: ^4.2`. *(Catatan: `PRD.md` menyebut "Laravel 11/12, PHP >= 8.2", kondisi aktual repositori sudah memakai Laravel 13.17 & PHP ^8.3; `vendor/` & `node_modules/` belum terinstal secara lokal).* | **Sedang Berjalan** *(perlu `composer install` & `npm install` di lokal)* |
| **Konfigurasi Aset Frontend** | `package.json` memiliki `@tailwindcss/vite: ^4.0.0`, `tailwindcss: ^3.1.0`, `vite: ^8.0.0`, `alpinejs: ^3.4.2`; `tailwind.config.js` masih format v3 dan `resources/views/welcome.blade.php` masih bawaan Laravel. Perlu verifikasi & penyelarasan build Vite di Sprint 1. | **Sedang Berjalan** |
| **Database & Migrasi** | `database/migrations/` hanya berisi 3 tabel bawaan Laravel (`users`, `cache`, `jobs`). Belum ada `samsat_offices`, kolom `nik`/`phone`/`role`/`samsat_office_id` di `users`, `vehicles`, `mutation_requests`, `mutation_documents`, maupun `mutation_logs`. | **Belum Dikerjakan** |
| **Enums, Policies, Services, Adapters** | Direktori `app/Enums/`, `app/Policies/`, `app/Services/`, `app/Contracts/` belum ada. | **Belum Dikerjakan** |
| **Rute & Controllers** | `routes/web.php` hanya berisi `/`, `/dashboard`, `/profile`, dan `auth.php` bawaan Breeze. `RegisteredUserController` & `AuthenticatedSessionController` belum menangani NIK, `role`, redirect dashboard peran, atau `/demo-login/{accountKey}`. | **Belum Dikerjakan** |
| **Private Storage & Testing Config** | `config/filesystems.php` disk `local` sudah mengarah ke `storage/app/private`. `phpunit.xml` memakai `sqlite :memory:` untuk test (penting diperhatikan agar migrasi kompatibel MySQL 8 & SQLite). | **Selesai** *(konfigurasi dasar; belum ada test SELARAS)* |
| **Seeder & GitHub Automation** | `DatabaseSeeder.php` masih default `test@example.com`. Direktori `.github/` dan label/issue di `hengkerzero/selaras` sebelumnya masih kosong. | **Belum Dikerjakan** *(`.github/` & issue diinisialisasi pada paket rencana ini)* |

### 2.2 Ruang Lingkup MVP & Garis Tegas *Out of Scope*

- **Termasuk MVP:** 10 halaman web inti (`GET /`, `/login`, `/register`, `/verifikasi/{tracking_code}`, `/pemohon/dashboard`, `/pemohon/pengajuan/baru`, `/pemohon/pengajuan/{code}`, `/petugas/dashboard`, `/petugas/pengajuan/{code}`, `/petugas/sla-log`), 2 PDF *on-the-fly* ber-QR SVG (`surat_jalan`, `efiskal`), 6 tabel DB, 9 status FSM, 3 tab antrean petugas, simulasi adapter internal, dan seeder 6 kantor + 4 akun + 5 kasus uji.
- **Dilarang Masuk MVP (*Out of Scope* — `PRODUCT.md` & `PRD.md` Bag. 7.1):**
  - Integrasi API produksi Dukcapil, ERI Korlantas Polri, Bapenda, atau Payment Gateway nyata / webhook bank.
  - Kalkulasi variabel PKB, opsen PKB, pajak progresif NJKB, SWDKLLJ, atau denda keterlambatan.
  - SMTP email produksi, WhatsApp/SMS Gateway, aplikasi mobile native, atau SPA React/Vue.
  - Pembatalan mandiri oleh pemohon (*self-cancel*) dan layanan non-mutasi (SIM, pajak tahunan, blokir jual).

### 2.3 Pemetaan Kebutuhan Kerja per Kategori & Status

| Kategori | Lingkup Pekerjaan | Modul / Referensi | Status Aktual |
| :--- | :--- | :--- | :--- |
| **Documentation** | Spesifikasi produk, UX, arsitektur, ADR, rencana proyek & sinkronisasi `README.md` | `PRODUCT.md`, `docs/*`, `PROJECT_PLAN.md` | **Selesai** |
| **New Feature** | Skema 6 tabel & model, 9-status FSM (`MutationStatus` + `MutationWorkflowService`), adapter simulasi, form multi-step, private storage viewer, review per dokumen + revisi parsial, cek fisik SHA-256, e-Fiskal + VA + pelat baru, PDF DomPDF + QR SVG, verifikasi publik, seeder 6 kantor / 4 akun / 5 kasus | `FR-01`–`FR-07`, `PRD.md` | **Belum Dikerjakan** |
| **Enhancement** | Modifikasi registrasi/login Breeze (`nik`, `phone`, redirect peran), Quick Login Demo, filter pencarian dashboard petugas (`FR-07.6`), halaman `/petugas/sla-log` (`FR-07.4`), ekspor CSV SLA (`FR-07.7` stretch) | `FR-01.1`, `FR-01.2`, `FR-01.5`, `FR-07.4`, `FR-07.6`, `FR-07.7` | **Belum Dikerjakan** |
| **Refactoring** | Penyelarasan build Vite/Tailwind, pemecahan rute modular (`routes/pemohon.php`, `routes/petugas.php`), konfigurasi timezone `Asia/Jakarta` & `app.demo_mode` | `AGENTS.md`, `WORKFLOW.md`, `package.json` | **Belum Dikerjakan** |
| **Bug Fix** | Antisipasi konflik `@tailwindcss/vite` v4 vs `tailwind.config.js` v3 saat `npm run build` & `timezone => 'UTC'` default pada `config/app.php` | Inspeksi aktual `package.json`, `config/app.php` | **Belum Dikerjakan** |
| **Testing** | Unit test `MutationWorkflowService`, Feature test RBAC `403`, revisi `409`, duplikasi `422`, concurrency `lockForUpdate()`, private storage, PDF QR SVG, masking NIK `/verifikasi/{code}`, audit responsif `360px`–`1440px+` & QA 5 kasus demo | `NFR`, `WORKFLOW.md` DoD | **Belum Dikerjakan** |

### 2.4 *Invariant* Teknis Wajib (`AGENTS.md` & `ARCHITECTURE.md`)
1. **Single Source State Machine:** 9 status (`pending_doc_check`, `revision_needed`, `awaiting_helper_check`, `origin_clearance`, `dest_registration`, `awaiting_payment`, `payment_verification`, `completed`, `rejected`) dikelola mutlak via PHP Backed Enum `App\Enums\MutationStatus` dan `App\Services\MutationWorkflowService`.
2. **Atomic & Concurrency Safe:** Setiap transisi status dan unggah berkas dibungkus `DB::transaction()` dengan `lockForUpdate()` pada `mutation_requests`. Kegagalan transaksi DB wajib menghapus berkas yang terlanjur tersimpan.
3. **Office-Scoping Policy:** `MutationRequestPolicy` membatasi akses petugas (`role = petugas_samsat`) hanya jika `samsat_office_id` cocok dengan kantor tahap aktif (`origin_office_id`, `helper_office_id`, `dest_office_id`), atau mengembalikan HTTP `403`.
4. **Private Disk Isolation:** Semua berkas (`ktp`, `stnk`, `bpkb`, `kuitansi`, `cek_fisik`, `bukti_bayar`) masuk ke `storage/app/private/documents`, tervalidasi `mimes:jpg,jpeg,png,pdf|max:2048`, dan hanya dilayani lewat `/dokumen/{docId}/lihat`.
5. **Privasi Verifikasi Publik & Rate Limit:** `/verifikasi/{tracking_code}` wajib memakai `throttle:30,1`, menyamarkan NIK (`3578********0002`), menyembunyikan telepon/alamat, serta nol tautan berkas privat di HTML.
6. **PDF On-The-Fly & QR SVG:** DomPDF memakai CSS klasik (tanpa CSS Grid kompleks) + `QrCode::format('svg')` *base64 data URI* tanpa `imagick`.
7. **Anti-N+1 & No `alert()`:** Seluruh query daftar memakai *eager loading* (`with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])`) dan umpan balik memakai komponen *toast* Alpine.js.

---

## 3. Work Breakdown Structure (WBS)

Hierarki: `SELARAS → Epic → Feature/Module → Task (2–5 jam) → Mode Eksekusi`.

| WBS ID | Epic / Modul | Feature / Module | Task (Issue ID) | Subtask Kunci | PIC | Mode Eksekusi |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **1.1** | Foundation | Environment & DB Core | **ISS-01**: Konfigurasi Lingkungan, Migrasi 6 Tabel & Model Eloquent | Timezone WIB, 6 migrasi + indeks, 6 Model & relasi | `dzakyard` | **Paralel (Day 1 Start)** |
| **1.2** | Foundation | Design System & Assets | **ISS-04**: Layout SELARAS, Design Tokens, Lencana 9 Status & Toast Alpine | Fix Vite/Tailwind build, layout Blade, badge 9 status, toast Alpine | `hengkerzero` | **Paralel (Day 1 Start)** |
| **1.3** | Foundation | Core State Machine | **ISS-02**: Enum `MutationStatus` & `MutationWorkflowService` Atomik | 9 enum cases, `DB::transaction` + `lockForUpdate`, jeda SLA, unit test | `dzakyard` | **Sekuensial** *(setelah `ISS-01`)* |
| **1.4** | Foundation | Initial Demo Data | **ISS-07**: Seeder Awal 6 Kantor Samsat & 4 Akun Demo | `SamsatOfficeSeeder`, `DemoUserSeeder`, integrasi `DatabaseSeeder` | `hengkerzero` | **Paralel** *(setelah `ISS-01`)* |
| **2.1** | `FR-01` Auth & RBAC | Auth, Policy & Quick Login | **ISS-03**: Registrasi NIK 16 Digit, Redirect Role, `MutationRequestPolicy` & `/demo-login` | Validasi NIK/HP, middleware role, Policy office-scope `403`, modular routes | `dzakyard` | **Paralel** *(setelah `ISS-01`)* |
| **2.2** | `FR-01` Auth & RBAC | Auth UI & Demo Panel | **ISS-06**: Tampilan Register NIK/HP, Login & Panel 4 Tombol Quick Login | Update `register.blade.php`, `login.blade.php` + guard `demo_mode` | `hengkerzero` | **Sekuensial** *(setelah `ISS-03`, `ISS-04`)* |
| **3.1** | `FR-02` Publik & PNBP | Landing Page & Kalkulator | **ISS-05**: Landing Page SELARAS (`/`) & Kalkulator PNBP Alpine.js | `LandingController`, alur 4 langkah, tracking lookup, kalkulator <100ms + disclaimer | `hengkerzero` | **Paralel** *(setelah `ISS-04`)* |
| **4.1** | `FR-03` Pengajuan | Adapter Layer | **ISS-08**: Kontrak Adapter (`Dukcapil`, `ERI Polri`, `PaymentGateway`) | 3 interface + 3 implementasi simulasi + binding `AppServiceProvider` | `dzakyard` | **Paralel** *(setelah `ISS-01`)* |
| **4.2** | `FR-03` Pengajuan | Submit & Private Storage | **ISS-09**: Backend Pengajuan Mutasi, Anti-Duplikasi & `/dokumen/{docId}/lihat` | `StoreMutationRequest`, transaksi + rollback file, `MUT-YYYY-XXXXX`, stream privat | `dzakyard` | **Sekuensial (Blocker)** *(setelah `ISS-02`, `ISS-03`, `ISS-08`)* |
| **4.3** | `FR-03` Pengajuan | Pemohon Form & List UI | **ISS-11**: Form Multi-Step 3 Langkah (`/baru`) & `/pemohon/dashboard` | Wizard Alpine 3 step, validasi client + `old()`, banner duplikasi, empty state | `hengkerzero` | **Paralel akhir Sprint 2** *(UI dapat disiapkan paralel dengan `ISS-09`)* |
| **5.1** | `FR-04` Review & Revisi | Per-Doc Review & Revision | **ISS-10**: Backend Review Per Dokumen Petugas & Revisi Parsial (`409` Guard) | `review-berkas`, `revisi/{docId}`, kunci dokumen `approved`, reset SLA +24j | `dzakyard` | **Sekuensial** *(setelah `ISS-09`)* |
| **5.2** | `FR-04` Review & Revisi | Pemohon Detail & Revisi UI | **ISS-12**: Halaman `/pemohon/pengajuan/{code}` & Blok Revisi Parsial | Timeline + sisa SLA, gembok hijau `approved`, upload ulang `rejected`, info 7 hari | `hengkerzero` | **Paralel** *(setelah `ISS-04`, `ISS-10`)* |
| **5.3** | `FR-04` & `FR-01.4` | Officer 3-Tab Dashboard | **ISS-13**: Dashboard Antrean Petugas 3 Tab & Workspace Review Awal | 3 tab dinamis + badge count, eager loading, `SLA Overdue`, panel review & tolak | `hengkerzero` | **Paralel** *(setelah `ISS-03`, `ISS-04`, `ISS-10`)* |
| **6.1** | `FR-05` Cek Fisik | Physical Check & Reject | **ISS-14**: Backend Cek Fisik Bantuan, Hash `SHA-256` & Tolak Permanen | Normalisasi rangka/mesin, simpan `cek_fisik`, hash 64 hex, endpoint `/tolak` | `dzakyard` | **Sekuensial** *(setelah `ISS-02`, `ISS-03`, `ISS-08`)* |
| **7.1** | `FR-06` Cabut & VA | e-Fiskal & Single-Billing VA | **ISS-15**: Pengesahan Cabut Berkas (`e-Fiskal`) & Penerbitan VA Single-Billing | Format `FISK/...`, `temp_permit_expires_at +30h`, generator VA `8810 YYYY XXXXX` | `dzakyard` | **Sekuensial (Blocker)** *(setelah `ISS-14`)* |
| **7.2** | `FR-06` PDF & QR | DomPDF + QR SVG Engine | **ISS-18**: Generator PDF On-The-Fly `surat_jalan` & `efiskal` + QR SVG | `PdfDocumentController`, guard status `>= dest_registration`, 2 template A4 tanpa `imagick` | `hengkerzero` | **Paralel** *(template siap sejak `ISS-03`, integrasi setelah `ISS-15`)* |
| **8.1** | `FR-07` Pembayaran & Final | Payment Upload & Finalize | **ISS-16**: Unggah Bukti Bayar Pemohon & Finalisasi Pelat Baru (TNKB + Jadwal) | `/bayar` (+12j SLA, guard `409`), `/selesaikan` (regex TNKB, `pickup_schedule`) | `dzakyard` | **Sekuensial** *(setelah `ISS-15`)* |
| **8.2** | `FR-07` Workspace UI | Officer Stage 5–9 UI | **ISS-19**: Panel Workspace Petugas: Cek Fisik, e-Fiskal, VA & Finalisasi | Partial Blade tahap `awaiting_helper_check` s.d. `payment_verification` + toast | `hengkerzero` | **Paralel** *(setelah `ISS-13`, `ISS-14`, `ISS-16`)* |
| **8.3** | `FR-07` Portal UI | Pemohon PDF, VA & Ticket | **ISS-20**: Portal Pemohon: Unduh PDF, Bayar VA & Tiket Syarat Dokumen Lama | Tombol 2 PDF, panel VA & struk bayar, kotak peringatan wajib serah fisik lama | `hengkerzero` | **Sekuensial** *(setelah `ISS-12`, `ISS-16`, `ISS-18`)* |
| **9.1** | `FR-07.5` & NFR | Public QR Verification | **ISS-21**: Halaman Verifikasi Publik `/verifikasi/{code}`, Masking NIK & Throttle | Controller + view + 404 ramah, masking NIK, nol link privat, `throttle:30,1` | `dzakyard` | **Paralel** *(setelah `ISS-04`, `ISS-15`)* |
| **9.2** | `FR-07.6` *(S)* | Dashboard Search/Filter | **ISS-23**: Filter & Pencarian Cepat Dashboard Petugas *(Cut-Candidate)* | Query filter kode/nopol/nama pada 3 tab tanpa N+1 | `hengkerzero` | **Paralel** *(setelah `ISS-13`)* |
| **9.3** | `FR-07.4` *(S)* | Officer SLA Transparency | **ISS-24**: Halaman Log Transparansi & Kinerja SLA `/petugas/sla-log` *(Cut-Candidate)* | Statistik On-Time vs Overdue kantor aktif + paginasi log audit | `dzakyard` | **Paralel** *(setelah `ISS-02`, `ISS-03`, `ISS-13`)* |
| **9.4** | `FR-07.7` *(C)* | Monthly SLA CSV Export | **ISS-27**: Ekspor Laporan Rekap SLA Bulanan CSV *(Stretch / Cut-Candidate #1)* | `StreamedResponse` CSV UTF-8 BOM terotorisasi per kantor | `dzakyard` | **Opsional** *(setelah `ISS-24` jika lolos cut-line)* |
| **10.1** | QA & Demo | 5-Case Seeder | **ISS-22**: Seeder Lengkap 5 Kasus Uji Demo & Berkas Dummy Private Storage | 5 kode mutasi (`00142`, `00138`, `00119`, `00145`, `00130`) + file dummy privat | `hengkerzero` | **Sekuensial** *(setelah `ISS-07`, `ISS-09`, `ISS-16`)* |
| **10.2** | QA & Testing | Security & Core Tests | **ISS-17**: Feature Test Keamanan, RBAC `403`, Private Storage, `409` & Concurrency | Test auth/policy IDOR, `lockForUpdate` race condition, mime/duplikasi `422` | `dzakyard` | **Paralel akhir Sprint 3** *(setelah `ISS-09`, `ISS-10`, `ISS-14`)* |
| **10.3** | QA & Testing | E2E Automated Tests | **ISS-25**: Feature Test End-to-End 5 Kasus Seeder, Verifikasi Publik & PDF QR | Verifikasi alur penuh 9 status, QR SVG PDF, masking NIK & `throttle:30,1` | `dzakyard` | **Sekuensial (Gate)** *(setelah `ISS-16`, `ISS-17`, `ISS-18`, `ISS-21`, `ISS-22`)* |
| **10.4** | QA & Release | UI Audit & Demo Freeze | **ISS-26**: Audit Responsif `360px`–`1440px+`, WCAG AA, Uji Demo & Sync Docs | Uji mobile/desktop, nol `alert()`, checklist 5 kasus demo, `git diff --check` | `hengkerzero` | **Sekuensial Final** *(setelah `ISS-20`, `ISS-21`, `ISS-22`, `ISS-25`)* |

---

## 4. Master Backlog

| Issue ID | GH # | Title | Modul PRD | MoSCoW | Priority | Labels | Effort | Assignee | Sprint | Deps |
| :--- | :---: | :--- | :--- | :---: | :--- | :--- | :--- | :--- | :---: | :--- |
| `ISS-01` | `#1` | `[FOUNDATION] Konfigurasi Lingkungan, Migrasi 6 Tabel & Model Eloquent` | Foundation / DB | M | Critical | `feature`, `database`, `backend`, `status:ready` | 5j (3 SP) | `dzakyard` | Sprint 1 | — |
| `ISS-02` | `#2` | `[FEATURE] State Machine 9 Status (MutationStatus) & MutationWorkflowService` | `FR-04`..`FR-07` | M | Critical | `feature`, `backend`, `status:ready` | 5j (3 SP) | `dzakyard` | Sprint 1 | `#1` |
| `ISS-03` | `#3` | `[SECURITY] Registrasi NIK 16 Digit, Office-Scoping Policy & Quick Login Demo` | `FR-01` / NFR | M | Critical | `feature`, `backend`, `security`, `status:ready` | 5j (3 SP) | `dzakyard` | Sprint 1 | `#1` |
| `ISS-04` | `#4` | `[UI] Layout SELARAS, Design Tokens, Lencana 9 Status & Toast Alpine.js` | `DESIGN` / NFR | M | Critical | `feature`, `frontend`, `status:ready` | 4j (2 SP) | `hengkerzero` | Sprint 1 | — |
| `ISS-05` | `#5` | `[UI] Landing Page SELARAS (/) & Kalkulator Transparansi PNBP Interaktif` | `FR-02` | M | High | `feature`, `frontend`, `status:ready` | 4j (2 SP) | `hengkerzero` | Sprint 1 | `#4` |
| `ISS-06` | `#6` | `[UI] Tampilan Registrasi Pemohon, Login & Panel Quick Login Demo 1-Klik` | `FR-01.1`, `FR-01.2`, `FR-01.5` | M / S | High | `feature`, `frontend`, `status:ready` | 3j (2 SP) | `hengkerzero` | Sprint 1 | `#3`, `#4` |
| `ISS-07` | `#7` | `[FOUNDATION] Seeder Awal: 6 Kantor Samsat & 4 Akun Quick Login Demo` | Foundation / Demo | M | High | `feature`, `database`, `status:ready` | 2j (1 SP) | `hengkerzero` | Sprint 1 | `#1` |
| `ISS-08` | `#8` | `[FEATURE] Kontrak Adapter Eksternal (Dukcapil, ERI Polri, PaymentGateway)` | `ARCH` / NFR | M | High | `feature`, `backend`, `integration`, `status:ready` | 4j (2 SP) | `dzakyard` | Sprint 2 | `#1` |
| `ISS-09` | `#9` | `[FEATURE] Backend Pengajuan Mutasi, Anti-Duplikasi Aktif & Private Storage Viewer` | `FR-03` | M | Critical | `feature`, `backend`, `security`, `status:ready` | 5j (3 SP) | `dzakyard` | Sprint 2 | `#2`, `#3`, `#8` |
| `ISS-10` | `#10` | `[FEATURE] Backend Review Per Dokumen Petugas & Revisi Parsial Pemohon (Guard 409)` | `FR-04` | M | Critical | `feature`, `backend`, `security`, `status:ready` | 5j (3 SP) | `dzakyard` | Sprint 2 | `#2`, `#3`, `#9` |
| `ISS-11` | `#11` | `[UI] Form Mutasi Multi-Step 3 Langkah (/pemohon/pengajuan/baru) & Dashboard Pemohon` | `FR-03` | M | Critical | `feature`, `frontend`, `status:ready` | 5j (3 SP) | `hengkerzero` | Sprint 2 | `#4`, `#9` |
| `ISS-12` | `#12` | `[UI] Halaman Detail Progres Pemohon (/pemohon/pengajuan/{code}) & Revisi Parsial` | `FR-04.3` | M | Critical | `feature`, `frontend`, `status:ready` | 4j (2 SP) | `hengkerzero` | Sprint 2 | `#4`, `#10` |
| `ISS-13` | `#13` | `[UI] Dashboard Antrean Petugas 3 Tab (/petugas/dashboard) & Workspace Review Berkas` | `FR-01.4`, `FR-04.1` | M | Critical | `feature`, `frontend`, `backend`, `status:ready` | 5j (3 SP) | `hengkerzero` | Sprint 2 | `#3`, `#4`, `#10` |
| `ISS-14` | `#14` | `[FEATURE] Cek Fisik Bantuan Digital, Validasi Hash SHA-256 & Tolak Permanen` | `FR-05` | M | Critical | `feature`, `backend`, `security`, `status:ready` | 5j (3 SP) | `dzakyard` | Sprint 3 | `#2`, `#3`, `#8` |
| `ISS-15` | `#15` | `[FEATURE] Pengesahan Cabut Berkas (e-Fiskal) & Penerbitan Single-Billing VA` | `FR-06.1`, `FR-06.3` | M | Critical | `feature`, `backend`, `status:ready` | 3j (2 SP) | `dzakyard` | Sprint 3 | `#2`, `#8`, `#14` |
| `ISS-16` | `#16` | `[FEATURE] Unggah Bukti Bayar Pemohon & Finalisasi Pelat Baru (TNKB + Jadwal)` | `FR-07.1`, `FR-07.2` | M | Critical | `feature`, `backend`, `status:ready` | 3j (2 SP) | `dzakyard` | Sprint 3 | `#2`, `#15` |
| `ISS-17` | `#17` | `[TEST] Feature Test Keamanan, RBAC 403, Private Storage, Revisi 409 & Concurrency` | NFR Security | M | Critical | `testing`, `security`, `backend`, `status:ready` | 4j (2 SP) | `dzakyard` | Sprint 3 | `#9`, `#10`, `#14` |
| `ISS-18` | `#18` | `[PDF-QR] Generator PDF On-The-Fly Surat Jalan & e-Fiskal dengan QR Code SVG` | `FR-06.2` | M | Critical | `feature`, `pdf-qr`, `backend`, `frontend`, `status:ready` | 5j (3 SP) | `hengkerzero` | Sprint 3 | `#3`, `#15` |
| `ISS-19` | `#19` | `[UI] Panel Workspace Petugas: Cek Fisik, e-Fiskal, VA & Finalisasi Pelat Baru` | `FR-05`..`FR-07` | M | Critical | `feature`, `frontend`, `status:ready` | 5j (3 SP) | `hengkerzero` | Sprint 3 | `#13`, `#14`, `#16` |
| `ISS-20` | `#20` | `[UI] Portal Pemohon: Unduh PDF, Bayar VA & Tiket Final Serah Dokumen Lama` | `FR-06.2`, `FR-07.1`, `FR-07.2` | M | High | `feature`, `frontend`, `status:ready` | 4j (2 SP) | `hengkerzero` | Sprint 3 | `#12`, `#16`, `#18` |
| `ISS-21` | `#21` | `[SECURITY] Verifikasi Publik QR (/verifikasi/{tracking_code}), Masking NIK & Rate Limit` | `FR-07.5` | M | Critical | `feature`, `security`, `backend`, `frontend`, `status:ready` | 4j (2 SP) | `dzakyard` | Sprint 4 | `#4`, `#15` |
| `ISS-22` | `#22` | `[FOUNDATION] Seeder Lengkap 5 Kasus Uji Demo & Berkas Dummy Private Storage` | QA / Demo | M | High | `feature`, `database`, `status:ready` | 4j (2 SP) | `hengkerzero` | Sprint 4 | `#7`, `#9`, `#16` |
| `ISS-23` | `#23` | `[ENHANCEMENT] Filter & Pencarian Cepat Dashboard Petugas (FR-07.6)` | `FR-07.6` | S | Medium | `enhancement`, `backend`, `frontend`, `status:ready` | 3j (1 SP) | `hengkerzero` | Sprint 4 | `#13` |
| `ISS-24` | `#24` | `[ENHANCEMENT] Halaman Log Transparansi & Kinerja SLA Kantor (/petugas/sla-log) (FR-07.4)` | `FR-07.4` | S | Medium | `enhancement`, `backend`, `frontend`, `status:ready` | 3j (2 SP) | `dzakyard` | Sprint 4 | `#2`, `#3`, `#13` |
| `ISS-25` | `#25` | `[TEST] Feature Test End-to-End 5 Kasus Seeder, Verifikasi Publik & PDF QR` | QA / Demo | M | Critical | `testing`, `backend`, `status:ready` | 4j (2 SP) | `dzakyard` | Sprint 4 | `#16`, `#17`, `#18`, `#21`, `#22` |
| `ISS-26` | `#26` | `[TEST] Audit Responsif (360px-1440px+), WCAG AA, Uji Demo & Sync Dokumentasi` | NFR UX / QA | M | High | `testing`, `documentation`, `frontend`, `status:ready` | 4j (2 SP) | `hengkerzero` | Sprint 4 | `#20`, `#21`, `#22`, `#25` |
| `ISS-27` | `#27` | `[ENHANCEMENT] Ekspor Laporan Rekap SLA Bulanan CSV (FR-07.7) — Stretch Goal` | `FR-07.7` | C | Low | `enhancement`, `backend`, `status:ready` | 2j (1 SP) | `dzakyard` | Sprint 4 | `#24` |

---

## 5. Detailed GitHub Issues

> Seluruh 27 issue di bawah ini dibuat dan disinkronkan 1-to-1 ke `https://github.com/hengkerzero/selaras/issues` (`#1`–`#27`).

### `ISS-01` (`#1`)
```markdown
Title: [FOUNDATION] Konfigurasi Lingkungan, Migrasi 6 Tabel & Model Eloquent
Epic / Modul: Foundation / Database & Core Setup
Labels: feature, database, backend, status:ready
Assignee: dzakyard

Description:
Menyiapkan fondasi skema database 6 tabel inti SELARAS, konfigurasi aplikasi (nama & timezone WIB), dan seluruh Model Eloquent beserta relasi dan indeks wajib agar tim dapat membangun fitur paralel sejak Hari ke-1.

Scope of Work:
- Perbarui `config/app.php` (`name` default `SELARAS`, `timezone => 'Asia/Jakarta'`, key `demo_mode => env('APP_DEMO_MODE', false)`).
- Pastikan disk `local` pada `config/filesystems.php` terisolasi di `storage/app/private` dan siapkan direktori `.gitkeep` untuk `storage/app/private/documents`.
- Buat/perbarui 6 migrasi kompatibel MySQL 8.x dan SQLite `:memory:` (`phpunit.xml`):
  1. `create_samsat_offices_table` (`office_code` UNIQUE, `name`, `province`, `city`, `address`).
  2. `add_selaras_columns_to_users_table` (`nik` CHAR(16) nullable UNIQUE, `phone` nullable, `role` enum `pemohon`/`petugas_samsat`, `samsat_office_id` FK nullable, `INDEX(role, samsat_office_id)`).
  3. `create_vehicles_table` (`user_id`, `plate_number` INDEX, `new_plate_number`, `vehicle_category`, `brand_model`, `manufacture_year`, `color`, `chassis_no` INDEX, `engine_no`, `registered_owner_name`).
  4. `create_mutation_requests_table` (`tracking_code` UNIQUE, `user_id`, `vehicle_id`, `mutation_type`, `origin_office_id`, `helper_office_id`, `dest_office_id`, `status` INDEX, `pnbp_total`, `virtual_account_no`, `physical_check_hash`, `physical_checked_at`, `fiscal_number` UNIQUE, `temp_permit_expires_at`, `pickup_schedule`, `sla_deadline`, `rejection_reason`, serta 3 composite index `(origin_office_id, status)`, `(helper_office_id, status)`, `(dest_office_id, status)`).
  5. `create_mutation_documents_table` (`mutation_request_id` ON DELETE CASCADE, `doc_type`, `file_path`, `status`, `verified_by`, `review_notes`, `INDEX(mutation_request_id, doc_type)`).
  6. `create_mutation_logs_table` (`mutation_request_id` ON DELETE CASCADE, `actor_id`, `status_from`, `status_to`, `title`, `description`, `is_sla_overdue`, `created_at`, `INDEX(mutation_request_id, created_at)`).
- Buat Model `SamsatOffice`, `Vehicle`, `MutationRequest`, `MutationDocument`, `MutationLog`, dan lengkapi `User` (relasi & casts).

Acceptance Criteria:
- `php artisan migrate:fresh` berjalan bersih tanpa error di SQLite testing maupun MySQL `selaras`.
- Seluruh 6 tabel, foreign key, unique constraint, dan composite index sesuai `docs/engineering/ARCHITECTURE.md` Bagian 2.
- Seluruh relasi Eloquent (`originOffice`, `helperOffice`, `destOffice`, `vehicle`, `documents`, `logs`, `user`) dapat diakses tanpa error.

Technical Notes:
Rujuk `docs/engineering/ARCHITECTURE.md` Bagian 2 dan `docs/product/PRD.md` Bagian 8.1. Hindari sintaks SQL khusus MySQL pada migrasi agar `phpunit.xml` (`sqlite :memory:`) tetap lolos.

Dependencies:
-

Priority:
Critical

Estimated Effort:
5 jam (3 SP) — Mencakup setup konfigurasi dasar, 6 migrasi dengan indeks lengkap, dan 6 model Eloquent.
```

### `ISS-02` (`#2`)
```markdown
Title: [FEATURE] State Machine 9 Status (MutationStatus) & MutationWorkflowService
Epic / Modul: FR-04..FR-07 / Core Workflow
Labels: feature, backend, status:ready
Assignee: dzakyard

Description:
Mengimplementasikan Single Source of Truth untuk seluruh 9 status mutasi kendaraan melalui PHP Backed Enum `MutationStatus` dan service transaksi atomik `MutationWorkflowService` yang menegakkan aturan transisi, jeda SLA, dan proteksi concurrency.

Scope of Work:
- Buat PHP Backed Enum `App\Enums\MutationStatus` untuk 9 status (`pending_doc_check`, `revision_needed`, `awaiting_helper_check`, `origin_clearance`, `dest_registration`, `awaiting_payment`, `payment_verification`, `completed`, `rejected`) beserta helper label UI, badge token, tahap kantor aktif (`origin`/`helper`/`dest`/`none`), dan status aktif/final.
- Buat custom exception `App\Exceptions\WorkflowConflictException` dan `App\Exceptions\InvalidTransitionException`.
- Buat `App\Services\MutationWorkflowService` untuk mengelola transisi status dan pencatatan `mutation_logs`:
  - `DB::transaction()` + `lockForUpdate()` pada baris `mutation_requests`.
  - Evaluasi `is_sla_overdue` (`sla_deadline !== null && now()->gt($request->sla_deadline)`) pada tahap ber-SLA (`pending_doc_check`, `origin_clearance`, `dest_registration`, `payment_verification`).
  - Jeda SLA (`sla_deadline = null`) pada `revision_needed`, `awaiting_helper_check`, dan `awaiting_payment`.
- Buat unit test `tests/Unit/MutationWorkflowServiceTest.php`.

Acceptance Criteria:
- Transisi ilegal antarstatus ditolak dengan `InvalidTransitionException`.
- Jika status pada baris terkunci tidak sesuai prasyarat saat aksi dieksekusi, sistem melempar `WorkflowConflictException` untuk ditangani Controller menjadi toast konflik *"Berkas ini baru saja diproses oleh petugas lain"*.
- `sla_deadline` bernilai `null` pada `revision_needed`, `awaiting_helper_check`, `awaiting_payment`, `completed`, `rejected`, serta `+24 jam` / `+12 jam` sesuai tabel FSM.
- `mutation_logs` selalu mencatat `actor_id`, `status_from`, `status_to`, `is_sla_overdue`, dan deskripsi audit.

Technical Notes:
Rujuk `docs/engineering/ARCHITECTURE.md` Bagian 1, `docs/governance/DECISIONS.md` (`ADR-005`), dan `AGENTS.md` Bagian 2.

Dependencies:
#1 (ISS-01)

Priority:
Critical

Estimated Effort:
5 jam (3 SP) — Mencakup enum 9 status, service transisi atomik + locking, evaluasi SLA, dan unit test.
```

### `ISS-03` (`#3`)
```markdown
Title: [SECURITY] Registrasi NIK 16 Digit, Office-Scoping Policy & Quick Login Demo
Epic / Modul: FR-01 / Autentikasi, RBAC & Keamanan
Labels: feature, backend, security, status:ready
Assignee: dzakyard

Description:
Memodifikasi alur Breeze untuk mendukung registrasi khusus `pemohon` (NIK 16 digit unik & No. HP), redirect login berbasis peran, middleware RBAC, `MutationRequestPolicy` berbasis `samsat_office_id`, serta endpoint Quick Login Demo `/demo-login/{accountKey}`.

Scope of Work:
- Perbarui `App\Http\Controllers\Auth\RegisteredUserController`: validasi `nik` (`digits:16`, `unique:users,nik`), `phone` (`string`, `max:20`), paksa `role = 'pemohon'`, redirect ke `/pemohon/dashboard`.
- Perbarui `App\Http\Controllers\Auth\AuthenticatedSessionController`: redirect `pemohon` -> `/pemohon/dashboard`, `petugas_samsat` -> `/petugas/dashboard`, serta terapkan `throttle:30,1` pada `POST /login`.
- Buat middleware `App\Http\Middleware\EnsureUserRole` dan daftarkan alias `role` di `bootstrap/app.php`.
- Buat `App\Policies\MutationRequestPolicy` (`view`, `revise`, `uploadPayment`, `downloadPdf`, `viewDocument`, `reviewDocuments`, `submitPhysicalCheck`, `issueEfiskal`, `issueVa`, `complete`, `reject`) yang memverifikasi kepemilikan `user_id` untuk pemohon dan kecocokan `samsat_office_id` pada tahap aktif untuk petugas (HTTP `403`).
- Buat `App\Http\Controllers\Auth\DemoLoginController` (`POST /demo-login/{accountKey}` dengan `throttle:30,1`, hanya aktif jika `config('app.demo_mode') === true`, else `404`).
- Siapkan struktur rute modular `routes/pemohon.php` & `routes/petugas.php` dan daftarkan di `routes/web.php`.

Acceptance Criteria:
- Registrasi hanya membuat user dengan `role = 'pemohon'` dan menolak NIK bukan 16 digit atau NIK duplikat (`422`).
- Petugas kantor X yang mengakses detail atau aksi berkas yang bukan wewenang kantornya ditolak dengan HTTP `403 Forbidden`.
- `POST /demo-login/sleman` saat `APP_DEMO_MODE=true` mengautentikasi `petugas.sleman@demo.id` dan redirect ke `/petugas/dashboard`; saat `APP_DEMO_MODE=false` mengembalikan `404`.

Technical Notes:
Rujuk `PRD.md` Modul 1 (`FR-01`), `ARCHITECTURE.md` Bagian 3, dan `AGENTS.md` Bagian 2.

Dependencies:
#1 (ISS-01)

Priority:
Critical

Estimated Effort:
5 jam (3 SP) — Mencakup modifikasi auth Breeze, middleware RBAC, Policy lengkap, DemoLoginController, dan pemisahan file rute.
```

### `ISS-04` (`#4`)
```markdown
Title: [UI] Layout SELARAS, Design Tokens, Lencana 9 Status & Toast Alpine.js
Epic / Modul: DESIGN / Sistem Visual & Komponen Global
Labels: feature, frontend, status:ready
Assignee: hengkerzero

Description:
Membangun fondasi tampilan global SELARAS (Smart Governance) yang responsif (`360px`–`1440px+`), kontras WCAG 2.1 Level AA, komponen lencana 9 status + `SLA Overdue`, serta komponen *toast notification* Alpine.js untuk menggantikan seluruh `alert()`/`confirm()`.

Scope of Work:
- Selaraskan konfigurasi build Vite & Tailwind (`package.json`, `vite.config.js`, `tailwind.config.js`, `resources/css/app.css`, `resources/js/app.js`) agar `npm run build` berjalan bersih tanpa konflik v3/v4.
- Buat layout utama `resources/views/layouts/selaras.blade.php` dan perbarui `resources/views/layouts/navigation.blade.php` dengan palet warna Navy/Slate-Blue, latar `slate-50`, garis `slate-200`, fokus `focus:ring-2`.
- Buat komponen Blade reusable:
  - `resources/views/components/status-badge.blade.php` (9 token warna sesuai `DESIGN.md` Bagian 3 + lencana merah `SLA Overdue`).
  - `resources/views/components/toast.blade.php` (Alpine.js membaca session flash `success`, `error`, `warning` + event browser custom tanpa `alert()`).
  - `resources/views/components/empty-state.blade.php` (ikon, pesan kontekstual, CTA).
- Buat helper formatting UI (`App\Support\SelarasFormatter`: masking NIK `3578********0002`, format Rupiah, dan format sisa waktu SLA).

Acceptance Criteria:
- `npm run build` berhasil menghasilkan `public/build/manifest.json` tanpa error.
- Seluruh 9 status dan overlay `SLA Overdue` merender warna dan label persis sesuai tabel di `DESIGN.md` dengan rasio kontras teks >= 4.5:1.
- Toast notification muncul otomatis dari flash session dan dapat ditutup lewat keyboard/tombol tanpa `window.alert()`.

Technical Notes:
Rujuk `DESIGN.md` Bagian 1–4 dan `AGENTS.md` Bagian 2 (dilarang memakai `alert()`/`confirm()`).

Dependencies:
-

Priority:
Critical

Estimated Effort:
4 jam (2 SP) — Mencakup penyelarasan Vite/Tailwind, layout utama, 3 komponen Blade + Alpine, dan helper formatter.
```

### `ISS-05` (`#5`)
```markdown
Title: [UI] Landing Page SELARAS (/) & Kalkulator Transparansi PNBP Interaktif
Epic / Modul: FR-02 / Landing Page & Kalkulator PNBP
Labels: feature, frontend, status:ready
Assignee: hengkerzero

Description:
Membangun halaman publik `/` yang memperkenalkan layanan SELARAS, alur mutasi 4 langkah, kolom cek tracking cepat ke `/verifikasi/{code}`, ringkasan statistik kepatuhan SLA publik, dan Kalkulator PNBP interaktif berbasis Alpine.js tanpa reload.

Scope of Work:
- Buat `App\Http\Controllers\LandingController` untuk `GET /` (kirim statistik SLA agregat publik dari `mutation_logs` atau fallback aman bila tabel masih kosong).
- Buat `resources/views/landing.blade.php` dengan komponen:
  - Hero branding **SELARAS — Sentral Layanan Registrasi & Mutasi Antar Samsat** + CTA daftar/ajukan.
  - Form pencarian cepat kode *tracking* (mengarahkan ke `/verifikasi/{tracking_code}`).
  - Ringkasan alur 4 langkah dan statistik kinerja SLA publik.
  - Kalkulator PNBP interaktif (Alpine.js < 100 ms tanpa reload): pilih kategori (`roda_2_3` / `roda_4_plus`) & jenis mutasi (`pindah_domisili` / `balik_nama`), tampilkan breakdown Asal (Rp150rb / Rp250rb) + Tujuan (STNK + TNKB + BPKB = Rp385rb / Rp675rb) + BBNKB II `Rp0` (UU HKPD) + Total `Rp535.000` / `Rp925.000` + catatan syarat Kuitansi Jual Beli Bermeterai untuk `balik_nama`.
  - Kotak *disclaimer* biaya variabel daerah (PKB, opsen PKB, SWDKLLJ, denda).
- Daftarkan route `GET /` di `routes/web.php`.

Acceptance Criteria:
- Memilih "Roda 4 atau Lebih" + "Mutasi + Balik Nama" langsung memperbarui total menjadi `Rp925.000` (Asal `Rp250.000` + Tujuan `Rp675.000`), BBNKB II `Rp0`, dan memunculkan info syarat Kuitansi dalam < 100 ms tanpa reload halaman.
- Halaman responsif rapi di lebar `360px` dan `1440px`.

Technical Notes:
Rujuk `PRODUCT.md` Bagian 3, `PRD.md` Modul 2 (`FR-02`), dan `SCREEN_INVENTORY.md` Halaman #1.

Dependencies:
#4 (ISS-04)

Priority:
High

Estimated Effort:
4 jam (2 SP) — Mencakup LandingController, halaman publik responsif, dan kalkulator Alpine.js sesuai PP 76/2020 & UU HKPD.
```

### `ISS-06` (`#6`)
```markdown
Title: [UI] Tampilan Registrasi Pemohon, Login & Panel Quick Login Demo 1-Klik
Epic / Modul: FR-01.1, FR-01.2, FR-01.5 / Autentikasi UI
Labels: feature, frontend, status:ready
Assignee: hengkerzero

Description:
Memperbarui halaman `/register` dan `/login` agar selaras dengan desain SELARAS, menambahkan kolom NIK 16 digit & No. HP pada registrasi, serta menyematkan panel Quick Login Demo 4 tombol saat `APP_DEMO_MODE=true`.

Scope of Work:
- Perbarui `resources/views/auth/register.blade.php` dengan input eksplisit `<label>` untuk Nama Lengkap, NIK (16 digit numerik), No. HP, Email, Password (>= 8 karakter), dan Konfirmasi Password.
- Perbarui `resources/views/auth/login.blade.php` dengan identitas SELARAS serta panel **Quick Login Demo (1-Klik)** yang dirender kondisional jika `config('app.demo_mode')` bernilai `true`:
  - `pemohon` (`pemohon@demo.id`)
  - `surabaya` (`petugas.surabaya@demo.id` — `SBY-01`)
  - `sleman` (`petugas.sleman@demo.id` — `SLM-01`)
  - `jogja` (`petugas.jogja@demo.id` — `YK-01`)
- Pastikan setiap tombol demo mengirim form `POST` ber-`@csrf` ke `route('demo.login', $accountKey)`.

Acceptance Criteria:
- Given pengguna membuka `/login` saat `APP_DEMO_MODE=true`, When menekan tombol "Petugas Samsat Sleman", Then sesi login aktif sebagai `petugas.sleman@demo.id` dan diarahkan ke `/petugas/dashboard`.
- Saat `APP_DEMO_MODE=false`, panel Quick Login Demo tidak muncul di HTML `/login`.
- Seluruh field form memiliki `<label>` eksplisit dan pesan error inline.

Technical Notes:
Rujuk `PRD.md` `FR-01.1` & `FR-01.5`, `START_HERE.md` Bagian 3, dan `SCREEN_INVENTORY.md` Halaman #2 & #3.

Dependencies:
#3 (ISS-03), #4 (ISS-04)

Priority:
High

Estimated Effort:
3 jam (2 SP) — Mencakup pembaruan view Breeze `register` & `login` plus panel 4 tombol demo.
```

### `ISS-07` (`#7`)
```markdown
Title: [FOUNDATION] Seeder Awal: 6 Kantor Samsat & 4 Akun Quick Login Demo
Epic / Modul: Foundation / Data Seeder Awal
Labels: feature, database, status:ready
Assignee: hengkerzero

Description:
Menyediakan seeder awal yang idempoten untuk 6 kantor Samsat dan 4 akun Quick Login Demo agar autentikasi, dashboard kantor, dan pengujian Sprint 1–2 dapat langsung berjalan setelah `php artisan migrate:fresh --seed`.

Scope of Work:
- Buat `database/seeders/SamsatOfficeSeeder.php` untuk 6 kantor wajib:
  - `SBY-01` (Samsat Surabaya Selatan), `MLG-01` (Samsat Malang Kota), `KDR-01` (Samsat Kediri Kota), `SLM-01` (Samsat Sleman), `YK-01` (Samsat Kota Yogyakarta), `SMG-01` (Samsat Semarang I).
- Buat `database/seeders/DemoUserSeeder.php` untuk 4 akun demo (`pemohon@demo.id` dengan NIK `3578010101010002`, `petugas.surabaya@demo.id`, `petugas.sleman@demo.id`, `petugas.jogja@demo.id`) beserta password hash standar demo.
- Daftarkan kedua seeder di `database/seeders/DatabaseSeeder.php` menggunakan `updateOrCreate`.

Acceptance Criteria:
- `php artisan migrate:fresh --seed` berhasil bersih dan menghasilkan tepat 6 baris `samsat_offices` dan 4 akun demo terhubung ke kantor yang benar.
- Menjalankan `php artisan db:seed` berulang kali tidak memunculkan error duplikasi unique key.

Technical Notes:
Rujuk `START_HERE.md` Bagian 3–4 dan `PRD.md` Bagian 9. Data 5 kasus pengajuan lengkap menyusul pada `ISS-22` setelah seluruh workflow & private storage siap.

Dependencies:
#1 (ISS-01)

Priority:
High

Estimated Effort:
2 jam (1 SP) — Mencakup 2 seeder master data idempoten dan registrasi di `DatabaseSeeder`.
```

### `ISS-08` (`#8`)
```markdown
Title: [FEATURE] Kontrak Adapter Eksternal (Dukcapil, ERI Polri, PaymentGateway)
Epic / Modul: ARCHITECTURE / Kontrak Adapter Pasca-MVP
Labels: feature, backend, integration, status:ready
Assignee: dzakyard

Description:
Mengabstraksi integrasi eksternal ke dalam pola Interface/Adapter melalui Service Container Laravel untuk simulasi MVP (cek NIK, cek duplikasi & rangka/mesin kendaraan, kalkulasi tarif & VA Single-Billing) yang siap disambungkan ke API produksi pasca-MVP.

Scope of Work:
- Buat interface di `app/Contracts/`:
  - `DukcapilServiceInterface` (`verifyNik(string $nik): array`)
  - `EriPolriServiceInterface` (`checkActiveDuplicate(string $plateNumber, string $chassisNo): ?MutationRequest`, `verifyPhysicalNumbers(Vehicle $vehicle, string $chassisNo, string $engineNo): bool`)
  - `PaymentGatewayInterface` (`calculatePnbp(string $vehicleCategory): array`, `createVirtualAccount(MutationRequest $request): string`)
- Buat implementasi simulasi MVP di `app/Services/Integrations/`:
  - `SimulatedDukcapilService`, `SimulatedEriPolriService`, `SimulatedPaymentGateway`.
- Daftarkan binding singleton/interface di `App\Providers\AppServiceProvider`.
- Buat unit test `tests/Unit/IntegrationAdaptersTest.php`.

Acceptance Criteria:
- `SimulatedPaymentGateway::calculatePnbp()` mengembalikan total `535000` (Asal `150000`, Tujuan `385000`) untuk `roda_2_3` dan `925000` (Asal `250000`, Tujuan `675000`) untuk `roda_4_plus`, serta format VA `8810 YYYY XXXXX`.
- `SimulatedEriPolriService::verifyPhysicalNumbers()` membandingkan nomor rangka & mesin secara *case-insensitive* dan tanpa spasi.
- `SimulatedEriPolriService::checkActiveDuplicate()` mengembalikan pengajuan aktif (status bukan `completed`/`rejected`) jika `plate_number` atau `chassis_no` cocok.

Technical Notes:
Rujuk `ARCHITECTURE.md` Bagian 4 dan `PRD.md` Bagian 8.3.

Dependencies:
#1 (ISS-01)

Priority:
High

Estimated Effort:
4 jam (2 SP) — Mencakup 3 kontrak interface, 3 service simulasi MVP, container binding, dan unit test.
```

### `ISS-09` (`#9`)
```markdown
Title: [FEATURE] Backend Pengajuan Mutasi, Anti-Duplikasi Aktif & Private Storage Viewer
Epic / Modul: FR-03 / Pengajuan Mutasi & Private Storage
Labels: feature, backend, security, status:ready
Assignee: dzakyard

Description:
Mengimplementasikan penyimpanan pengajuan mutasi baru (`POST /pemohon/pengajuan`), validasi rute & berkas privat, pencegahan duplikasi kendaraan aktif, rollback file otomatis bila DB gagal, serta endpoint stream berkas privat terotorisasi `/dokumen/{docId}/lihat`.

Scope of Work:
- Buat `App\Http\Requests\Pemohon\StoreMutationRequest`:
  - Validasi `mutation_type` (`pindah_domisili`/`balik_nama`), data kendaraan (`plate_number`, `vehicle_category`, `brand_model`, `manufacture_year`, `color`, `chassis_no`, `engine_no`, `registered_owner_name`), `origin_office_id != dest_office_id` (pesan *"Samsat Asal dan Samsat Tujuan harus berbeda"*), `helper_office_id` boleh sama dengan `dest_office_id`.
  - Validasi berkas wajib: `ktp`, `stnk`, `bpkb` + `kuitansi` jika `balik_nama` (`mimes:jpg,jpeg,png,pdf|max:2048`).
  - Cek anti-duplikasi via `EriPolriServiceInterface`: tolak (`422`) dengan pesan *"Kendaraan ini masih memiliki proses mutasi aktif dengan kode {tracking_code}"*.
- Buat `App\Http\Controllers\Pemohon\MutationController@store`:
  - Simpan berkas ke disk `local` (`storage/app/private/documents/{tracking_code}/...`).
  - Bungkus `DB::transaction()`: buat `Vehicle`, `MutationRequest` (`MUT-YYYY-XXXXX`, `pnbp_total`, status `pending_doc_check`, `sla_deadline = now()->addHours(24)`), `MutationDocument`, dan log awal via `MutationWorkflowService`. Hapus file terunggah jika exception terjadi.
- Buat `App\Http\Controllers\DocumentController@show` (`GET /dokumen/{docId}/lihat`) dengan `$this->authorize('viewDocument', $document->mutationRequest)` dan `response()->file()`.

Acceptance Criteria:
- Pengajuan dengan `origin_office_id == dest_office_id` gagal validasi; `helper_office_id == dest_office_id` berhasil disimpan.
- Pengajuan dengan `plate_number` atau `chassis_no` yang masih aktif mengembalikan `422` beserta kode tracking aktif.
- File tersimpan di `storage/app/private/documents` (tidak bisa diakses dari URL `/storage/...`), dan `GET /dokumen/{docId}/lihat` mengembalikan `403` bagi pengguna tanpa hak akses.

Technical Notes:
Rujuk `PRD.md` Modul 3 (`FR-03`), `SCREEN_INVENTORY.md` Bagian 2–3, dan `AGENTS.md` Bagian 2.

Dependencies:
#2 (ISS-02), #3 (ISS-03), #8 (ISS-08)

Priority:
Critical

Estimated Effort:
5 jam (3 SP) — Mencakup FormRequest kompleks, penyimpanan transaksi + cleanup file, dan private file streaming controller.
```

### `ISS-10` (`#10`)
```markdown
Title: [FEATURE] Backend Review Per Dokumen Petugas & Revisi Parsial Pemohon (Guard 409)
Epic / Modul: FR-04 / Pemeriksaan Berkas & Revisi Parsial
Labels: feature, backend, security, status:ready
Assignee: dzakyard

Description:
Mengimplementasikan aksi review per berkas oleh Petugas Samsat Asal (`review-berkas`) yang mengunci dokumen sah dan mewajibkan catatan jika menolak, serta endpoint unggah ulang parsial oleh Pemohon (`revisi/{docId}`) dengan guard HTTP `409`.

Scope of Work:
- Buat `App\Http\Requests\Petugas\ReviewDocumentsRequest` (validasi array `decisions[doc_id]` bernilai `approved`/`rejected`, serta wajib `notes[doc_id]` jika `rejected`).
- Buat `App\Http\Controllers\Petugas\MutationController@reviewDocuments` (`POST /petugas/pengajuan/{code}/review-berkas`):
  - Otorisasi `reviewDocuments` (`origin_office_id` match, status `pending_doc_check`).
  - Simpan status tiap `mutation_documents` (`verified_by`, `review_notes`) dalam `DB::transaction()` + `lockForUpdate()`.
  - Jika >= 1 dokumen `rejected` -> `revision_needed` (`sla_deadline = null`); jika semua `approved` -> `awaiting_helper_check` (`sla_deadline = null`).
- Buat `App\Http\Controllers\Pemohon\MutationController@reviseDocument` (`POST /pemohon/pengajuan/{code}/revisi/{docId}`):
  - Otorisasi `revise` (`user_id` match).
  - Validasi `file` (`mimes:jpg,jpeg,png,pdf|max:2048`).
  - Kembalikan HTTP `409 Conflict` jika dokumen target sudah `approved`.
  - Simpan file baru di private disk, hapus file lama setelah transaksi sukses, ubah dokumen jadi `pending`, dan jika tidak ada lagi dokumen `rejected`, transisikan status ke `pending_doc_check` (`sla_deadline = now()->addHours(24)`).

Acceptance Criteria:
- Menolak 1 berkas tanpa mengisi catatan mengembalikan `422`.
- Menyetujui `ktp` & `stnk` lalu menolak `bpkb` memindahkan status ke `revision_needed` dengan `sla_deadline = null`.
- Percobaan `POST /revisi/{docId}` pada berkas yang sudah `approved` ditolak dengan `409`.
- Setelah semua berkas `rejected` diunggah ulang, status otomatis kembali ke `pending_doc_check` (+24 jam).

Technical Notes:
Rujuk `PRD.md` Modul 4 (`FR-04`), `ARCHITECTURE.md` Bagian 1, dan `AGENTS.md` Bagian 2.

Dependencies:
#2 (ISS-02), #3 (ISS-03), #9 (ISS-09)

Priority:
Critical

Estimated Effort:
5 jam (3 SP) — Mencakup validasi per-dokumen, lock transaksi revisi parsial, guard 409, dan cleanup file lama.
```

### `ISS-11` (`#11`)
```markdown
Title: [UI] Form Mutasi Multi-Step 3 Langkah (/pemohon/pengajuan/baru) & Dashboard Pemohon
Epic / Modul: FR-03 / Portal Pemohon UI
Labels: feature, frontend, status:ready
Assignee: hengkerzero

Description:
Membangun halaman `/pemohon/dashboard` (daftar pengajuan, lencana status, indikator aksi mendesak, empty state) dan formulir pengajuan mutasi 3 langkah berbasis Alpine.js pada `/pemohon/pengajuan/baru`.

Scope of Work:
- Tambahkan `index` dan `create` pada `App\Http\Controllers\Pemohon\MutationController`:
  - `index`: query pengajuan user dengan *eager loading* `with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])` dan kirim ke view.
  - `create`: kirim daftar `SamsatOffice` terurut untuk dropdown rute.
- Buat `resources/views/pemohon/dashboard.blade.php` dengan kartu/tabel responsif, lencana status, indikator aksi mendesak (`revision_needed` / `awaiting_payment`), serta `x-empty-state` dengan CTA "Ajukan Mutasi Baru".
- Buat `resources/views/pemohon/create.blade.php` dengan 3-step Alpine.js wizard:
  - Step 1: Jenis layanan (`pindah_domisili`/`balik_nama`) + data kendaraan.
  - Step 2: Pilih Samsat Asal, Samsat Bantuan, Samsat Tujuan + preview biaya PNBP + peringatan inline jika `Asal == Tujuan`.
  - Step 3: Unggah berkas (`ktp`, `stnk`, `bpkb`, dan `kuitansi` dinamis saat `balik_nama`), validasi ekstensi/ukuran client-side.
  - Pertahankan seluruh input `old()` saat validasi server gagal dan tampilkan tautan ke pengajuan aktif jika error duplikasi `422` muncul.

Acceptance Criteria:
- Pemohon baru melihat *empty state* bersih beserta CTA menuju `/pemohon/pengajuan/baru`.
- Jika file tidak valid diunggah dan server mengembalikan `422`, seluruh field teks tetap terisi (`old()`) dan error tampil per kolom file.
- Mengganti jenis layanan ke `balik_nama` otomatis memunculkan kolom unggah wajib `kuitansi`.

Technical Notes:
Rujuk `SCREEN_INVENTORY.md` Halaman #5 & #6, `DESIGN.md`, dan `PRD.md` Bagian 4.2.

Dependencies:
#4 (ISS-04), #9 (ISS-09)

Priority:
Critical

Estimated Effort:
5 jam (3 SP) — Mencakup 2 method controller + 2 view kompleks (dashboard & wizard 3 langkah Alpine.js).
```

### `ISS-12` (`#12`)
```markdown
Title: [UI] Halaman Detail Progres Pemohon (/pemohon/pengajuan/{code}) & Revisi Parsial
Epic / Modul: FR-04.3 / Detail Progres & Revisi Pemohon UI
Labels: feature, frontend, status:ready
Assignee: hengkerzero

Description:
Membangun halaman `/pemohon/pengajuan/{code}` untuk pemohon melacak progres layaknya resi pengiriman, melihat sisa SLA atau batas kedatangan cek fisik, mempratinjau dokumen via `/dokumen/{docId}/lihat`, dan mengunggah ulang khusus berkas yang ditolak.

Scope of Work:
- Tambahkan `show` pada `App\Http\Controllers\Pemohon\MutationController` (otorisasi `view`, eager load `vehicle`, `originOffice`, `helperOffice`, `destOffice`, `documents`, `logs.actor`).
- Buat `resources/views/pemohon/show.blade.php` dengan struktur modular (siap ditempeli panel PDF/VA/Tiket di `ISS-20`):
  - Header ringkasan kode tracking, status badge, rute 3 Samsat, dan blok SLA (countdown +24j/+12j atau info *"Batas Kedatangan Cek Fisik Pemohon: 7 hari sejak persetujuan berkas"* pada `awaiting_helper_check`).
  - Timeline vertikal `mutation_logs` berurutan kronologis.
  - Daftar berkas yang diunggah: tombol pratinjau `/dokumen/{docId}/lihat`, lencana hijau terkunci untuk `approved`, serta catatan `review_notes` + form unggah ulang parsial khusus untuk berkas `rejected` saat status `revision_needed`.

Acceptance Criteria:
- Pada kasus `revision_needed` di mana `ktp` & `stnk` `approved` dan `bpkb` `rejected`, hanya kartu `bpkb` yang menampilkan form unggah ulang dan `ktp`/`stnk` menampilkan indikator terkunci.
- Pemohon B yang mengakses `/pemohon/pengajuan/{code}` milik Pemohon A mendapat `403 Forbidden`.

Technical Notes:
Rujuk `SCREEN_INVENTORY.md` Halaman #7, `PRD.md` `FR-04.2`–`FR-04.3`, dan `DESIGN.md`.

Dependencies:
#4 (ISS-04), #10 (ISS-10)

Priority:
Critical

Estimated Effort:
4 jam (2 SP) — Mencakup controller `show`, timeline resi, dan blok UI revisi parsial per dokumen.
```

### `ISS-13` (`#13`)
```markdown
Title: [UI] Dashboard Antrean Petugas 3 Tab (/petugas/dashboard) & Workspace Review Berkas
Epic / Modul: FR-01.4, FR-04.1 / Portal Petugas Samsat
Labels: feature, frontend, backend, status:ready
Assignee: hengkerzero

Description:
Membangun dashboard kerja Petugas Samsat dengan 3 tab dinamis berbasis `samsat_office_id` (*Mutasi Keluar*, *Cek Fisik Bantuan*, *Mutasi Masuk*) lengkap dengan lencana jumlah antrean aktif dan penanda merah `SLA Overdue`, serta workspace detail untuk tahap review berkas awal.

Scope of Work:
- Buat `App\Http\Controllers\Petugas\DashboardController@index` (`GET /petugas/dashboard`):
  - Hitung & query 3 kelompok antrean dengan *eager loading* `with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])`:
    1. *Mutasi Keluar*: `origin_office_id == user.samsat_office_id` pada status `pending_doc_check`, `origin_clearance` (plus daftar historis ringkas jika perlu).
    2. *Cek Fisik Bantuan*: `helper_office_id == user.samsat_office_id` pada status `awaiting_helper_check`.
    3. *Mutasi Masuk*: `dest_office_id == user.samsat_office_id` pada status `dest_registration`, `payment_verification`.
- Buat `App\Http\Controllers\Petugas\MutationController@show` (`GET /petugas/pengajuan/{code}`) terproteksi `MutationRequestPolicy@view`.
- Buat `resources/views/petugas/dashboard.blade.php` (3 tab Alpine.js / query param `?tab=`, badge jumlah aktif, penanda merah `SLA Overdue`, `x-empty-state` jika tab 0 berkas).
- Buat `resources/views/petugas/show.blade.php` dengan informasi kendaraan/rute/timeline dan panel aksi tahap `pending_doc_check` (radio/toggle Setujui vs Tolak + input catatan wajib per dokumen) + modal konfirmasi Tolak Permanen.

Acceptance Criteria:
- Petugas Surabaya Selatan (`SBY-01`) melihat berkas `SBY-01` di Tab *Mutasi Keluar*, sementara berkas di mana `SBY-01` adalah `helper_office` muncul di Tab *Cek Fisik Bantuan*.
- Berkas dengan `sla_deadline < now()` menampilkan lencana merah tegas `SLA Overdue`.
- Tidak ada N+1 query pada daftar antrean.

Technical Notes:
Rujuk `PRD.md` `FR-01.3`–`FR-01.4`, `SCREEN_INVENTORY.md` Halaman #8 & #9, dan `AGENTS.md` Bagian 2.

Dependencies:
#3 (ISS-03), #4 (ISS-04), #10 (ISS-10)

Priority:
Critical

Estimated Effort:
5 jam (3 SP) — Mencakup DashboardController 3 tab anti-N+1, workspace controller `show`, dan 2 view kerja petugas.
```

### `ISS-14` (`#14`)
```markdown
Title: [FEATURE] Cek Fisik Bantuan Digital, Validasi Hash SHA-256 & Tolak Permanen
Epic / Modul: FR-05 / Cek Fisik Bantuan & Penolakan Permanen
Labels: feature, backend, security, status:ready
Assignee: dzakyard

Description:
Mengimplementasikan endpoint verifikasi Cek Fisik Bantuan oleh Petugas Samsat Bantuan (`cek-fisik`) lengkap dengan pencocokan nomor rangka/mesin tanpa spasi & *case-insensitive*, pembangkitan hash `SHA-256`, serta aksi penolakan permanen (`tolak`) untuk setiap kantor tahap aktif.

Scope of Work:
- Buat `App\Http\Requests\Petugas\CheckPhysicalRequest` (`chassis_no`, `engine_no`, `foto_gesek` wajib `mimes:jpg,jpeg,png,pdf|max:2048`).
- Buat `App\Http\Requests\Petugas\RejectMutationRequest` (`rejection_reason` wajib).
- Tambahkan `submitPhysicalCheck` (`POST /petugas/pengajuan/{code}/cek-fisik`) pada `Petugas\MutationController`:
  - Otorisasi `submitPhysicalCheck` (`helper_office_id` match & status `awaiting_helper_check`).
  - Bandingkan input via `EriPolriServiceInterface::verifyPhysicalNumbers()`. Jika tidak cocok -> kembalikan `422` dengan pesan ketidakcocokan eksplisit.
  - Jika cocok 100%, simpan file `cek_fisik` di private disk, hitung `physical_check_hash = hash('sha256', "{$trackingCode}|{$chassisNo}|{$engineNo}|{$timestamp}")`, isi `physical_checked_at`, dan transisikan via `MutationWorkflowService` ke `origin_clearance` (`sla_deadline = now()->addHours(24)`).
- Tambahkan `reject` (`POST /petugas/pengajuan/{code}/tolak`) dengan otorisasi `reject` pada kantor tahap aktif -> status `rejected`, `sla_deadline = null`, simpan `rejection_reason`.

Acceptance Criteria:
- Input rangka/mesin dengan variasi huruf kecil/spasi yang setara tetap lulus kecocokan 100% dan menyimpan `physical_check_hash` 64 karakter hex.
- Ketidakcocokan 1 karakter pada nomor rangka/mesin memblokir transisi (`422`) tanpa menyimpan file yatim.
- Petugas luar `helper_office_id` ditolak `403`.

Technical Notes:
Rujuk `PRD.md` Modul 5 (`FR-05`), `ARCHITECTURE.md` Bagian 1 & 3, dan `AGENTS.md` Bagian 2.

Dependencies:
#2 (ISS-02), #3 (ISS-03), #8 (ISS-08)

Priority:
Critical

Estimated Effort:
5 jam (3 SP) — Mencakup 2 FormRequest, endpoint cek fisik + hash SHA-256 + rollback file, dan endpoint tolak permanen.
```

### `ISS-15` (`#15`)
```markdown
Title: [FEATURE] Pengesahan Cabut Berkas (e-Fiskal) & Penerbitan Single-Billing VA
Epic / Modul: FR-06.1, FR-06.3 / Cabut Berkas & Single-Billing
Labels: feature, backend, status:ready
Assignee: dzakyard

Description:
Mengimplementasikan aksi pengesahan cabut berkas oleh Petugas Samsat Asal (`terbitkan-efiskal`) serta penerbitan nomor Virtual Account Single-Billing PNBP oleh Petugas Samsat Tujuan (`terbitkan-va`).

Scope of Work:
- Tambahkan `issueEfiskal` (`POST /petugas/pengajuan/{code}/terbitkan-efiskal`) pada `Petugas\MutationController`:
  - Otorisasi `issueEfiskal` (`origin_office_id` match & status `origin_clearance`).
  - Pastikan `physical_check_hash` sudah terisi.
  - Generate `fiscal_number` unik format `FISK/{OFFICE_CODE}/YYYY/MM/XXXXX`, set `temp_permit_expires_at = today()->addDays(30)`, transisikan ke `dest_registration` (`sla_deadline = now()->addHours(24)`) + catat `is_sla_overdue`.
- Tambahkan `issueVa` (`POST /petugas/pengajuan/{code}/terbitkan-va`) pada `Petugas\MutationController`:
  - Otorisasi `issueVa` (`dest_office_id` match & status `dest_registration`).
  - Generate `virtual_account_no` via `PaymentGatewayInterface` (`8810 YYYY XXXXX`), transisikan ke `awaiting_payment` (`sla_deadline = null`) + catat `is_sla_overdue`.

Acceptance Criteria:
- Setelah `terbitkan-efiskal`, `fiscal_number` sesuai pola `FISK/{OFFICE_CODE}/YYYY/MM/XXXXX`, `temp_permit_expires_at` = hari ini + 30 hari, status menjadi `dest_registration`, dan antrean muncul di Tab *Mutasi Masuk* milik `dest_office`.
- Setelah `terbitkan-va`, `virtual_account_no` terisi dan status menjadi `awaiting_payment` dengan `sla_deadline = null`.
- Aksi ganda simultan oleh 2 petugas di kantor sama ditangani aman oleh `lockForUpdate()` dengan pesan konflik tanpa duplikasi nomor e-Fiskal/VA.

Technical Notes:
Rujuk `PRD.md` Modul 6 (`FR-06.1`, `FR-06.3`) dan `ARCHITECTURE.md` Bagian 1.

Dependencies:
#2 (ISS-02), #8 (ISS-08), #14 (ISS-14)

Priority:
Critical

Estimated Effort:
3 jam (2 SP) — Mencakup 2 endpoint transisi backend beserta generator nomor fiskal & VA atomik.
```

### `ISS-16` (`#16`)
```markdown
Title: [FEATURE] Unggah Bukti Bayar Pemohon & Finalisasi Pelat Baru (TNKB + Jadwal)
Epic / Modul: FR-07.1, FR-07.2 / Pembayaran & Finalisasi Mutasi
Labels: feature, backend, status:ready
Assignee: dzakyard

Description:
Mengimplementasikan unggah bukti bayar Single-Billing VA oleh pemohon (`bayar`) dan validasi pelunasan + penetapan nomor pelat baru (TNKB) & jadwal pengambilan oleh Petugas Samsat Tujuan (`selesaikan`).

Scope of Work:
- Tambahkan `submitPayment` (`POST /pemohon/pengajuan/{code}/bayar`) pada `Pemohon\MutationController`:
  - Otorisasi `uploadPayment` (`user_id` match).
  - Tolak HTTP `409` jika status bukan `awaiting_payment`.
  - Validasi `bukti_bayar` (`mimes:jpg,jpeg,png,pdf|max:2048`), simpan ke private disk, buat record `MutationDocument` (`doc_type = bukti_bayar`), transisikan ke `payment_verification` (`sla_deadline = now()->addHours(12)`).
- Buat `App\Http\Requests\Petugas\CompleteMutationRequest`:
  - Validasi `new_plate_number` wajib & cocok regex TNKB `^[A-Z]{1,2}\s[0-9]{1,4}\s[A-Z]{1,3}$` (ADR-006).
  - Validasi `pickup_schedule` wajib.
- Tambahkan `complete` (`POST /petugas/pengajuan/{code}/selesaikan`) pada `Petugas\MutationController`:
  - Otorisasi `complete` (`dest_office_id` match & status `payment_verification`).
  - Simpan `vehicles.new_plate_number` & `mutation_requests.pickup_schedule`, transisikan ke `completed` (`sla_deadline = null`) + catat `is_sla_overdue`.

Acceptance Criteria:
- Unggah `bukti_bayar` saat status bukan `awaiting_payment` ditolak dengan `409`.
- Input pelat baru yang melanggar pola TNKB (mis. `AB1234XY` tanpa spasi atau angka berlebih) ditolak `422`.
- Input valid (`AB 4821 XY`) menyelesaikan mutasi ke `completed`, menyimpan `new_plate_number` pada `vehicles`, dan `pickup_schedule` pada `mutation_requests`.

Technical Notes:
Rujuk `PRD.md` `FR-07.1`–`FR-07.2`, `DECISIONS.md` (`ADR-006`), dan `ARCHITECTURE.md` Bagian 1.

Dependencies:
#2 (ISS-02), #15 (ISS-15)

Priority:
Critical

Estimated Effort:
3 jam (2 SP) — Mencakup endpoint pembayaran pemohon, FormRequest TNKB, dan endpoint finalisasi petugas.
```

### `ISS-17` (`#17`)
```markdown
Title: [TEST] Feature Test Keamanan, RBAC 403, Private Storage, Revisi 409 & Concurrency
Epic / Modul: NFR Security / Automated Security Testing
Labels: testing, security, backend, status:ready
Assignee: dzakyard

Description:
Menyusun rangkaian Feature Test otomatis untuk memverifikasi seluruh guardrail keamanan dan integritas data pada backend (RBAC `403`, IDOR pemohon/petugas lintas kantor, private storage, `409` revisi/bayar, duplikasi `422`, dan simulasi race condition `lockForUpdate()`).

Scope of Work:
- Buat `tests/Feature/AuthAndPolicyTest.php`:
  - Registrasi validasi NIK 16 digit & paksa role `pemohon`.
  - Redirect login per peran & Quick Login Demo (`APP_DEMO_MODE=true` vs `false`).
  - Uji `403 Forbidden` lintas pemohon dan lintas `samsat_office_id` pada semua aksi petugas dan `/dokumen/{docId}/lihat`.
- Buat `tests/Feature/WorkflowGuardAndConcurrencyTest.php`:
  - Uji penolakan duplikasi aktif `plate_number`/`chassis_no` (`422`).
  - Uji `origin_office_id == dest_office_id` (`422`) vs `helper_office_id == dest_office_id` (sukses).
  - Uji `409 Conflict` saat revisi dokumen `approved` dan saat bayar di status non-`awaiting_payment`.
  - Uji skenario konflik aksi ganda (`WorkflowConflictException` -> redirect + flash toast error).
  - Uji validasi cek fisik mismatch (`422`) & regex TNKB (`422`).

Acceptance Criteria:
- `php artisan test --filter=AuthAndPolicyTest` dan `WorkflowGuardAndConcurrencyTest` lulus 100% tanpa skip atau relaksasi assertion.
- Minimal 12 skenario test negatif & keamanan terverifikasi otomatis.

Technical Notes:
Rujuk `WORKFLOW.md` Bagian 3, `PRD.md` Bagian 4.2 & 5.2, dan `AGENTS.md` Bagian 2–3.

Dependencies:
#9 (ISS-09), #10 (ISS-10), #14 (ISS-14)

Priority:
Critical

Estimated Effort:
4 jam (2 SP) — Mencakup penulisan & verifikasi test suite keamanan, policy, validasi guard, dan concurrency.
```

### `ISS-18` (`#18`)
```markdown
Title: [PDF-QR] Generator PDF On-The-Fly Surat Jalan & e-Fiskal dengan QR Code SVG
Epic / Modul: FR-06.2 / Dokumen Resmi PDF + QR SVG
Labels: feature, pdf-qr, backend, frontend, status:ready
Assignee: hengkerzero

Description:
Mengimplementasikan generator PDF *on-the-fly* menggunakan `barryvdh/laravel-dompdf` dan `simplesoftwareio/simple-qrcode` berformat SVG *base64 data URI* (tanpa `imagick`) untuk Surat Jalan Sementara Digital (berlaku 30 hari) dan e-Fiskal Digital.

Scope of Work:
- Buat `App\Http\Controllers\PdfDocumentController@download` (`GET /dokumen/{code}/pdf/{kind}`):
  - Validasi `kind` hanya `surat_jalan` atau `efiskal` (`404` selain itu).
  - Otorisasi `downloadPdf` pada `MutationRequestPolicy` (pemilik atau petugas kantor terkait, dan status wajib berada pada `dest_registration`..`completed`, selain itu `403`).
  - Generate QR Code via `QrCode::format('svg')->size(130)->generate(route('public.verify', $request->tracking_code))`, encode ke `data:image/svg+xml;base64,...`.
  - Tangani exception render DomPDF: catat ke `storage/logs/laravel.log` dan kembalikan redirect + toast error ramah.
- Buat template A4 potret ber-CSS klasik (tanpa CSS Grid kompleks agar kompatibel DomPDF):
  - `resources/views/pdf/surat-jalan.blade.php` (kop SELARAS, data kendaraan & rute, `temp_permit_expires_at`, QR SVG, URL `/verifikasi/{tracking_code}`, `fiscal_number`, potongan `physical_check_hash`).
  - `resources/views/pdf/efiskal.blade.php` (kop SELARAS, nomor fiskal resmi, rincian alokasi PNBP Asal/Tujuan, hash cek fisik, QR SVG, stempel digital).

Acceptance Criteria:
- `GET /dokumen/{code}/pdf/surat_jalan` & `efiskal` pada status `pending_doc_check`..`origin_clearance` mengembalikan `403`.
- Mulai status `dest_registration` hingga `completed`, kedua PDF terunduh sebagai `application/pdf` dalam < 3 detik tanpa ekstensi `imagick`, dan QR SVG mengarah tepat ke `/verifikasi/{tracking_code}`.

Technical Notes:
Rujuk `DESIGN.md` Bagian 5, `DECISIONS.md` (`ADR-004`), `SCREEN_INVENTORY.md` Bagian 2, dan `AGENTS.md` Bagian 2.

Dependencies:
#3 (ISS-03), #15 (ISS-15)

Priority:
Critical

Estimated Effort:
5 jam (3 SP) — Mencakup controller PDF, integrasi QR SVG base64, error fallback logging, dan 2 template CSS A4 DomPDF.
```

### `ISS-19` (`#19`)
```markdown
Title: [UI] Panel Workspace Petugas: Cek Fisik, e-Fiskal, VA & Finalisasi Pelat Baru
Epic / Modul: FR-05..FR-07 / Workspace Eksekusi Petugas
Labels: feature, frontend, status:ready
Assignee: hengkerzero

Description:
Melengkapi `resources/views/petugas/show.blade.php` dengan panel aksi kontekstual per tahap untuk Cek Fisik Bantuan (`awaiting_helper_check`), Pengesahan Cabut Berkas & e-Fiskal (`origin_clearance`), Penerbitan VA Single-Billing (`dest_registration`), serta Verifikasi Pembayaran & Finalisasi Pelat Baru (`payment_verification`).

Scope of Work:
- Buat partial Blade modular di `resources/views/petugas/partials/`:
  - `_physical-check-panel.blade.php` (input nomor rangka & mesin, unggah foto gesek `cek_fisik`, peringatan mismatch merah, tombol tolak permanen jika tidak cocok).
  - `_origin-clearance-panel.blade.php` (tampilkan `physical_check_hash`, link pratinjau foto gesek `/dokumen/{docId}/lihat`, tombol "Sahkan Cabut Berkas & Terbitkan e-Fiskal").
  - `_dest-registration-panel.blade.php` (ringkasan e-Fiskal, link unduh PDF e-Fiskal/Surat Jalan, rincian alokasi PNBP Asal vs Tujuan, tombol "Terbitkan VA Single-Billing").
  - `_payment-verification-panel.blade.php` (pratinjau bukti bayar `/dokumen/{docId}/lihat`, input `new_plate_number` berpola TNKB + contoh `AB 4821 XY`, input `pickup_schedule`, tombol "Validasi & Selesaikan Mutasi").
- Tampilkan panel kontekstual sesuai status aktif dan pastikan seluruh error/konflik muncul lewat `x-toast` Alpine.js.

Acceptance Criteria:
- Petugas Bantuan (`SLM-01`) pada kasus `MUT-2026-00142` melihat panel input Cek Fisik dan dapat menyelesaikan tahap hingga berpindah ke Samsat Asal (`SBY-01`).
- Petugas Tujuan (`YK-01`) pada kasus `MUT-2026-00130` melihat pratinjau bukti bayar, form pelat baru TNKB, dan jadwal ambil.
- Tidak ada `alert()` atau `confirm()` bawaan browser yang dipakai.

Technical Notes:
Rujuk `SCREEN_INVENTORY.md` Halaman #9, `DESIGN.md`, dan `PRD.md` `FR-05`–`FR-07`.

Dependencies:
#13 (ISS-13), #14 (ISS-14), #16 (ISS-16)

Priority:
Critical

Estimated Effort:
5 jam (3 SP) — Mencakup 4 partial UI workspace petugas sesuai status & validasi inline.
```

### `ISS-20` (`#20`)
```markdown
Title: [UI] Portal Pemohon: Unduh PDF, Bayar VA & Tiket Final Serah Dokumen Lama
Epic / Modul: FR-06.2, FR-07.1, FR-07.2 / Portal Pemohon Tahap Lanjut
Labels: feature, frontend, status:ready
Assignee: hengkerzero

Description:
Melengkapi halaman detail pemohon (`/pemohon/pengajuan/{code}`) untuk tahap `dest_registration` hingga `completed`: tombol unduh PDF Surat Jalan & e-Fiskal, panel tagihan Virtual Account Single-Billing + unggah bukti bayar, serta tiket final pengambilan dokumen baru lengkap dengan peringatan wajib serah dokumen fisik lama.

Scope of Work:
- Tambahkan blok kondisional/partial pada `resources/views/pemohon/show.blade.php`:
  - Mulai status `dest_registration` s.d. `completed`: tampilkan tombol unduh **Surat Jalan Sementara (PDF)** (`temp_permit_expires_at`) dan **e-Fiskal Digital (PDF)** (`fiscal_number`).
  - Pada status `awaiting_payment`: tampilkan nomor `virtual_account_no` dengan tombol salin cepat (Alpine.js + toast), rincian alokasi kas Samsat Asal + Tujuan + `pnbp_total`, dan form unggah `bukti_bayar`.
  - Pada status `completed`: tampilkan kartu tiket pelat nomor baru (`vehicles.new_plate_number`), `pickup_schedule`, serta kotak peringatan kontras tinggi wajib berisi teks resmi dari `DESIGN.md`: *"Wajib membawa & menyerahkan STNK, BPKB, dan TNKB (pelat nomor) fisik lama untuk penarikan/pemusnahan saat mengambil dokumen baru di Samsat Tujuan."*

Acceptance Criteria:
- Sebelum status `dest_registration`, tombol unduh PDF tidak ditampilkan.
- Pada status `awaiting_payment`, pemohon dapat menyalin VA dan mengunggah struk bayar untuk masuk ke `payment_verification`.
- Pada status `completed`, pelat baru, jadwal ambil, dan teks peringatan penyerahan STNK/BPKB/TNKB fisik lama tampil menonjol.

Technical Notes:
Rujuk `DESIGN.md` Bagian 4, `SCREEN_INVENTORY.md` Halaman #7, dan `PRD.md` `FR-06.2`, `FR-07.1`, `FR-07.2`.

Dependencies:
#12 (ISS-12), #16 (ISS-16), #18 (ISS-18)

Priority:
High

Estimated Effort:
4 jam (2 SP) — Mencakup panel PDF, blok VA + copy clipboard + upload bukti bayar, dan tiket final completed.
```

### `ISS-21` (`#21`)
```markdown
Title: [SECURITY] Verifikasi Publik QR (/verifikasi/{tracking_code}), Masking NIK & Rate Limit
Epic / Modul: FR-07.5 / Verifikasi Publik & Privasi Data
Labels: feature, security, backend, frontend, status:ready
Assignee: dzakyard

Description:
Membangun halaman verifikasi publik tanpa login (`/verifikasi/{tracking_code}`) untuk Polantas dan masyarakat umum dengan rate limiting `throttle:30,1`, penyamaran NIK, proteksi nol kebocoran berkas privat, serta halaman Not Found yang ramah.

Scope of Work:
- Buat `App\Http\Controllers\PublicVerificationController@show` (`GET /verifikasi/{tracking_code}`) dengan middleware `throttle:30,1`:
  - Query `MutationRequest` berdasarkan `tracking_code` (case-insensitive trim) bersama relasi aman (`vehicle`, `originOffice`, `helperOffice`, `destOffice`, `logs`). **Dilarang** memuat URL/path `mutation_documents`.
  - Jika tidak ditemukan, kembalikan status `404` dengan view ramah `resources/views/public/verify-not-found.blade.php` (form cari ulang & contoh format `MUT-2026-XXXXX`).
- Buat `resources/views/public/verify.blade.php`:
  - Tampilkan status terkini (`x-status-badge`), keabsahan Surat Jalan (`temp_permit_expires_at`) & e-Fiskal (`fiscal_number`), `physical_check_hash`, rute 3 Samsat, data kendaraan (nopol lama/baru, merk/tahun/warna), nama pemilik + **NIK tersamar** (`3578********0002`), dan timeline progres.
  - Pastikan nomor telepon, alamat, dan URL berkas privat (`/dokumen/...`) tidak pernah dirender dalam HTML.

Acceptance Criteria:
- Akses `/verifikasi/MUT-2026-00119` tanpa login mengembalikan `200 OK`, menampilkan status `Mutasi Selesai`, `fiscal_number`, `physical_check_hash`, NIK tersamar `3578********0002`, dan nol tautan `/dokumen/` atau nomor HP di HTML.
- Akses kode salah mengembalikan `404` ramah disertai form pencarian ulang.
- Permintaan ke-31 dalam 1 menit dari IP sama mengembalikan `429 Too Many Requests`.

Technical Notes:
Rujuk `PRD.md` `FR-07.5` & Bagian 5.2, `SCREEN_INVENTORY.md` Halaman #4, dan `AGENTS.md` Bagian 2.

Dependencies:
#4 (ISS-04), #15 (ISS-15)

Priority:
Critical

Estimated Effort:
4 jam (2 SP) — Mencakup PublicVerificationController ber-rate-limit, masking NIK ketat, dan view publik + 404 state.
```

### `ISS-22` (`#22`)
```markdown
Title: [FOUNDATION] Seeder Lengkap 5 Kasus Uji Demo & Berkas Dummy Private Storage
Epic / Modul: QA / Demo Seeder (5 Skenario Uji Juri)
Labels: feature, database, status:ready
Assignee: hengkerzero

Description:
Melengkapi `DatabaseSeeder` dengan 5 skenario kasus uji resmi SELARAS beserta riwayat log, dokumen privat dummy (gambar/PDF valid di `storage/app/private/documents`), hash cek fisik, dan nomor e-Fiskal agar demo juri siap dijalankan kapan saja dengan `php artisan migrate:fresh --seed`.

Scope of Work:
- Buat `database/seeders/DemoMutationSeeder.php` dan daftarkan setelah `SamsatOfficeSeeder` & `DemoUserSeeder` di `DatabaseSeeder.php`:
  1. `MUT-2026-00142` (`awaiting_helper_check`, `sla_deadline: null`) — Motor `L 4521 XY` (`SBY-01` -> `SLM-01` -> `YK-01`).
  2. `MUT-2026-00138` (`revision_needed`) — Motor `AG 3102 KB` (`KDR-01` -> `SLM-01` -> `YK-01`), `ktp` & `stnk` `approved`, `bpkb` `rejected` (*"Foto BPKB buram"*).
  3. `MUT-2026-00119` (`completed`) — Mobil `N 1829 AB` -> `AB 1945 XY` (`MLG-01` -> `YK-01` -> `YK-01`), memiliki `physical_check_hash`, `fiscal_number`, `temp_permit_expires_at`, `virtual_account_no`, `pickup_schedule`.
  4. `MUT-2026-00145` (`pending_doc_check`, `sla_deadline = now()->subHours(4)`) — Motor `L 6093 WQ` (`SBY-01` -> `SLM-01` -> `YK-01`) untuk demo lencana `SLA Overdue`.
  5. `MUT-2026-00130` (`payment_verification`) — Motor `L 2910 RT` (`SBY-01` -> `YK-01` -> `YK-01`) termasuk dokumen `bukti_bayar` privat.
- Generate file dummy PNG/PDF valid ke `storage/app/private/documents/seed/...` saat seeder dijalankan sehingga `/dokumen/{docId}/lihat` berfungsi tanpa `404`.

Acceptance Criteria:
- `php artisan migrate:fresh --seed` selesai bersih dan membuat tepat 6 kantor, 4 akun demo, serta 5 kode tracking persis sesuai `START_HERE.md` Bagian 4.
- Seluruh file yang direferensikan `mutation_documents.file_path` benar-benar ada di `storage/app/private/documents` dan dapat dipratinjau via `/dokumen/{docId}/lihat`.

Technical Notes:
Rujuk `START_HERE.md` Bagian 4, `PRD.md` Bagian 9, dan `WORKFLOW.md` Bagian 3.

Dependencies:
#7 (ISS-07), #9 (ISS-09), #16 (ISS-16)

Priority:
High

Estimated Effort:
4 jam (2 SP) — Mencakup 5 skenario mutasi lengkap + logs + generator file gambar/PDF dummy valid.
```

### `ISS-23` (`#23`)
```markdown
Title: [ENHANCEMENT] Filter & Pencarian Cepat Dashboard Petugas (FR-07.6)
Epic / Modul: FR-07.6 / Efisiensi Antrean Petugas (Should-Have)
Labels: enhancement, backend, frontend, status:ready
Assignee: hengkerzero

Description:
Menambahkan fitur pencarian cepat berdasarkan kode tracking, nomor polisi (lama/baru), atau nama pemohon pada `/petugas/dashboard` di ketiga tab antrean petugas tanpa memicu N+1 query. *(Catatan: kandidat cut-line jika jadwal Sprint 4 menipis).*

Scope of Work:
- Perbarui `App\Http\Controllers\Petugas\DashboardController@index` untuk menerima parameter `?q=` dan menerapkan filter aman (Eloquent `where` terkelompok) ke query 3 tab antrean.
- Tambahkan form pencarian bersih dengan tombol reset dan pertahankan parameter `?tab=` pada `resources/views/petugas/dashboard.blade.php`.

Acceptance Criteria:
- Memasukkan `L 6093 WQ` atau `MUT-2026-00145` pada pencarian menyaring daftar antrean secara akurat tanpa kehilangan tab aktif.
- Pencarian kosong menampilkan pesan contextual *empty state* + tombol reset filter.

Technical Notes:
Rujuk `PRD.md` `FR-07.6` (Prioritas S) dan `SCREEN_INVENTORY.md` Halaman #8.

Dependencies:
#13 (ISS-13)

Priority:
Medium

Estimated Effort:
3 jam (1 SP) — Mencakup scope pencarian aman pada 3 tab controller dan UI filter bar.
```

### `ISS-24` (`#24`)
```markdown
Title: [ENHANCEMENT] Halaman Log Transparansi & Kinerja SLA Kantor (/petugas/sla-log) (FR-07.4)
Epic / Modul: FR-07.4 / Transparansi Kinerja SLA (Should-Have)
Labels: enhancement, backend, frontend, status:ready
Assignee: dzakyard

Description:
Membangun halaman `/petugas/sla-log` untuk menampilkan ringkasan persentase kepatuhan *On-Time* vs *Overdue* dan riwayat log audit transisi pada kantor Samsat tempat petugas bertugas. *(Catatan: dapat disederhanakan/dipangkas jika cut-line Sprint 4 terpicu).*

Scope of Work:
- Buat `App\Http\Controllers\Petugas\SlaLogController@index` (`GET /petugas/sla-log`, dilindungi `role:petugas_samsat`):
  - Hitung agregat log aksi petugas yang terkait dengan `samsat_office_id` user aktif: total diproses, *On-Time* (`is_sla_overdue = false`), *Overdue* (`is_sla_overdue = true`), dan persentase kepatuhan.
  - Paginasi riwayat `mutation_logs` dengan *eager loading* `with(['mutationRequest.vehicle', 'actor'])`.
- Buat `resources/views/petugas/sla-log.blade.php` dengan kartu KPI ringkas + tabel audit log responsif.

Acceptance Criteria:
- Petugas Surabaya Selatan (`SBY-01`) melihat metrik SLA & log mutasi yang melibatkan kantor `SBY-01` saja.
- Halaman termuat cepat (< 500 ms) tanpa N+1 query.

Technical Notes:
Rujuk `PRD.md` `FR-07.4` (Prioritas S) dan `SCREEN_INVENTORY.md` Halaman #10.

Dependencies:
#2 (ISS-02), #3 (ISS-03), #13 (ISS-13)

Priority:
Medium

Estimated Effort:
3 jam (2 SP) — Mencakup SlaLogController dengan agregasi efisien + paginasi view responsif.
```

### `ISS-25` (`#25`)
```markdown
Title: [TEST] Feature Test End-to-End 5 Kasus Seeder, Verifikasi Publik & PDF QR
Epic / Modul: QA / Feature Testing End-to-End
Labels: testing, backend, status:ready
Assignee: dzakyard

Description:
Menyusun Feature Test terpadu yang menjalankan alur penuh dari awal hingga akhir (pengajuan -> revisi -> cek fisik -> e-Fiskal -> VA -> bayar -> selesai), menguji seluruh 5 kasus seeder, memvalidasi PDF `surat_jalan` & `efiskal`, serta memastikan keamanan `/verifikasi/{tracking_code}`.

Scope of Work:
- Buat `tests/Feature/EndToEndMutationFlowTest.php`:
  - Jalankan alur penuh 9 status dari `POST /pemohon/pengajuan` hingga `completed` termasuk audit `is_sla_overdue` (ketika `sla_deadline` terlewat).
  - Uji kelima kasus dari `DatabaseSeeder` (`MUT-2026-00142`, `00138`, `00119`, `00145`, `00130`) berhasil diakses & diproses tanpa HTTP `500`.
- Buat `tests/Feature/PublicVerificationAndPdfTest.php`:
  - Verifikasi `GET /verifikasi/MUT-2026-00119` (masking NIK, nol link `/dokumen/`, nol no. HP, 404 ramah, dan `429` rate limit setelah 30 hits).
  - Verifikasi `GET /dokumen/MUT-2026-00119/pdf/surat_jalan` & `efiskal` merespons `200 application/pdf` dan `403` pada tahap sebelum `dest_registration`.

Acceptance Criteria:
- `php artisan migrate:fresh --seed` dan `php artisan test` lulus 100% tanpa kegagalan ataupun test yang di-skip.
- Seluruh 5 kasus seeder teruji lolos dari hulu ke hilir.

Technical Notes:
Rujuk `WORKFLOW.md` Bagian 3 (`Definition of Done`), `PRD.md` Bagian 9, dan `AGENTS.md` Bagian 3.

Dependencies:
#16 (ISS-16), #17 (ISS-17), #18 (ISS-18), #21 (ISS-21), #22 (ISS-22)

Priority:
Critical

Estimated Effort:
4 jam (2 SP) — Mencakup test E2E lintas peran, uji 5 skenario seeder, uji PDF DomPDF, dan uji rate limit/masking publik.
```

### `ISS-26` (`#26`)
```markdown
Title: [TEST] Audit Responsif (360px-1440px+), WCAG AA, Uji Demo & Sync Dokumentasi
Epic / Modul: QA / UI Audit & Freeze Demo
Labels: testing, documentation, frontend, status:ready
Assignee: hengkerzero

Description:
Melakukan audit menyeluruh terhadap 10 halaman web dan 2 PDF pada viewport mobile (`360px`) hingga desktop (`1440px+`), memastikan kepatuhan WCAG 2.1 AA, menjalankan rehearsal demo 5 kasus seeder secara manual di browser, dan menyinkronkan dokumentasi final.

Scope of Work:
- Uji seluruh 10 halaman pada lebar `360px` dan `1440px+` (tidak ada horizontal overflow, tabel petugas memiliki wrapper scroll/card mobile yang rapi, fokus `focus:ring-2` berfungsi).
- Audit kode Blade/JS agar dipastikan nol pemakaian `alert()`/`confirm()`.
- Rehearsal manual penuh 5 skenario demo dari `START_HERE.md` Bagian 4 (`MUT-2026-00142` sampai selesai, `00138` revisi parsial, `00119` PDF + QR publik, `00145` SLA Overdue, `00130` verifikasi VA + pelat baru).
- Sinkronkan dokumen terdampak (`README.md`, `SCREEN_INVENTORY.md`, `ARCHITECTURE.md`) jika ada penyesuaian rute/nama file, dan jalankan `git diff --check`, `php artisan route:list`, `php artisan migrate:fresh --seed`, `php artisan test`.

Acceptance Criteria:
- Seluruh checklist *Definition of Done* pada `docs/implementation/WORKFLOW.md` Bagian 3 tercentang penuh dengan bukti output perintah.
- Nol HTTP `500`, nol console JS error, dan `git diff --check` bersih.

Technical Notes:
Rujuk `DESIGN.md`, `WORKFLOW.md` Bagian 3, `README.md` Matriks Pemeliharaan, dan `AGENTS.md` Bagian 3.

Dependencies:
#20 (ISS-20), #21 (ISS-21), #22 (ISS-22), #25 (ISS-25)

Priority:
High

Estimated Effort:
4 jam (2 SP) — Mencakup audit responsif/aksesibilitas UI, rehearsal demo manual 5 kasus, dan sinkronisasi docs final.
```

### `ISS-27` (`#27`)
```markdown
Title: [ENHANCEMENT] Ekspor Laporan Rekap SLA Bulanan CSV (FR-07.7) — Stretch Goal
Epic / Modul: FR-07.7 / Stretch Goal (Could-Have)
Labels: enhancement, backend, status:ready
Assignee: dzakyard

Description:
Menambahkan tombol dan endpoint ekspor laporan rekap kinerja SLA bulanan kantor dalam format CSV untuk Petugas Samsat. **Item ini berstatus Cut-Candidate mutlak:** hanya dikerjakan apabila seluruh issue `Critical` dan `High` (`#1`–`#22`, `#25`, `#26`) sudah lulus QA sebelum 17 Desember 2026 pukul 18.00 WIB.

Scope of Work:
- Tambahkan `exportCsv` (`GET /petugas/sla-log/export`) pada `Petugas\SlaLogController` menghasilkan `StreamedResponse` `text/csv` (UTF-8 BOM agar rapi dibuka di Excel) hanya untuk kantor `samsat_office_id` milik petugas aktif.
- Tambahkan tombol "Ekspor CSV" pada `resources/views/petugas/sla-log.blade.php`.

Acceptance Criteria:
- Mengklik tombol "Ekspor CSV" mengunduh file `.csv` berisi kolom kode tracking, status transisi, petugas, waktu, dan status SLA (`On-Time`/`Overdue`) khusus kantor terkait.
- Akun `pemohon` yang mengakses `/petugas/sla-log/export` ditolak dengan `403`.

Technical Notes:
Rujuk `PRD.md` `FR-07.7` (Prioritas C). Tidak boleh menunda freeze demo Sprint 4.

Dependencies:
#24 (ISS-24)

Priority:
Low

Estimated Effort:
2 jam (1 SP) — Mencakup endpoint `StreamedResponse` CSV & tombol UI pada halaman SLA log.
```

---

## 6. Dependency Mapping

### 6.1 Jalur Kritis (*Critical Path*)
Jalur terpanjang yang menentukan selesainya MVP tepat waktu adalah:
`#1 (Migrasi 6 Tabel)` → `#2 (FSM & Service)` + `#8 (Adapter)` → `#9 (Submit & Private Storage)` → `#10 (Review & Revisi)` → `#14 (Cek Fisik SHA-256)` → `#15 (e-Fiskal & VA)` → `#16 (Bayar & Finalisasi)` → `#22 (5-Case Seeder)` → `#25 (E2E Feature Test)` → `#26 (QA & Demo Freeze)`.

### 6.2 *Blocker* Utama 24–48 Jam Pertama
1. **`#1` (`ISS-01`) — Hari ke-1:** Menentukan seluruh skema tabel, nama kolom, dan relasi Model. Tanpa `#1`, `#2`, `#3`, `#7`, `#8` tidak bisa jalan.
2. **`#4` (`ISS-04`) — Hari ke-1:** Menentukan layout Blade, perbaikan konfigurasi Vite/Tailwind, dan komponen toast/badge untuk seluruh view (`#5`, `#6`, `#11`, `#12`, `#13`).
3. **`#2` (`ISS-02`) & `#3` (`ISS-03`) — Hari ke-2–3:** Menentukan kontrak metode `MutationWorkflowService` dan `MutationRequestPolicy` bagi seluruh controller di Sprint 2–3.

### 6.3 Pasangan Kerja Paralel Harian & Kontrak Integrasi
- **Hari 1:** `dzakyard` mengerjakan `#1` (Migrasi & Model) ║ `hengkerzero` mengerjakan `#4` (Layout, Vite/Tailwind, Badge, Toast).
- **Hari 2:** `dzakyard` mengerjakan `#2` (FSM & Service) ║ `hengkerzero` mengerjakan `#5` (Landing + Kalkulator PNBP) & `#7` (Seeder Awal 6 kantor + 4 akun).
- **Hari 3:** `dzakyard` mengerjakan `#3` (Auth, Policy, DemoLogin) ║ `hengkerzero` mengerjakan `#6` (UI Login/Register/Quick Login).
- **Hari 4–6:** `dzakyard` mengerjakan `#8`, `#9`, `#10` ║ `hengkerzero` mengerjakan `#11`, `#12`, `#13` (dengan menyepakati kontrak payload controller & nama route di awal Sprint 2).
- **Hari 7–9:** `dzakyard` mengerjakan `#14`, `#15`, `#16`, `#17` ║ `hengkerzero` mengerjakan `#18`, `#19`, `#20`.
- **Hari 10–11 (17–18 Des):** `dzakyard` mengerjakan `#21`, `#24`, `#25` (+ `#27` jika aman) ║ `hengkerzero` mengerjakan `#22`, `#23`, `#26`.

**Kontrak Integrasi Wajib Antar-Anggota:**
- **Pemisahan File Route:** `routes/pemohon.php` (`name('pemohon.*')`) dan `routes/petugas.php` (`name('petugas.*')`) untuk mencegah konflik `routes/web.php`.
- **Kontrak Penamaan Route:**
  - Publik: `landing`, `demo.login`, `public.verify`
  - Pemohon: `pemohon.dashboard`, `pemohon.mutations.create`, `pemohon.mutations.store`, `pemohon.mutations.show`, `pemohon.mutations.revise`, `pemohon.mutations.pay`
  - Petugas: `petugas.dashboard`, `petugas.mutations.show`, `petugas.mutations.review`, `petugas.mutations.physical-check`, `petugas.mutations.efiskal`, `petugas.mutations.va`, `petugas.mutations.complete`, `petugas.mutations.reject`, `petugas.sla-log`
  - Dokumen: `documents.show`, `documents.pdf`
- **Kontrak Flash Session ke Toast:** `session('success')`, `session('error')`, `session('warning')`.

### 6.4 Tabel Ketergantungan & Diagram Alur

| Issue | Bergantung Pada | Membuka Jalan Bagi | Jalur Kritis? |
| :--- | :--- | :--- | :---: |
| `#1` (`ISS-01`) | — | `#2`, `#3`, `#7`, `#8` | **Ya** |
| `#4` (`ISS-04`) | — | `#5`, `#6`, `#11`, `#12`, `#13`, `#21` | Tidak (Paralel UI) |
| `#2` (`ISS-02`) | `#1` | `#9`, `#10`, `#14`, `#15`, `#16`, `#24` | **Ya** |
| `#3` (`ISS-03`) | `#1` | `#6`, `#9`, `#10`, `#13`, `#14`, `#18`, `#24` | **Ya** |
| `#8` (`ISS-08`) | `#1` | `#9`, `#14`, `#15` | **Ya** |
| `#9` (`ISS-09`) | `#2`, `#3`, `#8` | `#10`, `#11`, `#17`, `#22` | **Ya** |
| `#10` (`ISS-10`) | `#2`, `#3`, `#9` | `#12`, `#13`, `#17` | **Ya** |
| `#14` (`ISS-14`) | `#2`, `#3`, `#8` | `#15`, `#17`, `#19` | **Ya** |
| `#15` (`ISS-15`) | `#2`, `#8`, `#14` | `#16`, `#18`, `#21` | **Ya** |
| `#16` (`ISS-16`) | `#2`, `#15` | `#19`, `#20`, `#22`, `#25` | **Ya** |
| `#18` (`ISS-18`) | `#3`, `#15` | `#20`, `#25` | Tidak |
| `#21` (`ISS-21`) | `#4`, `#15` | `#25`, `#26` | Tidak |
| `#22` (`ISS-22`) | `#7`, `#9`, `#16` | `#25`, `#26` | **Ya** |
| `#25` (`ISS-25`) | `#16`, `#17`, `#18`, `#21`, `#22` | `#26` | **Ya** |
| `#26` (`ISS-26`) | `#20`, `#21`, `#22`, `#25` | **MVP Release** | **Ya** |

```mermaid
flowchart LR
  I01["#1 Migrasi 6 Tabel & Model"] --> I02["#2 FSM & WorkflowService"]
  I01 --> I03["#3 Auth RBAC & Policy"]
  I01 --> I07["#7 Seeder Awal 6 Kantor + 4 Akun"]
  I01 --> I08["#8 Kontrak Adapter"]
  I04["#4 Layout, Tokens & Toast"] --> I05["#5 Landing & Kalkulator PNBP"]
  I04 --> I06["#6 Auth UI & Quick Login"]
  I03 --> I06
  I02 --> I09["#9 Pengajuan & Private Storage"]
  I03 --> I09
  I08 --> I09
  I09 --> I10["#10 Review & Revisi Parsial"]
  I09 --> I11["#11 UI Form 3-Step & Dashboard Pemohon"]
  I04 --> I11
  I10 --> I12["#12 UI Detail & Revisi Pemohon"]
  I10 --> I13["#13 UI Dashboard Petugas 3 Tab"]
  I03 --> I13
  I02 --> I14["#14 Cek Fisik SHA-256 & Tolak"]
  I08 --> I14
  I14 --> I15["#15 e-Fiskal & Single-Billing VA"]
  I15 --> I16["#16 Bukti Bayar & Finalisasi TNKB"]
  I15 --> I18["#18 PDF DomPDF + QR SVG"]
  I15 --> I21["#21 Verifikasi Publik & Masking NIK"]
  I09 --> I17["#17 Test Security, Policy & Lock"]
  I10 --> I17
  I14 --> I17
  I13 --> I19["#19 UI Workspace Petugas Tahap 5-9"]
  I14 --> I19
  I16 --> I19
  I12 --> I20["#20 UI Pemohon PDF, VA & Tiket Final"]
  I16 --> I20
  I18 --> I20
  I07 --> I22["#22 Seeder 5 Kasus & Dummy Files"]
  I16 --> I22
  I16 --> I25["#25 E2E Feature Test 5 Kasus"]
  I17 --> I25
  I18 --> I25
  I21 --> I25
  I22 --> I25
  I20 --> I26["#26 Audit Responsif & QA Demo Freeze"]
  I25 --> I26
  I13 --> I23["#23 Search Dashboard (Cut-Candidate)"]
  I13 --> I24["#24 Halaman SLA Log (Cut-Candidate)"]
  I24 --> I27["#27 Ekspor CSV SLA (Stretch Cut #1)"]
```

---

## 7. Task Assignment

| Issue ID | Task | Assignee | Priority | Effort (Jam / SP) | Dependencies |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `#1` (`ISS-01`) | Konfigurasi Lingkungan, Migrasi 6 Tabel & Model Eloquent | `dzakyard` | Critical | 5 jam / 3 SP | — |
| `#2` (`ISS-02`) | State Machine 9 Status (`MutationStatus`) & `MutationWorkflowService` | `dzakyard` | Critical | 5 jam / 3 SP | `#1` |
| `#3` (`ISS-03`) | Registrasi NIK 16 Digit, Office-Scoping Policy & Quick Login Demo | `dzakyard` | Critical | 5 jam / 3 SP | `#1` |
| `#4` (`ISS-04`) | Layout SELARAS, Design Tokens, Lencana 9 Status & Toast Alpine.js | `hengkerzero` | Critical | 4 jam / 2 SP | — |
| `#5` (`ISS-05`) | Landing Page SELARAS (`/`) & Kalkulator Transparansi PNBP Interaktif | `hengkerzero` | High | 4 jam / 2 SP | `#4` |
| `#6` (`ISS-06`) | Tampilan Registrasi Pemohon, Login & Panel Quick Login Demo 1-Klik | `hengkerzero` | High | 3 jam / 2 SP | `#3`, `#4` |
| `#7` (`ISS-07`) | Seeder Awal: 6 Kantor Samsat & 4 Akun Quick Login Demo | `hengkerzero` | High | 2 jam / 1 SP | `#1` |
| `#8` (`ISS-08`) | Kontrak Adapter Eksternal (`Dukcapil`, `ERI Polri`, `PaymentGateway`) | `dzakyard` | High | 4 jam / 2 SP | `#1` |
| `#9` (`ISS-09`) | Backend Pengajuan Mutasi, Anti-Duplikasi Aktif & Private Storage Viewer | `dzakyard` | Critical | 5 jam / 3 SP | `#2`, `#3`, `#8` |
| `#10` (`ISS-10`) | Backend Review Per Dokumen Petugas & Revisi Parsial Pemohon (`409`) | `dzakyard` | Critical | 5 jam / 3 SP | `#2`, `#3`, `#9` |
| `#11` (`ISS-11`) | Form Mutasi Multi-Step 3 Langkah (`/baru`) & Dashboard Pemohon | `hengkerzero` | Critical | 5 jam / 3 SP | `#4`, `#9` |
| `#12` (`ISS-12`) | Halaman Detail Progres Pemohon (`/pemohon/pengajuan/{code}`) & Revisi Parsial | `hengkerzero` | Critical | 4 jam / 2 SP | `#4`, `#10` |
| `#13` (`ISS-13`) | Dashboard Antrean Petugas 3 Tab & Workspace Review Berkas | `hengkerzero` | Critical | 5 jam / 3 SP | `#3`, `#4`, `#10` |
| `#14` (`ISS-14`) | Cek Fisik Bantuan Digital, Validasi Hash SHA-256 & Tolak Permanen | `dzakyard` | Critical | 5 jam / 3 SP | `#2`, `#3`, `#8` |
| `#15` (`ISS-15`) | Pengesahan Cabut Berkas (`e-Fiskal`) & Penerbitan Single-Billing VA | `dzakyard` | Critical | 3 jam / 2 SP | `#2`, `#8`, `#14` |
| `#16` (`ISS-16`) | Unggah Bukti Bayar Pemohon & Finalisasi Pelat Baru (TNKB + Jadwal) | `dzakyard` | Critical | 3 jam / 2 SP | `#2`, `#15` |
| `#17` (`ISS-17`) | Feature Test Keamanan, RBAC `403`, Private Storage, Revisi `409` & Concurrency | `dzakyard` | Critical | 4 jam / 2 SP | `#9`, `#10`, `#14` |
| `#18` (`ISS-18`) | Generator PDF On-The-Fly Surat Jalan & e-Fiskal dengan QR Code SVG | `hengkerzero` | Critical | 5 jam / 3 SP | `#3`, `#15` |
| `#19` (`ISS-19`) | Panel Workspace Petugas: Cek Fisik, e-Fiskal, VA & Finalisasi Pelat Baru | `hengkerzero` | Critical | 5 jam / 3 SP | `#13`, `#14`, `#16` |
| `#20` (`ISS-20`) | Portal Pemohon: Unduh PDF, Bayar VA & Tiket Final Serah Dokumen Lama | `hengkerzero` | High | 4 jam / 2 SP | `#12`, `#16`, `#18` |
| `#21` (`ISS-21`) | Verifikasi Publik QR (`/verifikasi/{tracking_code}`), Masking NIK & Rate Limit | `dzakyard` | Critical | 4 jam / 2 SP | `#4`, `#15` |
| `#22` (`ISS-22`) | Seeder Lengkap 5 Kasus Uji Demo & Berkas Dummy Private Storage | `hengkerzero` | High | 4 jam / 2 SP | `#7`, `#9`, `#16` |
| `#23` (`ISS-23`) | Filter & Pencarian Cepat Dashboard Petugas (`FR-07.6`) | `hengkerzero` | Medium | 3 jam / 1 SP | `#13` |
| `#24` (`ISS-24`) | Halaman Log Transparansi & Kinerja SLA Kantor (`/petugas/sla-log`) (`FR-07.4`) | `dzakyard` | Medium | 3 jam / 2 SP | `#2`, `#3`, `#13` |
| `#25` (`ISS-25`) | Feature Test End-to-End 5 Kasus Seeder, Verifikasi Publik & PDF QR | `dzakyard` | Critical | 4 jam / 2 SP | `#16`, `#17`, `#18`, `#21`, `#22` |
| `#26` (`ISS-26`) | Audit Responsif (`360px`–`1440px+`), WCAG AA, Uji Demo & Sync Dokumentasi | `hengkerzero` | High | 4 jam / 2 SP | `#20`, `#21`, `#22`, `#25` |
| `#27` (`ISS-27`) | Ekspor Laporan Rekap SLA Bulanan CSV (`FR-07.7`) — Stretch Goal | `dzakyard` | Low | 2 jam / 1 SP | `#24` |

---

## 8. Workload Analysis

| Anggota | Peran | Jumlah Issue | Total Jam (Dengan Stretch) | Total Jam (Core + Should) | Total SP | % Distribusi Jam | Fokus Kompleksitas |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :--- |
| **Member 1 (`dzakyard`)** | Backend, FSM, Security, Testing | 14 *(13 tanpa stretch)* | 57 jam | 55 jam | 33 SP *(32)* | 52,3% *(51,4%)* | Concurrency `lockForUpdate()`, Policy `403`, hash SHA-256, test suite |
| **Member 2 (`hengkerzero`)** | Frontend, PDF/QR, Seeder, QA UI | 13 | 52 jam | 52 jam | 28 SP | 47,7% *(48,6%)* | Wizard 3 step Alpine, 4 panel workspace petugas, DomPDF CSS + QR SVG, 5-case seeder |
| **Total Tim** | **2 Orang** | **27** *(26)* | **109 jam** | **107 jam** | **61 SP** *(60)* | **100%** | — |

### Evaluasi Risiko *Bottleneck*
1. **Bottleneck Backend Hari 1–3 (`dzakyard`):** `#1`, `#2`, dan `#3` bernilai 15 jam berurutan di Sprint 1. **Solusi:** `#1` menjadi prioritas mutlak jam-jam pertama Hari ke-1 agar `#7` & `#8` tidak tertahan; `hengkerzero` bekerja independen di `#4` & `#5`.
2. **Bottleneck Integrasi Sprint 3 (`hengkerzero` & `dzakyard`):** `#18` (DomPDF) dan `#19` (Workspace Tahap 5–9) bergantung pada `#14`–`#16`. **Solusi:** `#15` dan `#16` dipecah agar `terbitkan-efiskal` selesai lebih dulu dan `hengkerzero` dapat merancang layout Blade PDF (`#18`) serta partial Blade (`#19`) sambil `dzakyard` menuntaskan `#16` & `#17`.
3. **Beban Review PR:** Pola *1-on-1 Mutual Code Review* mengharuskan tiap anggota menyisihkan ~30 menit/hari untuk review PR rekannya agar tidak menumpuk *merge conflict* di akhir sprint.

---

## 9. Sprint Planning (4 Mini-Sprint: 8–18 Desember 2026)

Asumsi kapasitas harian: **5 jam efektif/hari/orang** (baseline aman) hingga **6 jam/hari/orang** (puncak) = **10–12 jam/hari gabungan**.

| Mini-Sprint | Durasi | Kapasitas (Baseline – Max) | Effort Terencana | Issue Member 1 (`dzakyard`) | Issue Member 2 (`hengkerzero`) | Sprint Goal & Verification Gate |
| :--- | :--- | :---: | :---: | :--- | :--- | :--- |
| **Sprint 1: Fondasi, Auth & PNBP** | 8–10 Des (3 Hari) | 30 – 36 jam | **28 jam** (16 SP) | `#1` (5j), `#2` (5j), `#3` (5j) — **15j** | `#4` (4j), `#5` (4j), `#6` (3j), `#7` (2j) — **13j** | **Goal:** Fondasi 6 tabel, FSM, Policy, Auth/Quick Login Demo, Layout SELARAS, `/` + Kalkulator PNBP.<br>**Gate:** `php artisan migrate:fresh --seed` (6 kantor + 4 akun) bersih; `npm run build` sukses; Kalkulator PNBP < 100 ms; Quick Login masuk ke dashboard peran masing-masing. |
| **Sprint 2: Alur Pemohon & Review** | 11–13 Des (3 Hari) | 30 – 36 jam | **28 jam** (16 SP) | `#8` (4j), `#9` (5j), `#10` (5j) — **14j** | `#11` (5j), `#12` (4j), `#13` (5j) — **14j** | **Goal:** Pengajuan multi-step, private storage, anti-duplikasi aktif, dashboard 3 tab petugas, review per dokumen & revisi parsial.<br>**Gate:** Policy `403` lintas kantor/pemohon teruji; file privat tidak di `public/`; dokumen `approved` terkunci `409` saat revisi; tidak ada N+1 query di dashboard. |
| **Sprint 3: Cek Fisik, PDF & VA** | 14–16 Des (3 Hari) | 30 – 36 jam | **29 jam** (17 SP) | `#14` (5j), `#15` (3j), `#16` (3j), `#17` (4j) — **15j** | `#18` (5j), `#19` (5j), `#20` (4j) — **14j** | **Goal:** Cek Fisik `SHA-256`, e-Fiskal + PDF DomPDF + QR SVG, Single-Billing VA, bayar & finalisasi pelat baru + test keamanan.<br>**Gate:** PDF `surat_jalan` & `efiskal` terunduh < 3 dtk tanpa `imagick`; `lockForUpdate()` lulus uji konflik; `#17` Feature Test Keamanan hijau 100%. |
| **Sprint 4: Publik, SLA & QA** | 17–18 Des (2 Hari) | 20 – 24 jam | **16 jam** Must/High<br>*(+6j Should = 22j; +2j Stretch = 24j)* | `#21` (4j), `#25` (4j), `#24` *(S, 3j)*, `#27` *(C, 2j)* — **8j core / 13j max** | `#22` (4j), `#26` (4j), `#23` *(S, 3j)* — **8j core / 11j max** | **Goal:** Verifikasi publik `/verifikasi/{code}`, seeder lengkap 5 kasus uji, seluruh Feature Test hijau, audit responsif, dan demo freeze.<br>**Gate:** 0 error HTTP `500` pada seluruh 5 skenario seeder; `git diff --check` & `php artisan test` lulus 100%; dokumen tersinkron. |

### Aturan Cut-Line Tegas (17 Desember 2026 pukul 18.00 WIB)
Apabila pada **17 Desember pukul 18.00 WIB** masih ada task *Must-have* (`#1`–`#22`, `#25`, `#26`) yang belum selesai atau test belum hijau:
1. **Cut #1 (Otomatis):** Hapus `#27` (`FR-07.7`: Ekspor CSV SLA, `2 jam`, Prioritas `Low`).
2. **Cut #2 (Bila butuh >= 3 jam tambahan):** Tunda `#23` (`FR-07.6`: Filter/Search Dashboard, `3 jam`, Prioritas `Medium`).
3. **Cut #3 (Bila kritis):** Sederhanakan atau tunda `#24` (`FR-07.4`: `/petugas/sla-log`, `3 jam`, Prioritas `Medium`) dan arahkan 100% fokus ke `#21`, `#22`, `#25`, dan `#26` demi menjamin kelancaran penuh 5 skenario demo juri.

---

## 10. Git Workflow & Collaboration

Selaras dengan [`README.md`](../../README.md) dan [`docs/implementation/WORKFLOW.md`](WORKFLOW.md):

1. **Branching Strategy:**
   - `main` selalu dalam status siap demo (tidak boleh push langsung commit fitur belum teruji ke `main`).
   - Penamaan branch: `feat/<issue-id>-<slug>`, `fix/<issue-id>-<slug>`, `refactor/<issue-id>-<slug>`, `docs/<slug>` (contoh: `feat/14-cek-fisik-sha256`).
2. **Conventional Commits:**
   - Format: `<type>(<scope>): <deskripsi singkat> (#<issue-id>)`
   - Contoh: `feat(workflow): implementasi validasi cek fisik dan hash sha256 (#14)`
3. **1-on-1 Mutual Pull Request Review:**
   - Setiap PR wajib menyertakan `Closes #<id>` di deskripsi PR (menggunakan `.github/PULL_REQUEST_TEMPLATE.md`).
   - PR dari `dzakyard` wajib di-approve oleh `hengkerzero`, dan sebaliknya.
   - Wajib memperbarui dokumen terdampak sesuai Matriks Pemeliharaan di `README.md`.
4. **Otomasi GitHub Actions & Projects (`.github/workflows/`):**
   - Workflow `.github/workflows/issue-pr-automation.yml` otomatis menjaga siklus label:
     - Issue baru tanpa label `status:*` otomatis mendapat **`status:ready`**.
     - **Draft PR** dibuka (dengan `Closes #<id>`) otomatis memindahkan label issue menjadi **`status:in-progress`**.
     - PR ditandai **Ready for Review** (atau dibuka langsung non-draft) otomatis memindahkan label issue menjadi **`status:in-review`**.
     - PR **merged** ke `main` otomatis menutup issue (untuk dihubungkan dengan aturan bawaan GitHub Projects v2 *Item closed → Done*).
   - **GitHub Assignees** (`dzakyard` / `hengkerzero`) menjadi satu-satunya sumber kebenaran kepemilikan issue.
   - *(Catatan operasional: apabila papan GitHub Projects v2 ingin memindahkan kolom otomatis berdasarkan perubahan label `status:*`, hubungkan kolom board dengan auto-workflow Projects v2 atau tambahkan secret `PROJECTS_TOKEN` dengan scope `project` pada pengaturan repository).*
5. **Strategi Anti-Konflik Laravel (Tim 2 Orang):**
   - Mulai setiap sesi dengan `git pull --rebase origin main`.
   - **Kepemilikan File Tegas:**
     - `dzakyard`: `app/Enums/`, `app/Services/`, `app/Policies/`, `app/Contracts/`, `database/migrations/`, `tests/Feature/*Security*`, `tests/Unit/`.
     - `hengkerzero`: `resources/views/`, `resources/css/`, `resources/js/`, `database/seeders/`, `app/Http/Controllers/LandingController.php`, `app/Http/Controllers/PdfDocumentController.php`.
     - **Rute Terpisah:** `routes/pemohon.php` & `routes/petugas.php` mencegah bentrok di `routes/web.php`.
     - **Layout & Partial:** `petugas/show.blade.php` & `pemohon/show.blade.php` dipecah menjadi partial per tahap agar penambahan panel tidak saling menimpa.
   - **Gerbang Lokal Wajib Sebelum Push:**
     ```bash
     git diff --check
     php artisan migrate:fresh --seed
     php artisan test
     ```

---

## 11. Risks & Mitigation

| Kategori | Risiko Spesifik (Terverifikasi) | Dampak | Mitigasi Konkret |
| :--- | :--- | :--- | :--- |
| **Teknis (Frontend Build)** | `package.json` saat ini memuat `@tailwindcss/vite: ^4.0.0` sekaligus `tailwindcss: ^3.1.0` & `tailwind.config.js` v3, sementara `welcome.blade.php` memuat CSS fallback. | Build Vite gagal atau class Tailwind custom tidak muncul di UI & test gagal karena manifest Vite tidak ada. | Selesaikan penyelarasan Vite/Tailwind di `#4` (Hari ke-1) dan jalankan `npm run build` di lokal maupun di `.github/workflows/ci.yml` sebelum `php artisan test`. |
| **Teknis (DomPDF & QR)** | DomPDF gagal merender CSS Grid modern atau mencoba memakai ekstensi `imagick` untuk QR PNG. | Render PDF error HTTP `500` atau layout pecah saat demo. | Gunakan CSS klasik (`table`, `float`/inline-block) pada A4 potret, paksa `QrCode::format('svg')` sebagai *base64 data URI*, dan bungkus render dengan fallback log + toast (`#18`). |
| **Teknis (Concurrency & DB Engine)** | `phpunit.xml` memakai `sqlite :memory:`, sedangkan produksi/demo memakai MySQL 8 (`DB_DATABASE=selaras`). Perilaku `lockForUpdate()` dan sintaks migrasi (mis. `enum`) dapat berbeda. | Migrasi gagal di SQLite test atau test concurrency tidak akurat. | Hindari raw SQL khusus MySQL di migrasi (`#1`), uji langsung `php artisan migrate:fresh --seed` di MySQL `selaras` lokal, dan verifikasi konflik status ter-lock di `#2` & `#17`. |
| **Teknis (Timezone SLA)** | `config/app.php` default `timezone => 'UTC'`, padahal seluruh jadwal & tampilan demo memakai WIB. | Hitungan selisih SLA & tanggal `temp_permit_expires_at` bergeser 7 jam saat demo. | Set `timezone => 'Asia/Jakarta'` pada `#1` sebelum logika SLA & seeder dibuat. |
| **Keamanan (Private Storage & Masking)** | URL berkas privat (`/dokumen/...`) atau nomor HP ikut terkirim ke view `/verifikasi/{code}` atau `storage/app/public`. | Pelanggaran NFR keamanan & gagal uji juri. | Isolasi penuh di disk `local` (`storage/app/private/documents`), proteksi via `MutationRequestPolicy`, dan verifikasi lewat assertion HTML di `#25`. |
| **Performa (N+1 Query)** | Halaman `/petugas/dashboard` memuat 3 tab sekaligus tanpa *eager loading*. | TTFB melambat > 500 ms saat data membesar. | Wajib `with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])` di `#11`, `#13`, `#24`. |
| **Kapasitas (2 Orang / 10 Hari)** | Terjadi *spillover* 4–6 jam dari Sprint 2/3 ke Sprint 4 sehingga waktu QA & seeder terancam. | Bug HTTP `500` lolos ke demo 18 Des. | Terapkan *Cut-Line* keras 17 Des pukul 18.00 WIB: potong `#27` (2j), `#23` (3j), `#24` (3j) lebih dulu agar 100% sisa jam difokuskan ke `#21`, `#22`, `#25`, `#26`. |

---

## 12. Final Implementation Roadmap & Demo QA Checklist

### 12.1 Peta Eksekusi Harian (8–18 Desember 2026)

| Tanggal | Sprint | Fokus `dzakyard` (Member 1) | Fokus `hengkerzero` (Member 2) | Target Sinkronisasi Akhir Hari |
| :--- | :---: | :--- | :--- | :--- |
| **8–9 Des** | S1 | `#1` Konfigurasi, Migrasi 6 Tabel & Model | `#4` Layout, Vite/Tailwind Fix, Badge & Toast | Skema 6 tabel & komponen UI dasar merged ke `main`. |
| **9–10 Des** | S1 | `#2` Enum `MutationStatus` & `MutationWorkflowService` | `#5` Landing `/` + Kalkulator PNBP & `#7` Seeder Awal | Demo Kalkulator PNBP & `migrate:fresh --seed` (6 kantor + 4 akun). |
| **10 Des** | S1 | `#3` Auth NIK, Policy `403`, DemoLogin & Routes | `#6` UI Register, Login & Quick Login 4 Tombol | **Gate S1:** 4 tombol Quick Login & redirect peran berfungsi penuh. |
| **11 Des** | S2 | `#8` 3 Adapter Interface + Simulasi | `#11` *(mulai struktur UI)* Form 3-Step & Dashboard Pemohon | Kontrak adapter & struktur form disepakati. |
| **12 Des** | S2 | `#9` Backend Pengajuan, Anti-Duplikasi & Private Viewer | `#11` *(selesai)* Integrasi Form 3-Step & Dashboard Pemohon | Pengajuan baru tersimpan di private disk + duplikasi `422` aktif. |
| **13 Des** | S2 | `#10` Backend Review Berkas & Revisi Parsial (`409`) | `#12` Detail Pemohon Revisi & `#13` Dashboard 3 Tab Petugas | **Gate S2:** Review tolak parsial -> revisi 1 berkas lulus & terkunci `409`. |
| **14 Des** | S3 | `#14` Backend Cek Fisik SHA-256 & Tolak Permanen | `#18` *(siapkan template A4 CSS)* & `#19` *(partial cek fisik)* | Hash `SHA-256` & mismatch `422` terverifikasi. |
| **15 Des** | S3 | `#15` Cabut Berkas e-Fiskal & Terbit VA + `#16` Bayar & TNKB | `#18` *(selesai)* PDF DomPDF + QR SVG | Kedua PDF terunduh < 3 dtk tanpa `imagick` dengan QR aktif. |
| **16 Des** | S3 | `#17` Feature Test Keamanan, `403`, `409` & `lockForUpdate` | `#19` Panel Workspace Tahap 5–9 & `#20` Portal Pemohon Final | **Gate S3:** Alur end-to-end pengajuan hingga `completed` berjalan penuh + `#17` hijau. |
| **17 Des** | S4 | `#21` Verifikasi Publik QR & `#24` *(jika aman)* `/petugas/sla-log` | `#22` Seeder 5 Kasus + Dummy Files & `#23` *(jika aman)* Search | **18.00 WIB Cut-Line Check:** Bekukan fitur baru; putuskan status `#23`/`#24`/`#27`. |
| **18 Des** | S4 | `#25` Feature Test E2E 5 Kasus, PDF & Publik (+ `#27` hanya jika tuntas awal) | `#26` Audit Responsif `360px`–`1440px+`, Uji Demo 5 Kasus & Sync Docs | **MVP Freeze (< 23.59 WIB):** Seluruh checklist DoD & Demo QA lulus 100%. |

### 12.2 Demo QA Checklist (5 Skenario Seeder & Invariant Wajib)

- [ ] **Kasus 1 — `MUT-2026-00142` (Happy Path End-to-End):** Login `sleman` -> input rangka/mesin `L 4521 XY` + foto gesek -> status `origin_clearance` -> login `surabaya` -> sahkan e-Fiskal -> status `dest_registration` -> login `jogja` -> terbit VA -> login `pemohon` -> unduh Surat Jalan & e-Fiskal PDF, unggah bukti bayar -> login `jogja` -> input pelat baru `AB 4821 XY` + jadwal ambil -> `completed` menampilkan instruksi wajib serah STNK, BPKB, & TNKB fisik lama.
- [ ] **Kasus 2 — `MUT-2026-00138` (Revisi Parsial):** Login `pemohon` -> cek `ktp` & `stnk` terkunci `approved`, hanya `bpkb` yang terbuka dengan catatan petugas -> unggah ulang `bpkb` -> status kembali `pending_doc_check` (+24j); uji `POST /revisi/{ktpId}` mengembalikan `409`.
- [ ] **Kasus 3 — `MUT-2026-00119` (PDF, Tiket & Verifikasi QR Publik):** Login `pemohon` -> unduh `surat_jalan` & `efiskal` PDF -> scan/buka `/verifikasi/MUT-2026-00119` tanpa login -> tampil status `Mutasi Selesai`, `fiscal_number`, `physical_check_hash`, NIK tersamar `3578********0002`, nol tautan `/dokumen/` dan nol nomor HP di HTML.
- [ ] **Kasus 4 — `MUT-2026-00145` (SLA Overdue):** Login `surabaya` -> Tab *Mutasi Keluar* menampilkan lencana merah `SLA Overdue` -> saat diproses, `mutation_logs.is_sla_overdue` tersimpan `true`.
- [ ] **Kasus 5 — `MUT-2026-00130` (Validasi VA & TNKB):** Login `jogja` -> Tab *Mutasi Masuk* -> pratinjau bukti bayar privat -> uji format pelat salah (`422`) lalu format TNKB valid (`AB 2910 XY`) -> `completed`.
- [ ] **Security & Quality Gates:**
  - [ ] Akses lintas pemohon & lintas `samsat_office_id` pada detail/aksi/dokumen mengembalikan `403 Forbidden`.
  - [ ] Pengajuan ulang `L 4521 XY` saat status aktif ditolak `422` dengan tautan kode tracking.
  - [ ] `git diff --check` bersih, `php artisan migrate:fresh --seed` sukses, dan `php artisan test` lulus 100%.
