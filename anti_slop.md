# ATURAN DESAIN & WARNA (ANTI-SLOP) — SELARAS
*(Sentral Layanan Registrasi & Mutasi Antar Samsat — Laravel Blade, Tailwind CSS, Alpine.js & DomPDF)*

Gunakan blok aturan di bawah ini sebagai instruksi wajib saat merancang atau membangun halaman web, komponen UI, maupun templat PDF untuk proyek **SELARAS**.

---

## 1. Larangan Mutlak (*Hard Anti-Slop Rules*)
- **DILARANG** menggunakan estetika generik AI seperti gradien ungu-biru (*indigo-violet*), *neon cyan/turquoise* menyala, biru primer terlalu mencolok, atau warna-warna *oversaturated* layaknya aplikasi permainan.
- **DILARANG** menggunakan efek *glow*/*neon shadow*, *glassmorphism* berlebihan (`backdrop-blur` buram berlapis di atas latar ramai), dekorasi *blob* abstrak melayang, atau latar belakang hitam pekat (`#000000`).
- **DILARANG** memakai `alert()` / `confirm()` bawaan browser (wajib komponen *toast notification* yang tenang dan terukur) serta dilarang memakai CSS Grid kompleks pada templat PDF DomPDF.

---

## 2. Palet Terbatas (Maksimal 4 Warna Utama — Rasio 60-30-10)
Terapkan disiplin rasio warna berikut di seluruh halaman publik, portal pemohon, dan *dashboard* 3-tab petugas Samsat:

| Peran & Rasio | Nama & Kode Hex | Mapping Tailwind | Penggunaan Wajib di SELARAS |
| :--- | :--- | :--- | :--- |
| **Background Utama (60%)** | Cool Neutral Paper (`#F7F9FB`) | `bg-[#F7F9FB]` / `bg-slate-50` | Kanvas halaman utama, latar *dashboard* antrean 3-tab, dan area luar formulir *multi-step*. |
| **Surface / Card (30%)** | Pure White (`#FFFFFF`) + Border 1px (`#E2E8F0`) | `bg-white border border-slate-200` | Kartu kalkulator PNBP, tabel antrean berkas, *timeline* `mutation_logs`, modal verifikasi publik, dan panel revisi parsial. |
| **Teks & Struktur Utama** | Deep Institutional Navy (`#142B4F`) & Slate Body (`#334155`) | `text-[#142B4F]` / `text-slate-700` | Judul, navigasi, angka nominal PNBP (`Rp535.000` / `Rp925.000`), label formulir, serta teks isi (hindari hitam murni `#000000`). |
| **Warna Aksen (10%)** | Deep Institutional Teal (`#0F766E`, hover `#115E59`) | `bg-[#0F766E] hover:bg-[#115E59]` | Tombol CTA primer, indikator verifikasi sah (e-Fiskal, `SHA-256`, dokumen `approved`), dan penekanan informasi kunci. |

> **Catatan Pengecualian Terbatas (*Functional Status Only*):** Selain 4 warna utama di atas, warna semantik teredam (*muted*) hanya boleh dipakai untuk membedakan lencana **9 status FSM** dan penanda **`SLA Overdue`** agar petugas tidak salah membaca prioritas:
> - **Proses / Menunggu Tahap Petugas** (`pending_doc_check`, `awaiting_helper_check`, `origin_clearance`, `dest_registration`, `payment_verification`): Teks `#1E3A5F` di atas `#EEF3F8` dengan border `#CBD5E1`.
> - **Butuh Aksi Pemohon** (`revision_needed`, `awaiting_payment`): Teks `#92400E` di atas `#FAF4E6` dengan border `#E6D3A3`.
> - **Selesai / Sah** (`completed`, dokumen `approved`): Teks `#0F5132` di atas `#ECF6F2` dengan border `#B8DDD0`.
> - **Ditolak / Kritis** (`rejected`, dokumen `rejected`, lencana **`SLA Overdue`**): Teks `#991B1B` di atas `#FDF2F2` dengan border `#F3C6C6`.

---

## 3. Karakter Visual & Estetika *Smart Governance*
- **Teredam, Presisi, & Berwibawa:** Warna harus *desaturated* dan tenang layaknya sistem administrasi publik modern dan perbankan institusional—bukan warna primer terang seperti mainan.
- **Hierarki Berbasis Spasi & Garis Halus:** Gunakan pemisah garis `1px solid #E2E8F0`, tipografi rapi (`Inter` + `font-mono` untuk kode `MUT-YYYY-XXXXX`, nomor pelat TNKB, nomor VA, dan hash `SHA-256`), serta bayangan sangat tipis (`shadow-xs` / `shadow-sm`) hanya pada kartu interaktif atau modal.
- **Kepadatan Informasi Adaptif:** Portal Pemohon dan `/verifikasi/{tracking_code}` dirancang lapang (*mobile-first* mulai `360px`); *Dashboard* Petugas dirancang terstruktur dan mudah dipindai (*scannable*) hingga `1440px+`.
- **Konsistensi Web & PDF DomPDF:** Templat **Surat Jalan Sementara Digital** dan **e-Fiskal** wajib mempertahankan warna `#142B4F`, `#0F766E`, dan garis `#E2E8F0` di atas kertas putih A4 bersih dengan QR Code format SVG (`base64 data URI`) berlatar putih kontras tinggi agar mudah dipindai di lapangan.

---

## 4. Kontras, Aksesibilitas, & Gerbang Validasi (WCAG 2.1 AA)
- **Rasio Kontras Minimal 4.5:1:**
  - `#142B4F` di atas `#FFFFFF` (~14.4:1 — AAA) dan di atas `#F7F9FB` (~13.7:1 — AAA).
  - `#334155` (teks isi) & `#475569` (teks sekunder/keterangan) di atas `#FFFFFF` (> 7.5:1 — AAA). Hindari `text-slate-400` untuk teks informasi penting atau label formulir.
  - `#FFFFFF` di atas tombol aksen `#0F766E` (~5.47:1 — AA) dan tombol struktural `#142B4F` (~14.4:1 — AAA).
- **Aksesibilitas Interaktif:** Setiap input wajib memiliki `<label>` eksplisit, fokus keyboard terlihat jelas (`focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2`), dan seluruh teks status tidak boleh hanya bergantung pada warna tanpa label teks eksplisit.
- **Blok Peringatan Wajib:** Penafian biaya variabel (`FR-02.3`) dan instruksi wajib penyerahan STNK, BPKB, dan TNKB fisik lama (`FR-07.2`) wajib menggunakan kontras tinggi dengan border kiri tegas `border-l-4`, bukan teks samar.