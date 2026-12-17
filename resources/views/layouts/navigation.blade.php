{{-- Navigasi responsif SELARAS: menyatu dengan tema Deep Navy Smart Governance --}}
@php
    $user = Auth::user();
    $isPetugas = $user !== null && ($user->role ?? null) === 'petugas_samsat';

    if ($isPetugas && \Illuminate\Support\Facades\Route::has('petugas.dashboard')) {
        $homeRoute = route('petugas.dashboard');
    } elseif ($user !== null && \Illuminate\Support\Facades\Route::has('pemohon.dashboard')) {
        $homeRoute = route('pemohon.dashboard');
    } elseif (\Illuminate\Support\Facades\Route::has('dashboard')) {
        $homeRoute = route('dashboard');
    } else {
        $homeRoute = url('/');
    }

    $userInitials = '';
    if ($user && $user->name) {
        $parts = preg_split('/\s+/', trim($user->name)) ?: [];
        $userInitials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));
    }
@endphp

<nav
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-30 border-b border-white/15 bg-[#142B4F]"
    aria-label="Navigasi utama"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-7">
                <a
                    href="{{ $user ? $homeRoute : url('/') }}"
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
                        <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-200">
                            {{ $isPetugas ? 'Portal Petugas' : 'Antar Samsat' }}
                        </span>
                    </div>
                </a>

                <div class="hidden items-center gap-1.5 sm:flex">
                    @auth
                        @if (\Illuminate\Support\Facades\Route::has('welcome'))
                            <a
                                href="{{ route('welcome') }}"
                                class="rounded-lg px-3.5 py-2 text-sm transition focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F] {{ request()->routeIs('welcome') ? 'bg-[#0F766E] font-semibold text-white' : 'font-medium text-slate-200 hover:bg-white/10 hover:text-white' }}"
                            >
                                Beranda
                            </a>
                        @endif

                        @if ($isPetugas)
                            <a
                                href="{{ $homeRoute }}"
                                class="rounded-lg px-3.5 py-2 text-sm transition focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F] {{ request()->routeIs('petugas.dashboard', 'petugas.mutations.*', 'dashboard') ? 'bg-[#0F766E] font-semibold text-white' : 'font-medium text-slate-200 hover:bg-white/10 hover:text-white' }}"
                            >
                                Antrean Kerja
                            </a>
                            @if (\Illuminate\Support\Facades\Route::has('petugas.sla-log'))
                                <a
                                    href="{{ route('petugas.sla-log') }}"
                                    class="rounded-lg px-3.5 py-2 text-sm transition focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F] {{ request()->routeIs('petugas.sla-log') ? 'bg-[#0F766E] font-semibold text-white' : 'font-medium text-slate-200 hover:bg-white/10 hover:text-white' }}"
                                >
                                    Log Kinerja
                                </a>
                            @endif
                        @else
                            <a
                                href="{{ $homeRoute }}"
                                class="rounded-lg px-3.5 py-2 text-sm transition focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F] {{ request()->routeIs('pemohon.dashboard', 'pemohon.mutations.show', 'dashboard') ? 'bg-[#0F766E] font-semibold text-white' : 'font-medium text-slate-200 hover:bg-white/10 hover:text-white' }}"
                            >
                                Pengajuan Saya
                            </a>
                            @if (\Illuminate\Support\Facades\Route::has('pemohon.mutations.create'))
                                <a
                                    href="{{ route('pemohon.mutations.create') }}"
                                    class="rounded-lg px-3.5 py-2 text-sm transition focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F] {{ request()->routeIs('pemohon.mutations.create') ? 'bg-[#0F766E] font-semibold text-white' : 'font-medium text-slate-200 hover:bg-white/10 hover:text-white' }}"
                                >
                                    Ajukan Mutasi
                                </a>
                            @endif
                        @endif
                    @else
                        <a
                            href="{{ url('/') }}"
                            class="rounded-lg px-3.5 py-2 text-sm transition focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F] {{ request()->is('/') ? 'bg-[#0F766E] font-semibold text-white' : 'font-medium text-slate-200 hover:bg-white/10 hover:text-white' }}"
                        >
                            Beranda
                        </a>
                        <a
                            href="{{ url('/#transparansi-pnbp') }}"
                            class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                        >
                            Kalkulator PNBP
                        </a>
                        <a
                            href="{{ url('/#verifikasi-publik') }}"
                            class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                        >
                            Verifikasi QR
                        </a>
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:gap-3">
                @auth
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button
                                type="button"
                                class="inline-flex items-center gap-2.5 rounded-lg border border-white/20 bg-white/10 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                            >
                                <span class="flex h-6 w-6 items-center justify-center rounded-md bg-[#0F766E] text-[11px] font-bold text-white" aria-hidden="true">
                                    {{ $userInitials }}
                                </span>
                                <span class="max-w-[10rem] truncate">{{ $user->name }}</span>
                                <svg class="h-4 w-4 text-slate-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="border-b border-slate-200 px-4 py-2.5">
                                <p class="truncate text-xs font-bold text-[#142B4F]">{{ $user->name }}</p>
                                <span class="mt-1 inline-flex rounded-full border border-[#CBD5E1] bg-[#EEF3F8] px-2 py-0.5 text-[10px] font-bold text-[#1E3A5F]">
                                    {{ $isPetugas ? 'Petugas Samsat' : 'Pemohon Layanan' }}
                                </span>
                            </div>

                            @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                                <x-dropdown-link :href="route('profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>
                            @endif

                            @if (\Illuminate\Support\Facades\Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <x-dropdown-link
                                        :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                    >
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            @endif
                        </x-slot>
                    </x-dropdown>
                @else
                    @if (\Illuminate\Support\Facades\Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-100 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                        >
                            Masuk
                        </a>
                    @endif
                    @if (config('app.demo_mode') && request()->routeIs('landing'))
                        <button
                            type="button"
                            @click="$dispatch('open-demo-modal')"
                            class="rounded-full bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                        >
                            Demo 1-Klik
                        </button>
                    @elseif (\Illuminate\Support\Facades\Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="rounded-full bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                        >
                            Daftar
                        </a>
                    @endif
                @endauth
            </div>

            <div class="flex items-center sm:hidden">
                <button
                    type="button"
                    @click="open = ! open"
                    :aria-expanded="open.toString()"
                    aria-label="Toggle navigasi"
                    class="inline-flex items-center justify-center rounded-lg border border-white/20 bg-white/10 p-2 text-white transition hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] focus:ring-offset-2 focus:ring-offset-[#142B4F]"
                >
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div
        x-cloak
        x-show="open"
        class="border-t border-white/10 bg-[#0E203C] sm:hidden"
    >
        <div class="space-y-1 px-4 pb-3 pt-3">
            @auth
                @if (\Illuminate\Support\Facades\Route::has('welcome'))
                    <a
                        href="{{ route('welcome') }}"
                        class="block rounded-lg px-3.5 py-2.5 text-sm transition focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] {{ request()->routeIs('welcome') ? 'bg-[#0F766E] font-semibold text-white' : 'font-medium text-slate-200 hover:bg-white/10 hover:text-white' }}"
                    >
                        Beranda
                    </a>
                @endif
                <a
                    href="{{ $homeRoute }}"
                    class="block rounded-lg px-3.5 py-2.5 text-sm transition focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] {{ request()->routeIs('petugas.dashboard', 'petugas.mutations.*', 'pemohon.dashboard', 'pemohon.mutations.show', 'dashboard') ? 'bg-[#0F766E] font-semibold text-white' : 'font-medium text-slate-200 hover:bg-white/10 hover:text-white' }}"
                >
                    {{ $isPetugas ? 'Antrean Kerja' : 'Pengajuan Saya' }}
                </a>
                @if ($isPetugas && \Illuminate\Support\Facades\Route::has('petugas.sla-log'))
                    <a
                        href="{{ route('petugas.sla-log') }}"
                        class="block rounded-lg px-3.5 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]"
                    >
                        Log Kinerja
                    </a>
                @elseif (! $isPetugas && \Illuminate\Support\Facades\Route::has('pemohon.mutations.create'))
                    <a
                        href="{{ route('pemohon.mutations.create') }}"
                        class="block rounded-lg px-3.5 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]"
                    >
                        Ajukan Mutasi
                    </a>
                @endif
            @else
                <a
                    href="{{ url('/') }}"
                    class="block rounded-lg px-3.5 py-2.5 text-sm transition focus:outline-none focus:ring-2 focus:ring-[#5EEAD4] {{ request()->is('/') ? 'bg-[#0F766E] font-semibold text-white' : 'font-medium text-slate-200 hover:bg-white/10 hover:text-white' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ url('/#transparansi-pnbp') }}"
                    @click="open = false"
                    class="block rounded-lg px-3.5 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]"
                >
                    Kalkulator PNBP
                </a>
                <a
                    href="{{ url('/#verifikasi-publik') }}"
                    @click="open = false"
                    class="block rounded-lg px-3.5 py-2.5 text-sm font-medium text-slate-200 hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]"
                >
                    Verifikasi QR
                </a>
            @endauth
        </div>

        @auth
            <div class="border-t border-white/10 px-4 py-3">
                <div class="text-sm font-bold text-white">{{ $user->name }}</div>
                <div class="text-xs text-slate-300">{{ $user->email }}</div>

                <div class="mt-3 space-y-1">
                    @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                        <a
                            href="{{ route('profile.edit') }}"
                            class="block rounded-lg px-3.5 py-2 text-sm font-medium text-slate-200 hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]"
                        >
                            {{ __('Profile') }}
                        </a>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="block w-full rounded-lg px-3.5 py-2 text-left text-sm font-semibold text-[#FECACA] hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-[#FECACA]"
                            >
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            <div class="flex flex-col gap-2 border-t border-white/10 px-4 py-3">
                @if (\Illuminate\Support\Facades\Route::has('login'))
                    <a
                        href="{{ route('login') }}"
                        class="block w-full rounded-lg border border-white/25 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]"
                    >
                        Masuk
                    </a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('register'))
                    <a
                        href="{{ route('register') }}"
                        class="block w-full rounded-lg bg-[#0F766E] px-3 py-2 text-center text-sm font-semibold text-white hover:bg-[#115E59] focus:outline-none focus:ring-2 focus:ring-[#5EEAD4]"
                    >
                        Daftar Pemohon
                    </a>
                @endif
            </div>
        @endauth
    </div>
</nav>
