{{-- Layout autentikasi tamu (login, register, reset password) tanpa dekorasi blob sesuai anti_slop.md --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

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

        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a
                    href="{{ url('/') }}"
                    class="flex items-center gap-2.5 rounded-lg p-1 focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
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
                        <span class="text-lg font-extrabold tracking-wide text-[#142B4F]">SELARAS</span>
                        <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-600">Sentral Layanan Mutasi</span>
                    </div>
                </a>

                <a
                    href="{{ url('/') }}"
                    class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-[#142B4F] transition hover:bg-[#F7F9FB] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2 sm:text-sm"
                >
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </header>

        <main id="main-content" class="flex flex-1 flex-col items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
            @if ($split)
                <div class="w-full max-w-[920px] overflow-hidden rounded-2xl border border-slate-200 border-t-4 border-t-[#142B4F] bg-white shadow-sm">
                    {{ $slot }}
                </div>
            @else
                <div class="w-full max-w-lg rounded-xl border border-slate-200 border-t-4 border-t-[#142B4F] bg-white px-7 py-8 shadow-sm sm:px-9">
                    {{ $slot }}
                </div>
            @endif
        </main>

        <footer class="border-t border-slate-200 bg-white px-4 py-3 text-center text-[11px] text-slate-600">
            &copy; 2026 SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat • Transparansi PNBP PP No. 76/2020 &amp; UU HKPD
        </footer>

        <x-toast />
    </body>
</html>
