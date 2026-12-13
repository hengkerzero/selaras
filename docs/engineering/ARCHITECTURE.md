# ARCHITECTURE.md — Spesifikasi Rekayasa, Data, & Keamanan SELARAS

> **Otoritas:** Tingkat 5 (`docs/engineering/`). Acuan implementasi migrasi, Eloquent model, Enum, Service, Policy, dan adapter integrasi **SELARAS**.

## 1. Finite State Machine (9 Status & Jam SLA)

Seluruh transisi dikelola melalui `App\Enums\MutationStatus` dan `App\Services\MutationWorkflowService`:

| Status Asal | Aksi & Aktor Berwenang | Status Tujuan | Aturan `sla_deadline` | Efek Samping Wajib |
| :--- | :--- | :--- | :--- | :--- |
| *(Baru)* | Pemohon kirim pengajuan (`POST /pemohon/pengajuan`) | `pending_doc_check` | `now() + 24 jam` | Buat `tracking_code` (`MUT-YYYY-XXXXX`), hitung `pnbp_total`, catat `mutation_logs`. |
| `pending_doc_check` | Petugas Asal tolak >=1 berkas (`review-berkas`) | `revision_needed` | `null` (jeda) | Wajib `review_notes` pada dokumen ditolak; dokumen sah terkunci `approved`. |
| `revision_needed` | Pemohon unggah ulang semua berkas ditolak (`revisi/{docId}`) | `pending_doc_check` | `now() + 24 jam` | Tolak (`409`) jika target dokumen sudah `approved`. |
| `pending_doc_check` | Petugas Asal setujui seluruh berkas (`review-berkas`) | `awaiting_helper_check` | `null` (jeda) | Menunggu kedatangan fisik pemohon (batas info UI 7 hari; tanpa penalti petugas). |
| `awaiting_helper_check` | Petugas Bantuan verifikasi cocok 100% (`cek-fisik`) | `origin_clearance` | `now() + 24 jam` | Simpan `cek_fisik`, hitung `physical_check_hash` (`SHA-256` 64 hex), catat `physical_checked_at`. |
| `origin_clearance` | Petugas Asal sahkan cabut berkas (`terbitkan-efiskal`) | `dest_registration` | `now() + 24 jam` | Isi `fiscal_number` (`FISK/{OFFICE_CODE}/YYYY/MM/XXXXX`) & `temp_permit_expires_at` (`today() + 30 hari`). |
| `dest_registration` | Petugas Tujuan terbitkan VA (`terbitkan-va`) | `awaiting_payment` | `null` (jeda) | Isi `virtual_account_no` (`8810 YYYY XXXXX`). |
| `awaiting_payment` | Pemohon unggah bukti bayar (`bayar`) | `payment_verification` | `now() + 12 jam` | Simpan dokumen `bukti_bayar` di *private disk*. |
| `payment_verification` | Petugas Tujuan validasi & finalisasi (`selesaikan`) | `completed` | `null` | Simpan `vehicles.new_plate_number` (validasi regex TNKB) & `pickup_schedule`. |
| *(Tahap aktif petugas)* | Petugas kantor aktif tolak permanen (`tolak`) | `rejected` | `null` | Wajib `rejection_reason`. |

> **Audit SLA:** Pada setiap eksekusi petugas atas tahap ber-SLA (`pending_doc_check`, `origin_clearance`, `dest_registration`, `payment_verification`), evaluasi `now()->gt($request->sla_deadline)` sebelum mengubah status dan simpan hasilnya ke `mutation_logs.is_sla_overdue`.

