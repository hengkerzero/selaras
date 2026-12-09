## Ringkasan Perubahan
Closes #

Jelaskan perubahan yang dilakukan secara ringkas dan jelas.

## Checklist Kepatuhan Guardrails (`AGENTS.md` & `README.md`)
- [ ] Perubahan status mutasi hanya melalui `App\Enums\MutationStatus` dan `App\Services\MutationWorkflowService` (menggunakan `DB::transaction()` + `lockForUpdate()` jika relevan).
- [ ] Akses data & berkas privat mematuhi `MutationRequestPolicy` berbasis `samsat_office_id` (HTTP `403` untuk akses ilegal) dan disimpan di `storage/app/private/documents`.
- [ ] Tidak menggunakan `alert()`/`confirm()` bawaan browser dan tidak menambah ketergantungan `imagick` atau SPA framework.
- [ ] Query daftar menggunakan *eager loading* untuk mencegah *N+1 query*.
- [ ] Dokumen terkait (`PRODUCT.md`, `PRD.md`, `DESIGN.md`, `SCREEN_INVENTORY.md`, `ARCHITECTURE.md`, `DECISIONS.md`) sudah disinkronkan sesuai Matriks Pemeliharaan `README.md`.

## Verifikasi Lokal Wajib Sebelum Merge
- [ ] `git diff --check` bersih
- [ ] `php artisan migrate:fresh --seed` berhasil
- [ ] `php artisan test` seluruh pengujian lulus
- [ ] Telah direview oleh rekan tim (`1-on-1 Mutual Code Review`)
