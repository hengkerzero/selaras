# AGENTS.md — Kontrak Eksekusi & Guardrails SELARAS

Dokumen ini berlaku mengikat bagi seluruh *coding agent* dan pengembang yang memodifikasi kode sumber **SELARAS (Sentral Layanan Registrasi & Mutasi Antar Samsat)**.

## 1. Urutan Inisialisasi Sesi Kerja
1. Baca `README.md` dan identifikasi dokumen pemilik pada hierarki *Source of Truth*.
2. Periksa kondisi aktual kode (`routes/web.php`, `database/migrations/`, `app/Enums/`, `app/Policies/`) sebelum merancang perubahan.
3. Jangan berasumsi sebuah fitur sudah tersedia hanya karena tertulis di `PRD.md`.

## 2. Invariant Teknis yang Tidak Boleh Dilanggar
- **Stack Terkunci:** Laravel 11/12, Blade, Tailwind CSS, Alpine.js, MySQL, `laravel/breeze`, `barryvdh/laravel-dompdf`, `simplesoftwareio/simple-qrcode`. Dilarang menambah *framework* SPA (React/Vue) atau ketergantungan ekstensi `imagick`.
- **Single Source State Machine:** Seluruh 9 status (`pending_doc_check`, `revision_needed`, `awaiting_helper_check`, `origin_clearance`, `dest_registration`, `awaiting_payment`, `payment_verification`, `completed`, `rejected`) **WAJIB** dikelola melalui PHP Backed Enum `App\Enums\MutationStatus` dan dieksekusi lewat `App\Services\MutationWorkflowService`. Dilarang mengubah kolom `status` langsung di Controller tanpa melalui *service*.
- **Atomic & Concurrency Safe:** Setiap transisi status dan unggah berkas **WAJIB** dibungkus `DB::transaction()` disertai `lockForUpdate()` pada baris `mutation_requests` untuk mencegah *race condition* antar-petugas. Jika transaksi DB gagal, hapus file yang terlanjur tersimpan.
- **Office-Scoping Policy:** `petugas_samsat` hanya berwenang pada pengajuan yang `samsat_office_id`-nya cocok dengan kantor pada tahap aktif (`origin_office_id`, `helper_office_id`, atau `dest_office_id`). Pelanggaran wajib mengembalikan HTTP `403 Forbidden`.
- **Isolasi Berkas Privat:** Seluruh unggahan (`ktp`, `stnk`, `bpkb`, `kuitansi`, `cek_fisik`, `bukti_bayar`) wajib masuk ke `storage/app/private/documents` (di luar `public/`), divalidasi `mimes:jpg,jpeg,png,pdf|max:2048`, dan hanya dilayani via `/dokumen/{docId}/lihat` setelah lulus Policy.
- **Privasi Verifikasi Publik:** Rute `/verifikasi/{tracking_code}` wajib menyamarkan NIK (`3578********0002`), menyembunyikan nomor telepon/alamat, serta tidak pernah memuat URL berkas privat dalam HTML.
- **PDF On-The-Fly & QR SVG:** Render Surat Jalan Sementara dan e-Fiskal dilakukan *on-the-fly* dari atribut permanen DB (`fiscal_number`, `physical_check_hash`, `temp_permit_expires_at`) menggunakan QR Code format SVG (`QrCode::format('svg')`) yang disematkan sebagai *base64 data URI*.
- **Pencegahan N+1 Query:** Seluruh query daftar/dashboard wajib menggunakan *eager loading* (`with(['vehicle', 'originOffice', 'helperOffice', 'destOffice'])`).
- **Tanpa `alert()` Browser:** Seluruh umpan balik aksi pengguna menggunakan komponen *toast notification* Blade/Alpine.js.

## 3. Aturan Pelaporan & Verifikasi
- Setiap klaim "selesai" wajib menyertakan bukti perintah yang dijalankan (`php artisan test`, `php artisan migrate:fresh --seed`, `git diff --check`).
- Jika menemukan ambiguitas di luar `PRD.md`, catat opsi keputusan pada `docs/governance/DECISIONS.md` sebelum mengambil asumsi permanen.

<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>
