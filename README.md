# SELARAS — Portal Dokumentasi & Kontrak Rekayasa

**SELARAS (Sentral Layanan Registrasi & Mutasi Antar Samsat)** adalah aplikasi web pelayanan publik berbasis **Laravel 11/12, Blade, Tailwind CSS, Alpine.js, dan MySQL** yang mendigitalisasi mutasi kendaraan bermotor lintas provinsi (pindah domisili maupun mutasi + balik nama) dengan skema Cek Fisik Bantuan, e-Fiskal & Surat Jalan Sementara ber-QR Code, Single-Billing PNBP, serta audit kepatuhan SLA petugas.

> **Target Rilis MVP:** 18 Desember 2026 pukul 23.59 WIB (Techcomfest 2027 — *Smart Governance & Public Service*, SDG 16).

---

## Protokol Memulai (Wajib Sebelum Eksekusi)

Setiap kontributor maupun *coding agent* **WAJIB** menjalankan urutan kerja berikut sebelum menulis kode, mengubah skema, atau memperbarui dokumen:

1. **Baca Kontrak Kerja:** Pelajari [`AGENTS.md`](AGENTS.md) untuk batasan teknis dan aturan eksekusi, lalu gunakan [`START_HERE.md`](START_HERE.md) untuk menyiapkan *environment* lokal dan data *seeder*.
2. **Baca Pemilik Kebenaran (*Owning Document*):** Sebelum mengubah fitur, rute, tabel, atau tampilan, rujuk dokumen pemilik pada tabel **Hierarki Otoritas Dokumen** di bawah. Baca *GitHub Issue* hanya apabila tugas secara eksplisit merujuk nomor *issue* terkait.
3. **Verifikasi Kondisi *Runtime* Nyata:** **DILARANG** menyatakan fitur atau *endpoint* sudah terimplementasi hanya berdasarkan dokumen perencanaan. Pastikan bukti aktual melalui `php artisan route:list`, `php artisan migrate:status`, `php artisan test`, serta inspeksi berkas kode aktif.

---

## Hierarki Otoritas Dokumen (*Source of Truth*)

Apabila terjadi pertentangan spesifikasi antar-berkas, **tingkat dengan nomor lebih kecil selalu menang**. Perubahan pada lapisan bawah **DILARANG** melanggar batasan lapisan di atasnya tanpa pengesahan tertulis di `DECISIONS.md`.

| Prioritas | Lokasi Dokumen | Cakupan Otoritas | Aturan Resolusi Konflik |
| :---: | :--- | :--- | :--- |
| **1** | [`PRODUCT.md`](PRODUCT.md) | Batasan produk permanen, model aktor, & garis tegas *In/Out of Scope* | Mengalahkan seluruh dokumen turunan terkait ruang lingkup MVP. |
| **2** | [`docs/product/PRD.md`](docs/product/PRD.md) | Spesifikasi fungsional (`FR-01`–`FR-07`), tarif PNBP, *edge cases*, & *acceptance criteria* | Menjadi acuan utama perilaku bisnis dan kriteria rilis MVP. |
| **3** | [`DESIGN.md`](DESIGN.md) | Otoritas visual global, token status 9-tahap, aksesibilitas WCAG 2.1 AA, & tata letak PDF | Mengatur konsistensi antarmuka lintas Blade, Tailwind, dan DomPDF. |
| **4** | [`docs/ux/`](docs/ux/) | Inventaris 10 halaman + 2 PDF, kontrak rute, *copywriting* publik, & *empty/error states* | Wajib sinkron dengan `PRD.md` dan `DESIGN.md` di setiap perubahan UI. |
| **5** | [`docs/engineering/`](docs/engineering/) | Arsitektur 9-status FSM, 6 tabel DB, *Office-Scoping Policy*, *private storage*, & kontrak adapter | Menjadi acuan tunggal implementasi *backend*, keamanan, dan performa. |
| **6** | GitHub Issues & [`docs/implementation/`](docs/implementation/) | Pemecahan tugas, jadwal sprint 10 hari, konvensi Git, & verifikasi QA | Tidak boleh mengubah kebutuhan produk; hanya memecah eksekusi. |
| **7** | [`docs/governance/DECISIONS.md`](docs/governance/DECISIONS.md) | Keputusan arsitektur disahkan (ADR) & daftar *Open Gates* pasca-MVP | Mencatat alasan perubahan arah teknis atau pengecualian kebijakan. |

