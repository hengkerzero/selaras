# DECISIONS.md — Architecture Decision Records (ADR) & Open Gates SELARAS

> **Otoritas:** Tingkat 7 (`docs/governance/`). Mencatat keputusan teknis yang telah disahkan beserta gerbang keputusan (*Open Gates*) sebelum uji coba produksi **SELARAS**.

## 1. Keputusan Disahkan (Accepted ADRs)

### ADR-001: Model Peran Tunggal Petugas Berbasis Kantor (1 Role, 3 Tab Fungsi)
- **Status:** Accepted (8 Des 2026)
- **Keputusan:** Menggunakan satu peran `petugas_samsat` yang terikat pada `samsat_office_id` dengan 3 tab antrean (*Mutasi Keluar*, *Cek Fisik Bantuan*, *Mutasi Masuk*), bukan memecah 3 peran kaku per akun.
- **Alasan:** Mencerminkan realita operasional kantor Samsat yang dapat memproses mutasi keluar, cek fisik bantuan, dan mutasi masuk secara bersamaan sesuai posisi berkas.

### ADR-002: Penundaan Pembatalan Mandiri oleh Pemohon
- **Status:** Accepted (8 Des 2026)
- **Keputusan:** Fitur pembatalan mandiri (*self-cancel*) dikeluarkan dari MVP; pengajuan gugur ditutup melalui status `rejected` oleh petugas berwenang.
- **Alasan:** Menjaga stabilitas dan kesederhanaan 9 status *state machine* dalam tenggat pengerjaan 10 hari.

### ADR-003: Notifikasi In-App Tanpa SMTP / WhatsApp Gateway Produksi
- **Status:** Accepted (8 Des 2026)
- **Keputusan:** Seluruh pemberitahuan disampaikan melalui *status badge*, blok aksi kontekstual di dashboard, dan *timeline* `mutation_logs`.
- **Alasan:** Menghindari risiko kegagalan pengiriman akibat batas *free tier* dan konfigurasi *hosting* saat penjurian.

### ADR-004: Render PDF On-The-Fly dengan QR Code Format SVG
- **Status:** Accepted (8 Des 2026)
- **Keputusan:** Surat Jalan Sementara dan e-Fiskal dirender *on-the-fly* oleh `barryvdh/laravel-dompdf` dari kolom *immutable* DB menggunakan QR SVG (`base64 data URI`).
- **Alasan:** Menghemat penyimpanan server, menjamin konsistensi data, dan menghilangkan ketergantungan ekstensi `imagick` di lingkungan *hosting* standar.

### ADR-005: Jeda Jam SLA pada Tahap Menunggu Aksi Pemohon
- **Status:** Accepted (8 Des 2026)
- **Keputusan:** `sla_deadline` diset `null` pada status `revision_needed`, `awaiting_helper_check`, dan `awaiting_payment`.
- **Alasan:** Mencegah petugas dikenai penalti `SLA Overdue` secara tidak adil akibat keterlambatan kedatangan fisik atau pembayaran oleh pemohon.

### ADR-006: Validasi Pelat Baru Manual dengan Regex TNKB & Pemblokiran Duplikasi Aktif
- **Status:** Accepted (8 Des 2026)
- **Keputusan:** Nomor pelat baru diinput manual oleh Petugas Samsat Tujuan (pola `^[A-Z]{1,2}\s[0-9]{1,4}\s[A-Z]{1,3}$`), dan sistem memblokir pengajuan ganda selama `plate_number`/`chassis_no` masih pada status aktif.
- **Alasan:** Mencegah konflik registrasi ganda sekaligus mempertahankan kepraktisan implementasi MVP.

### ADR-007: Halaman Selamat Datang Pasca-Login Terpadu (`/welcome`) untuk Semua Peran
- **Status:** Accepted (10 Des 2026)
- **Keputusan:** Setelah autentikasi berhasil (`POST /login`, `POST /register`, dan `POST /demo-login/{accountKey}`), seluruh peran (`pemohon` dan `petugas_samsat`) diarahkan terlebih dahulu ke rute `GET /welcome` (`WelcomeController`), yang merender ringkasan status kontekstual sesuai peran beserta CTA langsung menuju portal operasional masing-masing (`/pemohon/dashboard` atau `/petugas/dashboard`). Rute `GET /dashboard` tetap melakukan pengalihan langsung berdasarkan peran untuk kompatibilitas verifikasi email.
- **Alasan:** Memberikan pengalaman sambutan terpadu pasca-login dengan visibilitas ringkas atas aksi mendesak atau antrean kantor sebelum masuk ke daftar kerja terperinci, tanpa mengubah aturan *RBAC* maupun *office-scoping*.

---

## 2. Open Gates (Wajib Ditutup Sebelum Pilot Produksi / Pasca-Kompetisi)

| ID Gate | Area | Pertanyaan Terbuka Stakeholder | Pemilik Keputusan |
| :---: | :--- | :--- | :--- |
| **OG-01** | Legal & Keamanan | Apakah tanda tangan elektronik pada e-Fiskal dan Surat Jalan Sementara wajib terintegrasi dengan sertifikat BSrE BSSN? | Product & Governance |
| **OG-02** | Kebijakan SLA | Apakah tenggat SLA (24 jam / 12 jam) perlu dibedakan menurut hari kerja, hari libur nasional, atau kapasitas provinsi? | Product & Operasional Samsat |
| **OG-03** | Keuangan PNBP | Bagaimana skema *settlement* harian antara rekening penampungan Single-Billing PNBP dengan kas Polda/Samsat Asal dan Tujuan? | Governance & Perbankan |
| **OG-04** | Privasi (UU PDP) | Berapa lama masa retensi dan kebijakan *auto-purge* berkas KTP, STNK, BPKB, dan kuitansi di *private storage*? | Security & Legal |