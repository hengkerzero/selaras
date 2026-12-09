{{-- Layout autentikasi tamu (login, register, reset password) dengan identitas SELARAS --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SELARAS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col bg-slate-50 font-sans text-slate-900 antialiased">
        {{-- Header institusional ringkas dengan tautan kembali ke beranda --}}
        <header class="border-b border-selaras-navy-light bg-selaras-navy text-white">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a
                    href="{{ url('/') }}"
                    class="flex items-center gap-2.5 rounded-md px-1 py-1 text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-selaras-navy"
                >
                    <x-application-logo class="h-8 w-8 text-white" />
                    <div class="leading-tight">
                        <span class="block text-base font-bold tracking-wide text-white">SELARAS</span>
                        <span class="hidden text-[11px] font-medium text-slate-200 sm:block">Sentral Layanan Registrasi &amp; Mutasi Antar Samsat</span>
                    </div>
                </a>

                <a
                    href="{{ url('/') }}"
                    class="rounded-md px-3 py-1.5 text-xs font-medium text-slate-200 transition hover:bg-selaras-navy-light hover:text-white focus:outline-none focus:ring-2 focus:ring-white sm:text-sm"
                >
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </header>

        {{-- Kartu konten utama autentikasi yang responsif mulai 360px --}}
        <main class="flex flex-1 flex-col items-center justify-center px-4 py-8 sm:px-6 lg:px-8">
            <div class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white px-6 py-7 shadow-sm sm:px-8">
                {{ $slot }}
            </div>
        </main>

        <x-toast />
    </body>
</html>
