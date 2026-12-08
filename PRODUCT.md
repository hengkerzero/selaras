# PRODUCT.md — Batasan Produk Permanen SELARAS

> **Otoritas:** Tingkat 1 (Tertinggi). Seluruh spesifikasi PRD, UX, arsitektur, dan *GitHub Issue* wajib tunduk pada batasan dokumen ini.

## 1. Misi & Masalah yang Diselesaikan
**SELARAS (Sentral Layanan Registrasi & Mutasi Antar Samsat)** mendigitalisasi layanan mutasi kendaraan bermotor lintas provinsi agar pemilik kendaraan perantau tidak lagi wajib membawa kendaraan pulang ke provinsi asal untuk cek fisik dan cabut berkas. Sistem ini menargetkan tiga nilai inti *Smart Governance* (SDG 16):
1. **Nol Perjalanan ke Provinsi Asal:** Cek fisik dilakukan di Samsat Bantuan terdekat (termasuk Samsat yang sama dengan Samsat Tujuan).
2. **Transparansi Biaya Single-Billing PNBP:** Rincian biaya resmi terpadu ditampilkan sejak pra-pengajuan dengan pembagian kas Samsat Asal dan Tujuan yang jelas.
3. **Akuntabilitas Layanan & Anti-Pengulangan:** Pemeriksaan berkas mendukung revisi parsial per dokumen, disertai pengawasan SLA petugas dan verifikasi QR publik tanpa login.

## 2. Model Aktor Permanen
1. **Pengguna Publik (Tanpa Login):** Menggunakan kalkulator PNBP di `/` dan memverifikasi keabsahan dokumen via `/verifikasi/{tracking_code}`.
2. **Pemohon (`role: pemohon`):** Mengajukan mutasi (`pindah_domisili` atau `balik_nama`), merevisi berkas yang ditolak, mengunduh PDF resmi, dan mengunggah bukti pembayaran Single-Billing VA.
3. **Petugas Samsat (`role: petugas_samsat`):** Terikat pada satu `samsat_office_id` dan menjalankan **3 fungsi kelembagaan secara bersamaan** melalui 3 tab antrean:
   - *Mutasi Keluar* (`origin_office_id` match)
   - *Cek Fisik Bantuan* (`helper_office_id` match)
   - *Mutasi Masuk* (`dest_office_id` match)

## 3. Acuan Tarif Baku PNBP (PP No. 76/2020 & UU HKPD)
- **Roda 2 / Roda 3 (`roda_2_3`):** Asal Rp150.000 + Tujuan Rp385.000 (STNK Rp100.000, TNKB Rp60.000, BPKB Rp225.000) + BBNKB II Rp0 = **Rp535.000**.
- **Roda 4+ (`roda_4_plus`):** Asal Rp250.000 + Tujuan Rp675.000 (STNK Rp200.000, TNKB Rp100.000, BPKB Rp375.000) + BBNKB II Rp0 = **Rp925.000**.
- Biaya variabel daerah (PKB, opsen PKB, SWDKLLJ, denda) wajib selalu ditampilkan sebagai *disclaimer* di luar PNBP tetap.

## 4. Batasan MVP (Hard Scope Boundary)
### Termasuk dalam MVP
- 10 halaman web inti, 2 PDF *on-the-fly* ber-QR Code (Surat Jalan Sementara 30 hari & e-Fiskal), dan 6 tabel database.
- *State machine* 9 status stabil tanpa fitur pembatalan mandiri oleh pemohon.
- Pemblokiran duplikasi kendaraan aktif (`plate_number` atau `chassis_no`).
- Input nomor pelat baru manual oleh Petugas Samsat Tujuan (regex TNKB: `^[A-Z]{1,2}\s[0-9]{1,4}\s[A-Z]{1,3}$`).
- Notifikasi *in-app* (*status badge*, blok aksi kontekstual, *timeline* `mutation_logs`).
- Simulasi internal verifikasi NIK, cek kendaraan, dan VA Single-Billing melalui pola *Interface/Adapter*.

### Di Luar Cakupan MVP (Dilarang Dikerjakan di Fase Ini)
- Integrasi produksi API Dukcapil, ERI Korlantas Polri, Bapenda, dan *Payment Gateway* perbankan/webhook nyata.
- Kalkulasi otomatis PKB, pajak progresif, opsen PKB, dan denda berdasarkan NJKB.
- SMTP email, WhatsApp/SMS Gateway produksi, dan aplikasi *mobile native*.
- Pembatalan mandiri oleh pemohon serta layanan Samsat non-mutasi (perpanjangan STNK tahunan, SIM, blokir jual).