---

## Peta Struktur Repositori Dokumentasi

```text
.
├── README.md                                 # Gerbang utama SELARAS, hierarki otoritas, & matriks pemeliharaan
├── AGENTS.md                                 # Kontrak eksekusi & guardrails untuk coding agent/developer
├── START_HERE.md                             # Panduan setup lokal, seeder 5 kasus uji, & akun demo
├── PRODUCT.md                                # [L1] Batasan produk permanen & model peran 1-kantor-3-fungsi
├── DESIGN.md                                 # [L3] Sistem visual, token 9 status, WCAG AA, & standar PDF/QR
└── docs/
    ├── product/
    │   └── PRD.md                            # [L2] Product Requirements Document v2.1 (SELARAS)
    ├── ux/
    │   └── SCREEN_INVENTORY.md               # [L4] Peta 10 halaman web, 2 PDF, alur interaksi, & state UI
    ├── engineering/
    │   └── ARCHITECTURE.md                   # [L5] 9-status FSM, skema 6 tabel, keamanan, & adapter API
    ├── governance/
    │   └── DECISIONS.md                      # [L7] Architecture Decision Records (ADR) & Open Gates
    └── implementation/
        ├── PROJECT_PLAN.md                   # [L6] WBS, backlog 27 issue, dependency, & sprint plan 2 anggota
        └── WORKFLOW.md                       # [L6] Peta sprint 10 hari, otomasi GitHub, & checklist QA
```
Serta templat dan *workflow* otomasi GitHub berada di `.github/` (`ISSUE_TEMPLATE/`, `PULL_REQUEST_TEMPLATE.md`, `workflows/`).

---

## Otomasi & Tata Kelola GitHub

Sinkronisasi status *Issue* dan *Pull Request* dengan papan *GitHub Projects* dikelola otomatis melalui *GitHub Actions* berdasarkan label dan peristiwa PR. Skema pemetaan label, format *commit*, serta aturan *branching* ditetapkan pada [`docs/implementation/WORKFLOW.md`](docs/implementation/WORKFLOW.md). Penanggung jawab eksekusi (*ownership*) tetap mengacu mutlak pada kolom **GitHub Assignees** di masing-masing *issue*, bukan pada berkas Markdown.

---

## Matriks Pemeliharaan & Gerbang Kualitas (*Maintenance*)

Setiap perubahan kode atau spesifikasi **WAJIB** memperbarui dokumen terkait dalam *Pull Request* yang sama sesuai matriks berikut:

| Jenis Perubahan | Dokumen yang Wajib Disinkronkan | Verifikasi Wajib Sebelum Merge |
| :--- | :--- | :--- |
| Batas fitur, *scope* MVP, tarif PNBP, atau alur bisnis | `PRODUCT.md` dan `docs/product/PRD.md` | Cek ulang *acceptance criteria* & status MoSCoW |
| Penambahan/perubahan halaman, rute, modal, atau teks legal | `docs/ux/SCREEN_INVENTORY.md` (dan `DESIGN.md` jika mengubah token visual) | Uji responsivitas `360px`–`1440px+` & kontras AA |
| Perubahan migrasi tabel, enum status, Policy, validasi, atau adapter | `docs/engineering/ARCHITECTURE.md` | `php artisan migrate:fresh --seed` & `php artisan test` |
| Pengesahan keputusan teknis baru atau penutupan *Open Gate* | `docs/governance/DECISIONS.md` + dokumen pemilik terkait | Tautkan nomor ADR pada deskripsi PR |
| Perubahan target harian, prioritas tugas, atau status pengerjaan | *GitHub Issue* & papan *GitHub Projects* | Pastikan label & *Assignee* terisi |

**Gerbang Pemeriksaan Akhir Dokumentasi:** Sebelum *commit* atau *merge*, jalankan pemeriksaan kebersihan *whitespace*, integritas tautan internal Markdown, serta kecocokan referensi rute/kolom melalui:

```bash
git diff --check
php artisan route:list
php artisan test
```