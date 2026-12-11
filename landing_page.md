# Panduan Implementasi Landing Page SELARAS ke Proyek Laravel

Dokumen ini menjelaskan langkah teknis memindahkan prototipe `index.html` ke dalam proyek **SELARAS** (Laravel 11/12 + Breeze + Vite + Tailwind CSS + Alpine.js + MySQL) agar seluruh fitur publik (`FR-01.5`, `FR-02`, dan tautan ke `FR-07.5`) berjalan dinamis tanpa ketergantungan CDN.

---

## 1. Siapkan Aset Gambar (Logo & Maskot)

Jika ingin mengganti ilustrasi SVG bawaan pada prototipe dengan aset 3D PNG yang sudah dibuat sebelumnya:

1. Simpan berkas gambar ke direktori publik Laravel:
   - `public/images/logo-selaras.png` (wordmark 3D SELARAS transparan)
   - `public/images/maskot-selaras.png` (maskot folder 3D SELARAS transparan)
2. Pastikan gambar sudah dikompres (format `.webp` atau `.png` terkompresi < 200 KB) agar target performa **LCP < 2 detik** tetap terpenuhi.

---

## 2. Pindahkan Konfigurasi Tailwind CSS ke Vite (Hapus CDN)

Karena Laravel Breeze sudah membawa Tailwind CSS dan Alpine.js via Vite, **hapus** skrip CDN Tailwind dan CDN Alpine.js dari `<head>`, lalu pindahkan token warna dan bayangan ke `tailwind.config.js`:

```js
// tailwind.config.js
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                selaras: {
                    navy: '#142B4F',
                    royal: '#2563EB',
                    royalDark: '#1D4ED8',
                    tint: '#EFF6FF',
                    tintSoft: '#F5F9FF',
                    emerald: '#047857',
                    turquoise: '#2DD4BF',
                },
            },
            boxShadow: {
                soft: '0 10px 30px -10px rgba(20, 43, 79, 0.09)',
                card: '0 14px 36px -12px rgba(20, 43, 79, 0.12)',
                'card-active': '0 22px 46px -12px rgba(37, 99, 235, 0.20)',
                btn: '0 10px 22px -6px rgba(37, 99, 235, 0.42)',
            },
        },
    },
    plugins: [forms],
};
```

Tambahkan aturan `x-cloak` dan *smooth scroll* pada `resources/css/app.css`:

```css
@tailwind base;
@tailwind components;
@tailwind utilities;

@layer base {
    html {
        scroll-behavior: smooth;
    }
}

[x-cloak] {
    display: none !important;
}
```

---

## 3. Aktifkan Konfigurasi Mode Demo

Tambahkan entri `demo_mode` di `config/app.php` agar tombol Quick Login Demo bisa dikontrol aman melalui `.env`:

```php
// config/app.php
'demo_mode' => env('APP_DEMO_MODE', false),
```

Lalu pastikan `.env` lokal memiliki:

```env
APP_NAME="SELARAS"
APP_DEMO_MODE=true
```

---

## 4. Daftarkan Route Publik & Quick Demo (`routes/web.php`)

Hubungkan halaman depan, pencarian verifikasi publik (dengan *rate limiting* `throttle:30,1`), dan Quick Login Demo:

```php
// routes/web.php
use App\Http\Controllers\LandingController;
use App\Http\Controllers\DemoAuthController;
use App\Http\Controllers\PublicVerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

// Pencarian & Verifikasi Publik Tanpa Login (FR-07.5 & NFR 5.2)
Route::get('/verifikasi/{tracking_code}', [PublicVerificationController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('public.verify');

// Quick Login Demo 1-Klik (FR-01.5)
Route::post('/demo-login/{accountKey}', [DemoAuthController::class, 'login'])
    ->middleware('throttle:30,1')
    ->name('demo.login');
```

---

## 5. Buat `LandingController` & `DemoAuthController`

### A. `app/Http/Controllers/LandingController.php`
Menarik data 6 kantor Samsat dan statistik kepatuhan SLA langsung dari database (menggunakan agregasi ringan, tanpa N+1 query):

