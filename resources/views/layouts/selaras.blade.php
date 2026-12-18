{{-- Layout global SELARAS: patuh pada rasio warna dan standar aksesibilitas DESIGN.md --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat lintas provinsi dengan Cek Fisik Bantuan, pembayaran terpadu PNBP (Penerimaan Negara Bukan Pajak), e-Fiskal berkode QR, dan pemantauan batas waktu.">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ isset($title) && $title !== '' ? $title.' — ' : '' }}{{ config('app.name', 'SELARAS') }}">
        <meta property="og:description" content="Portal mutasi kendaraan bermotor lintas provinsi bebas pungli dengan batas waktu layanan terukur.">
        <meta property="og:image" content="{{ asset('images/logo-selaras.png') }}">

        <title>{{ isset($title) && $title !== '' ? $title.' — ' : '' }}{{ config('app.name', 'SELARAS') }}</title>

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <link rel="icon" type="image/png" href="{{ asset('images/logo-selaras.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/logo-selaras.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col bg-[#F7F9FB] font-sans text-slate-700 antialiased">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-[#0F766E] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
        >
            Lewati ke konten utama
        </a>

        @if ($minimal ?? false)
            <header class="sticky top-0 z-30 border-b border-white/15 bg-[#142B4F]">
                <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                    <a
                        href="{{ route('landing') }}"
                        class="flex items-center gap-2.5 rounded-lg p-1 focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                    >
                        <picture class="shrink-0">
                            <source srcset="{{ asset('images/logo-selaras.webp') }}" type="image/webp">
                            <img
                                src="{{ asset('images/logo-selaras.png') }}"
                                alt="Logo SELARAS"
                                class="h-9 w-9 object-contain"
                            >
                        </picture>
                        <div class="leading-none">
                            <span class="text-lg font-extrabold tracking-wide text-white">SELARAS</span>
                            <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-200">Sentral Layanan Mutasi</span>
                        </div>
                    </a>

                    <a
                        href="{{ $backHref ?? route('landing') }}"
                        class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:border-[#0F766E] hover:bg-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F] sm:text-sm"
                    >
                        <span aria-hidden="true">&larr;</span>
                        <span>{{ $backLabel ?? 'Kembali ke Beranda' }}</span>
                    </a>
                </div>
            </header>
        @else
            @include('layouts.navigation')
        @endif

        @isset($header)
            <div class="relative flex-1 overflow-x-clip bg-[#F7F9FB]">
                <x-selaras-page-backdrop />

                <div class="relative z-10 mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                    <header class="rounded-2xl border border-slate-200 bg-white px-6 py-6 shadow-sm sm:px-8">
                        {{ $header }}
                    </header>
                </div>

                <main id="main-content" class="relative z-10 pb-14">
                    {{ $slot ?? '' }}
                    @yield('content')
                </main>
            </div>
        @else
            <div class="relative flex-1 overflow-x-clip bg-[#F7F9FB]">
                <x-selaras-page-backdrop />

                <main id="main-content" class="relative z-10 pb-14">
                    {{ $slot ?? '' }}
                    @yield('content')
                </main>
            </div>
        @endisset

        <footer class="border-t border-white/10 bg-[#0E203C] text-slate-200">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-5 text-xs text-slate-300 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-extrabold tracking-wide text-white">SELARAS</span>
                    <span class="text-slate-300">•</span>
                    <span>Sentral Layanan Registrasi &amp; Mutasi Antar Samsat</span>
                </div>
                <div class="font-medium text-slate-300">
                    <span>Layanan Mutasi Lintas Provinsi Transparan &amp; Terpantau</span>
                </div>
            </div>
            <div class="border-t-2 border-[#0F766E] bg-[#09162B] px-4 py-2.5 text-center text-[11px] text-slate-200">
                &copy; 2026–2027 SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat.
            </div>
        </footer>

        <x-toast />
    </body>
</html>
