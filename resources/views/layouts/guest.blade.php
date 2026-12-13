{{-- Layout autentikasi tamu (login, register, reset password) tanpa dekorasi blob sesuai anti_slop.md --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Masuk atau daftar ke Portal SELARAS untuk mengajukan dan memantau mutasi kendaraan lintas provinsi secara daring.">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ config('app.name', 'SELARAS') }}">
        <meta property="og:description" content="Portal digitalisasi mutasi kendaraan lintas provinsi bebas pungli dan teraudit SLA.">
        <meta property="og:image" content="{{ asset('images/logo-selaras.png') }}">

        <title>{{ config('app.name', 'SELARAS') }}</title>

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

        <header class="sticky top-0 z-30 border-b border-white/15 bg-[#142B4F]">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a
                    href="{{ url('/') }}"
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
                    href="{{ url('/') }}"
                    class="rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:border-[#0F766E] hover:bg-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F] sm:text-sm"
                >
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </header>

        <main id="main-content" class="relative flex flex-1 flex-col items-center justify-center overflow-x-clip bg-[#F7F9FB] px-4 pt-10 pb-16 sm:px-6 lg:px-8">
            <x-selaras-page-backdrop top-height="h-[320px] sm:h-[360px]" :show-mid-curve="false" />

            @if ($split)
                <div class="relative z-10 w-full max-w-[920px] overflow-hidden rounded-2xl border border-slate-200 border-t-4 border-t-[#0F766E] bg-white shadow-sm">
                    {{ $slot }}
                </div>
            @else
                <div class="relative z-10 w-full max-w-lg rounded-xl border border-slate-200 border-t-4 border-t-[#0F766E] bg-white px-7 py-8 shadow-sm sm:px-9">
                    {{ $slot }}
                </div>
            @endif
        </main>

        <footer class="border-t-2 border-[#0F766E] bg-[#09162B] px-4 py-3 text-center text-[11px] text-slate-200">
            &copy; 2026–2027 SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat • Transparansi PNBP PP No. 76/2020 &amp; UU HKPD
        </footer>

        <x-toast />
    </body>
</html>
