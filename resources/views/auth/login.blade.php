{{-- Halaman masuk SELARAS beserta panel Quick Login Demo 1-Klik kondisional (APP_DEMO_MODE=true) --}}
<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900">
            Masuk ke Portal SELARAS
        </h1>
        <p class="mt-1 text-sm text-slate-600">
            Gunakan akun <strong>Pemohon</strong> atau <strong>Petugas Samsat</strong> untuk mengakses layanan mutasi antar provinsi.
        </p>
    </div>

    {{-- Status sesi Breeze (misal setelah reset kata sandi) --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Alamat Email --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-800">
                Alamat Email
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="email@contoh.id"
                class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        {{-- Kata Sandi --}}
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-800">
                Kata Sandi
            </label>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                class="mt-1 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm focus:border-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        {{-- Ingat saya & Lupa kata sandi --}}
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-300 text-selaras-navy shadow-sm focus:ring-2 focus:ring-selaras-navy"
                />
                <span class="text-sm text-slate-700">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="rounded-md text-sm font-medium text-slate-600 underline hover:text-selaras-navy focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                >
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <button
            type="submit"
            class="inline-flex w-full items-center justify-center rounded-lg bg-selaras-navy px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-selaras-navy-dark focus:outline-none focus:ring-2 focus:ring-selaras-navy focus:ring-offset-2"
        >
            Masuk
        </button>

        @if (Route::has('register'))
            <p class="pt-1 text-center text-sm text-slate-600">
                Belum punya akun?
                <a
                    href="{{ route('register') }}"
                    class="font-semibold text-selaras-navy underline hover:text-selaras-navy-dark focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                >
                    Daftar sebagai Pemohon
                </a>
            </p>
        @endif
    </form>

    {{-- Panel Quick Login Demo 1-Klik: hanya dirender saat APP_DEMO_MODE=true --}}
    @if (config('app.demo_mode'))
        @php
            $demoAccounts = [
                [
                    'key' => 'pemohon',
                    'label' => 'Pemohon Demo',
                    'email' => 'pemohon@demo.id',
                    'meta' => 'Peran: Pemohon',
                    'badge_classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                ],
                [
                    'key' => 'surabaya',
                    'label' => 'Petugas Samsat Surabaya Selatan',
                    'email' => 'petugas.surabaya@demo.id',
                    'meta' => 'SBY-01 • Mutasi Keluar',
                    'badge_classes' => 'bg-blue-50 text-blue-700 border-blue-200',
                ],
                [
                    'key' => 'sleman',
                    'label' => 'Petugas Samsat Sleman',
                    'email' => 'petugas.sleman@demo.id',
                    'meta' => 'SLM-01 • Cek Fisik Bantuan',
                    'badge_classes' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                ],
                [
                    'key' => 'jogja',
                    'label' => 'Petugas Samsat Kota Yogyakarta',
                    'email' => 'petugas.jogja@demo.id',
                    'meta' => 'YK-01 • Mutasi Masuk',
                    'badge_classes' => 'bg-amber-50 text-amber-800 border-amber-200',
                ],
            ];
        @endphp

        <div class="mt-7 border-t border-slate-200 pt-6">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-900">
                    Quick Login Demo (1-Klik)
                </h2>
                <span class="rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold text-blue-700">
                    APP_DEMO_MODE
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-600">
                Masuk instan sebagai salah satu dari 4 aktor uji coba tanpa mengetik ulang kredensial.
            </p>

            <div class="mt-4 space-y-2.5">
                @foreach ($demoAccounts as $account)
                    @php
                        // Gunakan route('demo.login') jika sudah tersedia dari Issue #3, atau fallback ke URL standar
                        $demoAction = \Illuminate\Support\Facades\Route::has('demo.login')
                            ? route('demo.login', $account['key'])
                            : url('/demo-login/'.$account['key']);
                    @endphp

                    <form method="POST" action="{{ $demoAction }}">
                        @csrf
                        <button
                            type="submit"
                            class="flex w-full items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-left transition hover:border-selaras-navy hover:bg-white focus:outline-none focus:ring-2 focus:ring-selaras-navy"
                        >
                            <div class="min-w-0">
                                <span class="block truncate text-sm font-semibold text-slate-900">
                                    {{ $account['label'] }}
                                </span>
                                <span class="block truncate text-xs text-slate-600">
                                    {{ $account['email'] }}
                                </span>
                            </div>

                            <span class="shrink-0 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $account['badge_classes'] }}">
                                {{ $account['meta'] }}
                            </span>
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    @endif
</x-guest-layout>