```php
<?php

namespace App\Http\Controllers;

use App\Models\MutationLog;
use App\Models\SamsatOffice;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $offices = SamsatOffice::query()
            ->orderBy('office_code')
            ->get(['id', 'office_code', 'name', 'province', 'city']);

        $totalTrackedSteps = MutationLog::whereNotNull('status_from')->count();
        $overdueSteps = MutationLog::whereNotNull('status_from')
            ->where('is_sla_overdue', true)
            ->count();

        $slaComplianceRate = $totalTrackedSteps > 0
            ? round((($totalTrackedSteps - $overdueSteps) / $totalTrackedSteps) * 100, 1)
            : 100.0;

        return view('welcome', [
            'offices' => $offices,
            'slaComplianceRate' => $slaComplianceRate,
            'demoMode' => (bool) config('app.demo_mode'),
        ]);
    }
}
```

### B. `app/Http/Controllers/DemoAuthController.php`
Memetakan 4 kunci akun *seeder* (`pemohon`, `surabaya`, `sleman`, `jogja`) dan mengarahkan otomatis sesuai peran:

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoAuthController extends Controller
{
    public function login(Request $request, string $accountKey): RedirectResponse
    {
        abort_unless(config('app.demo_mode'), 404);

        $map = [
            'pemohon'  => 'pemohon@demo.id',
            'surabaya' => 'petugas.surabaya@demo.id',
            'sleman'   => 'petugas.sleman@demo.id',
            'jogja'    => 'petugas.jogja@demo.id',
        ];

        abort_unless(isset($map[$accountKey]), 404);

        $user = User::where('email', $map[$accountKey])->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();

        return $user->role === 'petugas_samsat'
            ? redirect()->route('petugas.dashboard')
            : redirect()->route('pemohon.dashboard');
    }
}
```

---

## 6. Konversi `index.html` Menjadi `resources/views/welcome.blade.php`

Salin isi `index.html` ke `resources/views/welcome.blade.php`, lalu lakukan **6 penyesuaian kunci** berikut:

### 1. Ganti Bagian `<head>` agar Memakai Vite
Hapus `<script src="https://cdn.tailwindcss.com"></script>`, blok `tailwind.config`, dan CDN Alpine.js. Ganti dengan:

```blade
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

### 2. Gunakan Directive `@auth` / `@guest` pada Tombol Navbar
Agar pengguna yang sudah login langsung melihat tombol menuju *dashboard* sesuai perannya:

```blade
@auth
    <a
        href="{{ auth()->user()->role === 'petugas_samsat' ? route('petugas.dashboard') : route('pemohon.dashboard') }}"
        class="px-5 py-2.5 rounded-xl bg-selaras-royal hover:bg-selaras-royalDark text-white text-xs sm:text-sm font-bold shadow-btn transition-all"
    >
        Buka Dashboard
    </a>
@else
    <a href="{{ route('login') }}" class="hidden sm:inline-flex text-sm font-semibold text-slate-600 hover:text-selaras-royal px-2">
        Masuk
    </a>
    @if ($demoMode)
        <button type="button" @click="openDemoModal()" class="px-5 py-2.5 rounded-xl bg-selaras-royal hover:bg-selaras-royalDark text-white text-xs sm:text-sm font-bold shadow-btn transition-all">
            Demo 1-Klik
        </button>
    @else
        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-selaras-royal hover:bg-selaras-royalDark text-white text-xs sm:text-sm font-bold shadow-btn transition-all">
            Daftar
        </a>
    @endif
@endauth
```

### 3. Pasang Gambar Logo & Maskot 3D (Opsional)
Ganti `<svg>` maskot di kolom kanan Hero dengan tag `<img>` bila ingin menampilkan render 3D PNG:

```blade
<img
    src="{{ asset('images/maskot-selaras.png') }}"
    alt="Maskot Resmi SELARAS"
    class="w-full max-w-sm mx-auto drop-shadow-2xl"
    loading="eager"
>
```

### 4. Hubungkan Form Lacak Berkas ke Rute Nyata `/verifikasi/{tracking_code}`
Pada metode `verifyTracking()` di Alpine.js, arahkan langsung ke rute publik Laravel agar Polantas atau penguji membuka halaman verifikasi nyata:

```js
verifyTracking() {
    const cleanCode = (this.trackingQuery || '').trim().toUpperCase();
    if (!cleanCode) {
        this.showToast('error', 'Kode Tracking Kosong', 'Masukkan kode seperti MUT-2026-00119.');
        return;
    }
    window.location.href = `/verifikasi/${encodeURIComponent(cleanCode)}`;
}
```

### 5. Hubungkan Modal Quick Login Demo ke Form `POST` Ber-CSRF
Ganti tombol simulasi JS pada modal demo menjadi form `POST` asli ke `route('demo.login', ...)`:

```blade
@if ($demoMode)
    @foreach ([
        ['key' => 'pemohon',  'label' => 'Pemohon Mutasi', 'badge' => 'Pemohon', 'email' => 'pemohon@demo.id'],
        ['key' => 'surabaya', 'label' => 'Petugas Samsat Surabaya Selatan', 'badge' => 'SBY-01', 'email' => 'petugas.surabaya@demo.id'],
        ['key' => 'sleman',   'label' => 'Petugas Samsat Sleman', 'badge' => 'SLM-01', 'email' => 'petugas.sleman@demo.id'],
        ['key' => 'jogja',    'label' => 'Petugas Samsat Kota Yogyakarta', 'badge' => 'YK-01', 'email' => 'petugas.jogja@demo.id'],
    ] as $acc)
        <form method="POST" action="{{ route('demo.login', $acc['key']) }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-between gap-3 p-3.5 rounded-2xl border border-slate-200 hover:border-selaras-royal hover:bg-selaras-tint/60 transition-all text-left">
                <div>
                    <span class="font-bold text-selaras-navy text-sm">{{ $acc['label'] }}</span>
                    <span class="ml-2 text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-100 text-selaras-royal">{{ $acc['badge'] }}</span>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $acc['email'] }}</p>
                </div>
                <span class="text-selaras-royal font-bold">&rarr;</span>
            </button>
        </form>
    @endforeach
@endif
```

### 6. Oper Data Dinamis Laravel ke Blade & Alpine.js
- Ganti angka statis `94.8%` di kartu statistik SLA dengan `{{ $slaComplianceRate }}%`.
- Ganti daftar kantor statis di footer menggunakan `@foreach ($offices as $office)` atau oper ke Alpine.js secara aman menggunakan directive `@js($offices)`.
- Pertahankan fungsi kalkulator PNBP di sisi klien (Alpine.js) agar perubahan kategori (`roda_2_3` / `roda_4_plus`) dan jenis mutasi (`pindah_domisili` / `balik_nama`) tetap merespons **< 100 ms tanpa *reload*** sesuai `FR-02.2`.

---

## 7. Build Aset & Checklist Verifikasi Runtime

Jalankan perintah berikut dari root proyek Laravel:

```bash
# 1. Pastikan database & 5 kasus seeder terisi
php artisan migrate:fresh --seed

# 2. Kompilasi Tailwind CSS + Alpine.js via Vite
npm run build

# 3. Verifikasi rute sudah terdaftar
php artisan route:list --path=verifikasi
php artisan route:list --path=demo-login

# 4. Jalankan server lokal
php artisan serve
```

**Checklist QA Sebelum Commit:**
- [ ] Tidak ada lagi referensi `cdn.tailwindcss.com` atau `cdn.jsdelivr.net/npm/alpinejs` pada `welcome.blade.php`.
- [ ] Kalkulator PNBP memperbarui angka (`Rp535.000` / `Rp925.000`, BBNKB II `Rp0`, info Kuitansi Bermeterai) seketika tanpa *reload*.
- [ ] Mengisi `MUT-2026-00119` di kolom Lacak Berkas membuka halaman `/verifikasi/MUT-2026-00119` tanpa login.
- [ ] Mengklik 4 tombol Quick Login Demo berhasil masuk ke sesi masing-masing akun dan melakukan *redirect* ke `/pemohon/dashboard` atau `/petugas/dashboard`.
- [ ] Tampilan responsif rapi pada lebar `360px` (mobile) hingga `1440px` (desktop) tanpa *horizontal overflow* dan 0 error di Console Browser.