## 2. Ringkasan Skema Database (6 Tabel & Indeks Wajib)
1. **`samsat_offices`**: `id`, `office_code` (`UNIQUE`), `name`, `province`, `city`, `address`.
2. **`users`**: `id`, `name`, `nik` (`CHAR 16`, `UNIQUE`, nullable), `email` (`UNIQUE`), `phone`, `password`, `role` (`pemohon`/`petugas_samsat`), `samsat_office_id` (FK nullable), `INDEX(role, samsat_office_id)`.
3. **`vehicles`**: `id`, `user_id` (FK), `plate_number` (`INDEX`), `new_plate_number`, `vehicle_category` (`roda_2_3`/`roda_4_plus`), `brand_model`, `manufacture_year`, `color`, `chassis_no` (`INDEX`), `engine_no`, `registered_owner_name`.
4. **`mutation_requests`**: `id`, `tracking_code` (`UNIQUE`), `user_id`, `vehicle_id`, `mutation_type` (`pindah_domisili`/`balik_nama`), `origin_office_id`, `helper_office_id`, `dest_office_id`, `status` (`INDEX`), `pnbp_total`, `virtual_account_no`, `physical_check_hash` (`CHAR 64`), `physical_checked_at`, `fiscal_number` (`UNIQUE`), `temp_permit_expires_at`, `pickup_schedule`, `sla_deadline`, `rejection_reason`, serta indeks komposit `(origin_office_id, status)`, `(helper_office_id, status)`, `(dest_office_id, status)`.
5. **`mutation_documents`**: `id`, `mutation_request_id` (`ON DELETE CASCADE`), `doc_type` (`ktp`, `stnk`, `bpkb`, `kuitansi`, `cek_fisik`, `bukti_bayar`), `file_path`, `status` (`pending`/`approved`/`rejected`), `verified_by`, `review_notes`, `INDEX(mutation_request_id, doc_type)`.
6. **`mutation_logs`**: `id`, `mutation_request_id` (`ON DELETE CASCADE`), `actor_id`, `status_from`, `status_to`, `title`, `description`, `is_sla_overdue` (default `false`), `created_at`, `INDEX(mutation_request_id, created_at)`.

## 3. Aturan Integritas & Keamanan
- **Validasi Rute Samsat:** `origin_office_id != dest_office_id`. `helper_office_id` **diperbolehkan sama** dengan `dest_office_id`.
- **Anti-Duplikasi Aktif:** Tolak pengajuan (`422`) bila `plate_number` atau `chassis_no` masih memiliki `mutation_requests` dengan `status NOT IN ('completed', 'rejected')`.
- **Formula Hash Cek Fisik:** Bandingkan `chassis_no` & `engine_no` secara *case-insensitive* dan tanpa spasi; jika cocok 100%, hitung `hash('sha256', "{$trackingCode}|{$chassisNo}|{$engineNo}|{$timestamp}")`.
- **Otorisasi (Policy):** `MutationRequestPolicy` memverifikasi kepemilikan `user_id` untuk pemohon dan kecocokan `samsat_office_id` dengan kantor yang berhak pada tahap aktif untuk petugas. Kembalikan `403` untuk mencegah IDOR.
- **Perlindungan Endpoint & Header Keamanan:** Terapkan `throttle:30,1` pada `/verifikasi/{tracking_code}`, `/login`, dan `/demo-login/{accountKey}`, serta `throttle:15,1` pada `POST /register`. Middleware `SecurityHeaders` menyuntikkan `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy`, dan `Permissions-Policy`. Pastikan CSRF, *auto-escaping* Blade, *prepared statements* Eloquent, dan Bcrypt/Argon2 aktif.
- **Kesiapan Reverse-Proxy HTTPS & Reset Demo:** Konfigurasikan `trustProxies('*')` pada `bootstrap/app.php` dan `URL::forceScheme('https')` pada lingkungan produksi/HTTPS (`AppServiceProvider`) agar QR Code PDF dan aset Vite tetap konsisten di balik proxy TLS *hosting*. Perintah `php artisan selaras:reset-demo` memulihkan data 6 kantor, 4 akun demo, dan 5 kasus uji secara idempoten saat `APP_DEMO_MODE=true`.
- **Target Performa:** LCP `/verifikasi/{code}` < 2 detik, TTFB dashboard < 500 ms (wajib *eager loading*), render PDF DomPDF < 3 detik.

## 4. Kontrak Adapter Eksternal (Siap Pasca-MVP)
Bind implementasi simulasi MVP melalui *Service Container* pada `AppServiceProvider`:
- `DukcapilServiceInterface` -> Simulasi validasi NIK 16 digit + seeder (Target produksi: `POST /v1/nik/verify`, timeout 5 dtk, *retry* 2x, *fallback* manual).
- `EriPolriServiceInterface` -> Simulasi cek duplikasi & nomor rangka/mesin lokal (Target produksi: `GET /v1/vehicles/{plate_number}`, cache Redis 5 menit).
- `PaymentGatewayInterface` -> Simulasi generator VA `8810 YYYY XXXXX` + unggah struk (Target produksi: `POST /v1/va/create` + *webhook* terverifikasi HMAC).