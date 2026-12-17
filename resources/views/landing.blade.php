<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SELARAS mendigitalisasi mutasi kendaraan bermotor lintas provinsi tanpa pulang kampung melalui Cek Fisik Bantuan, pembayaran terpadu PNBP PP No. 76/2020, e-Fiskal berkode QR, dan pemantauan batas waktu layanan.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat">
    <meta property="og:description" content="Portal mutasi kendaraan lintas provinsi bebas pungli dengan rincian PNBP (Penerimaan Negara Bukan Pajak) resmi, verifikasi QR tanpa login, dan batas waktu layanan 12–24 jam.">
    <meta property="og:image" content="{{ asset('images/logo-selaras.png') }}">
    <title>SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-selaras.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-selaras.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $demoMode = $demoMode ?? (bool) config('app.demo_mode');
    $offices = $offices ?? collect();
    $dashboardUrl = route('login');
    if (auth()->check()) {
        $isPetugas = (auth()->user()->role ?? null) === 'petugas_samsat';
        if ($isPetugas && \Illuminate\Support\Facades\Route::has('petugas.dashboard')) {
            $dashboardUrl = route('petugas.dashboard');
        } elseif (! $isPetugas && \Illuminate\Support\Facades\Route::has('pemohon.dashboard')) {
            $dashboardUrl = route('pemohon.dashboard');
        } elseif (\Illuminate\Support\Facades\Route::has('dashboard')) {
            $dashboardUrl = route('dashboard');
        }
    }

    $officeList = $offices->isNotEmpty()
        ? $offices->map(fn ($o) => ['code' => $o->office_code, 'name' => $o->name])->values()->all()
        : [
            ['code' => 'SBY-01', 'name' => 'Samsat Surabaya Selatan'],
            ['code' => 'MLG-01', 'name' => 'Samsat Malang Kota'],
            ['code' => 'KDR-01', 'name' => 'Samsat Kediri Kota'],
            ['code' => 'SLM-01', 'name' => 'Samsat Sleman'],
            ['code' => 'YK-01', 'name' => 'Samsat Kota Yogyakarta'],
            ['code' => 'SMG-01', 'name' => 'Samsat Semarang I'],
        ];

    $demoAccounts = [
        ['key' => 'pemohon',  'label' => 'Pemohon Mutasi', 'roleLabel' => 'Pemohon', 'email' => 'pemohon@demo.id', 'redirectPath' => '/pemohon/dashboard', 'badgeClass' => 'bg-[#ECF6F2] text-[#0F5132] border border-[#B8DDD0]'],
        ['key' => 'surabaya', 'label' => 'Petugas Samsat Surabaya Selatan', 'roleLabel' => 'Surabaya', 'email' => 'petugas.surabaya@demo.id', 'redirectPath' => '/petugas/dashboard', 'badgeClass' => 'bg-[#EEF3F8] text-[#1E3A5F] border border-[#CBD5E1]'],
        ['key' => 'sleman',   'label' => 'Petugas Samsat Sleman', 'roleLabel' => 'Sleman', 'email' => 'petugas.sleman@demo.id', 'redirectPath' => '/petugas/dashboard', 'badgeClass' => 'bg-[#EEF3F8] text-[#1E3A5F] border border-[#CBD5E1]'],
        ['key' => 'jogja',    'label' => 'Petugas Samsat Kota Yogyakarta', 'roleLabel' => 'Yogyakarta', 'email' => 'petugas.jogja@demo.id', 'redirectPath' => '/petugas/dashboard', 'badgeClass' => 'bg-[#FAF4E6] text-[#92400E] border border-[#E6D3A3]'],
    ];
@endphp
<body
    x-data="selarasLanding(@js($pnbpTariffs), @js($officeList), @js($sampleCases ?? []))"
    @keydown.escape.window="closeAllModals()"
    class="font-sans bg-[#F7F9FB] text-slate-700 antialiased overflow-x-hidden"
