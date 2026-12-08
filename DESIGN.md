# DESIGN.md — Otoritas Visual Global SELARAS

> **Otoritas:** Tingkat 3. Menjadi standar visual tunggal untuk komponen Blade, Tailwind CSS, Alpine.js, dan templat PDF DomPDF pada platform **SELARAS**.

## 1. Prinsip Desain (*Smart Governance*)
- **Kredibel & Terstruktur:** Estetika instansi layanan publik modern yang bersih, minim dekorasi, dan menonjolkan kejelasan status, angka biaya, serta tenggat SLA.
- **Mobile-First untuk Pemohon, Information-Dense untuk Petugas:** Portal pemohon dan verifikasi publik dioptimalkan mulai `360px`; dashboard antrean petugas dioptimalkan untuk tabel/tab kerja desktop hingga `1440px+` tanpa kehilangan keterbacaan di layar kecil.
- **Kepatuhan Aksesibilitas:** Seluruh teks dan lencana wajib memenuhi rasio kontras **WCAG 2.1 Level AA (>= 4.5:1)**, memiliki `<label>` eksplisit pada setiap input, serta indikator fokus keyboard `focus:ring-2`.

## 2. Sistem Warna & Token Semantik
- **Primary (Otoritas Layanan):** Navy / Slate-Blue gelap untuk navigasi, judul utama, dan tombol CTA primer.
- **Surface & Border:** Latar netral terang (`slate-50` / `white`) dengan garis pemisah halus (`slate-200`) untuk hierarki kartu yang tenang.
- **Semantic Accents:**
  - *Success / Valid:* Emerald gelap (`emerald-700` di atas `emerald-50`).
  - *Warning / Action Needed:* Amber gelap (`amber-800` di atas `amber-50`).
  - *Danger / SLA Overdue / Rejected:* Rose/Red gelap (`red-700` di atas `red-50`).
  - *Info / In-Transit:* Blue/Indigo gelap (`blue-700` di atas `blue-50`).

## 3. Token Lencana 9 Status & SLA
| Status Enum | Label UI | Gaya Visual | Perilaku SLA di UI |
| :--- | :--- | :--- | :--- |
| `pending_doc_check` | Menunggu Verifikasi Berkas | Biru / Info | Tampilkan hitung mundur (+24 jam) |
| `revision_needed` | Perlu Revisi Dokumen | Kuning / Warning | Jeda (tampilkan catatan dokumen ditolak) |
| `awaiting_helper_check` | Menunggu Cek Fisik Bantuan | Indigo / Info | Jeda petugas; tampilkan info batas kedatangan 7 hari |
| `origin_clearance` | Proses Cabut Berkas & e-Fiskal | Biru / Info | Tampilkan hitung mundur (+24 jam) |
| `dest_registration` | Registrasi Samsat Tujuan | Biru / Info | Tampilkan hitung mundur (+24 jam) |
| `awaiting_payment` | Menunggu Pembayaran PNBP | Kuning / Warning | Jeda (tampilkan nomor VA & total PNBP) |
| `payment_verification` | Verifikasi Pembayaran | Biru / Info | Tampilkan hitung mundur (+12 jam) |
| `completed` | Mutasi Selesai | Hijau / Success | Tampilkan jadwal & blok syarat serah dokumen lama |
| `rejected` | Pengajuan Ditolak | Merah / Danger | Tampilkan `rejection_reason` permanen |
| *(Overlay)* Overdue | `SLA Overdue` | Lencana Merah Tegas | Muncul jika `sla_deadline != null && now() > sla_deadline` |

## 4. Pola Umpan Balik & State Wajib
- **Toast Notification:** Umpan balik sukses/gagal/konflik *concurrency* wajib menggunakan komponen *toast* Alpine.js. Penggunaan `alert()`/`confirm()` bawaan browser dilarang pada alur utama.
- **Empty States:** Setiap daftar kosong (pemohon baru / tab petugas 0 berkas) wajib menampilkan ikon bersih, teks kontekstual, dan tombol CTA relevan.
- **Instruksi Kritis Penyerahan Dokumen Lama:** Pada status `completed`, tampilkan kotak peringatan menonjol berisi teks wajib: *"Wajib membawa & menyerahkan STNK, BPKB, dan TNKB (pelat nomor) fisik lama untuk penarikan/pemusnahan saat mengambil dokumen baru di Samsat Tujuan."*

## 5. Standar Tata Letak PDF (DomPDF)
- Ukuran kertas A4 potret, tata letak berbasis CSS klasik yang kompatibel penuh dengan DomPDF (hindari CSS Grid kompleks) dengan kop identitas **SELARAS — Sentral Layanan Registrasi & Mutasi Antar Samsat**.
- QR Code berformat SVG (`base64 data URI`) diletakkan konsisten di area verifikasi beserta URL teks `/verifikasi/{tracking_code}`, `fiscal_number`, dan potongan `physical_check_hash`.