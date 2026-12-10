{{-- Navigasi responsif SELARAS: menyesuaikan menu untuk tamu (@guest), Pemohon, dan Petugas Samsat --}}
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
@endphp

<nav
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="border-b border-selaras-navy-light bg-selaras-navy text-white"
    aria-label="Navigasi utama"
>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a
                    href="{{ $user ? $homeRoute : url('/') }}"
                    class="flex items-center gap-2.5 rounded-md px-1 py-1 text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-selaras-navy"
                >
                    <x-application-logo class="block h-8 w-8 text-white" />
                    <div class="leading-tight">
                        <span class="block text-base font-bold tracking-wide text-white">SELARAS</span>
                        <span class="hidden text-[11px] font-medium text-slate-200 sm:block">Mutasi Antar Samsat</span>
                    </div>
                </a>

                <div class="hidden items-center gap-2 sm:flex">
                    @auth
                        @if ($isPetugas)
                            <a
                                href="{{ $homeRoute }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-white {{ request()->routeIs('petugas.dashboard', 'dashboard') ? 'bg-selaras-navy-light text-white' : 'text-slate-200 hover:bg-selaras-navy-light/70 hover:text-white' }}"
                            >
                                Antrean Petugas
                            </a>
                            @if (\Illuminate\Support\Facades\Route::has('petugas.sla-log'))
                                <a
                                    href="{{ route('petugas.sla-log') }}"
                                    class="rounded-md px-3 py-2 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-white {{ request()->routeIs('petugas.sla-log') ? 'bg-selaras-navy-light text-white' : 'text-slate-200 hover:bg-selaras-navy-light/70 hover:text-white' }}"
                                >
                                    Log SLA
                                </a>
                            @endif
                        @else
                            <a
                                href="{{ $homeRoute }}"
                                class="rounded-md px-3 py-2 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-white {{ request()->routeIs('pemohon.dashboard', 'dashboard') ? 'bg-selaras-navy-light text-white' : 'text-slate-200 hover:bg-selaras-navy-light/70 hover:text-white' }}"
                            >
                                Dashboard
                            </a>
                            @if (\Illuminate\Support\Facades\Route::has('pemohon.mutations.create'))
                                <a
                                    href="{{ route('pemohon.mutations.create') }}"
                                    class="rounded-md px-3 py-2 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-white {{ request()->routeIs('pemohon.mutations.create') ? 'bg-selaras-navy-light text-white' : 'text-slate-200 hover:bg-selaras-navy-light/70 hover:text-white' }}"
                                >
                                    Ajukan Mutasi
                                </a>
                            @endif
                        @endif
                    @else
                        <a
                            href="{{ url('/') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-white {{ request()->is('/') ? 'bg-selaras-navy-light text-white' : 'text-slate-200 hover:bg-selaras-navy-light/70 hover:text-white' }}"
                        >
                            Beranda
                        </a>
                        <a
                            href="{{ url('/#kalkulator-pnbp') }}"
                            class="rounded-md px-3 py-2 text-sm font-medium text-slate-200 transition hover:bg-selaras-navy-light/70 hover:text-white focus:outline-none focus:ring-2 focus:ring-white"
                        >
                            Kalkulator PNBP
                        </a>
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:gap-3">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                type="button"
                                class="inline-flex items-center gap-2 rounded-lg border border-selaras-navy-light bg-selaras-navy-light/60 px-3 py-1.5 text-sm font-medium text-white transition hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-selaras-navy"
                            >
                                <span class="max-w-[10rem] truncate">{{ $user->name }}</span>
                                <svg class="h-4 w-4 text-slate-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="border-b border-slate-100 px-4 py-2 text-xs text-slate-500">
                                {{ $isPetugas ? 'Petugas Samsat' : 'Pemohon Layanan' }}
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
                            class="rounded-lg px-3.5 py-2 text-sm font-medium text-slate-100 transition hover:bg-selaras-navy-light hover:text-white focus:outline-none focus:ring-2 focus:ring-white"
                        >
                            Masuk
                        </a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="rounded-lg bg-white px-3.5 py-2 text-sm font-semibold text-selaras-navy shadow-sm transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-selaras-navy"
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
                    class="inline-flex items-center justify-center rounded-md p-2 text-slate-200 transition hover:bg-selaras-navy-light hover:text-white focus:outline-none focus:ring-2 focus:ring-white"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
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
        class="border-t border-selaras-navy-light bg-selaras-navy-dark sm:hidden"
    >
        <div class="space-y-1 px-4 pb-3 pt-2">
            @auth
                <a
                    href="{{ $homeRoute }}"
                    class="block rounded-md px-3 py-2 text-base font-medium text-white hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-white"
                >
                    {{ $isPetugas ? 'Antrean Petugas' : 'Dashboard' }}
                </a>
                @if ($isPetugas && \Illuminate\Support\Facades\Route::has('petugas.sla-log'))
                    <a
                        href="{{ route('petugas.sla-log') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-slate-200 hover:bg-selaras-navy-light hover:text-white focus:outline-none focus:ring-2 focus:ring-white"
                    >
                        Log SLA
                    </a>
                @elseif (! $isPetugas && \Illuminate\Support\Facades\Route::has('pemohon.mutations.create'))
                    <a
                        href="{{ route('pemohon.mutations.create') }}"
                        class="block rounded-md px-3 py-2 text-base font-medium text-slate-200 hover:bg-selaras-navy-light hover:text-white focus:outline-none focus:ring-2 focus:ring-white"
                    >
                        Ajukan Mutasi
                    </a>
                @endif
            @else
                <a
                    href="{{ url('/') }}"
                    class="block rounded-md px-3 py-2 text-base font-medium text-white hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-white"
                >
                    Beranda
                </a>
                <a
                    href="{{ url('/#kalkulator-pnbp') }}"
                    @click="open = false"
                    class="block rounded-md px-3 py-2 text-base font-medium text-slate-200 hover:bg-selaras-navy-light hover:text-white focus:outline-none focus:ring-2 focus:ring-white"
                >
                    Kalkulator PNBP
                </a>
            @endauth
        </div>

        @auth
            <div class="border-t border-selaras-navy-light px-4 py-3">
                <div class="text-sm font-semibold text-white">{{ $user->name }}</div>
                <div class="text-xs text-slate-300">{{ $user->email }}</div>

                <div class="mt-3 space-y-1">
                    @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                        <a
                            href="{{ route('profile.edit') }}"
                            class="block rounded-md px-3 py-2 text-sm font-medium text-slate-200 hover:bg-selaras-navy-light hover:text-white focus:outline-none focus:ring-2 focus:ring-white"
                        >
                            {{ __('Profile') }}
                        </a>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="block w-full rounded-md px-3 py-2 text-left text-sm font-medium text-slate-200 hover:bg-selaras-navy-light hover:text-white focus:outline-none focus:ring-2 focus:ring-white"
                            >
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @else
            <div class="border-t border-selaras-navy-light px-4 py-3 flex flex-col gap-2">
                @if (\Illuminate\Support\Facades\Route::has('login'))
                    <a
                        href="{{ route('login') }}"
                        class="block w-full rounded-lg border border-slate-400/40 px-3 py-2 text-center text-sm font-medium text-white hover:bg-selaras-navy-light focus:outline-none focus:ring-2 focus:ring-white"
                    >
                        Masuk
                    </a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('register'))
                    <a
                        href="{{ route('register') }}"
                        class="block w-full rounded-lg bg-white px-3 py-2 text-center text-sm font-semibold text-selaras-navy hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-white"
                    >
                        Daftar Pemohon
                    </a>
                @endif
            </div>
        @endauth
    </div>
</nav>