>
    {{-- Toast Notification --}}
    <div
        x-cloak
        x-show="toast.show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed bottom-5 right-5 z-50 max-w-md w-[calc(100%-2.5rem)] sm:w-auto"
        role="status"
        aria-live="polite"
    >
        <div
            class="flex items-start gap-3 px-4 py-3.5 rounded-xl shadow-sm border"
            :class="{
                'bg-[#ECF6F2] text-[#0F5132] border-[#B8DDD0]': toast.type === 'success',
                'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]': toast.type === 'info',
                'bg-[#FDF2F2] text-[#991B1B] border-[#F3C6C6]': toast.type === 'error'
            }"
        >
            <div class="text-sm leading-snug pr-2">
                <p class="font-bold" x-text="toast.title"></p>
                <p class="text-xs mt-0.5" x-text="toast.message"></p>
            </div>
            <button
                type="button"
                @click="toast.show = false"
                class="ml-auto p-1 rounded-md text-slate-700 hover:text-[#142B4F] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                aria-label="Tutup notifikasi"
            >
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Navbar Ringkas (Menyatu dengan Latar Deep Navy Wave Hero) --}}
    <nav class="sticky top-0 z-30 bg-[#142B4F] border-b border-white/15" aria-label="Navigasi utama">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 py-4">
                <a href="#beranda" class="flex items-center gap-2.5 rounded-lg p-1 focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]">
                    <picture class="shrink-0">
                        <source srcset="{{ asset('images/logo-selaras.webp') }}" type="image/webp">
                        <img
                            src="{{ asset('images/logo-selaras.png') }}"
                            alt="Logo SELARAS"
                            class="w-9 h-9 object-contain"
                        >
                    </picture>
                    <span class="font-extrabold tracking-wide text-lg text-white">SELARAS</span>
                </a>

                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-200">
                    <a href="#layanan" class="hover:text-white transition-colors">Layanan</a>
                    <a href="#alur-mutasi" class="hover:text-white transition-colors">Alur Mutasi</a>
                    <a href="#transparansi-pnbp" class="hover:text-white transition-colors">PNBP &amp; Tenggat</a>
                    <a href="#verifikasi-publik" class="hover:text-white transition-colors">Verifikasi</a>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a
                            href="{{ $dashboardUrl }}"
                            class="px-4 py-2 rounded-full bg-[#0F766E] hover:bg-[#115E59] text-white text-xs sm:text-sm font-semibold shadow-xs transition-colors focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                        >
                            Buka Portal Saya
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex text-sm font-semibold text-slate-100 hover:text-white px-2.5 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]">
                            Masuk
                        </a>
                        @if ($demoMode)
                            <button
                                type="button"
                                @click="openDemoModal()"
                                class="px-4 py-2 rounded-full bg-[#0F766E] hover:bg-[#115E59] text-white text-xs sm:text-sm font-semibold shadow-xs transition-colors focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                            >
                                Demo 1-Klik
                            </button>
                        @else
                            <a
                                href="{{ route('register') }}"
                                class="px-4 py-2 rounded-full bg-[#0F766E] hover:bg-[#115E59] text-white text-xs sm:text-sm font-semibold shadow-xs transition-colors focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                            >
                                Daftar
                            </a>
                        @endif
                    @endauth

                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="md:hidden p-2 rounded-lg border border-white/20 text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                        aria-label="Buka menu navigasi"
                        :aria-expanded="mobileMenuOpen"
                    >
                        <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-cloak x-show="mobileMenuOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div x-cloak x-show="mobileMenuOpen" class="md:hidden pb-4 space-y-1.5 border-t border-white/10 pt-3">
                <a @click="mobileMenuOpen = false" href="#layanan" class="block px-3.5 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm">Layanan</a>
                <a @click="mobileMenuOpen = false" href="#alur-mutasi" class="block px-3.5 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm">Alur Mutasi</a>
                <a @click="mobileMenuOpen = false" href="#transparansi-pnbp" class="block px-3.5 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm">PNBP &amp; Tenggat</a>
                <a @click="mobileMenuOpen = false" href="#verifikasi-publik" class="block px-3.5 py-2 rounded-lg text-slate-200 hover:bg-white/10 text-sm">Verifikasi</a>
            </div>
        </div>
    </nav>

    {{-- SECTION 1 + 2: HERO FULL-VIEWPORT DEEP NAVY & LAYANAN INTI DI BAWAH LIPATAN --}}
    <div id="beranda" class="relative overflow-hidden bg-[#F7F9FB] border-b border-slate-200">
        {{-- SECTION 1: HERO FOKUS LAYAR PENUH --}}
        <header class="relative flex min-h-[calc(100svh-4.5rem)] items-center overflow-hidden bg-[#142B4F]">
            {{-- Latar Belakang Geometris Deep Institutional Navy Hero --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <svg class="w-full h-full" viewBox="0 0 1440 720" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                    {{-- Sorotan Lapisan Navy Lembut di Belakang Maskot Kanan agar Siluet Tetap Tajam --}}
                    <path d="M740,25 C980,-10 1240,30 1440,110 L1440,560 C1240,605 990,545 820,415 C710,330 640,42 740,25 Z" fill="#21467A" fill-opacity="0.62"/>

                    {{-- Lapisan Pita Translucent (Miring Lembut Kiri ke Kanan) --}}
                    <path d="M-40,175 C260,100 510,295 840,245 C1120,202 1290,95 1480,160 L1480,380 C1230,315 1030,455 725,435 C415,415 210,280 -40,360 Z" fill="#FFFFFF" fill-opacity="0.06"/>

                    {{-- Kapsul Diagonal & Cincin Geometris Halus --}}
                    <rect x="85" y="138" width="160" height="44" rx="22" transform="rotate(-24 85 138)" fill="#FFFFFF" fill-opacity="0.06"/>
                    <rect x="1190" y="390" width="190" height="48" rx="24" transform="rotate(-28 1190 390)" fill="#5EEAD4" fill-opacity="0.07"/>
                    <rect x="380" y="510" width="120" height="30" rx="15" transform="rotate(-22 380 510)" fill="#FFFFFF" fill-opacity="0.05"/>
                    <circle cx="48" cy="275" r="74" stroke="#FFFFFF" stroke-opacity="0.14" stroke-width="2"/>
                    <circle cx="48" cy="275" r="46" fill="#FFFFFF" fill-opacity="0.04"/>
                    <path d="M645 68 Q655 56 665 68 T685 68 T705 68 T725 68 T745 68" stroke="#5EEAD4" stroke-opacity="0.55" stroke-width="2.5" stroke-linecap="round"/>
                    <g stroke="#FBBF24" stroke-opacity="0.65" stroke-width="2.2" stroke-linecap="round">
                        <path d="M46 72L58 84M58 72L46 84"/>
                    </g>
                    <g stroke="#FFFFFF" stroke-opacity="0.50" stroke-width="2.2" stroke-linecap="round">
                        <path d="M845 138V152M838 145H852"/>
                    </g>
                    <rect x="1320" y="335" width="18" height="18" rx="3" transform="rotate(45 1320 335)" fill="#5EEAD4" fill-opacity="0.22" stroke="#5EEAD4" stroke-opacity="0.65" stroke-width="1.8"/>
                    <circle cx="1378" cy="255" r="9" stroke="#FFFFFF" stroke-opacity="0.40" stroke-width="2"/>
                    <line x1="1265" y1="640" x2="1365" y2="565" stroke="#5EEAD4" stroke-opacity="0.40" stroke-width="2" stroke-dasharray="6 6" stroke-linecap="round"/>
                </svg>
            </div>

            <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#99F6E4]">
                        SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat
                    </p>

                    <h1 class="text-3xl sm:text-4xl lg:text-[2.8rem] font-extrabold text-white leading-[1.15] tracking-tight">
                        Mutasi kendaraan lintas provinsi,
                        <span class="text-[#FDE68A]">cukup dari kota domisili</span>
                    </h1>

                    <p class="text-base text-slate-200 leading-relaxed max-w-lg">
                        Urus pindah domisili atau balik nama tanpa membawa unit pulang. Cek fisik lokal, pembayaran terpadu PNBP (Penerimaan Negara Bukan Pajak), dan e-Fiskal berkode QR.
                    </p>

                    <form @submit.prevent="verifyTracking()" class="max-w-md pt-1">
                        <label for="tracking_code" class="sr-only">Masukkan kode tracking untuk verifikasi publik</label>
                        <div class="flex flex-col sm:flex-row gap-2 p-1.5 rounded-xl bg-white border border-slate-200 shadow-sm focus-within:border-[#0F766E] focus-within:ring-2 focus-within:ring-[#5EEAD4]">
                            <input
                                id="tracking_code"
                                name="tracking_code"
                                type="text"
                                x-model.trim="trackingQuery"
                                placeholder="Lacak kode: MUT-2026-00119"
                                class="flex-1 bg-transparent border-0 px-3 py-2 font-mono text-sm font-semibold text-[#142B4F] placeholder:text-slate-500 focus:outline-none focus:ring-0 uppercase"
                            >
                            <button
                                type="submit"
                                class="px-5 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-xs sm:text-sm font-semibold transition-colors shrink-0 focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                Lacak Berkas
                            </button>
                        </div>
                    </form>

                    <div class="flex flex-wrap items-center gap-4 pt-1">
                        @auth
                            <a
                                href="{{ $dashboardUrl }}"
                                class="px-6 py-3 rounded-full bg-white hover:bg-[#EEF3F8] text-[#142B4F] text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                            >
                                Buka Portal Saya
                            </a>
                        @elseif ($demoMode)
                            <button
                                type="button"
                                @click="openDemoModal()"
                                class="px-6 py-3 rounded-full bg-white hover:bg-[#EEF3F8] text-[#142B4F] text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                            >
                                Mulai Pengajuan / Demo
                            </button>
                        @else
                            <a
                                href="{{ route('register') }}"
                                class="px-6 py-3 rounded-full bg-white hover:bg-[#EEF3F8] text-[#142B4F] text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                            >
                                Mulai Pengajuan
                            </a>
                        @endauth

                        <a
                            href="#layanan"
                            class="inline-flex items-center gap-2 text-sm font-semibold text-slate-100 hover:text-white transition-colors px-3 py-2 rounded-full border border-white/25 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                        >
                            <span>Jelajahi layanan</span>
                            <span aria-hidden="true">&darr;</span>
                        </a>
                    </div>
                </div>

                {{-- Kolom Kanan: Maskot Resmi SELARAS + Informasi Mutasi Mudah Melayang --}}
                <div class="lg:col-span-6 flex justify-center lg:justify-end">
                    <div class="relative w-full max-w-lg py-4 sm:py-6">
                        {{-- Callout Melayang Kiri Atas: Tanpa Pulang Kampung --}}
                        <div class="hidden sm:flex items-center gap-2.5 absolute top-3 left-0 z-10 rounded-xl bg-white px-3.5 py-2.5 shadow-sm border border-slate-200">
                            <span class="w-7 h-7 rounded-lg bg-[#ECF6F2] border border-[#B8DDD0] flex items-center justify-center text-[#0F766E] shrink-0" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            </span>
                            <div class="leading-tight">
                                <p class="text-xs font-bold text-[#142B4F]">Tanpa Pulang Kampung</p>
                                <p class="text-[11px] font-medium text-slate-600 mt-0.5">Cek fisik di kota domisili</p>
                            </div>
                        </div>

                        {{-- Callout Melayang Kanan Atas: 100% Daring --}}
                        <div class="hidden sm:inline-flex items-center gap-2 absolute top-10 right-2 z-10 rounded-full bg-white px-3.5 py-2 shadow-sm border border-slate-200">
                            <span class="w-2 h-2 rounded-full bg-[#0F766E]" aria-hidden="true"></span>
                            <span class="text-xs font-bold text-[#142B4F]">Mutasi Mudah &amp; Daring</span>
                        </div>

                        {{-- Maskot Resmi SELARAS --}}
                        <div class="relative flex items-center justify-center pt-4 pb-2">
                            <picture>
                                <source srcset="{{ asset('images/mascot-selaras.webp') }}" type="image/webp">
                                <img
                                    src="{{ asset('images/mascot-selaras.png') }}"
                                    alt="Maskot Resmi SELARAS"
                                    class="w-64 sm:w-72 lg:w-80 h-auto object-contain mx-auto"
                                    loading="eager"
                                >
                            </picture>
                        </div>

                        {{-- Callout Melayang Kanan Bawah: 4 Langkah Ringkas --}}
                        <div class="hidden sm:block absolute bottom-2 right-0 z-10 rounded-xl bg-white p-3.5 shadow-sm border border-slate-200 w-56">
                            <div class="flex items-center gap-2 rounded-lg bg-[#EEF3F8] border border-[#CBD5E1] px-2.5 py-2">
                                <span class="w-5 h-5 rounded-md bg-[#0F766E] text-white flex items-center justify-center text-[11px] font-bold shrink-0" aria-hidden="true">✓</span>
                                <div class="leading-tight">
                                    <p class="text-xs font-bold text-[#142B4F]">Cukup 4 Langkah</p>
                                    <p class="text-[10px] font-semibold text-[#0F5132]">e-Fiskal &amp; QR Instan</p>
                                </div>
                            </div>
                            <div class="mt-2.5 flex items-center justify-between text-[11px] px-0.5">
                                <span class="font-medium text-slate-600">1x Bayar VA</span>
                                <span class="rounded bg-[#ECF6F2] px-1.5 py-0.5 font-bold text-[#0F5132]">Bea Balik Nama Rp0</span>
                            </div>
                        </div>

                        {{-- Ringkasan Mobile (< sm) di bawah Maskot --}}
                        <div class="mt-4 grid grid-cols-2 gap-2.5 sm:hidden">
                            <div class="rounded-xl bg-white border border-slate-200 p-3 shadow-xs">
                                <p class="text-xs font-bold text-[#142B4F]">Tanpa Pulang Kampung</p>
                                <p class="text-[11px] text-slate-600 mt-0.5">Cek fisik di domisili</p>
                            </div>
                            <div class="rounded-xl bg-white border border-slate-200 p-3 shadow-xs">
                                <p class="text-xs font-bold text-[#142B4F]">Cukup 4 Langkah</p>
                                <p class="text-[11px] text-[#0F5132] font-semibold mt-0.5">1x Bayar VA • Daring</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </header>

        {{-- SECTION 2: 4 LAYANAN INTI (Melintasi Batas Gelombang Bawah) --}}
        <section id="layanan" class="relative -mt-px scroll-mt-16 pt-14 pb-20 sm:pt-16 sm:pb-24">
            {{-- Latar Gelombang Transisi Deep Navy -> Paper (#F7F9FB) --}}
            <div class="pointer-events-none absolute inset-x-0 top-0 h-[430px] sm:h-[370px] lg:h-[340px] overflow-hidden" aria-hidden="true">
                <svg class="w-full h-full" viewBox="0 0 1440 820" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0,0 L1440,0 L1440,700 C1210,765 900,790 560,745 C290,710 120,685 0,635 Z" fill="#142B4F"/>
                    <path d="M0,470 C290,575 565,515 880,595 C1120,655 1300,625 1440,565 L1440,700 C1210,765 900,790 560,745 C290,710 120,685 0,635 Z" fill="#0F766E" fill-opacity="0.22"/>
                    <path d="M0,635 C120,685 290,710 560,745 C900,790 1210,765 1440,700 L1440,730 C1195,795 885,815 545,772 C280,738 115,710 0,660 Z" fill="#142B4F" fill-opacity="0.10"/>
                </svg>
            </div>

            <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#FDE68A] tracking-tight">
                    Layanan Inti SELARAS
                </h2>
                <p class="text-sm text-slate-200 mt-2 leading-relaxed">
                    Terhubung di {{ $slaStats['connected_offices'] }} kantor Samsat untuk mutasi bebas pungli, tanpa pulang provinsi, dan batas waktu layanan terukur.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7">
                <article class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-lg border border-[#CBD5E1] bg-[#EEF3F8] text-[#142B4F] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#142B4F] mt-5">Cek Fisik Bantuan</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            Gesek rangka &amp; mesin cukup di Samsat kota domisili dengan segel digital anti-manipulasi.
                        </p>
                    </div>
                </article>

                <article class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-lg border border-[#B8DDD0] bg-[#ECF6F2] text-[#0F766E] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#142B4F] mt-5">Pembayaran Terpadu PNBP</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            Cukup 1x bayar Virtual Account dengan pembagian kas Asal &amp; Tujuan serta BBNKB II (Bea Balik Nama) <strong class="text-[#0F5132]">Rp0</strong>.
                        </p>
                    </div>
                </article>

                <article class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-lg border border-[#E6D3A3] bg-[#FAF4E6] text-[#92400E] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#142B4F] mt-5">Revisi Berkas Parsial</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            Dokumen sah tetap terkunci, sehingga pemohon cukup unggah ulang berkas yang perlu perbaikan saja.
                        </p>
                    </div>
                </article>

                <article class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-lg border border-[#CBD5E1] bg-[#EEF3F8] text-[#142B4F] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#142B4F] mt-5">e-Fiskal &amp; QR Polantas</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            Surat Jalan 30 hari &amp; e-Fiskal berkode QR dapat diperiksa tanpa login dengan NIK tersamar.
                        </p>
                    </div>
                </article>
            </div>
            </div>
        </section>
    </div>

    {{-- SECTION 3: ALUR MUTASI 4 LANGKAH — KURVA ASIMETRIS SISI KIRI --}}
    <section id="alur-mutasi" class="relative scroll-mt-16 bg-white py-20 sm:py-24 border-b border-slate-200 overflow-hidden">
        {{-- Latar Kurva Organik Asimetris Kiri & Aksen Geometris Halus --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <svg class="hidden lg:block absolute inset-y-0 left-0 h-full w-[52%]" viewBox="0 0 760 720" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,18 C175,45 435,90 595,215 C730,320 715,495 545,595 C380,692 185,710 0,720 Z" fill="#EEF3F8"/>
                <path d="M0,45 C165,72 415,115 560,235 C685,338 665,495 505,585 C345,675 160,690 0,700 Z" fill="#DDE7F3"/>
                <path d="M0,190 C190,155 375,260 510,330 C610,382 615,475 490,555 C355,640 165,650 0,670 Z" fill="#FFFFFF" fill-opacity="0.48"/>
                <circle cx="96" cy="595" r="78" stroke="#142B4F" stroke-opacity="0.09" stroke-width="2"/>
                <g stroke="#0F766E" stroke-opacity="0.45" stroke-width="2.4" stroke-linecap="round">
                    <path d="M110 135L124 149M124 135L110 149"/>
                </g>
                <path d="M418 285 Q430 273 442 285 T466 285 T490 285 T514 285" stroke="#0F766E" stroke-opacity="0.40" stroke-width="2.6" stroke-linecap="round"/>
                <rect x="82" y="425" width="20" height="20" rx="4" transform="rotate(45 82 425)" fill="#0F766E" fill-opacity="0.16" stroke="#0F766E" stroke-opacity="0.45" stroke-width="1.8"/>
            </svg>

            <svg class="hidden lg:block absolute top-10 right-12 w-36 h-36 opacity-60" viewBox="0 0 140 140" fill="none">
                <circle cx="102" cy="40" r="14" stroke="#CBD5E1" stroke-width="2.5"/>
                <path d="M35 90V108M26 99H44" stroke="#CBD5E1" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="lg:col-span-5 flex justify-center">
                    <div class="w-full max-w-md">
                        <svg viewBox="0 0 420 380" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Pemohon Mengajukan Mutasi Daring dari Domisili">
                            <ellipse cx="210" cy="346" rx="135" ry="18" fill="#E2E8F0"/>
                            <g>
                                <rect x="234" y="42" width="128" height="44" rx="12" fill="#0F766E"/>
                                <polygon points="256,86 266,86 254,98" fill="#0F766E"/>
                                <circle cx="256" cy="64" r="9" fill="#FFFFFF" fill-opacity="0.2"/>
                                <path d="M252 64L255 67L261 61" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                <text x="272" y="61" fill="#FFFFFF" font-family="Inter, sans-serif" font-size="9.5" font-weight="800">Berkas Disetujui</text>
                                <text x="272" y="73" fill="#ECF6F2" font-family="Inter, sans-serif" font-size="8" font-weight="600">Proses Tepat Waktu</text>
                            </g>
                            <g>
                                <rect x="108" y="294" width="12" height="44" rx="6" fill="#142B4F"/>
                                <rect x="300" y="294" width="12" height="44" rx="6" fill="#142B4F"/>
                                <rect x="92" y="138" width="236" height="148" rx="34" fill="#1E3A5F"/>
                                <rect x="82" y="242" width="256" height="62" rx="22" fill="#142B4F"/>
                                <rect x="66" y="192" width="44" height="104" rx="20" fill="#1E3A5F" stroke="#142B4F" stroke-width="2"/>
                                <rect x="310" y="192" width="44" height="104" rx="20" fill="#1E3A5F" stroke="#142B4F" stroke-width="2"/>
                            </g>
                            <g>
                                <path d="M188 260L178 322" stroke="#334155" stroke-width="18" stroke-linecap="round"/>
                                <path d="M234 260L256 322" stroke="#334155" stroke-width="18" stroke-linecap="round"/>
                                <rect x="158" y="318" width="38" height="16" rx="8" fill="#FFFFFF" stroke="#CBD5E1"/>
                                <rect x="244" y="318" width="38" height="16" rx="8" fill="#FFFFFF" stroke="#CBD5E1"/>
                                <rect x="162" y="158" width="96" height="106" rx="34" fill="#142B4F"/>
                                <path d="M196 158H224L210 184L196 158Z" fill="#0F766E"/>
                                <circle cx="206" cy="122" r="30" fill="#FDE2C8"/>
                                <path d="M176 118C176 96 192 88 210 88C226 88 238 98 236 116C228 106 218 104 202 104C190 104 182 110 176 118Z" fill="#142B4F"/>
                                <circle cx="198" cy="122" r="2.6" fill="#142B4F"/>
                                <circle cx="216" cy="122" r="2.6" fill="#142B4F"/>
                                <path d="M201 132C205 136 211 136 215 132" stroke="#9A3412" stroke-width="2.4" stroke-linecap="round"/>
                                <g transform="translate(206, 178) rotate(-8)">
                                    <rect x="0" y="0" width="94" height="68" rx="12" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2.5"/>
                                    <rect x="8" y="10" width="78" height="12" rx="4" fill="#EEF3F8"/>
                                    <rect x="12" y="13" width="36" height="6" rx="3" fill="#142B4F"/>
                                    <rect x="8" y="28" width="44" height="28" rx="6" fill="#ECF6F2"/>
                                    <path d="M22 42L27 47L37 37" stroke="#0F766E" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                                    <rect x="58" y="28" width="28" height="8" rx="3" fill="#CBD5E1"/>
                                    <rect x="58" y="40" width="22" height="8" rx="3" fill="#E2E8F0"/>
                                </g>
                            </g>
                            <g>
                                <rect x="44" y="274" width="122" height="44" rx="12" fill="#FFFFFF" stroke="#CBD5E1"/>
                                <circle cx="64" cy="296" r="10" fill="#EEF3F8"/>
                                <path d="M60 296H68M64 292V300" stroke="#0F766E" stroke-width="2.2" stroke-linecap="round"/>
                                <text x="80" y="293" fill="#142B4F" font-family="Inter, sans-serif" font-size="9" font-weight="800">9 Tahap Proses</text>
                                <text x="80" y="305" fill="#475569" font-family="Inter, sans-serif" font-size="8" font-weight="600">Terlacak Langsung</text>
                            </g>
                        </svg>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#142B4F] tracking-tight">
                        Alur Mutasi 4 Langkah Tanpa Pulang Kampung
                    </h2>
                    <p class="text-sm text-slate-600 mt-3 max-w-lg leading-relaxed">
                        Koordinasi antar Samsat dalam 4 tahap terukur dengan batas waktu layanan jelas.
                    </p>

                    <ol class="relative mt-8 space-y-6 border-l-2 border-slate-200 pl-6">
                        <li class="relative">
                            <span class="absolute -left-[37px] top-0 w-7 h-7 rounded-full bg-[#142B4F] text-white font-bold text-xs flex items-center justify-center">1</span>
                            <h3 class="text-sm sm:text-base font-bold text-[#142B4F]">Ajukan &amp; Unggah Berkas Daring</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                                Pilih Samsat Asal, Bantuan &amp; Tujuan lalu unggah KTP, STNK, dan BPKB.
                            </p>
                        </li>

                        <li class="relative">
                            <span class="absolute -left-[37px] top-0 w-7 h-7 rounded-full bg-[#142B4F] text-white font-bold text-xs flex items-center justify-center">2</span>
                            <h3 class="text-sm sm:text-base font-bold text-[#142B4F]">Cek Fisik Bantuan di Kota Domisili</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                                Cek rangka &amp; mesin di Samsat terdekat lalu disegel keasliannya secara digital.
                            </p>
                        </li>

                        <li class="relative">
                            <span class="absolute -left-[37px] top-0 w-7 h-7 rounded-full bg-[#142B4F] text-white font-bold text-xs flex items-center justify-center">3</span>
                            <h3 class="text-sm sm:text-base font-bold text-[#142B4F]">e-Fiskal &amp; Bayar 1 Kode VA</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                                Unduh Surat Jalan 30 hari berkode QR dan bayar 1 tagihan Virtual Account (VA) terpadu.
                            </p>
                        </li>

                        <li class="relative">
                            <span class="absolute -left-[37px] top-0 w-7 h-7 rounded-full bg-[#0F766E] text-white font-bold text-xs flex items-center justify-center">4</span>
                            <h3 class="text-sm sm:text-base font-bold text-[#142B4F]">Ambil STNK, BPKB &amp; Pelat Baru</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                                Ambil pelat baru di Samsat Tujuan sambil menyerahkan dokumen fisik lama.
                            </p>
                        </li>
                    </ol>

                    <div class="mt-9 flex flex-wrap items-center gap-3.5">
                        @if ($demoMode)
                            <button
                                type="button"
                                @click="openDemoModal()"
                                class="px-5 py-2.5 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                Coba Demo 4 Peran
                            </button>
                        @endif
                        <a
                            href="#transparansi-pnbp"
                            class="px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-[#142B4F] hover:bg-[#F7F9FB] text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                        >
                            Hitung Tarif PNBP
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 4: KALKULATOR TRANSPARANSI PNBP & ILUSTRASI SLA ASLI --}}
    <section id="transparansi-pnbp" class="bg-[#F7F9FB] py-20 sm:py-24 border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#142B4F] tracking-tight">
                            Transparansi Biaya PNBP
                        </h2>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                            Simulasi tarif resmi PP No. 76/2020 &amp; UU HKPD melalui <strong class="text-[#142B4F]">1 Tagihan Virtual Account Terpadu</strong>.
                        </p>
                    </div>

                    <div class="rounded-xl bg-white border border-slate-200 p-6 space-y-5 shadow-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <p class="block text-xs font-bold text-[#142B4F] mb-1.5">Kategori</p>
                                <div class="grid grid-cols-2 gap-1.5 p-1 rounded-lg bg-[#F7F9FB] border border-slate-200">
                                    <button
                                        type="button"
                                        @click="calc.category = 'roda_2_3'"
                                        class="py-2 px-2 rounded-md text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                        :class="calc.category === 'roda_2_3' ? 'bg-[#0F766E] text-white' : 'text-slate-700 hover:bg-white'"
                                    >
                                        Roda 2 / Roda 3
                                    </button>
                                    <button
                                        type="button"
                                        @click="calc.category = 'roda_4_plus'"
                                        class="py-2 px-2 rounded-md text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                        :class="calc.category === 'roda_4_plus' ? 'bg-[#0F766E] text-white' : 'text-slate-700 hover:bg-white'"
                                    >
                                        Roda 4 atau Lebih
                                    </button>
                                </div>
                            </div>

                            <div>
                                <p class="block text-xs font-bold text-[#142B4F] mb-1.5">Layanan</p>
                                <div class="grid grid-cols-2 gap-1.5 p-1 rounded-lg bg-[#F7F9FB] border border-slate-200">
                                    <button
                                        type="button"
                                        @click="calc.mutationType = 'pindah_domisili'"
                                        class="py-2 px-2 rounded-md text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                        :class="calc.mutationType === 'pindah_domisili' ? 'bg-[#142B4F] text-white' : 'text-slate-700 hover:bg-white'"
                                    >
                                        Mutasi Pindah Domisili
                                    </button>
                                    <button
                                        type="button"
                                        @click="calc.mutationType = 'balik_nama'"
                                        class="py-2 px-2 rounded-md text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                                        :class="calc.mutationType === 'balik_nama' ? 'bg-[#142B4F] text-white' : 'text-slate-700 hover:bg-white'"
                                    >
                                        Mutasi + Balik Nama
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2.5 text-xs border-t border-slate-200 pt-4">
                            <div class="flex justify-between text-slate-700">
                                <span>Kas Asal (Mutasi Keluar)</span>
                                <strong class="font-mono text-[#142B4F]" x-text="formatRupiah(pnbpBreakdown.mutasiKeluar)">Rp150.000</strong>
                            </div>
                            <div class="flex justify-between text-slate-700">
                                <span>Kas Tujuan (STNK, TNKB/Pelat Nomor &amp; BPKB)</span>
                                <strong class="font-mono text-[#142B4F]" x-text="formatRupiah(pnbpBreakdown.dest)">Rp385.000</strong>
                            </div>
                            <div class="flex justify-between text-[#0F5132] font-semibold">
                                <span>BBNKB II / Bea Balik Nama (UU HKPD)</span>
                                <strong class="font-mono">Rp0</strong>
                            </div>

                            <div class="pt-3 mt-2 border-t border-slate-200 flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#142B4F] uppercase tracking-wider">Total Tagihan Terpadu</span>
                                <span class="text-xl font-extrabold font-mono text-[#0F766E]" x-text="formatRupiah(pnbpBreakdown.total)">Rp535.000</span>
                            </div>
                        </div>

                        {{-- Ringkasan Perbandingan 2 Tarif Resmi --}}
                        <div class="overflow-x-auto rounded-lg border border-slate-200 bg-[#F7F9FB]">
                            <table class="w-full text-left text-[11px] sm:text-xs text-slate-700">
                                <thead class="border-b border-slate-200 bg-white text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-600">
                                    <tr>
                                        <th scope="col" class="px-3 py-2">Kategori</th>
                                        <th scope="col" class="px-2.5 py-2 text-right">Asal</th>
                                        <th scope="col" class="px-2.5 py-2 text-right">Tujuan</th>
                                        <th scope="col" class="px-3 py-2 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <tr :class="calc.category === 'roda_2_3' ? 'bg-[#ECF6F2]' : ''">
                                        <th scope="row" class="px-3 py-2 font-bold text-[#142B4F] whitespace-nowrap">Roda 2 / 3</th>
                                        <td class="px-2.5 py-2 text-right font-mono whitespace-nowrap">Rp150.000</td>
                                        <td class="px-2.5 py-2 text-right font-mono whitespace-nowrap">Rp385.000</td>
                                        <td class="px-3 py-2 text-right font-mono font-bold text-[#0F766E] whitespace-nowrap">Rp535.000</td>
                                    </tr>
                                    <tr :class="calc.category === 'roda_4_plus' ? 'bg-[#ECF6F2]' : ''">
                                        <th scope="row" class="px-3 py-2 font-bold text-[#142B4F] whitespace-nowrap">Roda 4+</th>
                                        <td class="px-2.5 py-2 text-right font-mono whitespace-nowrap">Rp250.000</td>
                                        <td class="px-2.5 py-2 text-right font-mono whitespace-nowrap">Rp675.000</td>
                                        <td class="px-3 py-2 text-right font-mono font-bold text-[#0F766E] whitespace-nowrap">Rp925.000</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div
                            x-cloak
                            x-show="calc.mutationType === 'balik_nama'"
                            class="px-3.5 py-2.5 rounded-lg border-l-4 border-[#0F766E] border border-[#B8DDD0] bg-[#ECF6F2] text-xs text-[#0F5132] font-semibold"
                        >
                            Wajib melampirkan <strong>Kuitansi Jual Beli Bermeterai</strong>.
                        </div>

                        <div class="rounded-lg border border-[#E6D3A3] border-l-4 border-l-[#92400E] bg-[#FAF4E6] px-3.5 py-2.5 text-xs text-[#142B4F] leading-relaxed">
                            <strong class="text-[#92400E]">Catatan Biaya Daerah:</strong> Di luar PNBP (Penerimaan Negara Bukan Pajak) tetap, biaya daerah meliputi <strong>PKB (Pajak Kendaraan Bermotor)</strong>, <strong>opsen PKB</strong>, dan <strong>SWDKLLJ (Jasa Raharja)</strong> ditetapkan terpisah oleh Bapenda.
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Ilustrasi SVG Dashboard SLA Asli + 4 Metrik Ringkas --}}
                <div class="lg:col-span-6 space-y-6">
                    <div class="flex justify-center">
                        <svg viewBox="0 0 460 300" class="w-full max-w-md h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Pemantauan Ketepatan Waktu Layanan Antar Samsat">
                            <ellipse cx="230" cy="278" rx="150" ry="14" fill="#E2E8F0"/>
                            <g>
                                <rect x="44" y="24" width="154" height="96" rx="14" fill="#1E3A5F"/>
                                <rect x="64" y="82" width="14" height="24" rx="4" fill="#CBD5E1"/>
                                <rect x="88" y="64" width="14" height="42" rx="4" fill="#0F766E"/>
                                <rect x="112" y="50" width="14" height="56" rx="4" fill="#FFFFFF"/>
                                <rect x="136" y="70" width="14" height="36" rx="4" fill="#CBD5E1"/>
                                <rect x="160" y="42" width="14" height="64" rx="4" fill="#0F766E"/>
                                <text x="64" y="42" fill="#EEF3F8" font-family="Inter, sans-serif" font-size="9" font-weight="700">Volume Mutasi / Koridor</text>
                            </g>
                            <g>
                                <rect x="218" y="24" width="194" height="96" rx="14" fill="#142B4F"/>
                                <text x="236" y="44" fill="#EEF3F8" font-family="Inter, sans-serif" font-size="9" font-weight="700">Kepatuhan Batas Waktu</text>
                                <circle cx="272" cy="82" r="22" stroke="#1E3A5F" stroke-width="8"/>
                                <circle cx="272" cy="82" r="22" stroke="#0F766E" stroke-width="8" stroke-dasharray="128 140" stroke-linecap="round" transform="rotate(-90 272 82)"/>
                                <text x="272" y="85" text-anchor="middle" fill="#FFFFFF" font-family="Inter, sans-serif" font-size="9.5" font-weight="800">{{ $slaStats['has_live_data'] ? $slaStats['compliance_rate'].'%' : 'Tepat' }}</text>
                                <circle cx="354" cy="82" r="22" stroke="#1E3A5F" stroke-width="8"/>
                                <circle cx="354" cy="82" r="22" stroke="#CBD5E1" stroke-width="8" stroke-dasharray="106 140" stroke-linecap="round" transform="rotate(-90 354 82)"/>
                                <text x="354" y="85" text-anchor="middle" fill="#FFFFFF" font-family="Inter, sans-serif" font-size="9.5" font-weight="800">24j</text>
                            </g>
                            <g>
                                <rect x="162" y="132" width="136" height="58" rx="12" fill="#FFFFFF" stroke="#CBD5E1"/>
                                <rect x="176" y="146" width="66" height="7" rx="3.5" fill="#142B4F"/>
                                <rect x="176" y="160" width="104" height="6" rx="3" fill="#CBD5E1"/>
                                <rect x="176" y="172" width="84" height="6" rx="3" fill="#E2E8F0"/>
                                <circle cx="276" cy="149" r="6" fill="#0F766E"/>
                            </g>
                            <rect x="114" y="218" width="232" height="12" rx="6" fill="#E2E8F0"/>
                            <rect x="136" y="230" width="8" height="46" rx="4" fill="#CBD5E1"/>
                            <rect x="316" y="230" width="8" height="46" rx="4" fill="#CBD5E1"/>
                            <rect x="184" y="182" width="64" height="36" rx="6" fill="#142B4F"/>
                            <rect x="190" y="188" width="52" height="24" rx="3" fill="#EEF3F8"/>
                            <circle cx="256" cy="180" r="14" fill="#FDE2C8"/>
                            <path d="M242 178C242 168 249 164 257 164C265 164 270 169 270 177C264 173 250 173 242 178Z" fill="#142B4F"/>
                            <rect x="236" y="196" width="40" height="44" rx="14" fill="#0F766E"/>
                            <rect x="236" y="238" width="40" height="10" rx="5" fill="#142B4F"/>
                            <rect x="252" y="248" width="8" height="28" rx="4" fill="#334155"/>
                            <rect x="236" y="272" width="40" height="6" rx="3" fill="#334155"/>
                        </svg>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                        <div class="p-3.5 rounded-xl bg-white border border-slate-200 text-center">
                            @if ($slaStats['has_live_data'])
                                <p class="text-xl font-extrabold font-mono text-[#0F766E]">{{ $slaStats['compliance_rate'] }}%</p>
                                <p class="text-[11px] font-medium text-slate-600 mt-0.5">{{ $slaStats['on_time_count'] }}/{{ $slaStats['total_evaluated'] }} tahap selesai tepat waktu</p>
                            @else
                                <p class="text-lg font-extrabold text-[#0F766E]">Standar Tenggat</p>
                                <p class="text-[11px] font-medium text-slate-600 mt-0.5">Kepatuhan Waktu</p>
                            @endif
                        </div>
                        <div class="p-3.5 rounded-xl bg-white border border-slate-200 text-center">
                            <p class="text-xl font-extrabold font-mono text-[#142B4F]">{{ $slaStats['target_sla_verifikasi'] }}</p>
                            <p class="text-[11px] font-medium text-slate-600 mt-0.5">Verifikasi</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-white border border-slate-200 text-center">
                            <p class="text-xl font-extrabold font-mono text-[#0F5132]">{{ $slaStats['target_sla_bayar'] }}</p>
                            <p class="text-[11px] font-medium text-slate-600 mt-0.5">Validasi Bayar</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-white border border-slate-200 text-center">
                            <p class="text-xl font-extrabold font-mono text-[#142B4F]">{{ $slaStats['connected_offices'] }} Kantor</p>
                            <p class="text-[11px] font-medium text-slate-600 mt-0.5">Samsat Aktif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 5: SAMPEL VERIFIKASI PUBLIK + GELOMBANG DEEP NAVY BAWAH --}}
    <section id="verifikasi-publik" class="relative overflow-hidden bg-white py-20 sm:py-24">
        {{-- Latar Belakang Gelombang Deep Navy Berlapis Menyapu Naik dari Kiri Bawah ke Kanan --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <svg class="w-full h-full" viewBox="0 0 1440 860" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,295 C255,210 490,305 805,245 C1090,190 1280,115 1440,95 L1440,860 L0,860 Z" fill="#142B4F" fill-opacity="0.09"/>
                <path d="M0,335 C265,245 510,335 825,278 C1110,225 1295,155 1440,135 L1440,860 L0,860 Z" fill="#142B4F"/>
                <path d="M-40,560 C310,445 645,635 1015,520 C1220,456 1355,375 1480,355 L1480,625 C1210,695 945,755 620,695 C340,645 140,675 -40,745 Z" fill="#FFFFFF" fill-opacity="0.05"/>
                <circle cx="95" cy="215" r="54" stroke="#142B4F" stroke-opacity="0.12" stroke-width="2"/>
                <circle cx="765" cy="145" r="13" stroke="#CBD5E1" stroke-width="2.2"/>
                <circle cx="1140" cy="185" r="10" stroke="#5EEAD4" stroke-opacity="0.55" stroke-width="2.2"/>
                <g stroke="#FBBF24" stroke-opacity="0.65" stroke-width="2.2" stroke-linecap="round">
                    <path d="M518 446L530 458M530 446L518 458"/>
                </g>
                <rect x="1325" y="595" width="22" height="22" rx="4" transform="rotate(45 1325 595)" fill="#5EEAD4" fill-opacity="0.22" stroke="#5EEAD4" stroke-opacity="0.7" stroke-width="1.8"/>
                <line x1="1295" y1="320" x2="1410" y2="235" stroke="#5EEAD4" stroke-opacity="0.45" stroke-width="2.2" stroke-dasharray="7 6" stroke-linecap="round"/>
            </svg>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#142B4F] tracking-tight">
                        Sampel Verifikasi Publik
                    </h2>
                    <p class="text-sm text-slate-600 mt-2">
                        Pilih kasus di bawah untuk memeriksa status e-Fiskal dan pratinjau verifikasi QR.
                    </p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button
                        type="button"
                        @click="prevCase()"
                        class="w-9 h-9 rounded-lg bg-white border border-slate-200 hover:border-[#0F766E] text-[#142B4F] hover:text-[#0F766E] shadow-xs flex items-center justify-center transition-colors focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        aria-label="Kasus sebelumnya"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <button
                        type="button"
                        @click="nextCase()"
                        class="w-9 h-9 rounded-lg bg-white border border-slate-200 hover:border-[#0F766E] text-[#142B4F] hover:text-[#0F766E] shadow-xs flex items-center justify-center transition-colors focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        aria-label="Kasus berikutnya"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <template x-for="(item, idx) in visibleCases" :key="item.code">
                    <article
                        @click="openTrackingModal(item)"
                        @keydown.enter.prevent="openTrackingModal(item)"
                        tabindex="0"
                        role="button"
                        class="cursor-pointer rounded-xl p-6 bg-white border shadow-sm transition-colors flex flex-col justify-between focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]"
                        :class="idx === 1 ? 'border-[#0F766E] ring-1 ring-[#0F766E]/25' : 'border-slate-200 hover:border-[#0F766E]'"
                    >
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#142B4F] truncate" x-text="item.ownerAlias"></p>
                                    <p class="text-xs text-slate-600 truncate mt-0.5" x-text="item.corridorTitle"></p>
                                </div>
                                <span class="shrink-0 px-2.5 py-0.5 rounded-full border text-[11px] font-semibold" :class="item.badgeClass" x-text="item.shortStatus"></span>
                            </div>

                            <p class="text-xs text-slate-700 leading-relaxed mt-4" x-text="item.quote"></p>
                        </div>

                        <div class="mt-5 pt-3.5 border-t border-slate-200 flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold text-[#142B4F]" x-text="item.code"></span>
                            <span class="text-xs font-semibold text-[#0F766E]">Lihat Sampel &rarr;</span>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

    {{-- SECTION 6: FOOTER RINGKAS (Menyatu dengan Gelombang Bawah) --}}
    <footer class="bg-[#0E203C] text-slate-200 border-t border-white/10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
                <div class="space-y-2 max-w-sm">
                    <div class="flex items-center gap-2.5">
                        <picture class="shrink-0">
                            <source srcset="{{ asset('images/logo-selaras.webp') }}" type="image/webp">
                            <img src="{{ asset('images/logo-selaras.png') }}" alt="Logo SELARAS" class="w-8 h-8 object-contain">
                        </picture>
                        <span class="font-extrabold tracking-wide text-lg text-white">SELARAS</span>
                    </div>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Sentral Layanan Registrasi &amp; Mutasi Antar Samsat • Layanan Mutasi Kendaraan Lintas Provinsi.
                    </p>
                </div>

                @if ($demoMode)
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ($demoAccounts as $acc)
                            @php
                                $demoAction = \Illuminate\Support\Facades\Route::has('demo.login')
                                    ? route('demo.login', $acc['key'])
                                    : url('/demo-login/'.$acc['key']);
                            @endphp
                            <form method="POST" action="{{ $demoAction }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg border border-white/20 bg-white/10 hover:border-[#0F766E] hover:bg-[#0F766E] text-xs font-semibold text-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]">
                                    Demo {{ $acc['roleLabel'] }}
                                </button>
                            </form>
                        @endforeach
                        @if (\Illuminate\Support\Facades\Route::has('demo.guide'))
                            <a
                                href="{{ route('demo.guide') }}"
                                class="px-3 py-1.5 rounded-lg border border-[#5EEAD4]/50 bg-[#0F766E] hover:bg-[#115E59] text-xs font-semibold text-white transition-colors focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]"
                            >
                                Tur Demo End-to-End &rarr;
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="border-t-2 border-[#0F766E] bg-[#09162B] text-slate-200 text-center text-xs py-3 px-4">
            &copy; 2026–2027 SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat.
        </div>
    </footer>

    {{-- MODAL 1: PREVIEW VERIFIKASI PUBLIK --}}
    <div
        x-cloak
        x-show="trackingModal.open"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#142B4F]/55"
        role="dialog"
        aria-modal="true"
        aria-labelledby="modal-verifikasi-title"
        @click.self="trackingModal.open = false"
    >
        <div class="bg-white rounded-xl shadow-sm max-w-xl w-full max-h-[90vh] overflow-y-auto border border-slate-200">
            <div class="sticky top-0 z-10 bg-[#142B4F] border-b-2 border-[#0F766E] text-white px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold text-slate-200 uppercase tracking-wider">Verifikasi Publik</p>
                    <h3 id="modal-verifikasi-title" class="text-lg font-extrabold font-mono tracking-wide" x-text="trackingModal.data ? trackingModal.data.code : 'Kode Tidak Ditemukan'"></h3>
                </div>
                <button
                    type="button"
                    @click="trackingModal.open = false"
                    class="p-2 rounded-lg bg-white/10 hover:bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white"
                    aria-label="Tutup modal verifikasi"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <template x-if="trackingModal.data">
                <div class="p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-lg bg-[#F7F9FB] border border-slate-200">
                        <div>
                            <p class="text-xs text-slate-600 font-medium">Status Terkini</p>
                            <span class="inline-flex items-center gap-1.5 mt-1 px-3 py-1 rounded-full text-xs font-bold" :class="trackingModal.data.badgeClass" x-text="trackingModal.data.statusLabel"></span>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-600 font-medium">Pelat Nomor</p>
                            <p class="font-mono font-extrabold text-[#142B4F] text-sm mt-0.5" x-text="trackingModal.data.plate"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-lg bg-[#F7F9FB] border border-slate-200">
                            <p class="text-slate-600 font-medium">NIK Tersamar</p>
                            <p class="font-mono font-bold text-[#142B4F] mt-0.5" x-text="trackingModal.data.maskedNik"></p>
                        </div>
                        <div class="p-3 rounded-lg bg-[#F7F9FB] border border-slate-200">
                            <p class="text-slate-600 font-medium">Rute Samsat</p>
                            <p class="font-bold text-[#142B4F] mt-0.5" x-text="trackingModal.data.routeSummary"></p>
                        </div>
                        <div class="p-3 rounded-lg bg-[#F7F9FB] border border-slate-200">
                            <p class="text-slate-600 font-medium">Nomor e-Fiskal</p>
                            <p class="font-mono font-bold text-[#0F766E] mt-0.5" x-text="trackingModal.data.fiscalNumber || 'Belum diterbitkan'"></p>
                        </div>
                        <div class="p-3 rounded-lg bg-[#F7F9FB] border border-slate-200">
                            <p class="text-slate-600 font-medium">Surat Jalan</p>
                            <p class="font-bold text-[#0F5132] mt-0.5" x-text="trackingModal.data.tempPermitExpiry || 'Menunggu Cabut Berkas'"></p>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <a
                            :href="'/verifikasi/' + encodeURIComponent(trackingModal.data.code)"
                            class="px-4 py-2 rounded-lg bg-[#0F766E] hover:bg-[#115E59] text-white font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                        >
                            Buka Halaman Verifikasi Nyata &rarr;
                        </a>
                        <button
                            type="button"
                            @click="copyTrackingCode(trackingModal.data.code)"
                            class="text-[#0F766E] hover:underline font-semibold focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
                        >
                            Salin Kode Lacak
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- MODAL 2: QUICK LOGIN DEMO 1-KLIK --}}
    @if ($demoMode)
        <div
            x-cloak
            x-show="demoModalOpen"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#142B4F]/55"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-demo-title"
            @click.self="demoModalOpen = false"
        >
            <div class="bg-white rounded-xl shadow-sm max-w-lg w-full overflow-hidden border border-slate-200">
                <div class="bg-[#142B4F] border-b-2 border-[#0F766E] text-white px-6 py-4 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-semibold text-slate-200 uppercase tracking-wider">Masuk Cepat Demo (1-Klik)</p>
                        <h3 id="modal-demo-title" class="text-lg font-extrabold">Masuk ke Portal SELARAS</h3>
                    </div>
                    <button
                        type="button"
                        @click="demoModalOpen = false"
                        class="p-2 rounded-lg bg-white/10 hover:bg-white/20 text-white focus:outline-none focus:ring-2 focus:ring-white"
                        aria-label="Tutup modal masuk"
                    >
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-2.5">
                    @foreach ($demoAccounts as $acc)
                        @php
                            $demoAction = \Illuminate\Support\Facades\Route::has('demo.login')
                                ? route('demo.login', $acc['key'])
                                : url('/demo-login/'.$acc['key']);
                        @endphp
                        <form method="POST" action="{{ $demoAction }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full flex items-center justify-between gap-3 p-3.5 rounded-lg border border-slate-200 bg-[#F7F9FB] hover:border-[#0F766E] hover:bg-white transition-colors text-left focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                            >
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-[#142B4F] text-sm">{{ $acc['label'] }}</span>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $acc['badgeClass'] }}">{{ $acc['roleLabel'] }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-0.5">{{ $acc['email'] }}</p>
                                </div>
                                <span class="text-[#0F766E] font-bold" aria-hidden="true">&rarr;</span>
                            </button>
                        </form>
                    @endforeach
                    @if (\Illuminate\Support\Facades\Route::has('demo.guide'))
                        <div class="pt-2 border-t border-slate-200 flex items-center justify-between gap-2 text-xs">
                            <span class="text-slate-600">Ingin uji alur lengkap lintas 3 Samsat?</span>
                            <a
                                href="{{ route('demo.guide') }}"
                                class="font-bold text-[#0F766E] hover:text-[#115E59] hover:underline focus:outline-none focus:ring-2 focus:ring-[#0F766E] rounded"
                            >
                                Buka Panduan Tur Demo &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <script>
        function selarasLanding(tariffs, offices, sampleCases) {
            return {
                mobileMenuOpen: false,
                demoModalOpen: false,
                trackingQuery: '',
                carouselIndex: 0,
                tariffs: tariffs,
                offices: offices,
                toast: { show: false, type: 'info', title: '', message: '', timer: null },
                trackingModal: { open: false, data: null },
                calc: { category: 'roda_2_3', mutationType: 'pindah_domisili' },
                trackingCases: Array.isArray(sampleCases) && sampleCases.length > 0 ? sampleCases : [
                    {
                        code: 'MUT-2026-00142',
                        ownerAlias: 'Budi Santoso',
                        plate: 'L 4521 XY',
                        corridorTitle: 'Surabaya → Sleman → Yogyakarta',
                        routeSummary: 'Samsat Surabaya Selatan → Samsat Sleman → Samsat Kota Yogyakarta',
                        shortStatus: 'Cek Fisik',
                        statusLabel: 'Menunggu Cek Fisik Bantuan',
                        badgeClass: 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                        maskedNik: '3578********0002',
                        fiscalNumber: null,
                        tempPermitExpiry: null,
                        quote: '“Berkas disetujui Samsat Surabaya Selatan secara daring, tinggal cek fisik di Samsat Sleman.”',
                    },
                    {
                        code: 'MUT-2026-00119',
                        ownerAlias: 'Budi Santoso',
                        plate: 'N 1829 AB → AB 1945 XY',
                        corridorTitle: 'Malang → Kota Yogyakarta',
                        routeSummary: 'Samsat Malang Kota → Samsat Kota Yogyakarta → Samsat Kota Yogyakarta',
                        shortStatus: 'Selesai',
                        statusLabel: 'Mutasi Selesai',
                        badgeClass: 'bg-[#ECF6F2] text-[#0F5132] border-[#B8DDD0]',
                        maskedNik: '3578********0002',
                        fiscalNumber: 'FISK/MLG-01/2026/12/00119',
                        tempPermitExpiry: 'Aktif s.d. 30 Hari',
                        quote: '“Cek fisik langsung di Yogyakarta, bayar PNBP Rp925.000 via VA, e-Fiskal langsung terbit.”',
                    },
                    {
                        code: 'MUT-2026-00138',
                        ownerAlias: 'Budi Santoso',
                        plate: 'AG 3102 KB',
                        corridorTitle: 'Kediri → Sleman → Yogyakarta',
                        routeSummary: 'Samsat Kediri Kota → Samsat Sleman → Samsat Kota Yogyakarta',
                        shortStatus: 'Revisi 1 File',
                        statusLabel: 'Perlu Revisi Dokumen',
                        badgeClass: 'bg-[#FAF4E6] text-[#92400E] border-[#E6D3A3]',
                        maskedNik: '3578********0002',
                        fiscalNumber: null,
                        tempPermitExpiry: null,
                        quote: '“KTP & STNK sudah terkunci disetujui, cukup unggah ulang 1 foto BPKB saja.”',
                    },
                    {
                        code: 'MUT-2026-00130',
                        ownerAlias: 'Budi Santoso',
                        plate: 'L 2910 RT',
                        corridorTitle: 'Surabaya → Kota Yogyakarta',
                        routeSummary: 'Samsat Surabaya Selatan → Samsat Kota Yogyakarta → Samsat Kota Yogyakarta',
                        shortStatus: 'Cek Bayar',
                        statusLabel: 'Verifikasi Pembayaran',
                        badgeClass: 'bg-[#EEF3F8] text-[#1E3A5F] border-[#CBD5E1]',
                        maskedNik: '3578********0002',
                        fiscalNumber: 'FISK/SBY-01/2026/12/00130',
                        tempPermitExpiry: 'Aktif s.d. 30 Hari',
                        quote: '“Pembayaran Terpadu 1 kode VA Rp535.000 dengan alokasi kas Asal dan Tujuan yang jelas.”',
                    },
                    {
                        code: 'MUT-2026-00145',
                        ownerAlias: 'Budi Santoso',
                        plate: 'L 6093 WQ',
                        corridorTitle: 'Surabaya → Sleman → Yogyakarta',
                        routeSummary: 'Samsat Surabaya Selatan → Samsat Sleman → Samsat Kota Yogyakarta',
                        shortStatus: 'Melewati Batas',
                        statusLabel: 'Menunggu Verifikasi Berkas (Melewati Batas Waktu)',
                        badgeClass: 'bg-[#FDF2F2] text-[#991B1B] border-[#F3C6C6]',
                        maskedNik: '3578********0002',
                        fiscalNumber: null,
                        tempPermitExpiry: null,
                        quote: '“Penanda Melewati Batas muncul otomatis ketika antrean melewati batas waktu 24 jam.”',
                    },
                ],
                get visibleCases() {
                    const total = this.trackingCases.length;
                    return [
                        this.trackingCases[this.carouselIndex % total],
                        this.trackingCases[(this.carouselIndex + 1) % total],
                        this.trackingCases[(this.carouselIndex + 2) % total],
                    ];
                },
                get pnbpBreakdown() {
                    const t = this.tariffs[this.calc.category] || this.tariffs.roda_2_3;
                    return {
                        mutasiKeluar: t.asal,
                        stnk: t.stnk,
                        tnkb: t.tnkb,
                        bpkb: t.bpkb,
                        origin: t.asal,
                        dest: t.tujuan,
                        total: t.total,
                    };
                },
                formatRupiah(amount) {
                    const value = Math.round(Number(amount || 0));
                    return 'Rp' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                },
                prevCase() {
                    const total = this.trackingCases.length;
                    this.carouselIndex = (this.carouselIndex - 1 + total) % total;
                },
                nextCase() {
                    const total = this.trackingCases.length;
                    this.carouselIndex = (this.carouselIndex + 1) % total;
                },
                showToast(type, title, message) {
                    this.toast = { show: true, type, title, message, timer: null };
                    setTimeout(() => { this.toast.show = false; }, 4200);
                },
                verifyTracking() {
                    const cleanCode = (this.trackingQuery || '').trim().toUpperCase();
                    if (!cleanCode) {
                        this.showToast('error', 'Kode Lacak Kosong', 'Masukkan kode seperti MUT-2026-00119 untuk verifikasi publik.');
                        return;
                    }
                    window.location.href = `/verifikasi/${encodeURIComponent(cleanCode)}`;
                },
                openTrackingByCode(code) {
                    this.trackingQuery = code;
                    this.trackingModal.data = this.trackingCases.find(c => c.code === code) || null;
                    this.trackingModal.open = true;
                },
                openTrackingModal(item) {
                    this.trackingQuery = item.code;
                    this.trackingModal.data = item;
                    this.trackingModal.open = true;
                },
                copyTrackingCode(code) {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(code).then(() => {
                            this.showToast('success', 'Kode Disalin', `Kode ${code} berhasil disalin ke papan klip.`);
                        });
                    }
                },
                openDemoModal() {
                    this.demoModalOpen = true;
                },
                closeAllModals() {
                    this.trackingModal.open = false;
                    this.demoModalOpen = false;
                    this.mobileMenuOpen = false;
                },
            };
        }
    </script>
</body>
</html>
