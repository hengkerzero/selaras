# WORKFLOW.md — Peta Eksekusi 10 Hari, Konvensi Git, & Checklist QA SELARAS

> **Otoritas:** Pendamping Tingkat 6 (`docs/implementation/`). Menyelaraskan pengerjaan *GitHub Issues* **SELARAS** dengan target rilis MVP **18 Desember 2026 pukul 23.59 WIB**.

## 1. Peta Sprint 10 Hari (8–18 Desember 2026)

| Fase | Tanggal | Target Deliverable Utama | Verifikasi Gerbang |
| :--- | :--- | :--- | :--- |
| **Fase 1: Fondasi & Auth** | 8–10 Des | Migrasi 6 tabel, 6 kantor + 4 akun + 5 kasus *seeder*, Breeze RBAC, Quick Login Demo, *Landing Page* SELARAS + Kalkulator PNBP. | `php artisan migrate:fresh --seed` bersih; kalkulator <100 ms. |
| **Fase 2: Alur Pemohon & Review** | 11–13 Des | Form multi-step pengajuan, *private storage*, anti-duplikasi, Dashboard 3 Tab Petugas, review per dokumen & revisi parsial. | Policy `403` teruji; dokumen `approved` terkunci saat revisi. |
| **Fase 3: Cek Fisik, PDF & VA** | 14–16 Des | Cek Fisik Bantuan + hash `SHA-256`, terbit e-Fiskal & Surat Jalan PDF + QR SVG, Single-Billing VA, finalisasi pelat baru & jadwal ambil. | PDF <3 dtk tanpa `imagick`; *race condition* `lockForUpdate` lulus. |
| **Fase 4: Verifikasi Publik, SLA & QA** | 17–18 Des | `/verifikasi/{code}` (masking NIK + `throttle:30,1`), `/petugas/sla-log`, *feature tests* menyeluruh, uji responsif `360px`–`1440px+`, siap demo. | 0 error HTTP `500` pada seluruh 5 skenario seeder. |

## 2. Konvensi Branch, Commit, & Otomasi GitHub Actions
- **Branching:** `main` (terlindungi, siap demo) <- `feat/<issue-id>-<slug>`, `fix/<issue-id>-<slug>`, `docs/<slug>`.
- **Format Commit (Conventional Commits):**
  - `feat(workflow): implementasi validasi cek fisik dan hash sha256 (#14)`
  - `fix(policy): blokir akses lintas kantor pada detail pengajuan (#21)`
  - `docs(ux): sinkronkan rute verifikasi publik pada SCREEN_INVENTORY (#8)`
- **Pemetaan Otomasi Label <-> GitHub Projects:**
  - Issue dibuka dengan label `status:ready` -> otomatis masuk kolom **Ready**.
  - PR dibuka (referensi `Closes #<id>`) -> label `status:in-progress` -> kolom **In Progress**.
  - PR siap ulasan (`ready_for_review`) -> label `status:in-review` -> kolom **In Review**.
  - PR *merged* ke `main` -> *Issue* tertutup -> kolom **Done**.
  - *Assignee* pada *GitHub Issue* menjadi satu-satunya sumber kebenaran kepemilikan tugas.

## 3. Definition of Done (Checklist Siap Demo)
- [ ] Seluruh 5 kasus *seeder* (`MUT-2026-00142`, `MUT-2026-00138`, `MUT-2026-00119`, `MUT-2026-00145`, `MUT-2026-00130`) berjalan lancar dari awal hingga akhir tanpa galat `500`.
- [ ] Tidak ada URL berkas privat yang bocor pada respons HTML `/verifikasi/{tracking_code}` dan NIK tampil tersamar (`3578********0002`).
- [ ] Uji akses ilegal lintas pemohon maupun lintas `samsat_office_id` mengembalikan HTTP `403`.
- [ ] Kedua PDF (`surat_jalan` dan `efiskal`) terunduh rapi dengan QR SVG aktif mengarah ke `/verifikasi/{tracking_code}`.
- [ ] `git diff --check` dan `php artisan test` lulus tanpa kegagalan, serta dokumen yang terdampak sudah disinkronkan sesuai matriks di `README.md`.