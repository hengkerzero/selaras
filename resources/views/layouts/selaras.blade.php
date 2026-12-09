{{-- Layout global SELARAS: memuat Vite CSS/JS, skip-link aksesibilitas, navigasi, konten utama, footer, dan toast --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) && $title !== '' ? $title.' — ' : '' }}{{ config('app.name', 'SELARAS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col bg-slate-50 font-sans text-slate-900 antialiased">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-selaras-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-selaras-navy"
        >
            Lewati ke konten utama
        </a>

        @include('layouts.navigation')

        @isset($header)
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main id="main-content" class="flex-1">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-slate-600 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <div>
                    <span class="font-semibold text-slate-900">SELARAS</span>
                    <span>— Sentral Layanan Registrasi &amp; Mutasi Antar Samsat</span>
                </div>
                <div>
                    <span>Transparansi PNBP PP 76/2020 &amp; UU HKPD • Audit SLA Real-Time</span>
                </div>
            </div>
        </footer>

        <x-toast />
    </body>
</html>
