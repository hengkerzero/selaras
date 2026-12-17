@props([
    'code' => '404',
    'badge' => 'Kendala Permintaan',
    'title' => 'Halaman Tidak Ditemukan',
    'description' => 'Tautan yang Anda tuju tidak tersedia atau telah dipindahkan.',
    'hint' => null,
    'primaryLabel' => 'Kembali ke Beranda',
    'primaryHref' => null,
    'secondaryLabel' => null,
    'secondaryHref' => null,
])
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} — {{ $title }} | SELARAS</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-selaras.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-selaras.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen flex flex-col bg-[#F7F9FB] font-sans text-slate-700 antialiased">
    <header class="border-b border-white/15 bg-[#142B4F]">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a
                href="{{ url('/') }}"
                class="flex items-center gap-2.5 rounded-lg p-1 focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
            >
                <picture class="shrink-0">
                    <source srcset="{{ asset('images/logo-selaras.webp') }}" type="image/webp">
                    <img src="{{ asset('images/logo-selaras.png') }}" alt="Logo SELARAS" class="h-9 w-9 object-contain">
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
                &larr; Beranda
            </a>
        </div>
    </header>

    <main id="main-content" class="relative flex flex-1 items-center justify-center overflow-x-clip bg-[#F7F9FB] px-4 py-14 sm:px-6 lg:px-8">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-[280px] overflow-hidden" aria-hidden="true">
            <svg class="h-full w-full" viewBox="0 0 1440 320" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,0 L1440,0 L1440,210 C1180,275 880,295 560,250 C290,215 120,200 0,165 Z" fill="#142B4F"/>
                <path d="M0,130 C320,215 620,175 940,230 C1160,268 1310,250 1440,210 L1440,245 C1180,305 880,315 545,270 C285,235 120,215 0,180 Z" fill="#0F766E" fill-opacity="0.22"/>
            </svg>
        </div>

        <section class="relative z-10 w-full max-w-xl rounded-2xl border border-slate-200 border-t-4 border-t-[#0F766E] bg-white p-8 shadow-sm sm:p-10">
            <div class="inline-flex items-center gap-2 rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-3 py-1 text-xs font-bold text-[#1E3A5F]">
                <span class="font-mono">Kode {{ $code }}</span>
                <span aria-hidden="true">•</span>
                <span>{{ $badge }}</span>
            </div>

            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-[#142B4F] sm:text-3xl">
                {{ $title }}
            </h1>

            <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                {{ $description }}
            </p>

            @if ($hint)
                <div class="mt-5 rounded-xl border border-slate-200 bg-[#F7F9FB] px-4 py-3 text-xs leading-relaxed text-slate-600">
                    {{ $hint }}
                </div>
            @endif

            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a
                    href="{{ $primaryHref ?? url('/') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                >
                    {{ $primaryLabel }}
                </a>

                @if ($secondaryLabel && $secondaryHref)
                    <a
                        href="{{ $secondaryHref }}"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-[#142B4F] transition hover:border-[#0F766E] hover:bg-[#EEF3F8] focus:outline-none focus:ring-2 focus:ring-[#0F766E] focus:ring-offset-2"
                    >
                        {{ $secondaryLabel }}
                    </a>
                @endif
            </div>
        </section>
    </main>

    <footer class="border-t-2 border-[#0F766E] bg-[#09162B] px-4 py-3 text-center text-[11px] text-slate-200">
        &copy; 2026–2027 SELARAS — Sentral Layanan Registrasi &amp; Mutasi Antar Samsat.
    </footer>
</body>
</html>
